<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom role sudah tersedia di tabel users.
    }

    public function down(): void
    {
        // Tidak menghapus kolom role yang sudah ada.
    }
};