# Corrections
## 1. One-to-one
```php
User::first()->profile;
```
ملف المستخدم
## 2. Inverse
```php
Profile::first()->user;
```
المستخدم المرتبط
## 3. One-to-many
```php
Category::where("name","Protection")->first()->products;
```
منتجات التصنيف
## 4. BelongsTo
```php
Product::first()->category;
```
تصنيف المنتج
## 5. Pivot
```php
Product::first()->suppliers->first()->pivot->purchase_price;
```
سعر العلاقة
## 6. Sum
```php
Product::first()->stocks()->sum("quantity");
```
مجموع 150
## 7. Through
```php
Category::where("name","Protection")->first()->movements;
```
ثلاث حركات
## 8. MorphMany
```php
Product::first()->documents;
```
وثائق المنتج
## 9. MorphTo
```php
Document::first()->documentable;
```
الكيان صاحب الوثيقة
## 10. MorphOne
```php
Product::first()->image;
```
الصورة
## 11. Tags
```php
Tag::first()->products;
```
ثلاثة منتجات
## 12. Hierarchy
```php
Category::where("name","Protection")->first()->children;
```
تصنيف فرعي
## 13. Eager
```php
Product::with("category")->get();
```
تحميل مسبق
## 14. Count
```php
Category::withCount("products")->get();
```
عدد المنتجات
## 15. Empty
```php
Category::doesntHave("products")->get();
```
تصنيفات فارغة
## 16. Filter
```php
Product::whereHas("suppliers",fn($q)=>$q->where("product_supplier.purchase_price","<",5500))->get();
```
تصفية المورد
## 17. Aggregate
```php
Product::withSum("stocks","quantity")->get();
```
مجموع المخزون
## 18. Nested
```php
Product::with("stocks.warehouse")->get();
```
علاقات متداخلة
## 19. Method
```php
Product::first()->suppliers()->count();
```
COUNT SQL
## 20. Property
```php
Product::first()->suppliers->count();
```
Collection count
