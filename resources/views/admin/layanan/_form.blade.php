@php
    $selectedKategori = old(
        'kategori_id',
        $dataLayanan->kategori_id ?? ''
    );

    $gambarLama = isset($dataGambar) ? $dataGambar : collect();
@endphp

@if ($errors->any())
    <div class="alert alert-error">
        Periksa kembali isian formulir.
        Pesan kesalahan tercantum di bawah kolom terkait.
    </div>
@endif

<div class="card form-card">
    <form
        action="{{ isset($dataLayanan) ? route('admin.layanan.update', $dataLayanan->layanan_id) : route('admin.layanan.store') }}"
        method="POST" enctype="multipart/form-data">
        @csrf

        @isset($dataLayanan)
            @method('PUT')
        @endisset

        <div class="form-grid">

            {{-- KATEGORI --}}
            <div class="field">
                <label for="kategori_id">
                    Kategori Layanan <span>*</span>
                </label>

                <select class="form-control" id="kategori_id" name="kategori_id" required>

                    <option value="">Pilih Kategori</option>

                    @foreach ($dataKategori as $kategori)
                        <option value="{{ $kategori->kategori_id }}" @selected((string) $selectedKategori === (string) $kategori->kategori_id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('kategori_id')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @if ($dataKategori->isEmpty())
                    <small class="field-error">
                        Belum ada kategori. Tambahkan kategori terlebih dahulu.
                    </small>
                @endif
            </div>

            {{-- NAMA LAYANAN --}}
            <div class="field">
                <label for="nama_layanan">
                    Nama Layanan <span>*</span>
                </label>

                <input class="form-control" type="text" id="nama_layanan" name="nama_layanan"
                    value="{{ old('nama_layanan', $dataLayanan->nama_layanan ?? '') }}" maxlength="100" required>

                @error('nama_layanan')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- DURASI --}}
            <div class="field">
                <label for="durasi_menit">
                    Durasi (menit) <span>*</span>
                </label>

                <input class="form-control" type="number" id="durasi_menit" name="durasi_menit"
                    value="{{ old('durasi_menit', $dataLayanan->durasi_menit ?? 30) }}" min="10" max="480" required>

                @error('durasi_menit')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- HARGA --}}
            <div class="field">
                <label for="harga">
                    Harga (Rp) <span>*</span>
                </label>

                <input class="form-control" type="number" id="harga" name="harga"
                    value="{{ old('harga', $dataLayanan->harga ?? '') }}" min="0" max="10000000" step="1000" required>

                @error('harga')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="field">
                <label for="status">
                    Status <span>*</span>
                </label>

                <select class="form-control" id="status" name="status" required>

                    <option value="aktif" @selected(old('status', $dataLayanan->status ?? 'aktif') === 'aktif')>
                        Aktif
                    </option>

                    <option value="nonaktif" @selected(old('status', $dataLayanan->status ?? '') === 'nonaktif')>
                        Nonaktif
                    </option>
                </select>

                @error('status')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- DESKRIPSI --}}
            <div class="field" style="grid-column:1/-1">
                <label for="deskripsi">Deskripsi</label>

                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                    maxlength="500">{{ old('deskripsi', $dataLayanan->deskripsi ?? '') }}</textarea>

                @error('deskripsi')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- UPLOAD MULTIPLE FILE: GAMBAR LAYANAN --}}
            <div class="field" style="grid-column:1/-1">
                <label for="gambar">Gambar Layanan</label>

                {{-- Gambar yang sudah tersimpan (hanya saat edit) --}}
                @if ($gambarLama->isNotEmpty())
                    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
                        @foreach ($gambarLama as $gambar)
                            <label style="width: 110px; text-align: center; font-weight: normal; font-size: 12px;">
                                <img src="{{ asset('storage/' . $gambar->path) }}" alt="Gambar layanan"
                                    style="width: 110px; height: 110px; object-fit: cover; border-radius: 8px; display: block;">
                                <input type="checkbox" name="hapus_gambar[]" value="{{ $gambar->gambar_id }}">
                                Hapus
                            </label>
                        @endforeach
                    </div>
                @endif

                <input class="form-control" type="file" id="gambar" name="gambar[]"
                    accept="image/png,image/jpeg,image/webp" multiple>

                <small style="display: block; margin-top: 6px;">
                    Boleh pilih lebih dari satu gambar sekaligus (maksimal 5 gambar per layanan).
                    Format JPG, PNG, atau WEBP, maksimal 2 MB per gambar.
                </small>

                {{-- Preview gambar yang baru dipilih --}}
                <div id="gambarPreview" style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 12px;"></div>

                @error('gambar')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @foreach ($errors->get('gambar.*') as $messages)
                    @foreach ($messages as $message)
                        <small class="field-error" style="display: block;">{{ $message }}</small>
                    @endforeach
                @endforeach
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                {{ isset($dataLayanan) ? 'Simpan Perubahan' : 'Simpan Layanan' }}
            </button>
        </div>

    </form>
</div>

@push('scripts')
    <script>
        // Preview semua gambar yang dipilih sebelum disimpan
        document.getElementById('gambar').addEventListener('change', function (event) {
            const container = document.getElementById('gambarPreview');
            container.innerHTML = '';

            Array.from(event.target.files).forEach(function (file) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.style.cssText =
                    'width: 110px; height: 110px; object-fit: cover; border-radius: 8px;';
                container.appendChild(img);
            });
        });
    </script>
@endpush
