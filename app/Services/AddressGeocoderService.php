<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AddressGeocoderService
{
    private const NOMINATIM_SEARCH_URL = 'https://nominatim.openstreetmap.org/search';

    private const NOMINATIM_REVERSE_URL = 'https://nominatim.openstreetmap.org/reverse';

    /**
     * Cari daftar kandidat lokasi (latitude, longitude, display_name) dari teks alamat lengkap.
     *
     * @return array<int, array{display_name: string, lat: float, lng: float}>
     */
    public function search(string $query, int $limit = 5): array
    {
        $query = trim($query);
        if (mb_strlen($query) < 3) {
            return [];
        }

        // Hindari panggilan jaringan eksternal saat unit/feature test kecuali di-mock.
        if (app()->environment('testing')) {
            return [];
        }

        foreach ($this->buildQueryVariants($query) as $variant) {
            $results = $this->requestSearch($variant, $limit, true);
            if (! empty($results)) {
                return $results;
            }
        }

        // Jika hasil di sekitar Bandung/Bojongsoang kosong, perluas ke seluruh Indonesia.
        foreach ($this->buildQueryVariants($query) as $variant) {
            $results = $this->requestSearch($variant, $limit, false);
            if (! empty($results)) {
                return $results;
            }
        }

        return [];
    }

    /**
     * Ambil koordinat terbaik (hasil pertama) untuk alamat lengkap.
     *
     * @return array{display_name: string, lat: float, lng: float}|null
     */
    public function geocodeFirst(string $address): ?array
    {
        $matches = $this->search($address, 1);

        return $matches[0] ?? null;
    }

    /**
     * Konversi koordinat (lat, lng) menjadi alamat lengkap (reverse geocoding).
     */
    public function reverse(float $lat, float $lng): ?string
    {
        if (app()->environment('testing')) {
            return null;
        }

        try {
            $response = $this->httpClient()->get(self::NOMINATIM_REVERSE_URL, [
                'format' => 'jsonv2',
                'lat' => $lat,
                'lon' => $lng,
                'zoom' => 18,
                'addressdetails' => 1,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            $displayName = is_array($data) ? trim((string) ($data['display_name'] ?? '')) : '';

            return $displayName !== '' ? $displayName : null;
        } catch (Throwable $e) {
            Log::warning('Reverse geocode gagal', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Normalisasi alamat Indonesia (Jl. -> Jalan, hapus nomor rumah / RT-RW) agar mudah dikenali OpenStreetMap.
     *
     * @return array<int, string>
     */
    private function buildQueryVariants(string $query): array
    {
        $variants = [$query];

        $normalized = preg_replace('/\bJl\.?\s+/iu', 'Jalan ', $query) ?? $query;
        $normalized = preg_replace('/\bGg\.?\s+/iu', 'Gang ', $normalized) ?? $normalized;
        $normalized = preg_replace('/\b(No\.?|Nomor)\s*[A-Za-z0-9\-\/]+/iu', '', $normalized) ?? $normalized;
        $normalized = preg_replace('/\b(RT|RW)\.?\s*\d+(\s*\/\s*\d+)?/iu', '', $normalized) ?? $normalized;
        $normalized = preg_replace('/\s*,\s*/', ', ', $normalized) ?? $normalized;
        $normalized = trim(preg_replace('/\s+/', ' ', $normalized) ?? $normalized, " ,\t\n\r");

        if (mb_strlen($normalized) >= 3 && ! in_array($normalized, $variants, true)) {
            $variants[] = $normalized;
        }

        $parts = array_values(array_filter(array_map('trim', explode(',', $normalized))));
        if (count($parts) >= 3) {
            // Kombinasi nama jalan + kecamatan/kota (melewati kelurahan yang kadang tidak terindeks)
            $streetAndCity = implode(', ', [$parts[0], ...array_slice($parts, -2)]);
            if (! in_array($streetAndCity, $variants, true)) {
                $variants[] = $streetAndCity;
            }

            // Fallback area (kelurahan/kecamatan/kota)
            $areaOnly = implode(', ', array_slice($parts, 1));
            if (mb_strlen($areaOnly) >= 3 && ! in_array($areaOnly, $variants, true)) {
                $variants[] = $areaOnly;
            }
        }

        return $variants;
    }

    private function httpClient(): \Illuminate\Http\Client\PendingRequest
    {
        $client = Http::withHeaders([
            'User-Agent' => 'WarLok-Kampus/1.0 (support@warlok-kampus.id)',
            'Accept-Language' => 'id,en;q=0.8',
        ])->timeout(6);

        $caBundle = $this->resolveCaBundle();
        if ($caBundle !== null) {
            $client = $client->withOptions(['verify' => $caBundle]);
        }

        return $client;
    }

    private function resolveCaBundle(): ?string
    {
        foreach (['curl.cainfo', 'openssl.cafile'] as $iniKey) {
            $configured = trim((string) ini_get($iniKey));
            if ($configured !== '' && is_file($configured)) {
                return null; // Sudah terkonfigurasi di php.ini
            }
        }

        $candidates = [
            'C:\\Program Files\\Git\\mingw64\\etc\\ssl\\certs\\ca-bundle.crt',
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @return array<int, array{display_name: string, lat: float, lng: float}>
     */
    private function requestSearch(string $query, int $limit, bool $preferBandungArea): array
    {
        $params = [
            'format' => 'jsonv2',
            'q' => $query,
            'limit' => max(1, min(8, $limit)),
            'countrycodes' => 'id',
            'addressdetails' => 1,
        ];

        if ($preferBandungArea) {
            // Prioritaskan area Bandung & Bojongsoang tanpa membatasi keras (bounded=0).
            $params['viewbox'] = '107.45,-6.80,107.85,-7.12';
            $params['bounded'] = 0;
        }

        try {
            $response = $this->httpClient()->get(self::NOMINATIM_SEARCH_URL, $params);

            if (! $response->successful()) {
                return [];
            }

            $rows = $response->json();
            if (! is_array($rows)) {
                return [];
            }

            $mapped = [];
            foreach ($rows as $row) {
                if (! is_array($row) || ! isset($row['lat'], $row['lon'])) {
                    continue;
                }
                $lat = (float) $row['lat'];
                $lng = (float) $row['lon'];
                if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                    continue;
                }
                $mapped[] = [
                    'display_name' => trim((string) ($row['display_name'] ?? $query)),
                    'lat' => round($lat, 7),
                    'lng' => round($lng, 7),
                ];
            }

            return $mapped;
        } catch (Throwable $e) {
            Log::warning('Forward geocode gagal', ['query' => $query, 'error' => $e->getMessage()]);

            return [];
        }
    }
}
