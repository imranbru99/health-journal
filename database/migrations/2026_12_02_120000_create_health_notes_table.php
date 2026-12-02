<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_notes', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('symptom');
            $table->text('felt')->nullable();
            $table->boolean('private')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_notes');
    }
};
