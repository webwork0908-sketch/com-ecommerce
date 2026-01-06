<?php
include'include/header.php';

?>
    <!-- ==================== BREADCRUMB ==================== -->
    <div class="pt-20 md:pt-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm">
                <a href="index.php" class="text-gray-500 hover:text-rose-dark transition-colors">Home</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-3"></i>
                <span class="text-gray-900 font-medium">My Wishlist</span>
            </nav>
        </div>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="min-h-screen bg-white pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Page Header -->
            <div class="py-8 md:py-12 border-b border-gray-100">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                    <div>
                        <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900 flex items-center gap-3">
                            <i class="fas fa-heart text-rose-dark"></i>
                            My Wishlist
                        </h1>
                        <p class="text-gray-500 mt-2">
                            <span id="wishlist-count">6</span> items saved for later
                        </p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div id="action-buttons" class="flex flex-wrap items-center gap-3">
                        <button id="share-btn" class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-full text-sm font-medium text-gray-700 hover:border-rose-dark hover:text-rose-dark transition-colors">
                            <i class="fas fa-share-alt"></i>
                            <span class="hidden sm:inline">Share Wishlist</span>
                        </button>
                        <button id="add-all-btn" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gray-900 text-white rounded-full text-sm font-medium hover:bg-rose-dark transition-colors">
                            <i class="fas fa-shopping-bag"></i>
                            Add All to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========== WISHLIST CONTENT ========== -->
            <div id="wishlist-content" class="py-8">
                
                <!-- Select All Bar -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" id="select-all" class="custom-checkbox sr-only">
                        <label for="select-all" class="flex items-center gap-3 cursor-pointer">
                            <div class="checkbox-box w-5 h-5 border-2 border-gray-300 rounded flex items-center justify-center transition-colors">
                                <i class="fas fa-check text-white text-xs hidden"></i>
                            </div>
                            <span class="text-sm text-gray-600">Select All</span>
                        </label>
                    </label>
                    
                    <div class="flex items-center gap-4">
                        <button id="remove-selected" class="text-sm text-gray-500 hover:text-red-500 transition-colors hidden">
                            <i class="fas fa-trash-alt mr-1"></i>
                            Remove Selected
                        </button>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <span>Sort by:</span>
                            <select class="bg-transparent border-0 text-gray-900 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="added">Recently Added</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="name">Name</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Wishlist Grid -->
                <div id="wishlist-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    
                    <!-- Wishlist Item 1 -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300" data-id="1" data-price="144">
                        <div class="relative">
                            <!-- Checkbox -->
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-1">
                                <label for="item-1" class="cursor-pointer">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-300 rounded flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Remove Button -->
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <!-- Product Image -->
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100">
                                <img 
                                    src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Silk Wrap Dress" 
                                    class="w-full h-full object-cover transition-transform duration-500"
                                >
                            </a>
                            
                            <!-- Sale Badge -->
                            <div class="absolute bottom-3 left-3">
                                <span class="px-2.5 py-1 bg-rose-dark text-white text-xs font-medium rounded-full">
                                    -20%
                                </span>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="quick-actions absolute bottom-3 right-3 left-3">
                                <button class="add-to-cart-btn w-full py-2.5 bg-white/95 backdrop-blur-sm text-gray-900 text-sm font-medium rounded-full hover:bg-gray-900 hover:text-white transition-colors shadow-lg">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Silk Wrap Dress
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Ruby Red</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-gray-900">$144.00</span>
                                    <span class="text-sm text-gray-400 line-through">$180.00</span>
                                </div>
                            </div>
                            <p class="text-xs text-sage mt-2">
                                <i class="fas fa-check-circle mr-1"></i>In Stock
                            </p>
                        </div>
                    </div>
                    
                    <!-- Wishlist Item 2 -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300" data-id="2" data-price="89">
                        <div class="relative">
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-2">
                                <label for="item-2" class="cursor-pointer">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-300 rounded flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100">
                                <img 
                                    src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Floral Maxi Dress" 
                                    class="w-full h-full object-cover transition-transform duration-500"
                                >
                            </a>
                            
                            <div class="quick-actions absolute bottom-3 right-3 left-3">
                                <button class="add-to-cart-btn w-full py-2.5 bg-white/95 backdrop-blur-sm text-gray-900 text-sm font-medium rounded-full hover:bg-gray-900 hover:text-white transition-colors shadow-lg">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Floral Maxi Dress
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Blush Pink</p>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$89.00</span>
                            </div>
                            <p class="text-xs text-sage mt-2">
                                <i class="fas fa-check-circle mr-1"></i>In Stock
                            </p>
                        </div>
                    </div>
                    
                    <!-- Wishlist Item 3 -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300" data-id="3" data-price="65">
                        <div class="relative">
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-3">
                                <label for="item-3" class="cursor-pointer">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-300 rounded flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100">
                                <img 
                                    src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Silk Blouse" 
                                    class="w-full h-full object-cover transition-transform duration-500"
                                >
                            </a>
                            
                            <div class="absolute bottom-3 left-3">
                                <span class="px-2.5 py-1 bg-sage text-white text-xs font-medium rounded-full">
                                    New
                                </span>
                            </div>
                            
                            <div class="quick-actions absolute bottom-3 right-3 left-3">
                                <button class="add-to-cart-btn w-full py-2.5 bg-white/95 backdrop-blur-sm text-gray-900 text-sm font-medium rounded-full hover:bg-gray-900 hover:text-white transition-colors shadow-lg">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Silk Blouse
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Ivory White</p>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$65.00</span>
                            </div>
                            <p class="text-xs text-sage mt-2">
                                <i class="fas fa-check-circle mr-1"></i>In Stock
                            </p>
                        </div>
                    </div>
                    
                    <!-- Wishlist Item 4 (Low Stock) -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300" data-id="4" data-price="45">
                        <div class="relative">
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-4">
                                <label for="item-4" class="cursor-pointer">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-300 rounded flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100">
                                <img 
                                    src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Gold Earrings Set" 
                                    class="w-full h-full object-cover transition-transform duration-500"
                                >
                            </a>
                            
                            <div class="quick-actions absolute bottom-3 right-3 left-3">
                                <button class="add-to-cart-btn w-full py-2.5 bg-white/95 backdrop-blur-sm text-gray-900 text-sm font-medium rounded-full hover:bg-gray-900 hover:text-white transition-colors shadow-lg">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Gold Earrings Set
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Rose Gold</p>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$45.00</span>
                            </div>
                            <p class="text-xs text-amber-600 mt-2">
                                <i class="fas fa-clock mr-1"></i>Only 2 left
                            </p>
                        </div>
                    </div>
                    
                    <!-- Wishlist Item 5 (Out of Stock) -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 opacity-75" data-id="5" data-price="98">
                        <div class="relative">
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-5" disabled>
                                <label for="item-5" class="cursor-not-allowed">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-200 rounded flex items-center justify-center shadow-sm">
                                    </div>
                                </label>
                            </div>
                            
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100 relative">
                                <img 
                                    src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Little Black Dress" 
                                    class="w-full h-full object-cover transition-transform duration-500 grayscale-[30%]"
                                >
                                <div class="absolute inset-0 bg-white/40 flex items-center justify-center">
                                    <span class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-full">
                                        Out of Stock
                                    </span>
                                </div>
                            </a>
                        </div>
                        
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Little Black Dress
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Classic Black</p>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$98.00</span>
                            </div>
                            <button class="text-xs text-rose-dark font-medium mt-2 hover:underline">
                                <i class="fas fa-bell mr-1"></i>Notify Me
                            </button>
                        </div>
                    </div>
                    
                    <!-- Wishlist Item 6 -->
                    <div class="wishlist-item wishlist-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300" data-id="6" data-price="55">
                        <div class="relative">
                            <div class="absolute top-3 left-3 z-10">
                                <input type="checkbox" class="item-checkbox custom-checkbox sr-only" id="item-6">
                                <label for="item-6" class="cursor-pointer">
                                    <div class="checkbox-box w-5 h-5 bg-white/90 backdrop-blur-sm border-2 border-gray-300 rounded flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <button class="remove-btn absolute top-3 right-3 z-10 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <a href="#" class="card-image block aspect-[3/4] overflow-hidden bg-gray-100">
                                <img 
                                    src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Embroidered Kurti" 
                                    class="w-full h-full object-cover transition-transform duration-500"
                                >
                            </a>
                            
                            <div class="quick-actions absolute bottom-3 right-3 left-3">
                                <button class="add-to-cart-btn w-full py-2.5 bg-white/95 backdrop-blur-sm text-gray-900 text-sm font-medium rounded-full hover:bg-gray-900 hover:text-white transition-colors shadow-lg">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <a href="#" class="block">
                                <h3 class="font-medium text-gray-900 text-sm mb-1 truncate hover:text-rose-dark transition-colors">
                                    Embroidered Kurti
                                </h3>
                            </a>
                            <p class="text-xs text-gray-500 mb-2">Teal Blue</p>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$55.00</span>
                            </div>
                            <p class="text-xs text-sage mt-2">
                                <i class="fas fa-check-circle mr-1"></i>In Stock
                            </p>
                        </div>
                    </div>
                    
                </div>
            </div>

            <!-- ========== EMPTY STATE (Hidden by default) ========== -->
            <div id="empty-state" class="hidden py-20">
                <div class="max-w-md mx-auto text-center">
                    <!-- Empty Illustration -->
                    <div class="float-animation mb-8">
                        <div class="w-40 h-40 bg-rose-light rounded-full flex items-center justify-center mx-auto relative">
                            <i class="far fa-heart text-6xl text-rose-dark"></i>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-champagne rounded-full flex items-center justify-center">
                                <i class="fas fa-plus text-gray-600 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-gray-900 mb-4">
                        Your Wishlist is Empty
                    </h2>
                    <p class="text-gray-500 mb-8 leading-relaxed">
                        Start adding items you love to your wishlist. Click the heart icon on any product to save it here for later.
                    </p>
                    
                    <a href="#" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-shopping-bag"></i>
                        Continue Shopping
                    </a>
                    
                    <!-- Quick Category Links -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <p class="text-sm text-gray-500 mb-4">Explore our collections</p>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">
                                New Arrivals
                            </a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">
                                Best Sellers
                            </a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">
                                Dresses
                            </a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">
                                Sale
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <!-- ==================== RECOMMENDATIONS ==================== -->
    <section class="bg-cream py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-display text-2xl font-bold text-gray-900">You Might Also Like</h2>
                <a href="#" class="text-rose-dark font-medium text-sm hover:text-gray-900 transition-colors">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- Recommendation 1 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1562137369-1a1a0bc66744?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Satin Evening Gown" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <button class="add-to-wishlist absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 truncate">Satin Evening Gown</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$169.00</span>
                            <span class="text-sm text-gray-400 line-through">$199.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Recommendation 2 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Chiffon Midi Dress" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <button class="add-to-wishlist absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-sage text-white text-xs font-medium rounded-full">
                            New
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 truncate">Chiffon Midi Dress</h3>
                        <span class="font-semibold text-gray-900">$98.00</span>
                    </div>
                </div>
                
                <!-- Recommendation 3 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Pearl Necklace" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <button class="add-to-wishlist absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 truncate">Pearl Necklace</h3>
                        <span class="font-semibold text-gray-900">$65.00</span>
                    </div>
                </div>
                
                <!-- Recommendation 4 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Bohemian Print Dress" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <button class="add-to-wishlist absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-rose-dark transition-all shadow-sm">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 truncate">Bohemian Print Dress</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$72.00</span>
                            <span class="text-sm text-gray-400 line-through">$95.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
   <?php
include'include/footer.php';

?>
   