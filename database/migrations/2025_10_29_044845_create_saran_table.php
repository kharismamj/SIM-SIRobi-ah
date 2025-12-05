<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('saran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama')->nullable();
            $table->string('email')->nullable();
            $table->string('judul');
            $table->text('isi');
            $table->enum('status', ['Baru', 'Dibaca', 'Dijawab'])->default('Baru');
            $table->text('balasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saran');
    }
};










