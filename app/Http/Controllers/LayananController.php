<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LayananController extends Controller
{
    // Batas jumlah gambar per layanan
    private const MAX_GAMBAR = 5;

    // READ: Menampilkan data layanan menggunakan Query Builder
    public function index(Request $request): View
    {
        $query = DB::table('layanan as l')
            ->leftJoin(
                'kategori_layanan as k',
                'l.kategori_id',
                '=',
                'k.kategori_id'
            )
            ->select('l.*', 'k.nama_kategori');

        $search = trim((string) $request->query('search', ''));

        // Nested WHERE untuk pencarian beberapa kolom
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('l.nama_layanan', 'like', "%{$search}%")
                    ->orWhere('l.deskripsi', 'like', "%{$search}%")
                    ->orWhere('l.status', 'like', "%{$search}%")
                    ->orWhere('k.nama_kategori', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        $status = $request->query('status');

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('l.status', $status);
        }

        $dataLayanan = $query
            ->orderBy('l.nama_layanan')
            ->paginate(10)
            ->withQueryString();

        // Ambil semua gambar layanan di halaman ini, dikelompokkan per layanan
        $dataGambar = DB::table('layanan_gambar')
            ->whereIn(
                'layanan_id',
                $dataLayanan->getCollection()->pluck('layanan_id')
            )
            ->orderBy('gambar_id')
            ->get()
            ->groupBy('layanan_id');

        return view('admin.layanan.index', compact(
            'dataLayanan',
            'dataGambar',
            'search',
            'status'
        ));
    }

    // Menampilkan form tambah layanan
    public function create(): View
    {
        $dataKategori = DB::table('kategori_layanan')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.layanan.create', compact('dataKategori'));
    }

    // CREATE: Menyimpan layanan + gambar
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $layananId = DB::table('layanan')->insertGetId([
            'kategori_id' => $validated['kategori_id'],
            'nama_layanan' => $validated['nama_layanan'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'durasi_menit' => $validated['durasi_menit'],
            'harga' => $validated['harga'],
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->simpanGambar($request, $layananId);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    // READ: Menampilkan detail layanan
    public function show(string $id): View
    {
        $dataLayanan = DB::table('layanan as l')
            ->leftJoin(
                'kategori_layanan as k',
                'l.kategori_id',
                '=',
                'k.kategori_id'
            )
            ->select('l.*', 'k.nama_kategori')
            ->where('l.layanan_id', $id)
            ->first();

        abort_if(!$dataLayanan, 404);

        $dataGambar = DB::table('layanan_gambar')
            ->where('layanan_id', $id)
            ->orderBy('gambar_id')
            ->get();

        return view('admin.layanan.show', compact('dataLayanan', 'dataGambar'));
    }

    // Menampilkan form edit
    public function edit(string $id): View
    {
        $dataLayanan = DB::table('layanan')
            ->where('layanan_id', $id)
            ->first();

        abort_if(!$dataLayanan, 404);

        $dataKategori = DB::table('kategori_layanan')
            ->orderBy('nama_kategori')
            ->get();

        $dataGambar = DB::table('layanan_gambar')
            ->where('layanan_id', $id)
            ->orderBy('gambar_id')
            ->get();

        return view('admin.layanan.edit', compact(
            'dataLayanan',
            'dataKategori',
            'dataGambar'
        ));
    }

    // UPDATE: Memperbarui layanan + gambar
    public function update(Request $request, string $id): RedirectResponse
    {
        $dataLayanan = DB::table('layanan')
            ->where('layanan_id', $id)
            ->first();

        abort_if(!$dataLayanan, 404);

        $validated = $request->validate($this->rules(), $this->messages());

        // Cek total gambar: lama - dihapus + baru tidak boleh melebihi batas
        $hapusIds = array_map('intval', (array) $request->input('hapus_gambar', []));

        $jumlahLama = DB::table('layanan_gambar')
            ->where('layanan_id', $id)
            ->count();

        $jumlahHapus = DB::table('layanan_gambar')
            ->where('layanan_id', $id)
            ->whereIn('gambar_id', $hapusIds)
            ->count();

        $jumlahBaru = count($request->file('gambar', []));

        if ($jumlahLama - $jumlahHapus + $jumlahBaru > self::MAX_GAMBAR) {
            return back()
                ->withInput()
                ->withErrors([
                    'gambar' => 'Total gambar maksimal ' . self::MAX_GAMBAR
                        . ' per layanan. Hapus gambar lama terlebih dahulu.',
                ]);
        }

        DB::table('layanan')
            ->where('layanan_id', $id)
            ->update([
                'kategori_id' => $validated['kategori_id'],
                'nama_layanan' => $validated['nama_layanan'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'durasi_menit' => $validated['durasi_menit'],
                'harga' => $validated['harga'],
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        // Hapus gambar lama yang dicentang, lalu tambahkan yang baru
        $this->hapusGambarTerpilih((int) $id, $hapusIds);
        $this->simpanGambar($request, (int) $id);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    // DELETE: Menghapus layanan + file gambarnya
    public function destroy(string $id): RedirectResponse
    {
        $dataLayanan = DB::table('layanan')
            ->where('layanan_id', $id)
            ->first();

        abort_if(!$dataLayanan, 404);

        // Ambil path dulu, karena baris layanan_gambar ikut terhapus (cascade)
        $paths = DB::table('layanan_gambar')
            ->where('layanan_id', $id)
            ->pluck('path')
            ->all();

        DB::table('layanan')
            ->where('layanan_id', $id)
            ->delete();

        Storage::disk('public')->delete($paths);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }

    // Simpan banyak file: 1 file = 1 baris di layanan_gambar
    private function simpanGambar(Request $request, int $layananId): void
    {
        if (!$request->hasFile('gambar')) {
            return;
        }

        foreach ($request->file('gambar') as $file) {
            // File fisik ke storage, hanya path-nya ke database
            $path = $file->store('layanan', 'public');

            DB::table('layanan_gambar')->insert([
                'layanan_id' => $layananId,
                'path' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    // Hapus gambar yang dicentang di form edit (file + barisnya)
    private function hapusGambarTerpilih(int $layananId, array $gambarIds): void
    {
        if (empty($gambarIds)) {
            return;
        }

        $rows = DB::table('layanan_gambar')
            ->where('layanan_id', $layananId)
            ->whereIn('gambar_id', $gambarIds)
            ->get();

        Storage::disk('public')->delete($rows->pluck('path')->all());

        DB::table('layanan_gambar')
            ->whereIn('gambar_id', $rows->pluck('gambar_id'))
            ->delete();
    }

    // Validation Rules
    private function rules(): array
    {
        return [
            'kategori_id' => [
                'required',
                'exists:kategori_layanan,kategori_id',
            ],
            'nama_layanan' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:500',
            ],
            'durasi_menit' => [
                'required',
                'integer',
                'min:10',
                'max:480',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
            // Multiple upload: rule untuk array-nya, lalu rule untuk tiap file
            'gambar' => [
                'nullable',
                'array',
                'max:' . self::MAX_GAMBAR,
            ],
            'gambar.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'hapus_gambar' => [
                'nullable',
                'array',
            ],
            'hapus_gambar.*' => [
                'integer',
            ],
        ];
    }

    // Pesan Validation
    private function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori layanan wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'nama_layanan.min' => 'Nama layanan minimal 3 karakter.',
            'nama_layanan.max' => 'Nama layanan maksimal 100 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
            'durasi_menit.required' => 'Durasi layanan wajib diisi.',
            'durasi_menit.integer' => 'Durasi harus berupa angka bulat.',
            'durasi_menit.min' => 'Durasi minimal 10 menit.',
            'durasi_menit.max' => 'Durasi maksimal 480 menit.',
            'harga.required' => 'Harga layanan wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'harga.max' => 'Harga terlalu besar.',
            'status.required' => 'Status layanan wajib dipilih.',
            'status.in' => 'Status hanya boleh Aktif atau Nonaktif.',
            'gambar.max' => 'Maksimal ' . self::MAX_GAMBAR . ' gambar per layanan.',
            'gambar.*.image' => 'Setiap file harus berupa gambar.',
            'gambar.*.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.*.max' => 'Ukuran tiap gambar maksimal 2 MB.',
        ];
    }
}
