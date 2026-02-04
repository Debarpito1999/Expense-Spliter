<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('monthly_insights', function (Blueprint $table) {
            $table->id();
    
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
    
            $table->date('month');
            $table->decimal('total_spent', 10, 2)->nullable();
            $table->decimal('predicted_next_month', 10, 2)->nullable();
    
            $table->timestamps();
    
            $table->unique(['user_id', 'month']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('monthly_insights');
    }
    
};
