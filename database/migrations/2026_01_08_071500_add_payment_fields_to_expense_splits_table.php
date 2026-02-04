 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('expense_splits', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false)->after('share_amount');
            $table->string('payment_method', 50)->nullable()->after('is_paid');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->foreignId('paid_to')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('expense_splits', function (Blueprint $table) {
            $table->dropForeign(['paid_to']);
            $table->dropColumn(['is_paid', 'payment_method', 'paid_at', 'paid_to']);
        });
    }
};
