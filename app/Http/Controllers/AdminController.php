<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};

class AdminController extends Controller
{
  private function cek(string $role)
  {
    abort_unless(in_array(session('role'), [$role, 'super']), 403);
  }
  public static function buatJadwal(array $d)
  {
    DB::transaction(function () use ($d) {
      $id = DB::table('schedules')->insertGetId($d);
      $n = DB::table('vehicles')->where('id', $d['vehicle_id'])->value('kapasitas');
      foreach (range(1, $n) as $i) DB::table('seats')->insert(['schedule_id' => $id, 'nomor' => $i]);
    });
  }
  public function form()
  {
    return view('admin.login');
  }
  public function login(Request $req)
  {
    $a = DB::table('admins')->where('email', $req->email)->first();
    if (!$a || !Hash::check((string)$req->password, $a->password)) return back()->withErrors('Email atau password salah.');
    $req->session()->regenerate();
    session(['role' => $a->role]);
    return redirect('/admin');
  }
  public function logout(Request $req)
  {
    $req->session()->invalidate();
    return redirect('/admin/login');
  }
  public function dashboard()
  {
    if (!session('role')) return redirect('/admin/login');
    return view('admin.dashboard', [
      'jadwal' => TiketController::jadwalQuery()->orderBy('s.waktu_berangkat')->get(),
      'booking' => DB::table('bookings')->latest()->get(),
      'pendapatan' => DB::table('bookings')->where('status', 'lunas')->sum('total'),
      'rute' => DB::table('routes as r')->join('stations as a', 'a.id', '=', 'r.origin_station_id')->join('stations as b', 'b.id', '=', 'r.destination_station_id')->get(['r.id', 'a.nama as asal', 'b.nama as tujuan']),
      'armada' => DB::table('vehicles')->get()
    ]);
  }
  public function tambah(Request $req)
  {
    $this->cek('operasional');
    self::buatJadwal($req->validate([
      'route_id' => 'required|exists:routes,id',
      'vehicle_id' => 'required|exists:vehicles,id',
      'waktu_berangkat' => 'required|date|after:now',
      'waktu_tiba' => 'required|date|after:waktu_berangkat',
      'harga' => 'required|integer|min:1'
    ]));
    return back();
  }
  public function hapus($id)
  {
    $this->cek('operasional');
    if (DB::table('bookings')->where('schedule_id', $id)->exists()) return back()->withErrors('Jadwal sudah punya pesanan.');
    DB::table('schedules')->where('id', $id)->delete();
    return back();
  }
  public function verifikasi($id)
  {
    $this->cek('keuangan');
    DB::table('bookings')->where('id', $id)->where('status', 'menunggu_verifikasi')->update(['status' => 'lunas']);
    return back();
  }
}
