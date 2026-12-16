
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi kategori
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            // Informasi produk
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Harga dan stok
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);

            // Gambar produk
            $table->string('image')->nullable();

            // Status produk
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
