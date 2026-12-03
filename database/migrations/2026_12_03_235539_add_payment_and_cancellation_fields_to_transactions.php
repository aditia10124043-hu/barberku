<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('paid_amount')->default(0)->after('total');
            $table->unsignedBigInteger('change_amount')->default(0)->after('paid_amount');

            $table->string('status', 20)->default('completed')->after('payment_method');
            $table->text('haircut_notes')->nullable()->after('paid_at');

            $table->timestamp('cancelled_at')->nullable()->after('haircut_notes');
            $table->foreignId('cancelled_by')
                ->nullable()
                ->after('cancelled_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->text('cancellation_reason')->nullable()->after('cancelled_by');
        });

        // Pertahankan nilai pembayaran transaksi lama.
        DB::table('transactions')->update([
            'paid_amount' => DB::raw('total'),
            'change_amount' => 0,
            'status' => 'completed',
        ]);

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->string('service_name_snapshot')->nullable()->after('service_id');
        });

        // Simpan nama layanan saat transaksi lama dibuat.
        DB::table('transaction_items')
            ->join('services', 'transaction_items.service_id', '=', 'services.id')
            ->update([
                'transaction_items.service_name_snapshot' => DB::raw('services.name'),
            ]);
    }

    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn('service_name_snapshot');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['cancelled_by']);

            $table->dropColumn([
                'paid_amount',
                'change_amount',
                'status',
                'haircut_notes',
                'cancelled_at',
                'cancelled_by',
                'cancellation_reason',
            ]);
        });
    }
};