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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('seller_id')->constrained('users')->onDelete('cascade'); // Pastikan ini 'seller_id'
        $table->foreignId('category_id')->nullable()->constrained('product_categories')->onDelete('set null');
        $table->string('title'); // Pastikan ini 'title'
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->decimal('rating', 3, 2)->default(0.00);
        $table->string('thumbnail')->nullable();
        $table->string('file_path');
        $table->unsignedInteger('download_count')->default(0);
        $table->string('status')->default('active');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
