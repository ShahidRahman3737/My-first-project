<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->string('serial_no')->nullable();
            $table->string('name');      // نام
            $table->string('phone')->nullable(); // فون نمبر

            // Measurements
              $table->string('cloth_length')->nullable(); // قمیص لمبائی
              $table->string('sleeve')->nullable();       // بازو
              $table->string('chest')->nullable();        // چھاتی
              $table->string('waist')->nullable();        // تیرا
              $table->string('hip')->nullable();          // گلہ
              $table->string('shoulder')->nullable();     // کمر
              $table->string('bottom_width')->nullable(); // گھیرا
              $table->string('trouser')->nullable();      // شلوار
              $table->string('cuff')->nullable();         // پائنچہ

               // ✅ new fields
              $table->string('front')->nullable();        // فرنٹ
              $table->string('side')->nullable();         // سائیڈ
              $table->string('collar_band')->nullable();  // کلر/بین
              $table->string('cuffs')->nullable();        // کف
              $table->string('shalwar_extra')->nullable();// شلوار (اضافی)
              $table->string('plate')->nullable();        // پلیٹ

            $table->text('notes')->nullable();          // نوٹس
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('measurements');
    }
};
