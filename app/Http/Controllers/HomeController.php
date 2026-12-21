<?php
namespace App\Http\Controllers;

use App\Models\Barber;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Daftar harga: layanan aktif (maksimal 12)
        $daftarLayanan = DB::table('layanan')
            ->where('status', 'aktif')
            ->orderBy('nama_layanan')
            ->limit(12)
            ->get();

        // Barber aktif (Eloquent)
        $dataBarber = Barber::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        // Galeri: 5 gambar layanan terbaru hasil Multiple Upload
        $galeri = DB::table('layanan_gambar')
            ->latest('gambar_id')
            ->limit(5)
            ->pluck('path');

        return view('guest.index', compact('daftarLayanan', 'dataBarber', 'galeri'));
    }

    public function services(): View
    {
        $dataLayanan = DB::table('layanan as l')
            ->leftJoin(
                'kategori_layanan as k',
                'l.kategori_id',
                '=',
                'k.kategori_id'
            )
            ->select(
                'l.*',
                'k.nama_kategori'
            )
            ->where('l.status', 'aktif')
            ->orderBy('k.nama_kategori')
            ->orderBy('l.nama_layanan')
            ->get();

        // Semua gambar layanan yang tampil, dikelompokkan per layanan
        $dataGambar = DB::table('layanan_gambar')
            ->whereIn('layanan_id', $dataLayanan->pluck('layanan_id'))
            ->orderBy('gambar_id')
            ->get()
            ->groupBy('layanan_id');

        return view('guest.services', compact('dataLayanan', 'dataGambar'));
    }

    public function contact(): View
    {
        return view('guest.contact');
    }
}
