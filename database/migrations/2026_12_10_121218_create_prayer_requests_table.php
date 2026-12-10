<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // The person submitting
            $table->string('email')->nullable(); // Optional for follow-up
            $table->text('request'); // The prayer request itself
            $table->enum('status', ['pending', 'approved', 'answered'])->default('pending');
            $table->integer('prayer_count')->default(0); // How many people clicked "I prayed"
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};
