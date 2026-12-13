<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint as B;
use Illuminate\Support\Facades\Schema as S;

return new class extends Migration {
  public function up(): void
  {
    S::create('admins', function (B $t) {
      $t->id();
      $t->string('nama');
      $t->string('email')->unique();
      $t->string('password');
      $t->string('role');
    });
    S::create('stations', function (B $t) {
      $t->id();
      $t->string('nama');
    });
    S::create('vehicles', function (B $t) {
      $t->id();
      $t->string('nama');
      $t->string('tipe');
      $t->unsignedInteger('kapasitas');
    });
    S::create('routes', function (B $t) {
      $t->id();
      $t->foreignId('origin_station_id')->constrained('stations');
      $t->foreignId('destination_station_id')->constrained('stations');
    });
    S::create('schedules', function (B $t) {
      $t->id();
      $t->foreignId('route_id')->constrained();
      $t->foreignId('vehicle_id')->constrained();
      $t->dateTime('waktu_berangkat');
      $t->dateTime('waktu_tiba');
      $t->unsignedInteger('harga');
    });
    S::create('seats', function (B $t) {
      $t->id();
      $t->foreignId('schedule_id')->constrained()->cascadeOnDelete();
      $t->unsignedInteger('nomor');
      $t->boolean('terisi')->default(false);
      $t->unique(['schedule_id', 'nomor']);
    });
    S::create('bookings', function (B $t) {
      $t->id();
      $t->foreignId('schedule_id')->constrained();
      $t->string('kode')->unique();
      $t->string('hp');
      $t->unsignedInteger('total');
      $t->string('status')->default('menunggu_bayar');
      $t->timestamps();
    });
    S::create('booking_passengers', function (B $t) {
      $t->id();
      $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
      $t->foreignId('seat_id')->constrained();
      $t->string('nama');
    });
  }
  public function down(): void
  {
    foreach (['booking_passengers', 'bookings', 'seats', 'schedules', 'routes', 'vehicles', 'stations', 'admins'] as $n) S::dropIfExists($n);
  }
};
