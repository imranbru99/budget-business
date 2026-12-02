<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_budgets', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('month');
            $table->decimal('cap', 12, 2)->default(0);
            $table->decimal('actual', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_budgets');
    }
};
