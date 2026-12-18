<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->enum('prioritas', ['rendah','sedang','tinggi'])->default('sedang');
            $table->enum('status', ['baru','diproses','selesai','ditutup'])->default('baru');
            $table->dateTime('deadline_sla')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('prioritas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};