<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('unban_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('alasan_user');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');

            $table->text('alasan_admin')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('users');

            $table->boolean('notified')->default(false);
            $table->timestamp('diproses_pada')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unban_requests');
    }
};
