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
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');                            // Product name
            $table->text('description');                       // Product details
            $table->decimal('price', 10, 2);                   // Regular price
            $table->decimal('sale_price', 10, 2)->nullable();  // extra: optional sale price
            $table->integer('stock')->default(0);
            $table->string('color')->nullable();               // extra: e.g. Rose Gold
            $table->unsignedInteger('pack_size')->nullable();  // extra: pieces per pack
            $table->string('occasions')->nullable();           // extra: stored like ",Birthday,Wedding,"
            $table->string('image')->nullable();               // uploaded photo path, e.g. products/abc.jpg
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
