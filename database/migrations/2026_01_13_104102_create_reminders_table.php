<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('title'); // Hatırlatma başlığı (örn: Davlumbaz Temizliği)
            $table->text('description')->nullable(); // Açıklama
            $table->date('last_service_date'); // Son yapılan temizlik tarihi
            $table->date('next_service_date'); // Sonraki temizlik tarihi
            $table->integer('frequency_months')->default(2); // Kaç ayda bir tekrarlanacak
            $table->integer('reminder_days_before')->default(7); // Kaç gün önce hatırlat
            $table->enum('status', ['pending', 'completed', 'overdue'])->default('pending');
            $table->boolean('is_notified')->default(false); // Bildirim gönderildi mi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
