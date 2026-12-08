
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nomor_induk')) {
                $table->string('nomor_induk')->nullable();
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('mahasiswa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('users', 'nomor_induk')) {
                $columns[] = 'nomor_induk';
            }

            if (Schema::hasColumn('users', 'role')) {
                $columns[] = 'role';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
