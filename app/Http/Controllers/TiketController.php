<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
  public static function jadwalQuery()
  {
    return DB::table('schedules as s')
      ->join('routes as r', 'r.id', '=', 's.route_id')
      ->join('stations as a', 'a.id', '=', 'r.origin_station_id')
      ->join('stations as b', 'b.id', '=', 'r.destination_station_id')
      ->join('vehicles as v', 'v.id', '=', 's.vehicle_id')
      ->select('s.*', 'a.nama as asal', 'b.nama as tujuan', 'v.nama as armada')
      ->selectSub(DB::table('seats')->whereColumn('schedule_id', 's.id')->where('terisi', false)->selectRaw('count(*)'), 'sisa');
  }
  public function home(Request $req)
  {
    $jadwal = self::jadwalQuery()->where('s.waktu_berangkat', '>', now())
      ->when($req->asal, fn($q, $v) => $q->where('a.id', $v))
      ->when($req->tujuan, fn($q, $v) => $q->where('b.id', $v))
      ->when($req->tanggal, fn($q, $v) => $q->whereDate('s.waktu_berangkat', $v))
      ->orderBy('s.waktu_berangkat')->get();
    return view('home', ['jadwal' => $jadwal, 'stasiun' => DB::table('stations')->get()]);
  }
  private function kota(string $nama): int
  {
    $nama = Str::title(Str::squish($nama));
    return DB::table('stations')->where('nama', $nama)->value('id') ?? DB::table('stations')->insertGetId(['nama' => $nama]);
  }
  public function cari(Request $req)
  {
    $aturan = ['required', 'string', 'max:50', "regex:/^[\pL .'-]+$/u"];
    $d = $req->validate(['asal' => $aturan, 'tujuan' => $aturan, 'tanggal' => 'required|date|after_or_equal:today|before_or_equal:+90 days']);
    $a = $this->kota($d['asal']);
    $b = $this->kota($d['tujuan']);
    if ($a === $b) return back()->withErrors(['tujuan' => 'Kota tujuan harus berbeda dengan kota asal.'])->withInput();
    $kunci = ['origin_station_id' => $a, 'destination_station_id' => $b];
    $rute = DB::table('routes')->where($kunci)->value('id') ?? DB::table('routes')->insertGetId($kunci);
    // Jadwal dibuat otomatis saat rute + tanggal pertama kali dicari (durasi & harga simulasi)
    if (!DB::table('schedules')->where('route_id', $rute)->whereDate('waktu_berangkat', $d['tanggal'])->exists()) {
      $durasi = 3 + crc32("$a-$b") % 8;
      foreach ([7, 13, 20] as $jam) {
        $w = Carbon::parse($d['tanggal'])->setTime($jam, 0);
        if ($w->isFuture()) AdminController::buatJadwal([
          'route_id' => $rute,
          'vehicle_id' => DB::table('vehicles')->value('id'),
          'waktu_berangkat' => $w,
          'waktu_tiba' => $w->copy()->addHours($durasi),
          'harga' => $durasi * 35000
        ]);
      }
    }
    return redirect("/jadwal?asal=$a&tujuan=$b&tanggal={$d['tanggal']}");
  }
  public function pilih($id)
  {
    $j = self::jadwalQuery()->where('s.id', $id)->where('s.waktu_berangkat', '>', now())->first();
    abort_unless($j, 404);
    return view('pilih', ['j' => $j, 'kursi' => DB::table('seats')->where('schedule_id', $id)->orderBy('nomor')->get()]);
  }
  public function pesan(Request $req, $id)
  {
    $d = $req->validate([
      'kursi' => 'required|array|max:4',
      'kursi.*' => 'integer|distinct',
      'nama' => 'required|array',
      'nama.*' => 'required|string|max:100',
      'hp' => 'required|string|max:20'
    ]);
    $kode = DB::transaction(function () use ($d, $id) {
      $j = DB::table('schedules')->where('id', $id)->where('waktu_berangkat', '>', now())->first();
      abort_unless($j, 404);
      // lockForUpdate: kursi dikunci agar tidak bisa dipesan dua orang sekaligus
      $seats = DB::table('seats')->where('schedule_id', $id)->whereIn('id', $d['kursi'])->where('terisi', false)->lockForUpdate()->get();
      if ($seats->count() !== count($d['kursi'])) throw ValidationException::withMessages(['kursi' => 'Kursi sudah diambil, pilih kursi lain.']);
      $kode = 'TK' . Str::upper(Str::random(8));
      $bid = DB::table('bookings')->insertGetId(['user_id' => Auth::id(), 'schedule_id' => $id, 'kode' => $kode, 'hp' => $d['hp'], 'total' => $j->harga * $seats->count(), 'created_at' => now(), 'updated_at' => now()]);
      foreach ($seats as $s) {
        abort_unless(isset($d['nama'][$s->id]), 422);
        DB::table('booking_passengers')->insert(['booking_id' => $bid, 'seat_id' => $s->id, 'nama' => $d['nama'][$s->id]]);
      }
      DB::table('seats')->whereIn('id', $d['kursi'])->update(['terisi' => true]);
      return $kode;
    });
    return redirect("/tiket-saya?kode=$kode");
  }
  public function tiket(Request $req)
  {
    $admin = session('role');
    if (!Auth::check() && !$admin) return redirect()->guest('/masuk');
    $b = DB::table('bookings')->where('kode', $req->kode)->when(!$admin, fn($q) => $q->where('user_id', Auth::id()))->first();
    $riwayat = DB::table('bookings as k')->join('schedules as s', 's.id', '=', 'k.schedule_id')
      ->join('routes as r', 'r.id', '=', 's.route_id')
      ->join('stations as a', 'a.id', '=', 'r.origin_station_id')
      ->join('stations as b', 'b.id', '=', 'r.destination_station_id')
      ->where('k.user_id', Auth::id())->orderByDesc('k.id')
      ->get(['k.kode', 'k.status', 's.waktu_berangkat', 'a.nama as asal', 'b.nama as tujuan']);
    return view('tiket', [
      'b' => $b,
      'riwayat' => $riwayat,
      'j' => $b ? self::jadwalQuery()->where('s.id', $b->schedule_id)->first() : null,
      'p' => $b ? DB::table('booking_passengers as p')->join('seats', 'seats.id', '=', 'p.seat_id')->where('booking_id', $b->id)->get(['p.nama', 'seats.nomor']) : []
    ]);
  }
  public function bayar($kode)
  {
    DB::table('bookings')->where('kode', $kode)->where('user_id', Auth::id())->where('status', 'menunggu_bayar')->update(['status' => 'menunggu_verifikasi']);
    return redirect("/tiket-saya?kode=$kode");
  }
}
