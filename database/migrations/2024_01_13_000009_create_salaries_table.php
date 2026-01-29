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
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->string('employee_name', 100);
            $table->string('position', 100)->nullable();
            $table->integer('month'); // 1-12
            $table->integer('year');
            $table->float('base_salary', 12, 2);
            $table->float('bonus', 12, 2)->default(0);
            $table->float('deductions', 12, 2)->default(0);
            $table->float('total_salary', 12, 2);
            $table->date('paid_date')->nullable();
            $table->enum('status', ['belum_dibayar', 'dibayar'])->default('belum_dibayar');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
