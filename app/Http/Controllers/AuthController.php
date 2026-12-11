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

        $user = User::where('username', $validated['username'])
            ->orWhere('email', $validated['username'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password yang Anda masukkan salah.']);
        }

        if ($user->status_verifikasi === 'pending') {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang menunggu verifikasi Admin. Silakan login kembali setelah disetujui.']);
        }

        if ($user->status_verifikasi === 'rejected') {
            $catatan = $user->catatan_verifikasi ? ' Alasan: ' . $user->catatan_verifikasi : '';
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Maaf, pendaftaran akun Anda ditolak oleh Admin.' . $catatan]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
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
        // Hanya Konsumen dan Merchant yang dapat mendaftar (Admin tidak memiliki registrasi)
        $rules = [
            'role' => ['required', 'in:konsumen,merchant'],
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_identitas' => ['required', 'string', 'max:100'],
        ];

        if ($request->input('role') === 'merchant') {
            $rules['nama_toko'] = ['required', 'string', 'max:255'];
            $rules['jarak_meter'] = ['nullable', 'integer', 'min:20', 'max:10000'];
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_verifikasi' => 'pending',
            'alamat' => $validated['alamat'],
            'no_identitas' => $validated['no_identitas'],
        ]);

        if ($user->role === 'merchant') {
            Store::create([
                'user_id' => $user->id,
                'nama_toko' => $validated['nama_toko'],
                'alamat_koordinat' => $validated['alamat'],
                'nomor_legalitas' => $validated['no_identitas'],
                'jarak_meter' => $validated['jarak_meter'] ?? rand(120, 850),
                'sudut_peta' => rand(20, 340),
                'is_buka' => true,
                'target_bulanan' => 20000000,
            ]);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil dikirim! Akun Anda berstatus MENUNGGU VERIFIKASI ADMIN sebelum dapat digunakan login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar (logout) dari sistem WarLok.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.verifikasi'),
            'merchant' => redirect()->route('merchant.dashboard'),
            default => redirect()->route('konsumen.dashboard'),
        };
    }
}
