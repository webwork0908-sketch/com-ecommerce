<?php
include 'include/header.php';
include 'include/db.php';

$categoryId = $_GET['id'] ?? 1; // fallback to Dresses

$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE status = 1 AND category_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$categoryId]);
$products = $stmt->fetchAll();
?>


    <!-- ==================== BREADCRUMB ==================== -->
    <div class="pt-20 md:pt-24 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm">
                <a href="#" class="text-gray-500 hover:text-rose-dark transition-colors">Home</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-3"></i>
                <a href="#" class="text-gray-500 hover:text-rose-dark transition-colors">Shop</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-3"></i>
                <span class="text-gray-900 font-medium">Dresses</span>
            </nav>
        </div>
    </div>

    <!-- ==================== PAGE HEADER ==================== -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <!-- Title & Count -->
                <div>
                    <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900">
                                        <?= htmlspecialchars($category['name']) ?>
                                    </h1>

                        <p class="text-gray-500 mt-2">Showing <span class="font-medium text-gray-700"><?= count($products) ?></span> results</p>

                </div>
                
                <!-- Sort & View Controls -->
                <div class="flex items-center gap-4">
                    <!-- Mobile Filter Button -->
                    <button id="mobile-filter-btn" class="lg:hidden flex items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-full text-sm font-medium hover:border-rose-dark hover:text-rose-dark transition-colors">
                        <i class="fas fa-sliders-h"></i>
                        Filters
                    </button>
                    
                    <!-- Sort Dropdown -->
                    <div class="relative">
                        <button id="sort-btn" class="flex items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-full text-sm font-medium hover:border-rose-dark transition-colors bg-white">
                            <span>Sort by:</span>
                            <span class="text-gray-900" id="sort-label">Featured</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                        
                        <!-- Sort Dropdown Menu -->
                        <div id="sort-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-30">
                            <button class="sort-option w-full px-4 py-2.5 text-left text-sm hover:bg-rose-light hover:text-rose-dark transition-colors" data-value="featured">Featured</button>
                            <button class="sort-option w-full px-4 py-2.5 text-left text-sm hover:bg-rose-light hover:text-rose-dark transition-colors" data-value="newest">Newest First</button>
                            <button class="sort-option w-full px-4 py-2.5 text-left text-sm hover:bg-rose-light hover:text-rose-dark transition-colors" data-value="popularity">Most Popular</button>
                            <button class="sort-option w-full px-4 py-2.5 text-left text-sm hover:bg-rose-light hover:text-rose-dark transition-colors" data-value="price-low">Price: Low to High</button>
                            <button class="sort-option w-full px-4 py-2.5 text-left text-sm hover:bg-rose-light hover:text-rose-dark transition-colors" data-value="price-high">Price: High to Low</button>
                        </div>
                    </div>
                    
                    <!-- View Toggle (Desktop) -->
                    <div class="hidden md:flex items-center border border-gray-200 rounded-full overflow-hidden">
                        <button class="view-toggle px-3 py-2 bg-gray-100 text-gray-700" data-cols="3">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-toggle px-3 py-2 text-gray-400 hover:text-gray-700 transition-colors" data-cols="4">
                            <i class="fas fa-th-large"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Active Filters Tags -->
            <div id="active-filters" class="flex flex-wrap items-center gap-2 mt-6">
                <span class="text-sm text-gray-500">Active Filters:</span>
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-rose-light text-rose-dark text-sm rounded-full">
                    Size: M
                    <button class="ml-1 hover:text-gray-900"><i class="fas fa-times text-xs"></i></button>
                </span>
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-rose-light text-rose-dark text-sm rounded-full">
                    Under $100
                    <button class="ml-1 hover:text-gray-900"><i class="fas fa-times text-xs"></i></button>
                </span>
                <button class="text-sm text-gray-500 hover:text-rose-dark underline ml-2">Clear All</button>
            </div>
        </div>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex gap-8">
            
            <!-- ==================== FILTER SIDEBAR (Desktop) ==================== -->
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-28 filter-sidebar max-h-[calc(100vh-8rem)] overflow-y-auto pr-4">
                    
                    <!-- Filter Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-display text-xl font-semibold text-gray-900">Filters</h2>
                        <button class="text-sm text-rose-dark hover:text-gray-900 transition-colors">Reset All</button>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="category-filter">
                            <h3 class="font-medium text-gray-900">Category</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="category-filter" class="mt-4 space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Maxi Dresses</span>
                                <span class="ml-auto text-xs text-gray-400">(42)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Mini Dresses</span>
                                <span class="ml-auto text-xs text-gray-400">(38)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Midi Dresses</span>
                                <span class="ml-auto text-xs text-gray-400">(28)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Cocktail Dresses</span>
                                <span class="ml-auto text-xs text-gray-400">(16)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Size Filter -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="size-filter">
                            <h3 class="font-medium text-gray-900">Size</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="size-filter" class="mt-4 flex flex-wrap gap-2">
                            <button class="size-btn px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">XS</button>
                            <button class="size-btn px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">S</button>
                            <button class="size-btn px-4 py-2 bg-rose-dark text-white border border-rose-dark rounded-lg text-sm">M</button>
                            <button class="size-btn px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">L</button>
                            <button class="size-btn px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">XL</button>
                            <button class="size-btn px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">XXL</button>
                        </div>
                    </div>
                    
                    <!-- Price Filter -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="price-filter">
                            <h3 class="font-medium text-gray-900">Price Range</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="price-filter" class="mt-4">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500 mb-1 block">Min</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                        <input type="number" value="0" min="0" max="500" class="w-full pl-7 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-rose-dark">
                                    </div>
                                </div>
                                <span class="text-gray-400 mt-5">—</span>
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500 mb-1 block">Max</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                        <input type="number" value="200" min="0" max="500" class="w-full pl-7 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-rose-dark">
                                    </div>
                                </div>
                            </div>
                            <div class="relative pt-2">
                                <input type="range" min="0" max="500" value="200" class="w-full">
                            </div>
                            <div class="flex justify-between text-xs text-gray-400 mt-2">
                                <span>$0</span>
                                <span>$500+</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Color Filter -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="color-filter">
                            <h3 class="font-medium text-gray-900">Color</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="color-filter" class="mt-4 flex flex-wrap gap-3">
                            <button class="color-swatch w-8 h-8 rounded-full bg-black border-2 border-gray-300 hover:border-gray-900 transition-colors relative" title="Black">
                                <span class="sr-only">Black</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-white border-2 border-gray-300 hover:border-gray-900 transition-colors relative" title="White">
                                <span class="sr-only">White</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-red-500 border-2 border-transparent hover:border-gray-900 transition-colors relative ring-2 ring-offset-2 ring-rose-dark" title="Red">
                                <i class="fas fa-check text-white text-xs absolute inset-0 flex items-center justify-center"></i>
                                <span class="sr-only">Red</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-pink-400 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Pink">
                                <span class="sr-only">Pink</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-blue-500 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Blue">
                                <span class="sr-only">Blue</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-green-500 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Green">
                                <span class="sr-only">Green</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-yellow-400 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Yellow">
                                <span class="sr-only">Yellow</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-purple-500 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Purple">
                                <span class="sr-only">Purple</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-orange-500 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Orange">
                                <span class="sr-only">Orange</span>
                            </button>
                            <button class="color-swatch w-8 h-8 rounded-full bg-gray-400 border-2 border-transparent hover:border-gray-900 transition-colors relative" title="Gray">
                                <span class="sr-only">Gray</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Fabric Filter -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="fabric-filter">
                            <h3 class="font-medium text-gray-900">Fabric</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="fabric-filter" class="mt-4 space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Cotton</span>
                                <span class="ml-auto text-xs text-gray-400">(32)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark" checked>
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Silk</span>
                                <span class="ml-auto text-xs text-gray-400">(18)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Linen</span>
                                <span class="ml-auto text-xs text-gray-400">(24)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Chiffon</span>
                                <span class="ml-auto text-xs text-gray-400">(21)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Satin</span>
                                <span class="ml-auto text-xs text-gray-400">(15)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Velvet</span>
                                <span class="ml-auto text-xs text-gray-400">(8)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Occasion Filter -->
                    <div class="pb-6">
                        <button class="filter-toggle flex items-center justify-between w-full text-left" data-target="occasion-filter">
                            <h3 class="font-medium text-gray-900">Occasion</h3>
                            <i class="fas fa-chevron-up text-gray-400 transition-transform"></i>
                        </button>
                        <div id="occasion-filter" class="mt-4 space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Casual</span>
                                <span class="ml-auto text-xs text-gray-400">(45)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Party</span>
                                <span class="ml-auto text-xs text-gray-400">(28)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Wedding</span>
                                <span class="ml-auto text-xs text-gray-400">(19)</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900">Office</span>
                                <span class="ml-auto text-xs text-gray-400">(22)</span>
                            </label>
                        </div>
                    </div>
                    
                </div>
            </aside>

          <!-- ==================== PRODUCT GRID ==================== -->
<!-- ==================== PRODUCT GRID ==================== -->
<div id="product-grid" class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">

<?php foreach ($products as $product): ?>
<div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">

    <div class="relative aspect-[3/4] overflow-hidden">
       <img 
            src="uploads/products/<?= htmlspecialchars($product['image']) ?>"
            alt="<?= htmlspecialchars($product['name']) ?>"
            class="w-full h-full object-cover"
            onerror="this.src='assets/images/placeholder.jpg';"
            >

        <!-- Badge -->
        <?php if (!empty($product['badge'])): ?>
        <div class="absolute top-3 left-3">
            <span class="px-2.5 py-1 bg-rose-dark text-white text-xs font-medium rounded-full">
                <?= htmlspecialchars($product['badge']) ?>
            </span>
        </div>
        <?php endif; ?>

        <!-- Wishlist -->
        <button 
            class="wishlist-btn absolute top-3 right-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark"
            data-product-id="<?= $product['id'] ?>"
        >
            <i class="far fa-heart"></i>
        </button>

        <!-- Quick Actions -->
        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="flex gap-2">
                <a href="product.php?slug=<?= $product['slug'] ?>"
                   class="flex-1 py-2.5 bg-white text-gray-900 text-sm font-medium rounded-full text-center hover:bg-rose-dark hover:text-white">
                    View
                </a>
                <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-rose-dark hover:text-white">
                    <i class="fas fa-shopping-bag text-sm"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="p-4">
        <!-- Rating -->
        <div class="flex items-center gap-1 mb-2 text-yellow-400 text-xs">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="<?= $i <= round($product['rating']) ? 'fas' : 'far' ?> fa-star"></i>
            <?php endfor; ?>
            <span class="text-gray-400 ml-1">(<?= $product['reviews'] ?>)</span>
        </div>

        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark line-clamp-1">
            <?= htmlspecialchars($product['name']) ?>
        </h3>

        <p class="text-xs text-gray-500 mb-2">
            <?= htmlspecialchars($product['fabric']) ?> • <?= htmlspecialchars($product['occasion']) ?>
        </p>

        <div class="flex items-center gap-2">
            <span class="font-semibold text-gray-900">$<?= number_format($product['price'], 2) ?></span>

            <?php if (!empty($product['old_price'])): ?>
                <span class="text-sm text-gray-400 line-through">
                    $<?= number_format($product['old_price'], 2) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

</div>

</div>

         
                <!-- ==================== PAGINATION ==================== -->
                <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-500">
                        Showing <span class="font-medium text-gray-700">1-9</span> of <span class="font-medium text-gray-700">124</span> products
                    </p>
                    
                    <div class="flex items-center gap-2">
                        <button class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-lg text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </button>
                        <button class="w-10 h-10 flex items-center justify-center bg-rose-dark text-white rounded-lg font-medium">1</button>
                        <button class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-lg text-gray-600 hover:border-rose-dark hover:text-rose-dark transition-colors">2</button>
                        <button class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-lg text-gray-600 hover:border-rose-dark hover:text-rose-dark transition-colors">3</button>
                        <span class="px-2 text-gray-400">...</span>
                        <button class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-lg text-gray-600 hover:border-rose-dark hover:text-rose-dark transition-colors">14</button>
                        <button class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-lg text-gray-600 hover:border-rose-dark hover:text-rose-dark transition-colors">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <!-- ==================== MOBILE FILTER DRAWER ==================== -->
    <div id="filter-overlay" class="fixed inset-0 bg-black/50 z-50 hidden opacity-0 transition-opacity"></div>
    <div id="filter-drawer" class="filter-drawer fixed inset-y-0 left-0 w-80 max-w-full bg-white z-50 transform -translate-x-full shadow-2xl">
        <div class="flex flex-col h-full">
            <!-- Drawer Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h2 class="font-display text-xl font-semibold text-gray-900">Filters</h2>
                <button id="close-filter-btn" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Drawer Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Category -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Category</h3>
                    <div class="space-y-3">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Maxi Dresses</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Mini Dresses</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Midi Dresses</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Cocktail Dresses</span>
                        </label>
                    </div>
                </div>
                
                <!-- Size -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Size</h3>
                    <div class="flex flex-wrap gap-2">
                        <button class="px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">XS</button>
                        <button class="px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">S</button>
                        <button class="px-4 py-2 bg-rose-dark text-white border border-rose-dark rounded-lg text-sm">M</button>
                        <button class="px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">L</button>
                        <button class="px-4 py-2 border border-gray-200 rounded-lg text-sm hover:border-rose-dark hover:text-rose-dark transition-colors">XL</button>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Price Range</h3>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" value="0" class="w-full pl-7 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-rose-dark">
                        </div>
                        <span class="text-gray-400">—</span>
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" value="200" class="w-full pl-7 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-rose-dark">
                        </div>
                    </div>
                </div>
                
                <!-- Color -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Color</h3>
                    <div class="flex flex-wrap gap-3">
                        <button class="w-8 h-8 rounded-full bg-black border-2 border-gray-300" title="Black"></button>
                        <button class="w-8 h-8 rounded-full bg-white border-2 border-gray-300" title="White"></button>
                        <button class="w-8 h-8 rounded-full bg-red-500 border-2 border-transparent ring-2 ring-offset-2 ring-rose-dark" title="Red"></button>
                        <button class="w-8 h-8 rounded-full bg-pink-400 border-2 border-transparent" title="Pink"></button>
                        <button class="w-8 h-8 rounded-full bg-blue-500 border-2 border-transparent" title="Blue"></button>
                        <button class="w-8 h-8 rounded-full bg-green-500 border-2 border-transparent" title="Green"></button>
                    </div>
                </div>
                
                <!-- Fabric -->
                <div class="pb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Fabric</h3>
                    <div class="space-y-3">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Cotton</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark" checked>
                            <span class="ml-3 text-sm text-gray-600">Silk</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Linen</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                            <span class="ml-3 text-sm text-gray-600">Chiffon</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Drawer Footer -->
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                <div class="flex gap-3">
                    <button class="flex-1 py-3 border border-gray-300 text-gray-700 font-medium rounded-full hover:bg-gray-100 transition-colors">
                        Clear All
                    </button>
                    <button id="apply-filters-btn" class="flex-1 py-3 bg-rose-dark text-white font-medium rounded-full hover:bg-gray-900 transition-colors">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== QUICK VIEW MODAL ==================== -->
    <div id="quick-view-modal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0 bg-black/60 opacity-0"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="modal-content relative bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden transform scale-95 opacity-0 shadow-2xl">
                <!-- Close Button -->
                <button id="close-modal-btn" class="absolute top-4 right-4 w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-200 hover:text-gray-700 transition-colors z-10">
                    <i class="fas fa-times"></i>
                </button>
                
                <div class="grid md:grid-cols-2">
                    <!-- Product Image -->
                    <div class="relative aspect-square md:aspect-auto">
                        <img 
                            src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=688&q=80" 
                            alt="Product" 
                            class="w-full h-full object-cover"
                        >
                        <span class="absolute top-4 left-4 px-3 py-1 bg-sage text-white text-sm font-medium rounded-full">New</span>
                    </div>
                    
                    <!-- Product Details -->
                    <div class="p-6 md:p-8 flex flex-col">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-sm text-gray-500">(86 reviews)</span>
                            </div>
                            
                            <h2 class="font-display text-2xl md:text-3xl font-bold text-gray-900 mb-2">Silk Wrap Dress</h2>
                            <p class="text-sm text-gray-500 mb-4">Premium Collection</p>
                            
                            <div class="flex items-center gap-3 mb-6">
                                <span class="text-2xl font-bold text-gray-900">$145.00</span>
                                <span class="text-lg text-gray-400 line-through">$180.00</span>
                                <span class="px-2 py-1 bg-rose-light text-rose-dark text-sm font-medium rounded">-19%</span>
                            </div>
                            
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                Elegant silk wrap dress with a flattering silhouette. Perfect for both casual outings and special occasions. Features adjustable waist tie and flowing skirt.
                            </p>
                            
                            <!-- Color Selection -->
                            <div class="mb-6">
                                <p class="text-sm font-medium text-gray-900 mb-3">Color: <span class="font-normal text-gray-600">Red</span></p>
                                <div class="flex gap-2">
                                    <button class="w-10 h-10 rounded-full bg-red-500 ring-2 ring-offset-2 ring-rose-dark"></button>
                                    <button class="w-10 h-10 rounded-full bg-black border border-gray-200 hover:ring-2 ring-offset-2 ring-rose-dark transition-all"></button>
                                    <button class="w-10 h-10 rounded-full bg-amber-600 border border-gray-200 hover:ring-2 ring-offset-2 ring-rose-dark transition-all"></button>
                                </div>
                            </div>
                            
                            <!-- Size Selection -->
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-medium text-gray-900">Size: <span class="font-normal text-gray-600">M</span></p>
                                    <button class="text-sm text-rose-dark hover:underline">Size Guide</button>
                                </div>
                                <div class="flex gap-2">
                                    <button class="w-12 h-10 border border-gray-200 rounded-lg text-sm hover:border-rose-dark transition-colors">XS</button>
                                    <button class="w-12 h-10 border border-gray-200 rounded-lg text-sm hover:border-rose-dark transition-colors">S</button>
                                    <button class="w-12 h-10 bg-rose-dark text-white border border-rose-dark rounded-lg text-sm">M</button>
                                    <button class="w-12 h-10 border border-gray-200 rounded-lg text-sm hover:border-rose-dark transition-colors">L</button>
                                    <button class="w-12 h-10 border border-gray-200 rounded-lg text-sm text-gray-300 cursor-not-allowed">XL</button>
                                </div>
                            </div>
                            
                            <!-- Quantity -->
                            <div class="mb-6">
                                <p class="text-sm font-medium text-gray-900 mb-3">Quantity</p>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border border-gray-200 rounded-full">
                                        <button class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors">
                                            <i class="fas fa-minus text-sm"></i>
                                        </button>
                                        <span class="w-12 text-center font-medium">1</span>
                                        <button class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors">
                                            <i class="fas fa-plus text-sm"></i>
                                        </button>
                                    </div>
                                    <span class="text-sm text-gray-500">Only 5 left in stock</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-6 border-t border-gray-100">
                            <button class="flex-1 py-3.5 bg-rose-dark text-white font-medium rounded-full hover:bg-gray-900 transition-colors flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-bag"></i>
                                Add to Cart
                            </button>
                            <button class="w-14 h-14 border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark hover:border-rose-dark transition-colors">
                                <i class="far fa-heart text-xl"></i>
                            </button>
                        </div>
                        
                        <!-- Extra Info -->
                        <div class="mt-6 pt-4 border-t border-gray-100 space-y-2">
                            <p class="text-sm text-gray-500 flex items-center gap-2">
                                <i class="fas fa-truck text-rose-dark"></i>
                                Free shipping on orders over $50
                            </p>
                            <p class="text-sm text-gray-500 flex items-center gap-2">
                                <i class="fas fa-undo text-rose-dark"></i>
                                30-day easy returns
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== FOOTER ==================== -->
    
     <?php  include'include/footer.php'; ?>