@extends('layouts')

@section('title', 'Teknik Imut | Home')

@section('content')

<section class="hero container">
    <div class="hero-copy">

        <p class="eyebrow" style="letter-spacing: 2.1px">
            <span class="status-dot"></span>
            WELCOME TO MY PORTFOLIO
        </p>

        <h1>
            Hi, I'm <span class="pink-text">{{ $nama ?? 'Reva pramnesti' }}.</span><br>
            INFORMATICS <br>
            <span class="green-text">STUDENT</span><span class="period">.</span>
        </h1>

        <p class="hero-description">
            {!! nl2br(e($deskripsi ?? 'Just a cute student trying not to break the code. Still learning, still coding, still trying new things.')) !!}
        </p>

        <p class="hero-note">
            Currently exploring: web development &amp; game development
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="{{ route('projek') }}">
                Lihat Project <span>↗</span>
            </a>

            <a class="text-link" href="{{ route('about') }}">
                Kenalan lebih dekat <span>→</span>
            </a>
        </div>

        <div class="mini-stats">
            <div>
                <strong>03</strong>
                <span>Halaman utama</span>
            </div>

            <div class="stat-line"></div>

            <div>
                <strong>∞</strong>
                <span>Hal baru dipelajari</span>
            </div>
        </div>

    </div>

    <div class="hero-art">
        <div class="art-orbit orbit-one"></div>
        <div class="art-orbit orbit-two"></div>

        <div class="profile-frame">
            <img
                src="{{ asset('assets/foto ecev.jpeg') }}"
                alt="Foto profil Reva"
                width="360"
                height="420"
            >

            <div class="profile-sticker sticker-top">HELLO!</div>

            <div class="profile-sticker sticker-bottom">
                안녕하세요! Annyeonghaseyo!
            </div>
        </div>

        <span class="spark spark-one">*</span>
        <span class="spark spark-two">*</span>
    </div>
</section>

<section class="intro-strip">
    <div class="container strip-inner">
        <p>CURIOUS MIND</p>
        <span>-</span>
        <p>CREATIVE IDEAS</p>
        <span>-</span>
        <p>CODE &amp; CREATE</p>
        <span>-</span>
        <p>GROW EVERY DAY</p>
    </div>
</section>

<section class="section container">

    <div class="section-heading">
        <div>
            <p class="eyebrow">A LITTLE INTRO</p>
            <h2>Small steps, <span class="pink-text">big ideas.</span></h2>
        </div>

        <a class="text-link" href="{{ route('about') }}">
            More about me <span>→</span>
        </a>
    </div>

    <div class="feature-grid">

        <article class="feature-card card-green">
            <div class="card-icon">⌘</div>
            <p class="card-label">01 / WHAT I DO</p>
            <h3>Always Exploring</h3>
            <p>
                Aku suka mencoba hal baru dan mempelajari hal-hal yang belum
                pernah aku ketahui sebelumnya.
            </p>
        </article>

        <article class="feature-card card-pink">
            <div class="card-icon">✳</div>
            <p class="card-label">02 / WHAT I LIKE</p>
            <h3>Tech &amp; Creativity</h3>
            <p>
                Ketertarikan pada dunia teknologi, desain digital, dan ide-ide
                kreatif yang bisa diwujudkan jadi sesuatu yang menarik.
            </p>
        </article>

        <article class="feature-card card-white">
            <div class="card-icon">↗</div>
            <p class="card-label">03 / MY APPROACH</p>
            <h3>KEEP GROWING</h3>
            <p>
                Masih belajar banyak hal, sambil cari tahu apa yang paling aku
                suka dan ingin aku kembangkan.
            </p>
        </article>

    </div>
</section>

@endsection



