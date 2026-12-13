@extends('layout') @section('isi')
<form method="post" class="kartu d-block mx-auto" style="max-width:380px">@csrf
<h3>{{ $daftar ? 'Daftar' : 'Masuk' }}</h3>
@if($daftar)<input name="name" class="form-control mb-2" placeholder="Nama" value="{{ old('name') }}" required>@endif
<input name="email" type="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
<input name="password" type="password" class="form-control mb-2" placeholder="Password (minimal 8 karakter)" required>
@if($daftar)<input name="password_confirmation" type="password" class="form-control mb-2" placeholder="Ulangi password" required>@endif
<button class="btn btn-primer w-100">{{ $daftar ? 'Daftar' : 'Masuk' }}</button>
<p class="mt-3 mb-0 text-center">@if($daftar) Sudah punya akun? <a href="/masuk">Masuk</a> @else Belum punya akun? <a href="/daftar">Daftar</a> @endif</p></form>
@endsection