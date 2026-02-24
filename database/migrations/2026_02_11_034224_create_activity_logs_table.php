<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('action'); // 'add_violation', 'delete_violation'
            $table->text('description');
            $table->string('subject_type')->nullable(); // e.g. 'App\Models\Student'
            $table->unsignedBigInteger('subject_id')->nullable(); // e.g. student id
            $table->json('properties')->nullable(); // snapshot of relevant data
            $table->timestamps();

            $table->index(['action']);
            $table->index(['subject_type', 'subject_id']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
