<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('expense_splits', function (Blueprint $table) {
        $table->id();

        $table->foreignId('expense_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->decimal('share_amount', 10, 2);
    });
}

public function down()
{
    Schema::dropIfExists('expense_splits');
}

};
