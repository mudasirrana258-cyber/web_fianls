<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // Tracks which user performed the action (nullable for system actions)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action'); // e.g., 'Created', 'Updated', 'Deleted'
            $table->text('details');  // Description of what changed
            $table->timestamps();     // Provides the created_at timestamp
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
