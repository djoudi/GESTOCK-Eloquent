<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,Category,Product,Supplier,Warehouse,Tag};
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
 $u=User::create(['name'=>'Agent','email'=>'agent@example.test','password'=>Hash::make('LabOnly123!')]);
 $u->profile()->create(['phone'=>'0550000000']);
 $c=Category::create(['name'=>'Protection']);
 $c->children()->create(['name'=>'Casques']);
 Category::create(['name'=>'Vide']);
 $s=Supplier::create(['name'=>'Fournisseur A']);
 $s2=Supplier::create(['name'=>'Fournisseur B']);
 $w=Warehouse::create(['name'=>'Alger']);
 $w2=Warehouse::create(['name'=>'Oran']);
 $tag=Tag::create(['name'=>'Prioritaire']);
 foreach (['Casque','Gants','Bottes'] as $name) {
 $p=$c->products()->create(['name'=>$name]);
 $p->suppliers()->attach($s->id,['purchase_price'=>5000,'delivery_days'=>3]);
 $p->suppliers()->attach($s2->id,['purchase_price'=>6000,'delivery_days'=>2]);
 $p->stocks()->create(['warehouse_id'=>$w->id,'quantity'=>100,'minimum_quantity'=>20]);
 $p->stocks()->create(['warehouse_id'=>$w2->id,'quantity'=>50,'minimum_quantity'=>20]);
 $p->movements()->create(['warehouse_id'=>$w->id,'quantity'=>100]);
 $p->documents()->create(['name'=>'Fiche technique']);
 $p->image()->create(['path'=>'demo.png']);
 $p->tags()->attach($tag);
 }
 $s->documents()->create(['name'=>'Contrat']); $s->tags()->attach($tag);
 }
}
