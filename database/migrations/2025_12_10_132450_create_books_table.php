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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // Название книги
            $table->string('type');                  // Повесть / роман / рассказ
            $table->string('slug')->unique();        // ice-fire, picnic...
            $table->string('cover_path');            // storage path, например covers/ice_fire.jpg
            $table->text('short_description');       // то, что на карточке
            $table->text('full_description');        // то, что в модалке / show
            $table->date('published_at')->nullable();// пример поля с датой
            $table->softDeletes();                   // для Soft Deletes
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
