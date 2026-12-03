@extends('layouts')

@section('title', 'Contact | Teknik Imut')

@section('content')

<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">YOUR TURN TO SAY HI</p>

        <h1>Let's make something <span class="pink-text">good.</span></h1>

        <p>
            Punya pertanyaan, ide, atau mau ngobrol soal project? Kirim pesan
            lewat form ini.
        </p>
    </section>

    <section class="contact-layout">

        <aside class="contact-aside">

            <div class="contact-bubble">hii</div>

            <p class="eyebrow">Have a little idea?</p>

            <h2>
                Let's make it happen!<br>
                <span class="green-text">Let's talk!</span>
            </h2>

            <p>
                Punya ide menarik, mau ngobrol, atau sekadar mampir? Feel free to
                say hi. Siapa tahu obrolan kecil bisa jadi sesuatu yang seru.
            </p>

            <div class="contact-detail">
                <span>✿</span>
                <div>
                    <strong>Based on curiosity</strong>
                    <small>Always learning, always growing.</small>
                </div>
            </div>

            @if(!empty($kontak))

                @if(!empty($kontak->email))
                    <div class="contact-detail">
                        <span>✉</span>
                        <div>
                            <strong>Email</strong>
                            <small>{{ $kontak->email }}</small>
                        </div>
                    </div>
                @endif

                @if(!empty($kontak->instagram))
                    <div class="contact-detail">
                        <span>♡</span>
                        <div>
                            <strong>Instagram</strong>
                            <small>{{ $kontak->instagram }}</small>
                        </div>
                    </div>
                @endif

                @if(!empty($kontak->github))
                    <div class="contact-detail">
                        <span>⌘</span>
                        <div>
                            <strong>GitHub</strong>
                            <small>{{ $kontak->github }}</small>
                        </div>
                    </div>
                @endif

                @if(!empty($kontak->lokasi))
                    <div class="contact-detail">
                        <span>⌖</span>
                        <div>
                            <strong>Location</strong>
                            <small>{{ $kontak->lokasi }}</small>
                        </div>
                    </div>
                @endif

            @endif

            <a class="text-link" href="{{ route('projek') }}">
                Explore my projects <span>→</span>
            </a>

        </aside>

        <form
            class="contact-form"
            id="contactForm"
            action="{{ route('kontak.kirim') }}"
            method="POST"
        >

            @csrf

            <h2>Send a message <span>♡</span></h2>

            <p class="form-subtitle">
                Semua kolom bertanda * wajib diisi.
            </p>

            {{-- Pesan berhasil --}}
            @if(session('success'))
                <div class="form-note success-message" role="status">
                    <strong>✓ Berhasil!</strong>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Pesan error --}}
            @if($errors->any())
                <div class="form-note error-message" role="alert">
                    <strong>Oops! Ada data yang belum sesuai.</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-row">

                <div class="form-group">
                    <label for="nama">Nama *</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Nama kamu"
                        autocomplete="name"
                        value="{{ old('nama') }}"
                        maxlength="100"
                        required
                    >

                    @error('nama')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        maxlength="100"
                        required
                    >

                    @error('email')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="topik">Mau ngobrol tentang? *</label>

                <select id="topik" name="topik" required>
                    <option value="kolaborasi" {{ old('topik', 'kolaborasi') == 'kolaborasi' ? 'selected' : '' }}>
                        Ide kolaborasi
                    </option>

                    <option value="project" {{ old('topik') == 'project' ? 'selected' : '' }}>
                        Project website
                    </option>

                    <option value="lainnya" {{ old('topik') == 'lainnya' ? 'selected' : '' }}>
                        Hal lainnya
                    </option>
                </select>

                @error('topik')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="pesan">Pesan *</label>

                <textarea
                    id="pesan"
                    name="pesan"
                    rows="5"
                    placeholder="Tulis pesan kamu di sini..."
                    required
                >{{ old('pesan') }}</textarea>

                @error('pesan')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <button class="button button-primary submit-button" type="submit">
                Kirim pesan <span>↗</span>
            </button>

        </form>

    </section>

</main>

@endsection


