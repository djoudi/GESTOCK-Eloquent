<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
Schema::create('categories', function(Blueprint $t) { $t->id(); $t->string('name'); $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete(); $t->timestamps(); });
Schema::create('products', function(Blueprint $t) { $t->id(); $t->string('name'); $t->foreignId('category_id')->constrained()->restrictOnDelete(); $t->boolean('active')->default(true); $t->timestamps(); });
Schema::create('suppliers', function(Blueprint $t) { $t->id(); $t->string('name'); $t->timestamps(); });
Schema::create('warehouses', function(Blueprint $t) { $t->id(); $t->string('name'); $t->timestamps(); });
Schema::create('profiles', function(Blueprint $t) { $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); $t->string('phone'); $t->timestamps(); });
Schema::create('product_supplier', function(Blueprint $t) { $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->foreignId('supplier_id')->constrained()->cascadeOnDelete(); $t->decimal('purchase_price',12,2); $t->unsignedInteger('delivery_days'); $t->unique(['product_id','supplier_id']); $t->timestamps(); });
Schema::create('stocks', function(Blueprint $t) { $t->id(); $t->foreignId('product_id')->constrained(); $t->foreignId('warehouse_id')->constrained(); $t->integer('quantity'); $t->integer('minimum_quantity')->default(0); $t->unique(['product_id','warehouse_id']); $t->timestamps(); });
Schema::create('stock_movements', function(Blueprint $t) { $t->id(); $t->foreignId('product_id')->constrained(); $t->foreignId('warehouse_id')->constrained(); $t->integer('quantity'); $t->timestamps(); });
Schema::create('documents', function(Blueprint $t) { $t->id(); $t->string('name'); $t->morphs('documentable'); $t->timestamps(); });
Schema::create('images', function(Blueprint $t) { $t->id(); $t->string('path'); $t->morphs('imageable'); $t->unique(['imageable_type','imageable_id']); $t->timestamps(); });
Schema::create('tags', function(Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->timestamps(); });
Schema::create('taggables', function(Blueprint $t) { $t->id(); $t->foreignId('tag_id')->constrained()->cascadeOnDelete(); $t->morphs('taggable'); $t->unique(['tag_id','taggable_type','taggable_id']); $t->timestamps(); });
 }
 public function down(): void {
Schema::dropIfExists('taggables');
Schema::dropIfExists('tags');
Schema::dropIfExists('images');
Schema::dropIfExists('documents');
Schema::dropIfExists('stock_movements');
Schema::dropIfExists('stocks');
Schema::dropIfExists('product_supplier');
Schema::dropIfExists('profiles');
Schema::dropIfExists('warehouses');
Schema::dropIfExists('suppliers');
Schema::dropIfExists('products');
Schema::dropIfExists('categories');
 }
};
