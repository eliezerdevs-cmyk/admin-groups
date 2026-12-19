<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revivals', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('group_church');
            $table->unsignedSmallInteger('age');
            $table->string('minister');
            $table->string('emergency_number');
            $table->boolean('confirmed')->default(false);
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revivals');
    }
};
