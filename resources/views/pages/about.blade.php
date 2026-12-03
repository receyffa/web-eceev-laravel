
@extends('layouts')

@section('title', 'About | Teknik Imut')

@section('content')

<main class="container page-main">

    <section class="page-hero">
        <p class="eyebrow">GET TO KNOW ME</p>
        <h1>A LITTLE <span class="pink-text">ABOUT ME.</span></h1>
        <p>Cute girl, curious mind.</p>
    </section>

    <section class="about-layout">

        <div class="about-visual">
            <img
                src="{{ asset('assets/foto ecev.jpeg') }}"
                alt="Foto profil Reva"
                width="360"
                height="420"
            >

            <span class="round-label">
                안녕하세요!<br>
                halooooo
            </span>
        </div>

        <div class="about-content">

            <p class="eyebrow">anyonggg haiseoooo</p>

            <h2>
                I'm {{ $dataPribadi->nama ?? 'Reva Pramnesti' }} —
                mahasiswa teknik yang imut
                <span class="green-text">cihuuuyyy</span>
            </h2>

            <p>
                {{ $dataPribadi->deskripsi ?? 'Saya mahasiswa yang masih penasaran sejauh apa saya bisa berkembang.' }}
            </p>

            <p>
                Kadang sibuk ngulik website, kadang nyobain hal-hal baru,
                dan kadang memilih keluar sebentar buat main skateboard.
                Masih banyak hal seru yang pengen dicoba, one step at a time.
            </p>

            <div class="skill-tags">
                @forelse($skill as $item)
                    <span>{{ $item->nama_skill }}</span>
                @empty
                    <span>Skateboarding</span>
                    <span>Creative</span>
                    <span>Curious</span>
                    <span>Just Vibing</span>
                @endforelse
            </div>

        </div>

    </section>

    <section class="section about-details">

        <div class="section-heading">
            <div>
                <p class="eyebrow">MY PROFILE</p>
                <h2>Quick <span class="pink-text">facts.</span></h2>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Informasi</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @if($dataPribadi)
                        <tr>
                            <td>Nama</td>
                            <td>{{ $dataPribadi->nama }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="2">Data profil belum tersedia.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="section-heading">
            <div>
                <p class="eyebrow">MY JOURNEY</p>
                <h2>Education <span class="pink-text">history.</span></h2>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Jenjang</th>
                        <th scope="col">Institusi</th>
                        <th scope="col">Tahun</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendidikan as $item)
                        <tr>
                            <td>{{ $item->jenjang }}</td>
                            <td>{{ $item->institusi }}</td>
                            <td>
                                {{ $item->tahun_masuk ?? '-' }}
                                -
                                {{ $item->tahun_lulus ?? 'Sekarang' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Data pendidikan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="learning-box">
            <div>
                <p class="eyebrow">Coding when it works</p>
                <h3>skating when it doesn't.</h3>
            </div>

            <ul>
                <li>Every small step is still a step forward.</li>
            </ul>
        </div>

    </section>

</main>

@endsection


