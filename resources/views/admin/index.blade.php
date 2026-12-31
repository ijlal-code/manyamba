@extends('layout')
@section('title','Dashboard Admin — Desa Manyamba')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-editor.css') }}">@endpush
@push('scripts')<script src="{{ asset('js/confirm.js') }}" defer></script><script src="{{ asset('js/admin-editor.js') }}" defer></script>@endpush
@section('content')
@php
 $sectionMap = [
  'beranda'=>['Sorotan beranda','Judul, teks, dan foto tiga slide pembuka.',['village_name'=>'Nama desa','hero_title'=>'Judul slide 1','hero_text'=>'Teks pengantar slide','hero_image'=>'URL gambar slide 1','hero_slide2_title'=>'Judul slide 2','hero_slide2_image'=>'URL gambar slide 2','hero_slide3_title'=>'Judul slide 3','hero_slide3_image'=>'URL gambar slide 3']],
  'jelajahi'=>['Jelajahi desa','Pengantar singkat dan informasi wilayah.',['intro_text'=>'Pengantar Jelajahi Desa','kecamatan'=>'Kecamatan','kabupaten'=>'Kabupaten','kode_pos'=>'Kode pos','kode_wilayah'=>'Kode wilayah']],
  'profil'=>['Profil desa','Sejarah dan perjalanan desa.',['profil_heading'=>'Judul bagian','profil_intro'=>'Pengantar bagian']],
  'pemerintahan'=>['Pemerintahan','Susunan dan informasi pemerintah desa.',['pemerintahan_heading'=>'Judul bagian','pemerintahan_intro'=>'Pengantar bagian']],
  'layanan'=>['Layanan warga','Persyaratan layanan dan alur dana desa.',['layanan_heading'=>'Judul bagian','layanan_intro'=>'Pengantar bagian']],
  'kesehatan'=>['Kesehatan & gizi','Informasi kesehatan untuk warga.',['kesehatan_heading'=>'Judul bagian','kesehatan_intro'=>'Pengantar bagian']],
  'potensi'=>['Potensi desa','Cerita tentang hasil dan potensi desa.',['potensi_heading'=>'Judul bagian','potensi_intro'=>'Pengantar bagian']],
  'dokumentasi'=>['Dokumentasi','Foto dan cerita kegiatan desa.',['dokumentasi_heading'=>'Judul bagian','dokumentasi_intro'=>'Pengantar bagian']],
  'rumah'=>['Ringkasan data rumah','Judul tabel data rumah di beranda.',['rumah_heading'=>'Judul bagian']],
  'dokumen'=>['Ringkasan dokumen','Judul ringkasan publik dokumen.',['dokumen_heading'=>'Judul bagian']],
  'kontak'=>['Kontak & kaki halaman','Alamat, kontak, dan catatan kaki.',['address'=>'Alamat','contact'=>'Informasi kontak','footer_note'=>'Catatan kaki']],
 ];
 $cardSections=['profil','pemerintahan','layanan','kesehatan','potensi','dokumentasi'];
 // Urutan kotak mengikuti beranda: bagian tambahan berada sebelum ringkasan data.
 $allSections=array_slice($sectionMap,0,8,true);
 foreach($customSections as $custom){ $allSections[$custom->key]=[$custom->title,Str::limit($custom->intro ?: 'Bagian tambahan.',90),[]]; $cardSections[]=$custom->key; }
 $allSections+=$sectionMap;
 $visibleSections=array_diff_key($allSections,array_flip($hiddenSections));
 $customByKey=$customSections->keyBy('key');
 $defaults=['village_name'=>'Desa Manyamba','hero_title'=>'Selamat Datang di Desa Manyamba','hero_text'=>'Sumber informasi Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene.','hero_image'=>asset('hero.jpg'),'hero_slide2_title'=>'Desa yang tumbuh dari tanahnya','hero_slide2_image'=>'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=70','hero_slide3_title'=>'Bersama warga, membangun desa','hero_slide3_image'=>'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1600&q=70','intro_text'=>'Temukan informasi pemerintahan, layanan, kesehatan, dan potensi Desa Manyamba.','kecamatan'=>'Tammerodo Sendana','kabupaten'=>'Majene','kode_pos'=>'91450','kode_wilayah'=>'76.05.06.2006','profil_heading'=>'Profil Desa','profil_intro'=>'Perjalanan desa dari masa ke masa. Keterangan waktu masih perkiraan dan akan disempurnakan bersama tokoh masyarakat.','pemerintahan_heading'=>'Pemerintahan Desa','pemerintahan_intro'=>'Susunan pemerintah desa dan tugas pokoknya. Nama pejabat menyusul setelah dikonfirmasi.','layanan_heading'=>'Layanan Warga','layanan_intro'=>'Siapkan berkas sebelum ke kantor desa. Pastikan kembali persyaratan kepada perangkat desa.','kesehatan_heading'=>'Kesehatan & Gizi','kesehatan_intro'=>'Panduan sederhana untuk keluarga. Untuk keluhan kesehatan, hubungi bidan desa atau puskesmas.','potensi_heading'=>'Potensi Kakao','potensi_intro'=>'Langkah merawat kebun dan mengolah biji agar hasilnya lebih baik.','dokumentasi_heading'=>'Dokumentasi Kegiatan','dokumentasi_intro'=>'Dokumentasi kegiatan bersama warga.','rumah_heading'=>'Data Nomor Rumah','dokumen_heading'=>'Dokumen Penting','address'=>'Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene, Sulawesi Barat 91450','contact'=>'Datang langsung ke Kantor Desa Manyamba pada hari dan jam kerja.','footer_note'=>''];
@endphp
<section class="workspace container admin-workspace">
 <div class="workspace-header"><div><p class="eyebrow"><span></span> PANEL PENGELOLAAN</p><h1>Ruang admin desa.</h1><p>Kelola informasi, data rumah, dokumen, dan akun kepala dusun.</p></div><div class="actions"><a class="button button-light" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat beranda</a><form action="{{ route('logout') }}" method="post">@csrf<button class="button button-dark">Keluar</button></form></div></div>
 <nav class="tabs" aria-label="Menu administrasi">@foreach(['pengaturan'=>'Informasi umum','card'=>'Beranda & foto','rumah'=>'Data rumah','dokumen'=>'Dokumen','akun'=>'Akun dusun'] as $k=>$label)<a href="{{ route('admin.index',['tab'=>$k]) }}" @if($tab===$k) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
 <noscript><div class="error">Aktifkan JavaScript untuk membuka formulir tambah dan ubah.</div></noscript>
 @if($tab==='pengaturan')
 <div class="overview-grid">
  <div class="admin-panel overview-card"><div><span class="micro-label">AKSES TERBATAS</span><h2>Kunci akses data</h2><p>Kunci bersama berlaku 30 menit sejak dibuat. Kunci ini membuka halaman dokumen, termasuk unduhan.</p><p>Status: <strong id="access-status">{{ $accessKeyConfigured ? 'Aktif sampai '.$activeAccess->expires_at->format('d/m/Y H:i') : 'Tidak ada kunci aktif' }}</strong></p></div><div class="panel-actions"><button type="button" class="button button-dark" data-open-editor="edit-access">Buat kunci akses</button><form method="post" action="{{ route('admin.access-key.delete') }}" data-key-disable @if(!$accessKeyConfigured) hidden @endif data-confirm="Kunci akses bersama tidak bisa dipakai lagi setelah dinonaktifkan." data-confirm-title="Nonaktifkan kunci?" data-confirm-label="Nonaktifkan">@csrf @method('DELETE')<button class="danger" type="submit">Nonaktifkan</button></form></div></div>
  <div class="admin-panel overview-card"><div><span class="micro-label">BERANDA DESA</span><h2>Informasi umum</h2><p>Pilih bagian beranda untuk mengubah teks dan foto. Gunakan pengaturan lengkap untuk data tambahan.</p></div><div class="panel-actions"><a class="button button-dark" href="{{ route('admin.index',['tab'=>'card']) }}">Pilih bagian beranda</a><button type="button" class="button button-light" data-open-editor="edit-settings">Pengaturan lengkap</button></div></div>
 </div>
 @include('admin.partials.dialog-start',['editorId'=>'edit-access','editorTitle'=>'Kunci akses data','editorDescription'=>'Buat atau ganti kunci akses bersama.'])
 <form class="form-stack editor-form" method="post" action="{{ route('admin.access-key.generate') }}" data-key-generator data-has-active="{{ $accessKeyConfigured ? '1' : '0' }}">@csrf
  <p class="field-note">Kunci acak berlaku selama 30 menit sejak dibuat. Membuat kunci baru langsung menonaktifkan kunci bersama sebelumnya. Akun admin dan dusun tidak terpengaruh.</p>
  <button class="button button-dark" type="submit" data-key-generate>Generate kunci baru</button>
  <p class="field-note" role="status" data-key-message></p>
  <div class="key-result" data-key-result hidden><label>Kunci baru (hanya ditampilkan saat ini)<output class="key-value" data-key-value></output></label><p class="field-note" data-key-expiry></p><button type="button" class="button button-light" data-key-copy>Salin kunci</button><p class="field-note">Salin dan bagikan melalui saluran aman. Setelah halaman dimuat ulang kunci tidak bisa ditampilkan kembali.</p></div>
 </form>
 @include('admin.partials.dialog-end')
 @include('admin.partials.dialog-start',['editorId'=>'edit-settings','editorTitle'=>'Pengaturan lengkap','editorDescription'=>'Semua informasi umum yang tersimpan.'])
 <form method="post" action="{{ route('admin.settings') }}" class="form-stack editor-form">@csrf<input type="hidden" name="_editor" value="edit-settings">@foreach($settings->reject(fn($setting) => in_array($setting->key,['hero_image_path','hero_slide2_image_path','hero_slide3_image_path'],true)) as $setting)<label>{{ collect($sectionMap)->flatMap(fn($sectionItem) => $sectionItem[2])->get($setting->key, $setting->key) }}<textarea name="settings[{{ $setting->key }}]" rows="2">{{ old('_editor')==='edit-settings' ? old('settings.'.$setting->key,$setting->value) : $setting->value }}</textarea></label>@endforeach<button class="button button-dark" type="submit">Simpan informasi</button></form>
 @include('admin.partials.dialog-end')
 @elseif($tab==='card')
  @if(!$section)
   <div class="section-intro"><div><span class="micro-label">ISI BERANDA</span><h2>Pilih bagian yang ingin diatur</h2><p>Pilih bagian sesuai urutan di halaman beranda, lalu ubah informasi atau fotonya.</p></div><div class="panel-actions"><span class="public-badge">Tampil untuk umum</span><button type="button" class="button button-dark" data-open-editor="create-section">Tambah bagian baru</button></div></div>
   <p class="preview-note">Cuplikan menampilkan isi beranda saat ini, sebatas bagian atas tiap bagian. Klik cuplikan atau judulnya untuk mengubah.</p>
   <div class="section-picker">@foreach($visibleSections as $key=>$part)<div class="section-tile" id="tile-{{ $key }}">@include('admin.partials.section-preview',['previewKey'=>$key,'previewTitle'=>$part[0]])<span class="tile-number">{{ str_pad((string) $loop->iteration,2,'0',STR_PAD_LEFT) }}</span><span class="tile-copy"><strong><a class="tile-link" href="{{ route('admin.index',['tab'=>'card','section'=>$key]) }}">{{ $part[0] }}</a></strong><span>{{ $part[1] }}</span></span><span class="tile-meta">@if(in_array($key,$cardSections,true)){{ $cardCounts[$key] ?? 0 }} card @else Informasi @endif</span><div class="tile-actions"><a class="button button-light" href="{{ route('admin.index',['tab'=>'card','section'=>$key]) }}" aria-label="Edit bagian {{ $part[0] }}">Edit</a>@unless(in_array($key,['beranda','kontak'],true))<form class="tile-delete" method="post" action="{{ route('admin.sections.hide',$key) }}" data-confirm="Bagian &quot;{{ $part[0] }}&quot; tidak akan tampil di beranda. Anda bisa memulihkannya lagi." data-confirm-title="Hapus bagian?" data-confirm-label="Hapus">@csrf @method('DELETE')<button class="danger" type="submit" aria-label="Hapus bagian {{ $part[0] }}">Hapus</button></form>@endunless</div></div>@endforeach</div>
   @if($hiddenSections)
   <div class="list-heading"><div><h3>Bagian yang dihapus</h3><p>Tidak tampil di beranda. Isinya masih tersimpan.</p></div></div>
   <div class="record-list">@foreach(array_intersect_key($allSections,array_flip($hiddenSections)) as $key=>$part)<article class="record"><div class="record-copy"><strong>{{ $part[0] }}</strong></div><div class="panel-actions"><form method="post" action="{{ route('admin.sections.restore',$key) }}">@csrf<button class="button button-light" type="submit">Pulihkan</button></form>@if($customByKey->has($key))<form method="post" action="{{ route('admin.sections.destroy',$key) }}" data-confirm="Bagian ini beserta semua card dan fotonya akan hilang dan tidak bisa dipulihkan." data-confirm-title="Hapus permanen?" data-confirm-label="Hapus permanen">@csrf @method('DELETE')<button class="danger" type="submit">Hapus permanen</button></form>@endif</div></article>@endforeach</div>
   @endif
   @include('admin.partials.dialog-start',['editorId'=>'create-section','editorTitle'=>'Tambah bagian baru','editorDescription'=>'Tampil di beranda setelah Dokumentasi.'])
   <form method="post" action="{{ route('admin.sections.create') }}" class="form-stack editor-form">@csrf<input type="hidden" name="_editor" value="create-section"><label>Judul bagian<input name="title" required maxlength="255" value="{{ old('_editor')==='create-section' ? old('title') : '' }}"></label><label>Pengantar (opsional)<textarea name="intro" rows="3" maxlength="3000">{{ old('_editor')==='create-section' ? old('intro') : '' }}</textarea></label><button class="button button-dark">Tambahkan bagian</button></form>
   @include('admin.partials.dialog-end')
   <p class="privacy-hint">Informasi dan foto beranda bersifat publik. Jangan masukkan data sensitif.</p>
  @else
   @php $part = $allSections[$section]; @endphp
   <a class="back-link" href="{{ route('admin.index',['tab'=>'card']) }}">← Kembali ke semua bagian</a>
   <div class="section-banner"><div><span class="micro-label">BAGIAN BERANDA</span><h2>{{ $part[0] }}</h2><p>{{ $part[1] }}</p></div><a href="{{ route('home') }}#{{ match($section){'beranda'=>'top','jelajahi'=>'konten','rumah'=>'nomor-rumah','kontak'=>'konten',default=>$section} }}" target="_blank" rel="noopener" class="button button-light">Lihat di beranda</a></div>
   <figure class="section-current"><figcaption>Tampilan bagian ini sekarang</figcaption>@include('admin.partials.section-preview',['previewKey'=>$section,'previewTitle'=>$part[0]])</figure>
   <div class="admin-panel section-settings"><div><h3>Judul & informasi bagian</h3><p>Atur teks yang tampil pada bagian ini.</p></div><button type="button" class="button button-light" data-open-editor="edit-section">Ubah informasi</button></div>
   @include('admin.partials.dialog-start',['editorId'=>'edit-section','editorTitle'=>'Ubah '.$part[0],'editorDescription'=>'Perubahan akan tampil di beranda publik.'])
   @if($customByKey->has($section))
   <form method="post" action="{{ route('admin.sections.update',$section) }}" class="form-stack editor-form">@csrf @method('PUT')<input type="hidden" name="_editor" value="edit-section"><label>Judul bagian<input name="title" required maxlength="255" value="{{ old('_editor')==='edit-section' ? old('title') : $customByKey[$section]->title }}"></label><label>Pengantar (opsional)<textarea name="intro" rows="3" maxlength="3000">{{ old('_editor')==='edit-section' ? old('intro') : $customByKey[$section]->intro }}</textarea></label><button class="button button-dark">Simpan informasi</button></form>
   @else
   <form method="post" action="{{ route('admin.settings') }}" enctype="multipart/form-data" class="form-stack editor-form">@csrf<input type="hidden" name="_editor" value="edit-section">@php $heroUploads=['hero_image'=>[1,'hero_image_path'],'hero_slide2_image'=>[2,'hero_slide2_image_path'],'hero_slide3_image'=>[3,'hero_slide3_image_path']]; @endphp @foreach($part[2] as $key=>$label)<label>{{ $label }}<textarea name="settings[{{ $key }}]" rows="{{ str_ends_with($key,'_intro') || $key==='hero_text' || $key==='intro_text' ? 3 : 2 }}">{{ old('_editor')==='edit-section' ? old('settings.'.$key, $settingsByKey[$key] ?? $defaults[$key] ?? '') : ($settingsByKey[$key] ?? $defaults[$key] ?? '') }}</textarea></label>@if($section==='beranda' && isset($heroUploads[$key])) @php [$number,$pathKey]=$heroUploads[$key]; @endphp <label>Unggah foto slide {{ $number }} (JPG, PNG, WebP; maks. 5 MB)<input type="file" name="hero_upload_{{ $number }}" accept="image/jpeg,image/png,image/webp"></label>@if(!empty($settingsByKey[$pathKey]))<p class="field-note">Foto unggahan aktif dan digunakan sebelum URL.</p><label class="check"><input type="checkbox" name="remove_hero_upload_{{ $number }}" value="1" @checked(old('_editor')==='edit-section' && old('remove_hero_upload_'.$number))> Hapus foto unggahan dan gunakan URL slide {{ $number }}</label>@else<p class="field-note">Foto unggahan menggantikan tampilan URL untuk slide ini.</p>@endif @endif @endforeach<p class="field-note">Perubahan pada bagian ini dapat dilihat oleh publik.</p><button class="button button-dark">Simpan informasi</button></form>
   @endif
   @include('admin.partials.dialog-end')
   @if(in_array($section,$cardSections,true))
    <div class="list-heading"><div><h3>{{ $section==='layanan' ? 'Item dropdown & alur' : 'Card & foto' }}</h3><p>{{ $cardCounts[$section] ?? 0 }} {{ $section==='layanan' ? 'item layanan' : 'card dalam bagian ini' }}</p></div><button type="button" class="button button-dark" data-open-editor="create-card">{{ $section==='layanan' ? 'Tambah item layanan' : 'Tambah card' }}</button></div>
    @include('admin.partials.dialog-start',['editorId'=>'create-card','editorTitle'=>'Tambah card','editorDescription'=>'Buat informasi baru untuk '.$part[0].'.'])
    @include('admin.partials.card-form',['item'=>null,'editorId'=>'create-card'])
    @include('admin.partials.dialog-end')
    <div class="record-list">@forelse($cards as $item)
     <article class="record"><div class="record-main">@if($item->image_path || $item->image_url)<img class="record-thumb" src="{{ $item->image_path ? route('card.image',$item) : $item->image_url }}" alt="" loading="lazy">@else<span class="record-symbol" aria-hidden="true">{{ str_pad((string) ($item->position + 1),2,'0',STR_PAD_LEFT) }}</span>@endif<div class="record-copy"><strong>{{ $item->title }}</strong><p>{{ Str::limit($item->body ?: 'Belum ada isi informasi.',120) }}</p><small>@if($section==='layanan'){{ $item->display_type==='flow' ? 'Alur dana desa' : 'Dropdown layanan' }} · @endif Urutan {{ $item->position }}</small></div></div><div class="record-actions"><button class="button button-light" type="button" data-open-editor="edit-card-{{ $item->id }}">Ubah</button><form action="{{ route('admin.cards.delete',$item) }}" method="post" data-confirm="Card &quot;{{ $item->title }}&quot; akan dihapus. Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus card?" data-confirm-label="Hapus">@csrf @method('DELETE')<button class="danger" type="submit" aria-label="Hapus card {{ $item->title }}">Hapus</button></form></div></article>
     @php $editorId='edit-card-'.$item->id; @endphp
     @include('admin.partials.dialog-start',['editorId'=>$editorId,'editorTitle'=>'Ubah card','editorDescription'=>$item->title])
     @include('admin.partials.card-form',['item'=>$item,'editorId'=>$editorId])
     <form class="delete-form" action="{{ route('admin.cards.delete',$item) }}" method="post" data-confirm="Card &quot;{{ $item->title }}&quot; akan dihapus. Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus card?" data-confirm-label="Hapus">@csrf @method('DELETE')<button class="danger" type="submit">Hapus card</button></form>
     @include('admin.partials.dialog-end')
    @empty<div class="empty-state"><strong>Belum ada card di bagian ini.</strong><p>Tambahkan informasi atau foto pertama melalui tombol di atas.</p></div>@endforelse</div>{{ $cards->links('pagination') }}
   @else
    <div class="section-note">@if($section==='rumah')Rincian data rumah dikelola secara terpisah dan tetap terlindungi. <a href="{{ route('admin.index',['tab'=>'rumah']) }}">Kelola data rumah</a>@elseif($section==='dokumen')Daftar dokumen dikelola secara terpisah dan tetap terlindungi. <a href="{{ route('admin.index',['tab'=>'dokumen']) }}">Kelola dokumen</a>@else Tombol navigasi dan teks petunjuk bawaan tetap mengikuti desain beranda.@endif</div>
   @endif
  @endif
 @else
  @php
   $lists=['rumah'=>['Data nomor rumah','Nomor rumah, kepala keluarga dan jabatan tampil untuk umum di beranda.','Tambah data rumah','house',$houses], 'dokumen'=>['Dokumen penting','Berkas disimpan secara privat; format PDF, DOC(X), XLS(X), ZIP (maks. 20 MB).','Tambah dokumen','doc',$documents], 'akun'=>['Akun kepala dusun','Akun dusun dapat masuk ke halaman dokumen dan mengunduh berkas.','Buat akun dusun','user',$users]];
   [$heading,$description,$createLabel,$kind,$items]=$lists[$tab];
   $createId='create-'.$kind;
  @endphp
  <div class="list-heading list-heading-top"><div><span class="micro-label">PENGELOLAAN DESA</span><h2>{{ $heading }}</h2><p>{{ $description }}</p></div><div class="panel-actions">@if($tab==='rumah')<a class="button button-light" href="{{ route('houses.pdf.all') }}">Unduh semua PDF</a><button type="button" class="button button-light" data-open-editor="import-house">Impor Excel</button>@endif<button type="button" class="button button-dark" data-open-editor="{{ $createId }}">{{ $createLabel }}</button></div></div>
  @if($tab==='rumah')
   @include('admin.partials.dialog-start',['editorId'=>'import-house','editorTitle'=>'Impor data rumah','editorDescription'=>'Tambahkan beberapa data sekaligus melalui Excel.'])
   <form class="form-stack editor-form" method="post" enctype="multipart/form-data" action="{{ route('admin.houses.import') }}">@csrf<input type="hidden" name="_editor" value="import-house">
    <p class="field-note">Unduh template, hapus dua baris contoh, lalu isi lembar pertama. Kolom Nomor Rumah dan Kepala Keluarga wajib; Jabatan di Desa opsional. Format nomor rumah sebagai teks agar angka nol di depan tidak hilang.</p>
    <a href="{{ asset('templates/contoh-import-rumah.xlsx') }}" download>Unduh template Excel</a>
    <label>File Excel (.xlsx, maks. 2 MB)<input type="file" name="spreadsheet" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required></label>
    <p class="field-note">Maksimal 5.000 baris. Nomor yang sudah ada dilewati; nomor ganda dalam file atau baris tidak valid membatalkan seluruh impor. Rumus tidak didukung.</p>
    <button type="submit" class="button button-dark">Impor data rumah</button>
   </form>
   @include('admin.partials.dialog-end')
  @endif
  @include('admin.partials.dialog-start',['editorId'=>$createId,'editorTitle'=>$createLabel])
  @include('admin.partials.'.$kind.'-form',['item'=>null,'editorId'=>$createId])
  @include('admin.partials.dialog-end')
  <div class="record-list">@forelse($items as $item)
   @php $editorId='edit-'.$kind.'-'.$item->id; $title=match($kind){'house'=>$item->house_number,'doc'=>$item->title,'user'=>$item->name}; $subtitle=match($kind){'house'=>$item->head_name,'doc'=>$item->original_name,'user'=>$item->email}; @endphp
   <article class="record"><div class="record-main"><span class="record-symbol" aria-hidden="true">{{ $kind==='house' ? 'R' : ($kind==='doc' ? 'D' : 'A') }}</span><div class="record-copy"><strong>{{ $title }}</strong><p>{{ $subtitle }}</p></div></div><button type="button" class="button button-light" data-open-editor="{{ $editorId }}">Ubah</button></article>
   @include('admin.partials.dialog-start',['editorId'=>$editorId,'editorTitle'=>'Ubah '.$heading,'editorDescription'=>$title])
   @include('admin.partials.'.$kind.'-form',['item'=>$item,'editorId'=>$editorId])
   <form class="delete-form" action="{{ match($kind){'house'=>route('admin.houses.delete',$item),'doc'=>route('admin.documents.delete',$item),'user'=>route('admin.users.delete',$item)} }}" method="post" data-confirm="Data ini akan dihapus. Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus data?" data-confirm-label="Hapus">@csrf @method('DELETE')<button class="danger" type="submit">Hapus {{ $kind==='house' ? 'data rumah' : ($kind==='doc' ? 'dokumen' : 'akun') }}</button></form>
   @include('admin.partials.dialog-end')
  @empty<div class="empty-state"><strong>Belum ada data.</strong><p>Gunakan tombol di atas untuk menambahkan data.</p></div>@endforelse</div>{{ $items->links('pagination') }}
 @endif
</section>
@if(old('_editor'))<span id="reopen-editor" data-editor="{{ old('_editor') }}" hidden></span>@endif
@endsection
