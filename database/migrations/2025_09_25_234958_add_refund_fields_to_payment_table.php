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
        Schema::table('Payment', function (Blueprint $table) {
            $table->string('refund_reason')->nullable()->after('paid_at');
            $table->decimal('refund_amount', 10, 2)->nullable()->after('refund_reason');
            $table->timestamp('refunded_at')->nullable()->after('refund_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Payment', function (Blueprint $table) {
            $table->dropColumn(['refund_reason', 'refund_amount', 'refunded_at']);
        });
    }
};
