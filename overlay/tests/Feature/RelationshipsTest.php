<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Product,Category,User,Document,Tag};
class RelationshipsTest extends TestCase {
 use RefreshDatabase;
 public function test_relations(): void {
 $this->seed(); $p=Product::firstOrFail();
 $this->assertEquals('Protection',$p->category->name);
 $this->assertCount(2,$p->suppliers);
 $this->assertEquals(150,$p->stocks()->sum('quantity'));
 $this->assertNotNull(User::firstOrFail()->profile);
 $this->assertCount(3,Category::where('name','Protection')->firstOrFail()->movements);
 $this->assertInstanceOf(Product::class,$p->documents()->firstOrFail()->documentable);
 $this->assertNotNull($p->image);
 $this->assertCount(3,Tag::firstOrFail()->products);
 $this->get('/')->assertOk()->assertSee('GESTOCK');
 $this->post('/link',['product_id'=>$p->id,'supplier_id'=>$p->suppliers->first()->id,'purchase_price'=>123,'delivery_days'=>4])->assertRedirect('/');
 $this->assertEquals(123,$p->suppliers()->first()->pivot->purchase_price);
 }
}
