@extends('layout') @section('isi')
<h2>{{ $j->asal }} ke {{ $j->tujuan }}</h2><p>Pilih maksimal 4 kursi.</p>
<form method="post" id="pesan" data-harga="{{ $j->harga }}">@csrf
<div class="denah">@foreach($kursi as $k)<label><input type="checkbox" name="kursi[]" value="{{ $k->id }}" data-no="{{ $k->nomor }}" @disabled($k->terisi)><span>{{ $k->nomor }}</span></label>@endforeach</div>
<div id="penumpang"></div>
<input name="hp" class="form-control mb-2" placeholder="Nomor HP" required>
<p>Total: <b id="total">Rp0</b></p><button class="btn btn-aksen" id="lanjut" disabled>Buat pesanan</button></form>
@endsection