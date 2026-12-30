<dialog class="editor-dialog" id="{{ $editorId }}" aria-labelledby="{{ $editorId }}-title">
 <div class="sheet-handle" aria-hidden="true"></div>
 <div class="dialog-head"><div><p class="dialog-kicker">PANEL PENGELOLAAN</p><h2 id="{{ $editorId }}-title" tabindex="-1">{{ $editorTitle }}</h2>@isset($editorDescription)<p>{{ $editorDescription }}</p>@endisset<p class="dialog-scroll-hint">Gulir untuk melihat isian lainnya.</p></div><button type="button" class="dialog-close" data-close-editor aria-label="Tutup jendela">×</button></div>
 <div class="dialog-body">
 @if(old('_editor') === $editorId)<div class="dialog-error" role="alert"><strong>Periksa kembali data yang dimasukkan.</strong>@if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif<p>Jika mengunggah berkas, pilih kembali berkas tersebut.</p></div>@endif
