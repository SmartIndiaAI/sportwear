<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->enum('offer_type', ['discount', 'bundle'])->default('discount')->after('is_active');
            $table->integer('bundle_qty')->nullable()->after('discount_value');
            $table->decimal('bundle_price', 12, 2)->nullable()->after('bundle_qty');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['offer_type', 'bundle_qty', 'bundle_price']);
        });
    }
};
