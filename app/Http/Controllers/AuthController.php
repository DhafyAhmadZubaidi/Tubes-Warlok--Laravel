<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function home(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return $this->redirectByRole(Auth::user());
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isApproved()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($validated['username']);
        $user = User::whereRaw('LOWER(username) = ?', [strtolower($loginInput)])
            ->orWhereRaw('LOWER(email) = ?', [strtolower($loginInput)])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password yang Anda masukkan salah.']);
        }

        if ($user->status_verifikasi === 'rejected') {
            $catatan = $user->catatan_verifikasi ? ' Catatan: ' . $user->catatan_verifikasi : '';
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan oleh Admin.' . $catatan]);
        }

        if ($user->status_verifikasi !== 'approved') {
            $user->update(['status_verifikasi' => 'approved']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Selamat datang kembali, ' . $user->name . '.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isApproved()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $rules = [
            'role' => ['required', 'in:konsumen,merchant'],
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_identitas' => ['required', 'string', 'max:100'],
        ];

        if ($request->input('role') === 'merchant') {
            $rules['nama_toko'] = ['required', 'string', 'max:255'];
            $rules['jam_buka'] = ['nullable', 'date_format:H:i'];
            $rules['jam_tutup'] = ['nullable', 'date_format:H:i'];
        }

        $validated = $request->validate($rules);

        // Poin 7: Pendaftaran Konsumen & Merchant langsung aktif tanpa menunggu verifikasi Admin
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_verifikasi' => 'approved',
            'alamat' => $validated['alamat'],
            'no_identitas' => $validated['no_identitas'],
        ]);

        if ($user->role === 'merchant') {
            $lat = -6.9733 + (rand(-35, 35) / 10000);
            $lng = 107.6305 + (rand(-35, 35) / 10000);

            Store::create([
                'user_id' => $user->id,
                'nama_toko' => $validated['nama_toko'],
                'alamat_koordinat' => $validated['alamat'],
                'latitude' => $lat,
                'longitude' => $lng,
                'nomor_legalitas' => $validated['no_identitas'],
                'jarak_meter' => Store::calculateDistanceMeters($lat, $lng),
                'sudut_peta' => rand(20, 340),
                'is_buka' => true,
                'jam_buka' => $validated['jam_buka'] ?? '07:00',
                'jam_tutup' => $validated['jam_tutup'] ?? '22:00',
                'hari_operasional' => 'Senin - Minggu',
                'target_bulanan' => 20000000,
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Registrasi berhasil dan akun Anda langsung aktif.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem WarLok.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'merchant' => redirect()->route('merchant.dashboard'),
            default => redirect()->route('konsumen.dashboard'),
        };
    }
}
