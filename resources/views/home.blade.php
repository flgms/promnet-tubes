@extends('layout') @section('isi')
<section class="hero"><h1>Mau ke mana?</h1><p>Pilih kota dan tanggal. Kota belum ada? Ketik saja, langsung ditambahkan.</p>
<form method="post" action="/cari" class="cari">@csrf
@foreach(['asal'=>'Dari','tujuan'=>'Ke'] as $n=>$l)
<label>{{ $l }}<input name="{{ $n }}" list="kota" required maxlength="50" placeholder="Nama kota" value="{{ old($n, $stasiun->firstWhere('id', request($n))?->nama) }}"></label>
@endforeach
<label>Tanggal<input type="date" name="tanggal" required min="{{ date('Y-m-d') }}" value="{{ request('tanggal', date('Y-m-d', strtotime('+1 day'))) }}"></label>
<button class="btn btn-aksen">Cari tiket</button>
<datalist id="kota">@foreach($stasiun->sortBy('nama') as $s)<option value="{{ $s->nama }}">@endforeach</datalist></form></section>
@if(request('asal'))
@forelse($jadwal as $j)
<div class="kartu"><div><h5>{{ date('H:i',strtotime($j->waktu_berangkat)) }} &rarr; {{ date('H:i',strtotime($j->waktu_tiba)) }}</h5>{{ $j->asal }} ke {{ $j->tujuan }} &middot; {{ $j->armada }} &middot; sisa {{ $j->sisa }} kursi</div>
<div class="text-end"><h5>Rp{{ number_format($j->harga,0,',','.') }}</h5><a class="btn btn-primer" href="/pesan/{{ $j->id }}">Pilih</a></div></div>
@empty <p class="text-center">Tidak ada keberangkatan tersisa. Coba tanggal lain.</p> @endforelse
@endif
@endsection