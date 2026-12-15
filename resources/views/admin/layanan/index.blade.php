@extends('admin.layouts.app')

@section('title', 'Data Layanan')

@section('content')

    <section class="page-head">
        <div>
            <span class="eyebrow">DATA MASTER</span>
            <h1>Data Layanan</h1>
            <p>Kelola jenis layanan yang tersedia di FM Barbershop.</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary">
                + Tambah Layanan
            </a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="card table-card">

        <div class="table-toolbar">
            <div>
                <h2>Daftar Layanan</h2>
                <p>{{ $dataLayanan->total() }} data layanan</p>
            </div>

            <form action="{{ route('admin.layanan.index') }}" method="GET" class="table-search">

                <input type="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama, deskripsi, atau kategori...">

                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($status === 'aktif')>
                        Aktif
                    </option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>
                        Nonaktif
                    </option>
                </select>

                <button type="submit" class="btn btn-outline">
                    Cari
                </button>

                @if ($search !== '' || $status)
                    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($dataLayanan->isEmpty())

            <div class="empty-state">
                {{ $search !== '' ? 'Layanan tidak ditemukan.' : 'Belum ada layanan.' }}
            </div>

        @else

            <div class="table-wrap">
                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dataLayanan as $item)
                            @php
                                $gambarItem = $dataGambar[$item->layanan_id] ?? collect();
                            @endphp

                            <tr>
                                <td>
                                    @if ($gambarItem->isNotEmpty())
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <img src="{{ asset('storage/' . $gambarItem->first()->path) }}"
                                                alt="{{ $item->nama_layanan }}"
                                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px;">

                                            @if ($gambarItem->count() > 1)
                                                <small>+{{ $gambarItem->count() - 1 }}</small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="muted-cell">-</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $item->nama_layanan }}</strong>
                                    <div class="muted-cell">
                                        {{ \Illuminate\Support\Str::limit($item->deskripsi ?? 'Tidak ada deskripsi.', 70) }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->nama_kategori ?? 'Belum berkategori' }}
                                </td>

                                <td>
                                    {{ $item->durasi_menit }} menit
                                </td>

                                <td>
                                    Rp {{ number_format((float) $item->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="status-pill {{ $item->status === 'aktif' ? 'status-active' : '' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="table-actions">

                                        <a class="btn btn-small btn-outline"
                                            href="{{ route('admin.layanan.show', $item->layanan_id) }}">
                                            Detail
                                        </a>

                                        <a class="btn btn-small btn-outline"
                                            href="{{ route('admin.layanan.edit', $item->layanan_id) }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.layanan.destroy', $item->layanan_id) }}" method="POST"
                                            onsubmit="return confirm('Hapus layanan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-small btn-danger">
                                                Hapus
                                            </button>

                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="table-pagination">
                {{ $dataLayanan->links() }}
            </div>

        @endif

    </div>

@endsection
