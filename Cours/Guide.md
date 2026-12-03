# Relations Eloquent
العلاقة تبدأ من قاعدة البيانات: المفتاح الخارجي يوجد في الطرف التابع. unique يفرض 1:1. جدول pivot يربط طرفين ويخزن خصائص العلاقة.
## Category
- `products()` : `hasMany(Product::class)`
- `parent()` : `belongsTo(Category::class, 'parent_id')`
- `children()` : `hasMany(Category::class, 'parent_id')`
- `movements()` : `hasManyThrough(StockMovement::class, Product::class)`
## Product
- `category()` : `belongsTo(Category::class)`
- `suppliers()` : `belongsToMany(Supplier::class)->withPivot('purchase_price', 'delivery_days')->withTimestamps()`
- `stocks()` : `hasMany(Stock::class)`
- `movements()` : `hasMany(StockMovement::class)`
- `documents()` : `morphMany(Document::class, 'documentable')`
- `image()` : `morphOne(Image::class, 'imageable')`
- `tags()` : `morphToMany(Tag::class, 'taggable')`
## Supplier
- `products()` : `belongsToMany(Product::class)->withPivot('purchase_price', 'delivery_days')->withTimestamps()`
- `documents()` : `morphMany(Document::class, 'documentable')`
- `image()` : `morphOne(Image::class, 'imageable')`
- `tags()` : `morphToMany(Tag::class, 'taggable')`
## Warehouse
- `stocks()` : `hasMany(Stock::class)`
## Stock
- `product()` : `belongsTo(Product::class)`
- `warehouse()` : `belongsTo(Warehouse::class)`
## StockMovement
- `product()` : `belongsTo(Product::class)`
- `warehouse()` : `belongsTo(Warehouse::class)`
## Profile
- `user()` : `belongsTo(User::class)`
## Document
- `documentable()` : `morphTo()`
## Image
- `imageable()` : `morphTo()`
## Tag
- `products()` : `morphedByMany(Product::class, 'taggable')`
- `suppliers()` : `morphedByMany(Supplier::class, 'taggable')`
## N+1
افتح الصفحة وقارن عدد الاستعلامات: 4 مقابل 2 مع 3 منتجات.
## Atelier
G1: équipements et affectations; G2: pièces et véhicules; G3: produits et lots. لكل مجموعة ERD ثم migrations ثم models ثم seeders ثم استعلامات.
