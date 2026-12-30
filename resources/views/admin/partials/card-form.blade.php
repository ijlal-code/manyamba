@php $isOld = old('_editor') === $editorId; @endphp
<form class="form-stack editor-form" method="post" enctype="multipart/form-data" action="{{ $item ? route('admin.cards.update',$item) : route('admin.cards.create') }}">
 @csrf @if($item) @method('PUT') @endif<input type="hidden" name="_editor" value="{{ $editorId }}">
 <label>Bagian di beranda<select name="category" required>@foreach(['profil'=>'Profil desa','pemerintahan'=>'Pemerintahan','layanan'=>'Layanan warga','kesehatan'=>'Kesehatan & gizi','potensi'=>'Potensi kakao','dokumentasi'=>'Dokumentasi'] + $customSections->pluck('title','key')->all() as $val=>$label)<option value="{{ $val }}" @selected(($isOld ? old('category') : ($item?->category ?? $section)) === $val)>{{ $label }}</option>@endforeach</select></label>
 @php $chosenCategory = $isOld ? old('category') : ($item?->category ?? $section); $chosenDisplay=$isOld ? old('display_type', $item?->display_type ?? 'dropdown') : ($item?->display_type ?? 'dropdown'); @endphp
 <div data-service-display @if($chosenCategory!=='layanan') hidden @endif><label>Jenis tampilan layanan<select name="display_type"><option value="dropdown" @selected($chosenDisplay==='dropdown')>Dropdown layanan (buka/tutup)</option><option value="flow" @selected($chosenDisplay==='flow')>Alur dana desa</option></select></label><p class="field-note">Judul dan isi dropdown dapat diubah, ditambah, atau dihapus. Pilihan ini menentukan tampilannya di beranda.</p></div>
 <label>Judul<input name="title" value="{{ $isOld ? old('title') : $item?->title }}" maxlength="255" required></label>
 <label>Isi informasi<textarea name="body" rows="5">{{ $isOld ? old('body') : $item?->body }}</textarea></label>
 <label>Urutan<input type="number" name="position" min="0" max="9999" value="{{ $isOld ? old('position') : ($item?->position ?? 0) }}" required></label>
 <label>URL foto ilustrasi (opsional)<input type="url" name="image_url" value="{{ $isOld ? old('image_url') : $item?->image_url }}" placeholder="https://..."></label>
 <label>Unggah foto baru (JPG, PNG, WebP, maks. 5 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
 @if($item?->image_path)<label class="check"><input type="checkbox" name="remove_image" value="1" @checked($isOld && old('remove_image'))> Hapus foto unggahan (URL foto masih dapat tampil)</label>@endif
 <p class="field-note">Card dan foto ini tampil untuk umum. Jangan masukkan data sensitif.</p><button class="button button-dark">Simpan card</button>
</form>
