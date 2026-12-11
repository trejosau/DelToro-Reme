<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('profile')->nullable();
            $table->json('permissions')->nullable();
        });
        Schema::create('observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('request_id');
            $table->string('type');
            $table->date('day');
            $table->decimal('value', 8, 2);
            $table->string('unit');
            $table->string('source')->default('manual');
            $table->string('sport')->nullable();
            $table->timestamp('created_at');
            $table->unique(['user_id', 'request_id']);
            $table->index(['user_id', 'day']);
        });
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('week');
            $table->unsignedInteger('base_version');
            $table->string('profile_hash');
            $table->json('sessions');
            $table->string('origin');
            $table->string('status')->default('pending');
            $table->timestamp('expires_at');
        });
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('proposal_id')->constrained()->cascadeOnDelete();
            $table->date('week');
            $table->unsignedInteger('version');
            $table->unique(['user_id', 'week', 'version']);
        });
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->uuid('session_id');
            $table->date('day');
            $table->string('status');
            $table->string('difficulty')->nullable();
            $table->unique(['user_id', 'session_id']);
        });
        Schema::create('estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('inputs_hash');
            $table->json('result');
            $table->timestamp('created_at');
            $table->unique(['user_id', 'inputs_hash']);
        });
        Schema::create('fitpilot_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('event');
            $table->unsignedInteger('reference_id')->nullable();
            $table->string('version');
            $table->string('reason');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['fitpilot_events', 'estimates', 'workouts', 'plans', 'proposals', 'observations'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['profile', 'permissions']);
        });
    }
};
