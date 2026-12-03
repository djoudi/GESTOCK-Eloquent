<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\{Product,Category,User,Document,Tag,Supplier};
use Illuminate\Http\Request;
Route::get('/', function(){
 DB::enableQueryLog(); DB::flushQueryLog();
 foreach(Product::all() as $p) { $p->category->name; }
 $lazy=count(DB::getQueryLog()); DB::flushQueryLog();
 $products=Product::with('category')->get(); foreach($products as $p) { $p->category->name; }
 $eager=count(DB::getQueryLog()); DB::disableQueryLog();
 return view('lab',['lazy'=>$lazy,'eager'=>$eager,'products'=>Product::with(['category','suppliers','stocks.warehouse','documents','image','tags'])->withSum('stocks','quantity')->get(),'categories'=>Category::with(['children','movements'])->withCount('products')->get(),'users'=>User::with('profile')->get(),'documents'=>Document::with('documentable')->get(),'tags'=>Tag::with(['products','suppliers'])->get(),'suppliers'=>Supplier::all()]);
});
Route::post('/link',function(Request $request){
 $d=$request->validate(['product_id'=>'required|exists:products,id','supplier_id'=>'required|exists:suppliers,id','purchase_price'=>'required|numeric|min:0|max:9999999999','delivery_days'=>'required|integer|min:0|max:365']);
 Product::findOrFail($d['product_id'])->suppliers()->syncWithoutDetaching([$d['supplier_id']=>['purchase_price'=>$d['purchase_price'],'delivery_days'=>$d['delivery_days']]]);
 return redirect('/');
});
