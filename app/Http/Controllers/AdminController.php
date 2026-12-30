<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use App\Services\ReservationExpirationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        app(ReservationExpirationService::class)->expireOverdue();

        $stats = [
            'total_user' => User::whereIn('role', ['merchant', 'konsumen'])->count(),
            'approved_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'approved')->count(),
            'approved_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'approved')->count(),
            'nonaktif_total' => User::whereIn('role', ['merchant', 'konsumen'])->where('status_verifikasi', 'rejected')->count(),
            'total_produk' => Product::count(),
            'total_reservasi' => Reservation::count(),
            'reservasi_aktif' => Reservation::whereIn('status', ['pending', 'ready'])->count(),
            'total_ulasan' => Review::count(),
        ];

        $penggunaTerbaru = User::with('store')
            ->whereIn('role', ['merchant', 'konsumen'])
            ->latest()
            ->take(5)
            ->get();

        $ulasanLaporan = Review::with(['user', 'store'])
            ->latest()
            ->take(4)
            ->get();

        $tokoTerdaftar = Store::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'merchant')->where('status_verifikasi', 'approved'))
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'penggunaTerbaru', 'ulasanLaporan', 'tokoTerdaftar'));
    }

    public function verifikasi(Request $request): View
    {
        $filterRole = $request->query('role', 'all');
        $filterStatus = $request->query('status', 'all');

        $query = User::with('store')
            ->whereIn('role', ['merchant', 'konsumen'])
            ->latest();

        if (in_array($filterRole, ['merchant', 'konsumen'], true)) {
            $query->where('role', $filterRole);
        }

        if (in_array($filterStatus, ['approved', 'rejected'], true)) {
            $query->where('status_verifikasi', $filterStatus);
        }

        $users = $query->get();

        $stats = [
            'total_akun' => User::whereIn('role', ['merchant', 'konsumen'])->count(),
            'approved_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'approved')->count(),
            'approved_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'approved')->count(),
            'rejected_total' => User::whereIn('role', ['merchant', 'konsumen'])->where('status_verifikasi', 'rejected')->count(),
        ];

        return view('admin.verifikasi', compact('users', 'stats', 'filterRole', 'filterStatus'));
    }

    /**
     * Admin dapat mengubah User Role (Konsumen <-> Merchant) tanpa mengubah status deaktivasi akun.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['role' => 'Peran akun Admin utama tidak dapat diubah.']);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:konsumen,merchant'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
        ]);

        // Preserve existing status_verifikasi so rejected accounts are never implicitly reactivated.
        $user->update([
            'role' => $validated['role'],
        ]);

        if ($validated['role'] === 'merchant') {
            Store::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_toko' => ! empty($validated['nama_toko']) ? $validated['nama_toko'] : ('Warung ' . $user->name),
                    'alamat_koordinat' => $user->alamat ?: 'Sekitar Kampus Bojongsoang',
                    'latitude' => -6.9735,
                    'longitude' => 107.6308,
                    'nomor_legalitas' => $user->no_identitas ?: 'NIB-AUTO',
                    'sudut_peta' => 45,
                    'is_buka' => $user->isApproved(),
                    'jam_buka' => '07:00',
                    'jam_tutup' => '22:00',
                    'hari_operasional' => 'Senin - Minggu',
                    'target_bulanan' => 20000000,
                ]
            );
        } else {
            // Close residual store when demoting merchant -> konsumen.
            $user->store()?->update(['is_buka' => false]);
        }

        return back()->with('success', "Peran akun {$user->name} berhasil diperbarui menjadi " . strtoupper($validated['role']) . ".");
    }

    public function approve(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back();
        }

        $user->update([
            'status_verifikasi' => 'approved',
            'catatan_verifikasi' => 'Diaktifkan oleh Admin pada ' . now()->format('d M Y H:i'),
        ]);

        return back()->with('success', "Akun {$user->name} telah diaktifkan.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back();
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'status_verifikasi' => 'rejected',
            'catatan_verifikasi' => $validated['catatan'] ?? 'Dinonaktifkan sementara oleh Administrator.',
        ]);

        $user->store()?->update(['is_buka' => false]);

        return back()->with('success', "Akun {$user->name} telah dinonaktifkan.");
    }

    public function profil(): View
    {
        $user = Auth::user();

        return view('admin.profil', compact('user'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $emailChanged = strtolower(trim((string) $request->input('email', ''))) !== strtolower((string) $user->email);
        $passwordChanged = filled($request->input('password_baru'));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($emailChanged || $passwordChanged) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($passwordChanged) {
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $user->update($updateData);

        if ($passwordChanged) {
            Auth::logoutOtherDevices($validated['password_baru']);
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }
            $request->session()->regenerate();
        }

        return back()->with('success', 'Profil dan keamanan akun Administrator berhasil diperbarui.');
    }
}
