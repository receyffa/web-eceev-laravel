
@extends('layouts')

@section('title', 'Edit Portofolio')

@section('content')
<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Edit Portofolio<span class="pink-text">.</span></h1>
        <p>Ubah informasi proyek yang sudah tersimpan.</p>
    </section>

    <form action="{{ route('admin.portofolio.update', $portofolio->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_proyek">Nama Proyek</label>
            <input
                type="text"
                id="nama_proyek"
                name="nama_proyek"
                value="{{ old('nama_proyek', $portofolio->nama_proyek) }}"
                required
            >
            @error('nama_proyek')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="deskripsi">Deskripsi</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
            >{{ old('deskripsi', $portofolio->deskripsi) }}</textarea>
            @error('deskripsi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="gambar">Path Gambar</label>
            <input
                type="text"
                id="gambar"
                name="gambar"
                value="{{ old('gambar', $portofolio->gambar) }}"
            >
            @error('gambar')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="link_proyek">Link Proyek</label>
            <input
                type="text"
                id="link_proyek"
                name="link_proyek"
                value="{{ old('link_proyek', $portofolio->link_proyek) }}"
            >
            @error('link_proyek')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('admin.portofolio.index') }}">
            Kembali
        </a>
    </form>

</main>
@endsection
