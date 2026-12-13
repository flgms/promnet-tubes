2026 12 13 000000 add user to bookings
· PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('bookings', fn(Blueprint $t) => $t->foreignId('user_id')->nullable()->constrained());
  }
  public function down(): void
  {
    Schema::table('bookings', fn(Blueprint $t) => $t->dropConstrainedForeignId('user_id'));
  }
};
