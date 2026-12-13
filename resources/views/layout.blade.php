<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>TiketKu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@500;700&display=swap" rel="stylesheet">
<link href="/app.css" rel="stylesheet"></head><body>
<nav class="bar"><a href="/"><b>TiketKu</b></a><span><a href="/jadwal">Jadwal</a> <a href="/tiket-saya">Tiket Saya</a>
@auth <form method="post" action="/keluar" class="d-inline">@csrf<button class="btn btn-link p-0 ms-3">Keluar ({{ auth()->user()->name }})</button></form>
@else <a href="/masuk">Masuk / Daftar</a> @endauth</span></nav>
<main class="container py-4">
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('isi')
</main><script src="/app.js"></script></body></html>