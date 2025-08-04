<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status');
            $table->unsignedInteger('view_count')->default(0)->after('is_featured');
            $table->string('meta_title')->nullable()->after('view_count');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');

            if (Schema::hasColumn('products', 'description')) {
                $table->dropColumn('description');
            }
            
            $columnsToDrop = ['sku', 'price', 'sale_price', 'stock', 'low_stock_amount'];
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columnsToDropSafely = [
                'is_featured',
                'view_count',
                'meta_title',
                'meta_description',
                'meta_keywords'
            ];
            foreach ($columnsToDropSafely as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->nullable();
            }
            if (!Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 15, 2)->default(0);
            }
            if (!Schema::hasColumn('products', 'sale_price')) {
                $table->decimal('sale_price', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'stock')) {
                $table->unsignedInteger('stock')->default(0);
            }
            if (!Schema::hasColumn('products', 'low_stock_amount')) {
                $table->unsignedInteger('low_stock_amount')->nullable();
            }
        });
    }
};