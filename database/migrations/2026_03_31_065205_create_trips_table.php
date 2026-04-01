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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title'); // Название путешествия
            $table->string('destination'); // Город/Страна назначения
            $table->string('country'); // Страна
            $table->string('city'); // Город
            $table->date('start_date'); // Дата начала
            $table->date('end_date'); // Дата окончания
            $table->text('description')->nullable(); // Описание/план
            $table->text('packing_list')->nullable(); // Что взять (можно хранить JSON)
            $table->text('places_to_visit')->nullable(); // Куда сходить (JSON)
            $table->string('category'); // Категория: отдых, приключения, бизнес, романтика, семья
            $table->string('budget')->nullable(); // Бюджет
            $table->string('accommodation')->nullable(); // Где остановится
            $table->text('notes')->nullable(); // Дополнительные заметки
            $table->string('status')->default('planning'); // planning, active, completed, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
