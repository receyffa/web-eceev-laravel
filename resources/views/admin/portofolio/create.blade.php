
@extends('layouts')

@section('title', 'Tambah Portofolio')

@section('content')
<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Tambah Portofolio<span class="pink-text">.</span></h1>
        <p>Tambahkan proyek baru ke dalam daftar portofolio.</p>
    </section>

    <form action="{{ route('admin.portofolio.store') }}" method="POST">
        @csrf

        <div>
            <label for="nama_proyek">Nama Proyek</label>
            <input
                type="text"
                id="nama_proyek"
                name="nama_proyek"
                value="{{ old('nama_proyek') }}"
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
            >{{ old('deskripsi') }}</textarea>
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
                value="{{ old('gambar') }}"
                placeholder="Contoh: assets/my porto.jpeg"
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
                value="{{ old('link_proyek') }}"
            >
            @error('link_proyek')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Portofolio</button>

        <a href="{{ route('admin.portofolio.index') }}">
            Kembali
        </a>
    </form>

</main>
@endsection
