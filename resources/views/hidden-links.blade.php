@if($hiddenSections)<style>@foreach($hiddenSections as $hidden)a[href$="#{{ ['rumah'=>'nomor-rumah'][$hidden] ?? $hidden }}"]{display:none!important}@endforeach</style>@endif
