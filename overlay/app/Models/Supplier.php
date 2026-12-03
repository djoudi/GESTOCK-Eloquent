<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Supplier extends Model {
 protected $guarded = [];
 public function products() { return $this->belongsToMany(Product::class)->withPivot('purchase_price', 'delivery_days')->withTimestamps(); }
 public function documents() { return $this->morphMany(Document::class, 'documentable'); }
 public function image() { return $this->morphOne(Image::class, 'imageable'); }
 public function tags() { return $this->morphToMany(Tag::class, 'taggable'); }
}
