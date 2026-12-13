@extends('layout') @section('isi')
<form class="d-flex gap-2 mb-3 tombol"><input name="kode" value="{{ request('kode') }}" class="form-control" placeholder="Kode booking"><button class="btn btn-primer">Cari</button></form>
@if($b)<div class="kartu d-block text-center" data-kode="{{ $b->kode }}"><p class="mb-1">Silakan cetak tiketmu dan simpan kode ini</p><h2 class="kode">{{ $b->kode }}</h2>
<p>{{ $j->asal }} ke {{ $j->tujuan }}, {{ date('d M Y H:i',strtotime($j->waktu_berangkat)) }}</p>
@foreach($p as $x)<div>Kursi {{ $x->nomor }}: {{ $x->nama }}</div>@endforeach
<p class="mt-2">Total Rp{{ number_format($b->total,0,',','.') }} <span class="status {{ $b->status }}">{{ str_replace('_',' ',$b->status) }}</span></p>
<div class="tombol d-flex gap-2 justify-content-center flex-wrap"><button class="btn btn-primer" id="cetak">Cetak tiket</button><button class="btn btn-outline-secondary" id="salin">Salin kode</button></div>
@if($b->status=='menunggu_bayar')<form method="post" action="/bayar/{{ $b->kode }}" class="mt-2">@csrf<button class="btn btn-aksen">Bayar (simulasi)</button></form>@endif</div>
@else
@if(request('kode'))<p>Kode tidak ditemukan. Periksa lagi kodenya.</p>@endif
@endif
@if($riwayat->count())<h5 class="mt-4 tombol">Tiket yang saya beli</h5>
@foreach($riwayat as $t)<a class="kartu tombol text-decoration-none text-reset" href="/tiket-saya?kode={{ $t->kode }}"><div><b>{{ $t->kode }}</b><br>{{ $t->asal }} ke {{ $t->tujuan }}, {{ date('d M Y H:i',strtotime($t->waktu_berangkat)) }}</div><span>{{ str_replace('_',' ',$t->status) }}</span></a>@endforeach
@elseif(auth()->check() && !$b)<p>Belum ada tiket yang dibeli.</p>@endif
@endsection
