<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usage_events', function (Blueprint $table) {
            $table->id();
            $table->date('day')->index();
            $table->uuid('visitor');
            $table->string('source', 24);
            $table->boolean('registered');
            $table->string('event', 16);
            $table->string('tool', 80)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usage_events');
    }
};
