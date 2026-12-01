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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'ticket_pax')) {
                $table->unsignedSmallInteger('ticket_pax')->default(1)->nullable()->after('product_type');
            }
        });

        Schema::table('product_variant_values', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variant_values', 'ticket_pax')) {
                $table->unsignedSmallInteger('ticket_pax')->default(1)->nullable()->after('stock');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'ticket_pax')) {
                $table->unsignedSmallInteger('ticket_pax')->default(1)->nullable()->after('qty');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'ticket_pax')) {
                $table->dropColumn('ticket_pax');
            }
        });

        Schema::table('product_variant_values', function (Blueprint $table) {
            if (Schema::hasColumn('product_variant_values', 'ticket_pax')) {
                $table->dropColumn('ticket_pax');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'ticket_pax')) {
                $table->dropColumn('ticket_pax');
            }
        });
    }
};
