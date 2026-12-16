
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('shipping_courier')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'postal_code',
                'shipping_courier',
                'shipping_cost',
            ]);
        });
    }
};
