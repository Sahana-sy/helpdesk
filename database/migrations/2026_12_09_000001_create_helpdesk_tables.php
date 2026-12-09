<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('helpdesk_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('status', 20);
            $table->string('assigned_to', 30)->nullable();
        });

        Schema::create('helpdesk_activity', function (Blueprint $table) {
            $table->id();
            $table->dateTime('time');
            $table->string('user', 30);
            $table->string('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helpdesk_activity');
        Schema::dropIfExists('helpdesk_tickets');
    }
};
