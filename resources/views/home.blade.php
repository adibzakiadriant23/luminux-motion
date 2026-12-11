@extends('layouts.app')

@section('content')
<section class="hero" id="top">
    <div class="hero-image"></div>
    <div class="hero-shade"></div>
    <div class="hero-content container">
        <p class="eyebrow light-eyebrow"><span></span> CREATIVE DOCUMENTATION & FILM PRODUCTION</p>
        <h1>Setiap momen punya<br><em>cerita.</em> Kami abadikan.</h1>
        <p class="hero-copy">Dari momen sederhana hingga perayaan besar, kami mengubahnya menjadi dokumentasi dan karya visual yang bisa dikenang selamanya.</p>
        <div class="hero-actions">
            <a class="button button-light" href="#portofolio">Lihat karya kami <span>↗</span></a>
            <a class="text-link light-link" href="#layanan">Jelajahi layanan <span>↓</span></a>
        </div>
        <div class="hero-note"><span class="note-line"></span> MOMENTS FADE. STORIES STAY.</div>
    </div>
    <div class="hero-index">01 / 04</div>
</section>

<section class="intro section-pad">
    <div class="container intro-grid">
        <p class="eyebrow">01 — SIAPA KAMI</p>
        <div>
            <h2 class="section-heading">Bukan sekadar merekam.<br><em>Kami bercerita.</em></h2>
            <div class="intro-bottom">
                <p class="body-copy">Luminix Motion adalah partner kreatif untuk dokumentasi foto, video, dan produksi film pendek. Kami percaya setiap momen memiliki nilai, dan setiap cerita pantas disampaikan dengan cara yang istimewa.</p>
                <a class="underlined-link" href="#tentang">Kenali Luminix Motion <span>↗</span></a>
            </div>
        </div>
    </div>
</section>

<section class="services section-pad" id="layanan">
    <div class="container">
        <div class="section-top">
            <div><p class="eyebrow">02 — APA YANG KAMI KERJAKAN</p><h2 class="section-heading">Layanan <em>kami.</em></h2></div>
            <p class="section-side-copy">Satu tim kreatif untuk membantu setiap cerita tampil lebih berkesan.</p>
        </div>
        <div class="service-grid">
            <article class="service-card">
                <div class="service-number">01</div><div class="service-icon">◎</div>
                <h3>Fotografi</h3><p>Potret, acara, wisuda, produk, dan momen spesial dengan komposisi yang bercerita.</p>
                <a href="#kontak">Diskusikan kebutuhan <span>↗</span></a>
            </article>
            <article class="service-card">
                <div class="service-number">02</div><div class="service-icon">▶</div>
                <h3>Videografi & Dokumentasi</h3><p>Rekaman acara yang dikemas rapi, hangat, dan penuh detail bermakna.</p>
                <a href="#kontak">Diskusikan kebutuhan <span>↗</span></a>
            </article>
            <article class="service-card">
                <div class="service-number">03</div><div class="service-icon">✳</div>
                <h3>Produksi Film Pendek</h3><p>Pengembangan ide, pengambilan gambar, hingga penyuntingan film pendek.</p>
                <a href="#kontak">Diskusikan kebutuhan <span>↗</span></a>
            </article>
        </div>
    </div>
</section>

<section class="portfolio section-pad" id="portofolio">
    <div class="container">
        <div class="section-top">
            <div><p class="eyebrow">03 — PILIHAN KARYA</p><h2 class="section-heading">Cerita dalam <em>bingkai.</em></h2></div>
            <p class="section-side-copy">Beberapa contoh kategori karya yang dapat kami produksi.</p>
        </div>
        <div class="portfolio-grid">
            <a class="work-card work-large" href="#kontak">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=85" alt="Dokumentasi momen pernikahan">
                <div class="work-overlay"><span>01 / EVENT</span><h3>Hari yang istimewa</h3><p>Dokumentasi acara & perayaan</p></div>
            </a>
            <a class="work-card" href="#kontak">
                <img src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1000&q=85" alt="Fotografi perjalanan">
                <div class="work-overlay"><span>02 / PHOTOGRAPHY</span><h3>Di balik momen</h3><p>Fotografi & portrait</p></div>
            </a>
            <a class="work-card" href="#kontak">
                <img src="https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1000&q=85" alt="Produksi film di ruang bioskop">
                <div class="work-overlay"><span>03 / SHORT FILM</span><h3>Cerita yang bergerak</h3><p>Film pendek & visual storytelling</p></div>
            </a>
        </div>
        <p class="portfolio-note">* Gambar di atas merupakan visual ilustrasi. Ganti dengan dokumentasi asli Luminix Motion saat portofolio tersedia.</p>
    </div>
</section>

<section class="quote-band">
    <div class="container quote-inner"><span class="quote-mark">“</span><p>Waktu terus berjalan.<br><em>luminix  membuatnya tinggal.</em></p><span class="quote-credit">LUMINIX MOTION — OUR PHILOSOPHY</span></div>
</section>

<section class="about section-pad" id="tentang">
    <div class="container about-grid">
        <div class="about-visual"><img src="https://images.unsplash.com/photo-1492619375914-88005aa9e8fb?auto=format&fit=crop&w=1200&q=85" alt="Kamera profesional untuk produksi video"><span class="image-caption">BEHIND EVERY FRAME, THERE IS A STORY.</span></div>
        <div class="about-text"><p class="eyebrow">04 — TENTANG LUMINIX </p><h2 class="section-heading">Dibuat dengan rasa.<br><em>Dikerjakan dengan cerita.</em></h2><p class="body-copy">Kami menggabungkan kreativitas, ketelitian, dan pendekatan personal dalam setiap proyek. Tujuan kami sederhana: menghasilkan karya visual yang terasa dekat, autentik, dan layak diputar kembali.</p>
            <div class="values"><div><strong>01</strong><span>Personal approach</span></div><div><strong>02</strong><span>Thoughtful storytelling</span></div><div><strong>03</strong><span>Quality in every frame</span></div></div>
        </div>
    </div>
</section>

<section class="contact section-pad" id="kontak">
    <div class="container contact-grid">
        <div class="contact-copy"><p class="eyebrow light-eyebrow">05 — MULAI CERITAMU</p><h2 class="section-heading">Punya momen<br>untuk <em>diabadikan?</em></h2><p>Ceritakan rencanamu kepada kami. Mari buat sesuatu yang berarti bersama.</p><div class="contact-detail"><span>EMAIL</span><a href="mailto:hello@luminixmotion.id">hello@luminixmotion.id</a></div><div class="contact-detail"><span>INSTAGRAM</span><a href="https://instagram.com/" target="_blank" rel="noopener">@luminixmotion</a></div></div>
        <div class="contact-form-wrap">
            @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert-error">Periksa kembali data yang kamu masukkan.</div>@endif
            <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-row"><label>Nama lengkap<input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" required>@error('name')<small>{{ $message }}</small>@enderror</label><label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>@error('email')<small>{{ $message }}</small>@enderror</label></div>
                <label>Layanan yang dibutuhkan<select name="service" required><option value="">Pilih layanan</option>@foreach(['Fotografi','Videografi & Dokumentasi','Produksi Film Pendek','Paket Foto & Video','Lainnya'] as $service)<option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>@endforeach</select>@error('service')<small>{{ $message }}</small>@enderror</label>
                <label>Tanggal acara (opsional)<input type="date" name="event_date" value="{{ old('event_date') }}" min="{{ date('Y-m-d') }}">@error('event_date')<small>{{ $message }}</small>@enderror</label>
                <label>Ceritakan kebutuhanmu<textarea name="message" rows="4" placeholder="Jenis acara, lokasi, konsep, atau detail lainnya..." required>{{ old('message') }}</textarea>@error('message')<small>{{ $message }}</small>@enderror</label>
                <button class="button button-light form-submit" type="submit">Kirim pesan <span>↗</span></button>
                <p class="form-note">Dengan mengirim formulir ini, kamu mengizinkan tim kami menghubungimu terkait permintaan proyek.</p>
            </form>
        </div>
    </div>
</section>
@endsection
