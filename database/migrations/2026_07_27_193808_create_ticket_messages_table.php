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
        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();

            // Ticket
            $table->foreignId('ticket_id')
                ->constrained()
                ->cascadeOnDelete();

            // Sender
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Message Type
            $table->enum('type', [
                'text',
                'voice',
                'image',
                'file',
            ])->default('text');

            // Text Message
            $table->longText('message')->nullable();

            // File / Voice / Image Path
            $table->string('attachment')->nullable();

            // Read Status
            $table->boolean('seen')->default(false);

            $table->timestamps();

            // Indexes
            $table->index('seen');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
    }
};