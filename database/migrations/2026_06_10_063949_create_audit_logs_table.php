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
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_name')->nullable();   // snapshot of name at time of action
            $table->string('user_role')->nullable();
            $table->string('action');                  // e.g. "Created Complaint"
            $table->string('module');                  // e.g. "Complaints"
            $table->string('model_type')->nullable();  // e.g. "App\Models\Complaint"
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description')->nullable();   // human-readable detail
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('performed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
