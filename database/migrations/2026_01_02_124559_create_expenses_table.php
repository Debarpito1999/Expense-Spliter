<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('group_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->foreignId('paid_by')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->decimal('amount', 10, 2);
        $table->string('category', 50)->nullable();
        $table->text('description')->nullable();
        $table->date('expense_date');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('expenses');
}

};
