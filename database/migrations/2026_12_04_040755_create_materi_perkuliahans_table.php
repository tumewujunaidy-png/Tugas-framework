
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_perkuliahans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliahs')
                ->cascadeOnDelete();

            $table->foreignId('dosen_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file_materi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_perkuliahans');
    }
};
