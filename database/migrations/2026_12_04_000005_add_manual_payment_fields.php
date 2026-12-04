<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->after('reference');
            $table->timestamp('customer_confirmed_at')->nullable()->after('proof_path');
            $table->timestamp('reviewed_at')->nullable()->after('paid_at');
            $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')->constrained('users')->nullOnDelete();
        });

        // The step-by-step checkout only asks for name, phone and address; e-mail becomes optional.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['proof_path', 'customer_confirmed_at', 'reviewed_at']);
        });
    }
};
