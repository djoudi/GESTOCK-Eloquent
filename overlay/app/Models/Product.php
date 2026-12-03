<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $guarded = [];
 public function category() { return $this->belongsTo(Category::class); }
 public function suppliers() { return $this->belongsToMany(Supplier::class)->withPivot('purchase_price', 'delivery_days')->withTimestamps(); }
 public function stocks() { return $this->hasMany(Stock::class); }
 public function movements() { return $this->hasMany(StockMovement::class); }
 public function documents() { return $this->morphMany(Document::class, 'documentable'); }
 public function image() { return $this->morphOne(Image::class, 'imageable'); }
 public function tags() { return $this->morphToMany(Tag::class, 'taggable'); }
}
