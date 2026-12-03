<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tag extends Model {
 protected $guarded = [];
 public function products() { return $this->morphedByMany(Product::class, 'taggable'); }
 public function suppliers() { return $this->morphedByMany(Supplier::class, 'taggable'); }
}
