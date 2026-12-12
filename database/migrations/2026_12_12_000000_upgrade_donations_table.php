<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('donations')) {
            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->string('email', 64)->nullable()->change();
            $table->string('phone', 20)->nullable()->change();

            if (! Schema::hasColumn('donations', 'method')) {
                $table->string('method', 20)->default('payu')->after('reference')->index();
            }
            if (! Schema::hasColumn('donations', 'status')) {
                $table->string('status', 20)->default('pending')->after('method')->index();
            }
            if (! Schema::hasColumn('donations', 'receipt_code')) {
                $table->string('receipt_code', 64)->nullable()->after('amount');
            }
            if (! Schema::hasColumn('donations', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('message');
            }
            if (! Schema::hasColumn('donations', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('admin_notes');
            }
            if (! Schema::hasColumn('donations', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('donations')) {
            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            $dropColumns = array_values(array_filter([
                'method',
                'status',
                'receipt_code',
                'admin_notes',
                'verified_at',
                'verified_by',
            ], fn (string $col) => Schema::hasColumn('donations', $col)));

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
