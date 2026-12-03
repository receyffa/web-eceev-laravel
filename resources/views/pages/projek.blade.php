
@extends('layouts')

@section('title', 'Projects | Teknik Imut')

@section('content')

@php
    $warnaKartu = [
        'cover-pink',
        'cover-green',
        'cover-lilac'
    ];
@endphp

<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">SELECTED WORKS</p>

        <h1>My Projects <span class="pink-text">.</span></h1>

        <p>
            Beberapa project yang saya kerjakan selama proses belajar dan
            eksplorasi.
        </p>
    </section>

    {{-- Form pencarian Parameter GET --}}
    <form method="GET" action="{{ route('projek') }}" class="project-search">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama proyek..."
        >

        <button type="submit" class="button button-primary">
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('projek') }}">
                Reset
            </a>
        @endif

    </form>

    <section class="project-grid" aria-label="Daftar proyek">

        @forelse ($portofolio as $index => $project)

            @php
                $namaProyek = $project->nama_proyek;
                $deskripsi = $project->deskripsi;
                $gambar = $project->gambar
                    ? asset($project->gambar)
                    : null;

                $link = $project->link_proyek;
                $warna = $warnaKartu[$index % count($warnaKartu)];
                $detailUrl = route('projek.detail', $project->id);
            @endphp

            <article class="project-card">

                <div class="project-cover {{ $warna }}">

                    <span class="cover-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    @if($gambar)
                        <a href="{{ $detailUrl }}">
                            <img
                                src="{{ $gambar }}"
                                alt="{{ $namaProyek }}"
                                class="project-image"
                            >
                        </a>
                    @endif

                </div>

                <div class="project-info">

                    <p class="card-label">
                        SELECTED PROJECT
                    </p>

                    <h2>
                        <a
                            href="{{ $detailUrl }}"
                            style="color: inherit; text-decoration: none;"
                        >
                            {{ $namaProyek }}
                        </a>
                    </h2>

                    <p>{{ $deskripsi }}</p>

                    <div class="project-meta">

                        <span>HTML</span>
                        <span>CSS</span>

                        <a href="{{ $detailUrl }}">
                            View details ↗
                        </a>

                    </div>

                </div>

            </article>

        @empty

            <p>
                @if(request('search'))
                    Proyek dengan nama "{{ request('search') }}" tidak ditemukan.
                @else
                    Belum ada proyek yang tersedia.
                @endif
            </p>

        @endforelse

    </section>

    <section class="project-note">

        <span class="note-icon"></span>

        <div>
            <h2>
                Little things
                <span class="pink-text">I've created.</span>
            </h2>

            <p>
                Setiap project punya cerita dan proses belajarnya sendiri.
                Di sini aku berbagi hasil eksplorasi, ide kreatif, dan
                hal-hal baru yang aku pelajari selama ngoding.
            </p>
        </div>

        <a class="button button-primary" href="{{ route('kontak') }}">
            Let's connect ↗
        </a>

    </section>

</main>

@endsection




