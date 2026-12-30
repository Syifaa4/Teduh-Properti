<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('city'); $t->unsignedInteger('total_units'); $t->timestamps();
        });
        Schema::create('rent_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('property_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->date('period_month')->index();
            $t->unsignedInteger('occupied_units');
            $t->unsignedBigInteger('rent_collected');
            $t->unsignedBigInteger('rent_outstanding');
            $t->enum('status', ['draft', 'final'])->default('draft')->index();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->unique(['property_id', 'period_month']);
        });
    }
    public function down(): void { Schema::dropIfExists('rent_reports'); Schema::dropIfExists('properties'); }
};
