<!doctype html>
<html lang="id">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="description" content="Sumber informasi dan layanan Desa Manyamba">
 <title>{{ $settings['village_name'] ?? 'Desa Manyamba' }} — Website Resmi</title>
 <link rel="stylesheet" href="{{ asset('css/home-original.css') }}">
 @include('hidden-links')
 @isset($previewSection)
 @php
  $previewTarget = ['beranda'=>'.hero','jelajahi'=>'main>.facts,main>.explore','rumah'=>'#nomor-rumah','kontak'=>'.site-footer'][$previewSection] ?? '#'.$previewSection;
 @endphp
 {{-- Mode cuplikan: tanpa skrip, hanya bagian yang dipilih. --}}
 <style>.skip-link,.top-nav,.hero,main>*,.site-footer,#back-to-top{display:none!important}{{ $previewTarget }}{display:{{ $previewSection === 'beranda' ? 'block' : ($previewSection === 'jelajahi' ? 'grid' : 'block') }}!important}main>.explore{display:{{ $previewSection === 'jelajahi' ? 'block' : 'none' }}!important}.hero{height:100vh;min-height:0;max-height:none}.facts{margin-top:32px}.site-footer{margin-top:0;min-height:100vh;box-sizing:border-box}.site-footer>svg{display:none}body{overflow:hidden}</style>
 @else
 <script src="{{ asset('js/home-original.js') }}" defer></script>
 @endisset
</head>
<body>
<a href="#konten" class="skip-link">Lewati ke konten</a>
<nav class="top-nav" aria-label="Navigasi utama">
 <a class="brand" href="#top"><span class="brand-icon" aria-hidden="true">✿</span><span>{{ $settings['village_name'] ?? 'Desa Manyamba' }}<small>Kabupaten {{ $settings['kabupaten'] ?? 'Majene' }}</small></span></a>
 <button id="menu-button" type="button" aria-expanded="false" aria-controls="menu">Menu <span aria-hidden="true">☰</span></button>
 <div id="menu" class="menu">
  <a href="#top">Beranda</a><a href="#profil">Profil Desa</a><a href="#pemerintahan">Pemerintahan</a><a href="#layanan">Layanan</a><a href="#kesehatan">Kesehatan</a><a href="#potensi">Potensi</a><a href="#dokumentasi">Dokumentasi</a><a href="#nomor-rumah">Data Rumah</a><a href="#dokumen">Dokumen</a>
  @auth <a class="account-link" href="{{ auth()->user()->role === 'admin' ? route('admin.index') : route('documents') }}">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Akun Dusun' }}</a>
  @else <a class="account-link" href="{{ route('login') }}">Masuk</a> @endauth
 </div>
</nav>
<header class="hero" id="top" aria-label="Sorotan desa">
 @php
  $slides = [
   [$settings['hero_title'] ?? 'Selamat Datang di Desa Manyamba', !empty($settings['hero_image_path']) ? route('hero.image',1) : ($settings['hero_image'] ?? asset('hero.jpg'))],
   [$settings['hero_slide2_title'] ?? 'Desa yang tumbuh dari tanahnya', !empty($settings['hero_slide2_image_path']) ? route('hero.image',2) : ($settings['hero_slide2_image'] ?? 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=70')],
   [$settings['hero_slide3_title'] ?? 'Bersama warga, membangun desa', !empty($settings['hero_slide3_image_path']) ? route('hero.image',3) : ($settings['hero_slide3_image'] ?? 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1600&q=70')],
  ];
 @endphp
 @foreach($slides as $slide)
 <div class="slide {{ $loop->first ? 'active' : '' }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}" @if(!$loop->first) inert @endif>
  <img class="hero-bg" src="{{ $slide[1] }}" alt="" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
  <div class="slide-content"><p class="hero-label">WEBSITE RESMI {{ strtoupper($settings['village_name'] ?? 'Desa Manyamba') }}</p><h1>{{ $slide[0] }}</h1><p class="hero-copy">{{ $settings['hero_text'] ?? 'Sumber informasi Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene.' }}</p><div class="hero-actions"><a href="#layanan">Layanan Warga</a><a href="#profil">Profil Desa</a></div></div>
 </div>
 @endforeach
 <button type="button" class="slide-nav prev" aria-label="Foto sebelumnya">&#8249;</button>
 <button type="button" class="slide-nav next" aria-label="Foto berikutnya">&#8250;</button>
 <div class="slide-dots" aria-label="Pilih slide"><button type="button" class="active" aria-label="Tampilkan slide 1" aria-pressed="true"></button><button type="button" aria-label="Tampilkan slide 2" aria-pressed="false"></button><button type="button" aria-label="Tampilkan slide 3" aria-pressed="false"></button></div>
</header>
<main id="konten">
@unless(in_array('jelajahi',$hiddenSections,true))
<dl class="facts"><div><dt>Kecamatan</dt><dd>{{ $settings['kecamatan'] ?? 'Tammerodo Sendana' }}</dd></div><div><dt>Kabupaten</dt><dd>{{ $settings['kabupaten'] ?? 'Majene' }}</dd></div><div><dt>Kode pos</dt><dd>{{ $settings['kode_pos'] ?? '91450' }}</dd></div><div><dt>Kode wilayah</dt><dd>{{ $settings['kode_wilayah'] ?? '76.05.06.2006' }}</dd></div></dl>
<section class="section explore"><div class="wrap"><div class="reveal rise"><span class="kicker">SELAMAT DATANG</span><h2>Jelajahi Desa</h2><p class="lead">{{ $settings['intro_text'] ?? 'Temukan informasi pemerintahan, layanan, kesehatan, dan potensi Desa Manyamba.' }}</p></div><div class="quick-grid"><a class="reveal rise" href="#profil"><span class="quick-icon" aria-hidden="true">⌂</span><b>Profil Desa</b></a><a class="reveal rise" href="#layanan"><span class="quick-icon" aria-hidden="true">▤</span><b>Layanan Warga</b></a><a class="reveal rise" href="#kesehatan"><span class="quick-icon" aria-hidden="true">✚</span><b>Kesehatan &amp; Gizi</b></a><a class="reveal rise" href="#potensi"><span class="quick-icon" aria-hidden="true">❧</span><b>Potensi Kakao</b></a></div></div></section>
@endunless
@unless(in_array('profil',$hiddenSections,true))
<section id="profil" class="section tint"><div class="wrap"><div class="reveal rise"><span class="kicker">MENGENAL DESA</span><h2>{{ $settings['profil_heading'] ?? 'Profil Desa' }}</h2><p class="lead">{{ $settings['profil_intro'] ?? 'Perjalanan desa dari masa ke masa. Keterangan waktu masih perkiraan dan akan disempurnakan bersama tokoh masyarakat.' }}</p></div><ol class="timeline">@forelse($cards['profil'] ?? [] as $card)<li class="reveal left"><h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p>@if($card->image_path || $card->image_url)<img class="timeline-image" src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif</li>@empty<li>Informasi profil akan ditambahkan.</li>@endforelse</ol></div></section>
@endunless
@unless(in_array('pemerintahan',$hiddenSections,true))
<section id="pemerintahan" class="section"><div class="wrap"><div class="reveal rise"><span class="kicker">MELAYANI WARGA</span><h2>{{ $settings['pemerintahan_heading'] ?? 'Pemerintahan Desa' }}</h2><p class="lead">{{ $settings['pemerintahan_intro'] ?? 'Susunan pemerintah desa dan tugas pokoknya. Nama pejabat menyusul setelah dikonfirmasi.' }}</p></div>@php $government = collect($cards['pemerintahan'] ?? []); $leaders = $government->filter(fn($c) => in_array($c->title, ['Kepala Desa','Badan Permusyawaratan Desa'],true)); $governmentOthers = $government->reject(fn($c) => in_array($c->title, ['Kepala Desa','Badan Permusyawaratan Desa'],true)); @endphp
@if($leaders->isNotEmpty())<div class="org">@foreach($leaders as $card)<article class="leader reveal rise">@if($card->image_path || $card->image_url)<img class="leader-image" src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<div><h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p></div></article>@endforeach</div>@endif
<div class="card-grid government">@forelse($governmentOthers as $card)<article class="card reveal rise">@if($card->image_path || $card->image_url)<img src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<div><h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p></div></article>@empty @if($leaders->isEmpty())<p>Informasi pemerintahan akan ditambahkan.</p>@endif @endforelse</div></div></section>
@endunless
@unless(in_array('layanan',$hiddenSections,true))
<section id="layanan" class="section tint"><div class="wrap"><div class="reveal rise"><span class="kicker">UNTUK WARGA</span><h2>{{ $settings['layanan_heading'] ?? 'Layanan Warga' }}</h2><p class="lead">{{ $settings['layanan_intro'] ?? 'Siapkan berkas sebelum ke kantor desa. Pastikan kembali persyaratan kepada perangkat desa.' }}</p></div>@php $services = collect($cards['layanan'] ?? []); $flowNames = ['Musyawarah','APB Desa','Pelaksanaan','Pelaporan']; $isFlow = fn($c) => ($c->display_type ?? (in_array($c->title, $flowNames, true) ? 'flow' : 'dropdown')) === 'flow'; $serviceCards = $services->reject($isFlow); $flowCards = $services->filter($isFlow); @endphp
<div class="accordion">@forelse($serviceCards as $card)<details class="reveal rise"><summary>{{ $card->title }}</summary><div class="detail-body">@if($card->image_path || $card->image_url)<img class="detail-image" src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<p class="preline">{{ $card->body }}</p></div></details>@empty @if($flowCards->isEmpty())<p>Informasi layanan akan ditambahkan.</p>@endif @endforelse</div>
@if($flowCards->isNotEmpty())<h3 class="flow-heading">Dana desa: dari rencana sampai laporan</h3><div class="flow-grid">@foreach($flowCards as $card)<article class="flow-card reveal rise">@if($card->image_path || $card->image_url)<img src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p></article>@endforeach</div>@endif</div></section>
@endunless
@foreach(['kesehatan'=>['KESEHATAN KELUARGA','Kesehatan & Gizi','Panduan sederhana untuk keluarga. Untuk keluhan kesehatan, hubungi bidan desa atau puskesmas.'],'potensi'=>['POTENSI DESA','Potensi Kakao','Langkah merawat kebun dan mengolah biji agar hasilnya lebih baik.']] as $category=>$section)
@continue(in_array($category,$hiddenSections,true))
<section id="{{ $category }}" class="section {{ $category === 'potensi' ? 'tint' : '' }}"><div class="wrap"><div class="reveal rise"><span class="kicker">{{ $section[0] }}</span><h2>{{ $settings[$category.'_heading'] ?? $section[1] }}</h2><p class="lead">{{ $settings[$category.'_intro'] ?? $section[2] }}</p></div><div class="card-grid">@forelse($cards[$category] ?? [] as $card)<article class="card reveal zoom">@if($card->image_path || $card->image_url)<img src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<div><h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p></div></article>@empty<p>Informasi akan ditambahkan kemudian.</p>@endforelse</div></div></section>
@endforeach
@unless(in_array('dokumentasi',$hiddenSections,true))
<section id="dokumentasi" class="section"><div class="wrap"><div class="reveal rise"><span class="kicker">CERITA DARI DESA</span><h2>{{ $settings['dokumentasi_heading'] ?? 'Dokumentasi Kegiatan' }}</h2><p class="lead">{{ $settings['dokumentasi_intro'] ?? 'Dokumentasi kegiatan bersama warga.' }}</p></div><div class="gallery">@forelse($cards['dokumentasi'] ?? [] as $card)<figure class="reveal zoom">@if($card->image_path || $card->image_url)<img src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<figcaption><b>{{ $card->title }}</b><span class="preline">{{ $card->body }}</span></figcaption></figure>@empty<p>Dokumentasi akan ditambahkan kemudian.</p>@endforelse</div></div></section>
@endunless
@foreach($customSections as $custom)
<section id="{{ $custom->key }}" class="section {{ $loop->odd ? 'tint' : '' }}"><div class="wrap"><div class="reveal rise"><h2>{{ $custom->title }}</h2>@if($custom->intro)<p class="lead preline">{{ $custom->intro }}</p>@endif</div><div class="card-grid">@forelse($cards[$custom->key] ?? [] as $card)<article class="card reveal zoom">@if($card->image_path || $card->image_url)<img src="{{ $card->image_path ? route('card.image',$card) : $card->image_url }}" alt="{{ $card->title }}" loading="lazy">@endif<div><h3>{{ $card->title }}</h3><p class="preline">{{ $card->body }}</p></div></article>@empty<p>Informasi akan ditambahkan kemudian.</p>@endforelse</div></div></section>
@endforeach
@unless(in_array('rumah',$hiddenSections,true))
<section id="nomor-rumah" class="section tint"><div class="wrap"><div class="reveal rise"><span class="kicker">DATA WARGA</span><h2>{{ $settings['rumah_heading'] ?? 'Data Nomor Rumah' }}</h2><p class="lead">Daftar nomor rumah warga. Cari berdasarkan nama kepala keluarga.</p></div>
<div class="data-panel">
 <form class="search-form house-search" method="get" action="{{ route('home') }}#nomor-rumah" role="search"><label class="sr-only" for="cari">Nama kepala keluarga</label><input id="cari" name="cari" value="{{ $cari }}" maxlength="100" placeholder="Nama kepala keluarga"><button type="submit">Cari</button>@if($cari !== '')<a href="{{ route('home') }}#nomor-rumah">Hapus filter</a>@endif</form>
 <div class="table-scroll" tabindex="0" role="region" aria-label="Tabel data rumah"><table><thead><tr><th scope="col">Nomor rumah</th><th scope="col">Kepala keluarga</th><th scope="col">Jabatan di desa</th></tr></thead><tbody>@forelse($houses as $house)<tr><td>{{ $house->house_number }}</td><td>{{ $house->head_name }}</td><td>{{ $house->position ?: '—' }}</td></tr>@empty<tr><td colspan="3">{{ $cari !== '' ? 'Nama tidak ditemukan.' : 'Belum ada data rumah.' }}</td></tr>@endforelse</tbody></table></div>
 {{ $houses->links('pagination') }}
</div></div></section>
@endunless
@unless(in_array('dokumen',$hiddenSections,true))
<section id="dokumen" class="section"><div class="wrap"><div class="reveal rise"><span class="kicker">INFORMASI DESA</span><h2>{{ $settings['dokumen_heading'] ?? 'Dokumen Penting' }}</h2><p class="lead">Daftar dan unduhan dokumen dibatasi untuk yang memiliki kunci akses atau akun.</p></div><div class="data-panel public-summary"><div><h3>Ringkasan Dokumen</h3><p>{{ $documentCount }} dokumen tercatat.</p><p class="summary-note">Mintalah akun kepala dusun atau kunci akses dari admin desa.</p></div><a class="primary-link" href="{{ route('documents') }}">Buka dokumen terbatas</a></div></div></section>
@endunless
</main>
<footer class="site-footer"><svg aria-hidden="true" preserveAspectRatio="none" viewBox="0 0 1440 40"><path d="M0 22C120 2 240 2 360 22S600 42 720 22 960 2 1080 22 1320 42 1440 22V40H0Z"></path></svg><div class="wrap"><div class="footer-grid"><div><h3>Pemerintah {{ $settings['village_name'] ?? 'Desa Manyamba' }}</h3><p>{{ $settings['address'] ?? 'Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene, Sulawesi Barat 91450' }}</p><p>Kode wilayah: {{ $settings['kode_wilayah'] ?? '76.05.06.2006' }}</p></div><div><h3>Hubungi Kami</h3><p>{{ $settings['contact'] ?? 'Datang langsung ke Kantor Desa Manyamba pada hari dan jam kerja.' }}</p></div><div><h3>Akses Cepat</h3><a href="#layanan">Layanan Warga</a><a href="#nomor-rumah">Data Rumah</a><a href="{{ route('documents') }}">Dokumen Penting</a></div></div><p class="copyright">© {{ date('Y') }} {{ $settings['village_name'] ?? 'Desa Manyamba' }}. {{ $settings['footer_note'] ?? '' }}</p></div></footer>
<button id="back-to-top" type="button" aria-label="Kembali ke atas" hidden>↑</button>
</body></html>
