@extends('layout') @section('isi')
<h2>Dashboard {{ session('role') }}</h2>
<p>{{ $booking->count() }} pesanan, pendapatan Rp{{ number_format($pendapatan,0,',','.') }}</p>
<form method="post" action="/admin/logout">@csrf<button class="btn btn-sm btn-outline-secondary">Keluar</button></form>
@if(in_array(session('role'),['keuangan','super']))
<h4 class="mt-4">Pembayaran</h4><table class="table">@foreach($booking as $b)<tr><td><a href="/tiket-saya?kode={{ $b->kode }}">{{ $b->kode }}</a></td><td>{{ $b->status }}</td><td>@if($b->status=='menunggu_verifikasi')<form method="post" action="/admin/verifikasi/{{ $b->id }}">@csrf<button class="btn btn-sm btn-success">Verifikasi</button></form>@endif</td></tr>@endforeach</table>
@endif
@if(in_array(session('role'),['operasional','super']))
<h4 class="mt-4">Jadwal</h4><form method="post" action="/admin/jadwal" class="row g-2">@csrf
<div class="col-md-3"><select name="route_id" class="form-select">@foreach($rute as $r)<option value="{{ $r->id }}">{{ $r->asal }} ke {{ $r->tujuan }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="vehicle_id" class="form-select">@foreach($armada as $v)<option value="{{ $v->id }}">{{ $v->nama }}</option>@endforeach</select></div>
<div class="col-md-2"><input type="datetime-local" name="waktu_berangkat" class="form-control" title="Berangkat" required></div>
<div class="col-md-2"><input type="datetime-local" name="waktu_tiba" class="form-control" title="Tiba" required></div>
<div class="col-md-2"><input type="number" name="harga" class="form-control" placeholder="Harga" required></div>
<div class="col-md-1"><button class="btn btn-primer">Tambah</button></div></form>
<div class="table-responsive"><table class="table mt-2">@foreach($jadwal as $j)<tr><td>{{ $j->asal }} ke {{ $j->tujuan }}</td><td>{{ $j->waktu_berangkat }}</td><td><form method="post" action="/admin/jadwal/{{ $j->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>@endforeach</table></div>
@endif
@endsection
