@extends('layouts')

@section('title', $portofolio->nama_proyek . ' | Teknik Imut')

@section('content')

<main class="container page-main">

    <section class="page-hero">

        <p class="eyebrow">PROJECT DETAILS</p>

        <h1>
            {{ $portofolio->nama_proyek }}
            <span class="pink-text">.</span>
        </h1>

        <p>
            {{ $portofolio->deskripsi }}
        </p>

    </section>

    <section class="project-detail">

        @if($portofolio->gambar)
            <img
                src="{{ asset($portofolio->gambar) }}"
                alt="{{ $portofolio->nama_proyek }}"
                class="project-image"
            >
        @endif

        <div class="project-info">

            <p class="card-label">SELECTED PROJECT</p>

            <h2>{{ $portofolio->nama_proyek }}</h2>

            <p>{{ $portofolio->deskripsi }}</p>

            @if($portofolio->link_proyek)
                <a
                    href="{{ $portofolio->link_proyek }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="button button-primary"
                >
                    View project ↗
                </a>
            @endif

            <a href="{{ route('projek') }}">
                ← Back to projects
            </a>

        </div>

    </section>

</main>

@endsection

