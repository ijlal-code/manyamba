@extends('layout') @section('title','Data Nomor Rumah — '.($settings['village_name'] ?? 'Desa Manyamba'))
@push('styles')<link rel="stylesheet" href="{{ asset('css/house-search.css') }}">@endpush
@push('scripts')<script src="{{ asset('js/house-search.js') }}" defer></script>@endpush
@section('description','Cari nomor rumah warga berdasarkan nama, jabatan, atau nomor, dan unduh plat nomornya dalam PDF.')
@section('content')
<section class="workspace container">
 <div class="workspace-header"><div><h1>{{ $settings['rumah_heading'] ?? 'Data Nomor Rumah' }}</h1><p>Cari nama, jabatan, atau nomor rumah, lalu unduh plat nomor rumah dalam bentuk PDF untuk dicetak dan dipajang.</p></div>
 </div>
 <div class="data-panel">
  <div class="table-top"><div><h3>Daftar nomor rumah</h3><p>{{ $houses->total() }} rumah. Maksimal 10 data per halaman.</p></div>
   <form action="{{ route('houses.index') }}" method="get" class="search" role="search" data-house-search data-url="{{ route('houses.suggest') }}"><label class="sr-only" for="cari">Nama, jabatan, atau nomor rumah</label><input id="cari" name="cari" value="{{ $cari }}" maxlength="100" autocomplete="off" placeholder="Nama, jabatan, atau nomor"><button type="submit">Cari</button><div class="suggestions" data-suggestions aria-live="polite" hidden></div></form></div>
  <p class="table-hint">Geser tabel ke samping untuk melihat semua kolom.</p>
  <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel data rumah"><table><thead><tr><th>Nomor rumah</th><th>Kepala keluarga</th><th>Jabatan di desa</th><th>Plat nomor</th></tr></thead><tbody>
   @forelse($houses as $house)<tr><td>{{ $house->house_number }}</td><td>{{ $house->head_name }}</td><td>{{ $house->position ?: '—' }}</td><td><a class="button button-light" href="{{ route('houses.pdf', $house) }}" aria-label="Unduh PDF nomor rumah {{ $house->house_number }}">Unduh PDF</a></td></tr>
   @empty<tr><td colspan="4">{{ $cari !== '' ? 'Data tidak ditemukan.' : 'Belum ada data rumah.' }}</td></tr>@endforelse
  </tbody></table></div>
  @if($cari !== '' && $houses->isEmpty())<div data-empty-history></div>@endif
  {{ $houses->links('pagination') }}
 </div>
 <p>@if($cari !== '')<a class="text-link" href="{{ route('houses.index') }}">Hapus filter</a> &nbsp; @endif<a class="text-link" href="{{ route('home') }}">Kembali ke beranda</a></p>
</section>
@endsection
