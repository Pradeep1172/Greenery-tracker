<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('location_name');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->foreignId('tree_type_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('trees_count')->default(1);
            $table->date('planting_date');
            $table->time('planting_time')->nullable();
            $table->enum('status', ['published', 'cancelled', 'completed'])->default('published');
            $table->unsignedInteger('max_participants')->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['city', 'state']);
            $table->index('planting_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantation_events');
    }
};
