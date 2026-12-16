<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'pending_total' => User::whereIn('role', ['merchant', 'konsumen'])->where('status_verifikasi', 'pending')->count(),
            'pending_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'pending')->count(),
            'pending_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'pending')->count(),
            'approved_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'approved')->count(),
            'approved_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'approved')->count(),
            'total_produk' => Product::count(),
            'total_reservasi' => Reservation::count(),
            'reservasi_aktif' => Reservation::whereIn('status', ['pending', 'ready'])->count(),
            'total_ulasan' => Review::count(),
        ];

        $pengajuanTerbaru = User::with('store')
            ->whereIn('role', ['merchant', 'konsumen'])
            ->where('status_verifikasi', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $ulasanLaporan = Review::with(['user', 'store'])
            ->latest()
            ->take(4)
            ->get();

        $tokoTerdaftar = Store::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pengajuanTerbaru', 'ulasanLaporan', 'tokoTerdaftar'));
    }

    public function verifikasi(Request $request): View
    {
        $filterRole = $request->query('role', 'all');
        $filterStatus = $request->query('status', 'all');

        $query = User::with('store')
            ->whereIn('role', ['merchant', 'konsumen'])
            ->orderByRaw("FIELD(status_verifikasi, 'pending', 'approved', 'rejected')")
            ->latest();

        if (in_array($filterRole, ['merchant', 'konsumen'], true)) {
            $query->where('role', $filterRole);
        }

        if (in_array($filterStatus, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status_verifikasi', $filterStatus);
        }

        $users = $query->get();

        $stats = [
            'pending_total' => User::whereIn('role', ['merchant', 'konsumen'])->where('status_verifikasi', 'pending')->count(),
            'pending_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'pending')->count(),
            'pending_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'pending')->count(),
            'approved_merchant' => User::where('role', 'merchant')->where('status_verifikasi', 'approved')->count(),
            'approved_konsumen' => User::where('role', 'konsumen')->where('status_verifikasi', 'approved')->count(),
            'rejected_total' => User::whereIn('role', ['merchant', 'konsumen'])->where('status_verifikasi', 'rejected')->count(),
        ];

        return view('admin.verifikasi', compact('users', 'stats', 'filterRole', 'filterStatus'));
    }

    public function approve(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['verifikasi' => 'Akun Admin tidak memerlukan verifikasi.']);
        }

        $user->update([
            'status_verifikasi' => 'approved',
            'catatan_verifikasi' => 'Disetujui dan diaktifkan oleh Admin pada ' . now()->format('d M Y H:i'),
        ]);

        $labelRole = $user->role === 'merchant'
            ? 'Merchant (' . ($user->store->nama_toko ?? $user->name) . ')'
            : 'Konsumen (' . $user->name . ')';

        return back()->with('success', "Pendaftaran akun {$labelRole} telah disetujui dan diaktifkan.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['verifikasi' => 'Akun Admin tidak dapat ditolak.']);
        }

        $catatan = $request->input('catatan', 'Berkas pendaftaran belum lengkap atau tidak sesuai ketentuan.');

        $user->update([
            'status_verifikasi' => 'rejected',
            'catatan_verifikasi' => $catatan,
        ]);

        return back()->with('success', "Pengajuan akun {$user->name} telah ditolak.");
    }
}
