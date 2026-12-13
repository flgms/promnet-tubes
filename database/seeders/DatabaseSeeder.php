<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class DatabaseSeeder extends Seeder
{
  public function run(): void
  {
    foreach (['super', 'operasional', 'keuangan'] as $r)
      DB::table('admins')->insert(['nama' => ucfirst($r), 'email' => "$r@tiket.test", 'password' => Hash::make('password'), 'role' => $r]);
    $kota = 'Banda Aceh,Medan,Pematangsiantar,Padang,Bukittinggi,Pekanbaru,Jambi,Palembang,Bengkulu,Bandar Lampung,Serang,Tangerang,Jakarta,Depok,Bekasi,Bogor,Sukabumi,Cianjur,Bandung,Garut,Tasikmalaya,Cirebon,Tegal,Pekalongan,Semarang,Purwokerto,Cilacap,Magelang,Yogyakarta,Surakarta,Kudus,Madiun,Kediri,Surabaya,Malang,Jember,Banyuwangi,Denpasar,Mataram,Bima';
    foreach (explode(',', $kota) as $n) DB::table('stations')->insert(['nama' => $n]);
    DB::table('vehicles')->insert(['nama' => 'Bus Eksekutif', 'tipe' => 'bus', 'kapasitas' => 32]);
  }
}
