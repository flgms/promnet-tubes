@extends('layout') @section('isi')
<form method="post" class="kartu d-block mx-auto" style="max-width:360px">@csrf<h3>Login admin</h3>
<input name="email" type="email" class="form-control mb-2" placeholder="Email" required><input name="password" type="password" class="form-control mb-2" placeholder="Password" required><button class="btn btn-primer w-100">Masuk</button></form>
@endsection
