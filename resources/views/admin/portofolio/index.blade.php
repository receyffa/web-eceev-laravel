
@extends('layouts')

@section('title', 'Kelola Portofolio')

@section('content')
<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Kelola Portofolio<span class="pink-text">.</span></h1>
        <p>Daftar proyek yang tersimpan di database.</p>
    </section>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('admin.portofolio.create') }}">
            + Tambah Portofolio
        </a>
    </p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Proyek</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Link Proyek</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($portofolio as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_proyek }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->gambar }}</td>
                    <td>{{ $item->link_proyek }}</td>
                    <td>
                        <a href="{{ route('admin.portofolio.edit', $item->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.portofolio.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data portofolio.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</main>
@endsection
