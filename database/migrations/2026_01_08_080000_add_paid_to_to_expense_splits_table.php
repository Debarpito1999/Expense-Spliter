<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('expense_splits', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('expense_splits', 'paid_to')) {
                $table->foreignId('paid_to')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('expense_splits', function (Blueprint $table) {
            if (Schema::hasColumn('expense_splits', 'paid_to')) {
                $table->dropForeign(['paid_to']);
                $table->dropColumn('paid_to');
            }
        });
    }
};
