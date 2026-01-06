<?php
include 'include/header.php';
include 'include/db.php';

if (!isset($_GET['slug'])) {
    die('Product not found');
}

$slug = $_GET['slug'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND status = 1 LIMIT 1");
$stmt->execute([$slug]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die('Product not found in database');
}

$colors = !empty($product['colors'])
    ? explode(',', $product['colors'])
    : [];

$sizes = !empty($product['sizes'])
    ? explode(',', $product['sizes'])
    : [];
?>



  <!-- ==================== BREADCRUMB ==================== -->
    <div class="pt-20 md:pt-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm flex-wrap gap-1">
                <a href="#" class="text-gray-500 hover:text-rose-dark transition-colors">Home</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                <a href="category.php" class="text-gray-500 hover:text-rose-dark transition-colors">Shop</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                <a href="#" class="text-gray-500 hover:text-rose-dark transition-colors">Dresses</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                <span class="text-gray-900 font-medium">Silk Wrap Dress</span>
            </nav>
        </div>
    </div>

    <!-- ==================== PRODUCT DETAIL SECTION ==================== -->
    <main class="bg-white pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
                
                <!-- ========== IMAGE GALLERY ========== -->
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <!-- Main Image -->
                    <div class="relative mb-4">
                        <div class="zoom-container aspect-[3/4] rounded-2xl overflow-hidden bg-gray-100">
                          <img 
                                src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="w-full h-full object-cover"
                                onerror="this.src='assets/images/placeholder.jpg';"
                                >

                        </div>
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="px-3 py-1.5 bg-sage text-white text-sm font-medium rounded-full shadow-lg">
                                New Arrival
                            </span>
                            <span class="px-3 py-1.5 bg-rose-dark text-white text-sm font-medium rounded-full shadow-lg">
                                -20% OFF
                            </span>
                        </div>
                        
                        <!-- Wishlist Button -->
                        <button id="wishlist-btn" class="absolute top-4 right-4 w-12 h-12 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all hover:scale-110">
                            <i class="far fa-heart text-xl"></i>
                        </button>
                        
                        <!-- Image Navigation Arrows -->
                        <button id="prev-image" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full shadow-lg flex items-center justify-center text-gray-600 hover:bg-white hover:text-rose-dark transition-all">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button id="next-image" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full shadow-lg flex items-center justify-center text-gray-600 hover:bg-white hover:text-rose-dark transition-all">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        
                        <!-- Fullscreen Button -->
                        <button id="fullscreen-btn" class="absolute bottom-4 right-4 w-10 h-10 bg-white/90 rounded-full shadow-lg flex items-center justify-center text-gray-600 hover:bg-white hover:text-rose-dark transition-all">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                    
                    <!-- Thumbnails -->
                    <div class="flex gap-3 overflow-x-auto custom-scrollbar pb-2">
                        <button class="thumbnail active flex-shrink-0 w-20 h-24 md:w-24 md:h-28 rounded-xl overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-all" data-index="0">
                            <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 1" class="w-full h-full object-cover">
                        </button>
                        <button class="thumbnail flex-shrink-0 w-20 h-24 md:w-24 md:h-28 rounded-xl overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-all" data-index="1">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 2" class="w-full h-full object-cover">
                        </button>
                        <button class="thumbnail flex-shrink-0 w-20 h-24 md:w-24 md:h-28 rounded-xl overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-all" data-index="2">
                            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 3" class="w-full h-full object-cover">
                        </button>
                        <button class="thumbnail flex-shrink-0 w-20 h-24 md:w-24 md:h-28 rounded-xl overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-all" data-index="3">
                            <img src="https://images.unsplash.com/photo-1562137369-1a1a0bc66744?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 4" class="w-full h-full object-cover">
                        </button>
                        <button class="thumbnail flex-shrink-0 w-20 h-24 md:w-24 md:h-28 rounded-xl overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-all" data-index="4">
                            <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 5" class="w-full h-full object-cover">
                        </button>
                    </div>
                </div>
                
                <!-- ========== PRODUCT INFO ========== -->
                <div class="py-4 lg:py-8">
                    <!-- Brand -->
                    <a href="#" class="text-rose-dark text-sm font-medium tracking-wide uppercase hover:text-gray-900 transition-colors">
                        BLOOM Premium
                    </a>
                    
                    <!-- Title -->
                    <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">
                            <?= htmlspecialchars($product['name']) ?>
                        </h1>

                    
                    <!-- Rating & Reviews -->
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center gap-1">
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="font-medium text-gray-900 ml-1">4.8</span>
                        </div>
                        <a href="#reviews" class="text-sm text-gray-500 hover:text-rose-dark transition-colors underline">
                            128 Reviews
                        </a>
                        <span class="text-gray-300">|</span>
                        <span class="text-sm text-sage font-medium">
                            <i class="fas fa-check-circle mr-1"></i>In Stock
                        </span>
                    </div>
                    
                    <!-- Price -->
                    <div class="flex items-baseline gap-3 mb-6 pb-6 border-b border-gray-200">
                        <span class="text-3xl font-bold text-gray-900">
                            $<?= number_format($product['price'], 2) ?>
                        </span>

                        <span class="text-xl text-gray-400 line-through">$180.00</span>
                        <span class="px-3 py-1 bg-rose-light text-rose-dark text-sm font-semibold rounded-full">
                            Save $36
                        </span>
                    </div>
                    
                    <!-- Short Description -->
                  <!-- Product Description -->
                    <!-- Product Description -->
                        <div class="mt-6 mb-8">
                            <p class="text-gray-600 leading-relaxed">
                                <?= nl2br(htmlspecialchars($product['description'])) ?>
                            </p>
                        </div>


                    <!-- Color Selector -->
                 <div class="mt-6">
                        <p class="text-sm font-medium text-gray-700 mb-2">Color</p>
                        <div class="flex gap-3">
                            <?php foreach ($colors as $color): ?>
                                <label>
                                    <input type="radio" name="color" value="<?= htmlspecialchars($color) ?>" class="hidden" required>
                                    <span
                                        class="w-9 h-9 rounded-full border-2 border-gray-300 cursor-pointer inline-block"
                                        style="background-color: <?= htmlspecialchars(strtolower($color)) ?>;">
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>



                    
                    <!-- Size Selector -->
                     <?php
                        $sizes = !empty($product['sizes'])
                            ? array_map('trim', explode(',', $product['sizes']))
                            : [];
                        ?>

                        <?php if ($sizes): ?>
                        <div class="mt-6">
                            <p class="text-sm font-medium text-gray-700 mb-2">Size</p>

                            <div class="flex gap-3 flex-wrap">
                                <?php foreach ($sizes as $size): ?>
                                    <button
                                        type="button"
                                        class="px-4 py-2 border rounded-md text-sm font-medium
                                            hover:bg-black hover:text-white transition"
                                    >
                                        <?= htmlspecialchars($size) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
            <form action="add-to-cart.php" method="POST">
                 <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <!-- Quantity & Add to Cart -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-8 mt-4" >
                        <!-- Quantity Selector -->
                        <div class="flex items-center border-2 border-gray-200 rounded-full">
                            <button id="qty-decrease" class="w-12 h-14 flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="10" class="w-16 text-center font-semibold text-lg border-0 focus:outline-none focus:ring-0 bg-transparent">
                            <button id="qty-increase" class="w-12 h-14 flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <br>
                        <!-- Add to Cart Button -->
                    
                        <form action="add-to-cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"id="add-to-cart-btn" class="flex-1 py-4 px-8 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center justify-center gap-3">Add to Cart</button>
                        </form>



                                    <button id="add-to-cart-btn" class="flex-1 py-4 px-8 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center justify-center gap-3">
                            <a href="checkout.php">
                             Buy Now
                            </a>
                        </button>
                    </div>
        </form> 
                    <!-- Secondary Actions -->
                    <div class="flex gap-4 mb-8 pb-8 border-b border-gray-200">
                        <button class="flex-1 py-3 px-6 border-2 border-gray-200 rounded-full font-medium text-gray-700 hover:border-rose-dark hover:text-rose-dark transition-all flex items-center justify-center gap-2">
                            <i class="far fa-heart"></i>
                            Add to Wishlist
                        </button>
                        <button class="py-3 px-6 border-2 border-gray-200 rounded-full font-medium text-gray-700 hover:border-rose-dark hover:text-rose-dark transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-share-alt"></i>
                            Share
                        </button>
                    </div>
                    
                    <!-- Trust Badges -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="flex flex-col items-center text-center p-3">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center mb-2">
                                <i class="fas fa-truck text-rose-dark"></i>
                            </div>
                            <span class="text-xs text-gray-600">Free Shipping</span>
                        </div>
                        <div class="flex flex-col items-center text-center p-3">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center mb-2">
                                <i class="fas fa-undo text-rose-dark"></i>
                            </div>
                            <span class="text-xs text-gray-600">30-Day Returns</span>
                        </div>
                        <div class="flex flex-col items-center text-center p-3">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center mb-2">
                                <i class="fas fa-shield-alt text-rose-dark"></i>
                            </div>
                            <span class="text-xs text-gray-600">Secure Payment</span>
                        </div>
                        <div class="flex flex-col items-center text-center p-3">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center mb-2">
                                <i class="fas fa-gem text-rose-dark"></i>
                            </div>
                            <span class="text-xs text-gray-600">Premium Quality</span>
                        </div>
                    </div>
                    
                    <!-- ========== ACCORDION SECTIONS ========== -->
                    <div class="space-y-0">
                        <!-- Description -->
                        <div class="border-t border-gray-200">
                            <button class="accordion-toggle w-full py-5 flex items-center justify-between text-left" data-target="accordion-description">
                                <span class="font-semibold text-gray-900">Description</span>
                                <i class="fas fa-plus text-gray-400 transition-transform"></i>
                            </button>
                            <div id="accordion-description" class="accordion-content">
                                <div class="pb-6 text-gray-600 leading-relaxed space-y-4">
                                    <p>
                                        The Silk Wrap Dress is a masterpiece of modern elegance, designed to make every woman feel confident and beautiful. This versatile piece transitions seamlessly from day to night, making it a must-have addition to your wardrobe.
                                    </p>
                                    <p>
                                        <strong>Key Features:</strong>
                                    </p>
                                    <ul class="list-disc list-inside space-y-2 ml-4">
                                        <li>Classic wrap silhouette with adjustable waist tie</li>
                                        <li>Flattering V-neckline</li>
                                        <li>Elegant flutter sleeves</li>
                                        <li>Midi length falls below the knee</li>
                                        <li>Hidden snap closure for secure fit</li>
                                        <li>Fully lined for comfort</li>
                                    </ul>
                                    <p>
                                        Whether you're attending a garden party, a romantic dinner, or an important business meeting, this dress ensures you'll turn heads wherever you go.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Fabric & Care -->
                        <div class="border-t border-gray-200">
                            <button class="accordion-toggle w-full py-5 flex items-center justify-between text-left" data-target="accordion-fabric">
                                <span class="font-semibold text-gray-900">Fabric & Care</span>
                                <i class="fas fa-plus text-gray-400 transition-transform"></i>
                            </button>
                            <div id="accordion-fabric" class="accordion-content">
                                <div class="pb-6 text-gray-600 leading-relaxed">
                                    <div class="grid md:grid-cols-2 gap-6">
                                        <div>
                                            <h4 class="font-semibold text-gray-900 mb-3">Composition</h4>
                                            <ul class="space-y-2">
                                                <li class="flex items-center gap-2">
                                                    <span class="w-2 h-2 bg-rose-dark rounded-full"></span>
                                                    100% Pure Mulberry Silk
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <span class="w-2 h-2 bg-rose-dark rounded-full"></span>
                                                    Lining: 100% Polyester
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <span class="w-2 h-2 bg-rose-dark rounded-full"></span>
                                                    Weight: 19 Momme
                                                </li>
                                            </ul>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 mb-3">Care Instructions</h4>
                                            <ul class="space-y-2">
                                                <li class="flex items-center gap-2">
                                                    <i class="fas fa-tint text-rose-dark w-4"></i>
                                                    Dry clean recommended
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <i class="fas fa-temperature-low text-rose-dark w-4"></i>
                                                    If hand washing, use cold water
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <i class="fas fa-wind text-rose-dark w-4"></i>
                                                    Do not tumble dry
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <i class="fas fa-iron text-rose-dark w-4"></i>
                                                    Iron on low heat if needed
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <i class="fas fa-sun text-rose-dark w-4"></i>
                                                    Store away from direct sunlight
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Size Guide -->
                        <div class="border-t border-gray-200">
                            <button class="accordion-toggle w-full py-5 flex items-center justify-between text-left" data-target="accordion-size">
                                <span class="font-semibold text-gray-900">Size Guide</span>
                                <i class="fas fa-plus text-gray-400 transition-transform"></i>
                            </button>
                            <div id="accordion-size" class="accordion-content">
                                <div class="pb-6 overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-rose-light">
                                                <th class="py-3 px-4 text-left font-semibold text-gray-900">Size</th>
                                                <th class="py-3 px-4 text-center font-semibold text-gray-900">Bust (in)</th>
                                                <th class="py-3 px-4 text-center font-semibold text-gray-900">Waist (in)</th>
                                                <th class="py-3 px-4 text-center font-semibold text-gray-900">Hip (in)</th>
                                                <th class="py-3 px-4 text-center font-semibold text-gray-900">Length (in)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 px-4 font-medium">XS</td>
                                                <td class="py-3 px-4 text-center text-gray-600">32-33</td>
                                                <td class="py-3 px-4 text-center text-gray-600">24-25</td>
                                                <td class="py-3 px-4 text-center text-gray-600">34-35</td>
                                                <td class="py-3 px-4 text-center text-gray-600">45</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 px-4 font-medium">S</td>
                                                <td class="py-3 px-4 text-center text-gray-600">34-35</td>
                                                <td class="py-3 px-4 text-center text-gray-600">26-27</td>
                                                <td class="py-3 px-4 text-center text-gray-600">36-37</td>
                                                <td class="py-3 px-4 text-center text-gray-600">46</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50 bg-rose-light/50">
                                                <td class="py-3 px-4 font-medium">M</td>
                                                <td class="py-3 px-4 text-center text-gray-600">36-37</td>
                                                <td class="py-3 px-4 text-center text-gray-600">28-29</td>
                                                <td class="py-3 px-4 text-center text-gray-600">38-39</td>
                                                <td class="py-3 px-4 text-center text-gray-600">47</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 px-4 font-medium">L</td>
                                                <td class="py-3 px-4 text-center text-gray-600">38-40</td>
                                                <td class="py-3 px-4 text-center text-gray-600">30-32</td>
                                                <td class="py-3 px-4 text-center text-gray-600">40-42</td>
                                                <td class="py-3 px-4 text-center text-gray-600">48</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 px-4 font-medium">XL</td>
                                                <td class="py-3 px-4 text-center text-gray-600">41-43</td>
                                                <td class="py-3 px-4 text-center text-gray-600">33-35</td>
                                                <td class="py-3 px-4 text-center text-gray-600">43-45</td>
                                                <td class="py-3 px-4 text-center text-gray-600">49</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 px-4 font-medium">XXL</td>
                                                <td class="py-3 px-4 text-center text-gray-600">44-46</td>
                                                <td class="py-3 px-4 text-center text-gray-600">36-38</td>
                                                <td class="py-3 px-4 text-center text-gray-600">46-48</td>
                                                <td class="py-3 px-4 text-center text-gray-600">50</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <p class="text-xs text-gray-500 mt-4">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Measurements are in inches. If you're between sizes, we recommend sizing up for a more relaxed fit.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Shipping & Returns -->
                        <div class="border-t border-b border-gray-200">
                            <button class="accordion-toggle w-full py-5 flex items-center justify-between text-left" data-target="accordion-shipping">
                                <span class="font-semibold text-gray-900">Shipping & Returns</span>
                                <i class="fas fa-plus text-gray-400 transition-transform"></i>
                            </button>
                            <div id="accordion-shipping" class="accordion-content">
                                <div class="pb-6 text-gray-600 leading-relaxed space-y-4">
                                    <div class="flex gap-4 p-4 bg-sage/10 rounded-xl">
                                        <i class="fas fa-truck text-sage text-xl mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Free Standard Shipping</h4>
                                            <p class="text-sm">On all orders over $50. Delivery in 5-7 business days.</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-4 p-4 bg-rose-light rounded-xl">
                                        <i class="fas fa-shipping-fast text-rose-dark text-xl mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Express Shipping</h4>
                                            <p class="text-sm">$12.99 for delivery in 2-3 business days.</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-4 p-4 bg-gray-100 rounded-xl">
                                        <i class="fas fa-undo text-gray-600 text-xl mt-1"></i>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Easy Returns</h4>
                                            <p class="text-sm">30-day return policy. Items must be unworn with tags attached.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== REVIEWS SECTION ==================== -->
    <section id="reviews" class="bg-cream py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
                <div>
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">What Our Customers Say</span>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-2">Customer Reviews</h2>
                </div>
                <button class="inline-flex items-center gap-2 px-6 py-3 bg-gray-900 text-white font-medium rounded-full hover:bg-rose-dark transition-colors">
                    <i class="fas fa-pen"></i>
                    Write a Review
                </button>
            </div>
            
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Review Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-sm sticky top-28">
                        <div class="text-center mb-6">
                            <div class="text-5xl font-bold text-gray-900 mb-2">4.8</div>
                            <div class="flex justify-center text-yellow-400 text-lg mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="text-sm text-gray-500">Based on 128 reviews</p>
                        </div>
                        
                        <!-- Rating Breakdown -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-8">5 <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: 78%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-10 text-right">78%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-8">4 <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: 15%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-10 text-right">15%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-8">3 <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: 5%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-10 text-right">5%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-8">2 <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: 2%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-10 text-right">2%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-8">1 <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-10 text-right">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviews List -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Review 1 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-rose-light rounded-full flex items-center justify-center font-semibold text-rose-dark">
                                    SA
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Sarah Anderson</h4>
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <span>Verified Purchase</span>
                                        <span>•</span>
                                        <span>2 weeks ago</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-3 py-1 bg-sage/10 text-sage text-xs font-medium rounded-full mr-2">Size: M</span>
                            <span class="inline-block px-3 py-1 bg-rose-light text-rose-dark text-xs font-medium rounded-full">Color: Ruby Red</span>
                        </div>
                        <h5 class="font-semibold text-gray-900 mb-2">Absolutely Stunning! My New Favorite Dress</h5>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            This dress exceeded all my expectations! The silk quality is incredible – it feels so luxurious against the skin. I wore it to a wedding and received so many compliments. The wrap style is very flattering and the color is even more beautiful in person. Fits true to size. Highly recommend!
                        </p>
                        <div class="flex gap-2 mb-4">
                            <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Review photo" class="w-16 h-20 object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Review photo" class="w-16 h-20 object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity">
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <button class="flex items-center gap-2 text-gray-500 hover:text-rose-dark transition-colors">
                                <i class="far fa-thumbs-up"></i>
                                Helpful (24)
                            </button>
                            <button class="text-gray-500 hover:text-rose-dark transition-colors">
                                Report
                            </button>
                        </div>
                    </div>
                    
                    <!-- Review 2 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-champagne rounded-full flex items-center justify-center font-semibold text-amber-700">
                                    JM
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Jessica Miller</h4>
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <span>Verified Purchase</span>
                                        <span>•</span>
                                        <span>1 month ago</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-3 py-1 bg-sage/10 text-sage text-xs font-medium rounded-full mr-2">Size: S</span>
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">Color: Classic Black</span>
                        </div>
                        <h5 class="font-semibold text-gray-900 mb-2">Beautiful Quality, Runs Slightly Large</h5>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            The dress is gorgeous and the silk quality is top-notch. However, I found it runs a bit large – I'm usually between XS and S, and the S was a bit roomy. Consider sizing down if you're between sizes. Otherwise, the design is beautiful and it drapes so elegantly. The black is very sophisticated.
                        </p>
                        <div class="flex items-center gap-4 text-sm">
                            <button class="flex items-center gap-2 text-gray-500 hover:text-rose-dark transition-colors">
                                <i class="far fa-thumbs-up"></i>
                                Helpful (18)
                            </button>
                            <button class="text-gray-500 hover:text-rose-dark transition-colors">
                                Report
                            </button>
                        </div>
                    </div>
                    
                    <!-- Review 3 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-sage/20 rounded-full flex items-center justify-center font-semibold text-sage">
                                    ER
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Emily Roberts</h4>
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <span>Verified Purchase</span>
                                        <span>•</span>
                                        <span>3 weeks ago</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-3 py-1 bg-sage/10 text-sage text-xs font-medium rounded-full mr-2">Size: L</span>
                            <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">Color: Emerald Green</span>
                        </div>
                        <h5 class="font-semibold text-gray-900 mb-2">Worth Every Penny!</h5>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            I was hesitant about the price, but this dress is worth every penny. The emerald green is absolutely stunning and photographs beautifully. The wrap style is very forgiving and comfortable. I've already worn it to three events and always get compliments. Fast shipping too!
                        </p>
                        <div class="flex items-center gap-4 text-sm">
                            <button class="flex items-center gap-2 text-gray-500 hover:text-rose-dark transition-colors">
                                <i class="far fa-thumbs-up"></i>
                                Helpful (31)
                            </button>
                            <button class="text-gray-500 hover:text-rose-dark transition-colors">
                                Report
                            </button>
                        </div>
                    </div>
                    
                    <!-- Load More Reviews -->
                    <div class="text-center pt-4">
                        <button class="inline-flex items-center gap-2 px-8 py-3 border-2 border-gray-200 text-gray-700 font-medium rounded-full hover:border-rose-dark hover:text-rose-dark transition-colors">
                            Load More Reviews
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== RELATED PRODUCTS ==================== -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
                <div>
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">You May Also Like</span>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-2">Related Products</h2>
                </div>
                <a href="#" class="inline-flex items-center gap-2 text-rose-dark font-medium hover:text-gray-900 transition-colors">
                    View All Dresses
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Products Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Product 1 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=746&q=80" 
                            alt="Chiffon Midi Dress" 
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-sage text-white text-xs font-medium rounded-full">New</span>
                        <button class="absolute top-3 right-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button class="w-full py-2.5 bg-white text-gray-900 text-sm font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Quick View
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-2">
                            <div class="flex text-yellow-400 text-xs">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="text-xs text-gray-400">(42)</span>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">Chiffon Midi Dress</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$98.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1562137369-1a1a0bc66744?ixlib=rb-4.0.3&auto=format&fit=crop&w=687&q=80" 
                            alt="Satin Evening Gown" 
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-rose-dark text-white text-xs font-medium rounded-full">-15%</span>
                        <button class="absolute top-3 right-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button class="w-full py-2.5 bg-white text-gray-900 text-sm font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Quick View
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-2">
                            <div class="flex text-yellow-400 text-xs">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-xs text-gray-400">(89)</span>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">Satin Evening Gown</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$169.00</span>
                            <span class="text-sm text-gray-400 line-through">$199.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=783&q=80" 
                            alt="Floral Maxi Dress" 
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        <button class="absolute top-3 right-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button class="w-full py-2.5 bg-white text-gray-900 text-sm font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Quick View
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-2">
                            <div class="flex text-yellow-400 text-xs">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-xs text-gray-400">(156)</span>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">Floral Maxi Dress</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$89.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Product 4 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?ixlib=rb-4.0.3&auto=format&fit=crop&w=687&q=80" 
                            alt="Little Black Dress" 
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-gray-900 text-white text-xs font-medium rounded-full">Bestseller</span>
                        <button class="absolute top-3 right-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center text-rose-dark transition-all shadow-sm">
                            <i class="fas fa-heart"></i>
                        </button>
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button class="w-full py-2.5 bg-white text-gray-900 text-sm font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Quick View
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-2">
                            <div class="flex text-yellow-400 text-xs">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-xs text-gray-400">(312)</span>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">Little Black Dress</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$98.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== RECENTLY VIEWED ==================== -->
    <section class="bg-cream py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold text-gray-900 mb-8">Recently Viewed</h2>
            
            <div class="flex gap-4 overflow-x-auto custom-scrollbar pb-4">
                <a href="#" class="flex-shrink-0 w-32 group">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100 mb-2">
                        <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Recently Viewed" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <p class="text-sm text-gray-600 truncate group-hover:text-rose-dark transition-colors">Bohemian Dress</p>
                    <p class="text-sm font-semibold text-gray-900">$72.00</p>
                </a>
                <a href="#" class="flex-shrink-0 w-32 group">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100 mb-2">
                        <img src="https://images.unsplash.com/photo-1612336307429-8a898d10e223?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Recently Viewed" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <p class="text-sm text-gray-600 truncate group-hover:text-rose-dark transition-colors">Cocktail Dress</p>
                    <p class="text-sm font-semibold text-gray-900">$112.00</p>
                </a>
                <a href="#" class="flex-shrink-0 w-32 group">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100 mb-2">
                        <img src="https://images.unsplash.com/photo-1518622358385-8ea7d0794bf6?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Recently Viewed" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <p class="text-sm text-gray-600 truncate group-hover:text-rose-dark transition-colors">Shirt Dress</p>
                    <p class="text-sm font-semibold text-gray-900">$56.00</p>
                </a>
                <a href="#" class="flex-shrink-0 w-32 group">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100 mb-2">
                        <img src="https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Recently Viewed" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <p class="text-sm text-gray-600 truncate group-hover:text-rose-dark transition-colors">Linen Dress</p>
                    <p class="text-sm font-semibold text-gray-900">$82.00</p>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    
<?php include'include/footer.php';?>