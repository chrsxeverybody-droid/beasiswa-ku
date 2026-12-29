
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('beasiswa_id')
                ->constrained('beasiswas')
                ->cascadeOnDelete();

            $table->decimal('ipk', 3, 2);
            $table->integer('semester');
            $table->text('motivasi');

            $table->enum('status', [
                'Menunggu verifikasi',
                'Sedang diverifikasi',
                'Perlu perbaikan dokumen',
                'Terverifikasi',
                'Ditolak'
            ])->default('Menunggu verifikasi');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
