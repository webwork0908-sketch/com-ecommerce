    <?php 
    include'include/header.php' ;
    ?>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative min-h-screen item-center flex  pt-16 md:pt-20">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                alt="Fashion Hero" 
                class="w-full h-full object-cover object-center "
            >
            <div class="absolute inset-0 bg-gradient-to-r from-white/10 via-white/50 to-transparent"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl px-2 sm:px-6 lg:px-8 py-20">

            <div class="max-w-xl text-left ml-3">
                <span class="inline-block px-4 py-2 bg-rose-light text-rose-dark text-sm font-medium rounded-full animate-pulse mb-6">
                    ✨ New Summer Collection 2024
                </span>
                <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                    Embrace Your
                    <span class="block text-rose-dark">Unique Style</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-600 mb-8 leading-relaxed">
                    Discover our curated collection of elegant women's fashion. 
                    From timeless classics to modern trends, find pieces that celebrate 
                    your individuality.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="category.php" class="inline-flex items-center justify-center px-8 py-4 bg-gray-900 text-white font-medium rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        Shop Now
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="about.php" class="inline-flex items-center justify-center px-8 py-4 border-2 border-gray-900 text-gray-900 font-medium rounded-full hover:bg-gray-900 hover:text-white transition-all duration-300">
                       Know more
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="flex items-center gap-8 mt-12 pt-8 border-t border-gray-200">
                    <div>
                        <p class="font-display text-3xl font-bold text-gray-900">500+</p>
                        <p class="text-sm text-gray-500">Products</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl font-bold text-gray-900">15k+</p>
                        <p class="text-sm text-gray-500">Happy Customers</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl font-bold text-gray-900">4.9</p>
                        <p class="text-sm text-gray-500">Rating ⭐</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <div class="w-6 h-10 border-2 border-gray-400 rounded-full flex justify-center pt-2">
                <div class="w-1 h-3 bg-gray-400 rounded-full animate-pulse"></div>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURED CATEGORIES ==================== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">Browse By</span>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-2">Featured Categories</h2>
                <div class="w-24 h-1 bg-rose mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Categories Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Category 1: Dresses -->
                <a href="#" class="group relative overflow-hidden rounded-2xl aspect-[3/4] shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=783&q=80" 
                        alt="Dresses" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="font-display text-xl md:text-2xl font-semibold text-white mb-1">Dresses</h3>
                        <p class="text-white/80 text-sm">120+ Styles</p>
                        <span class="inline-flex items-center text-white text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Explore <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </div>
                </a>
                
                <!-- Category 2: Tops -->
                <a href="#" class="group relative overflow-hidden rounded-2xl aspect-[3/4] shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?ixlib=rb-4.0.3&auto=format&fit=crop&w=687&q=80" 
                        alt="Tops" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="font-display text-xl md:text-2xl font-semibold text-white mb-1">Tops</h3>
                        <p class="text-white/80 text-sm">85+ Styles</p>
                        <span class="inline-flex items-center text-white text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Explore <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </div>
                </a>
                
                <!-- Category 3: Ethnic Wear -->
                <a href="#" class="group relative overflow-hidden rounded-2xl aspect-[3/4] shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=687&q=80" 
                        alt="Ethnic Wear" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="font-display text-xl md:text-2xl font-semibold text-white mb-1">Ethnic Wear</h3>
                        <p class="text-white/80 text-sm">150+ Styles</p>
                        <span class="inline-flex items-center text-white text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Explore <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </div>
                </a>
                
                <!-- Category 4: Accessories -->
                <a href="#" class="group relative overflow-hidden rounded-2xl aspect-[3/4] shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?ixlib=rb-4.0.3&auto=format&fit=crop&w=688&q=80" 
                        alt="Accessories" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="font-display text-xl md:text-2xl font-semibold text-white mb-1">Accessories</h3>
                        <p class="text-white/80 text-sm">200+ Items</p>
                        <span class="inline-flex items-center text-white text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Explore <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== BEST SELLERS ==================== -->
    <section class="py-20 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12">
                <div>
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">Top Picks</span>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-2">Best Sellers</h2>
                    <div class="w-24 h-1 bg-rose mt-4 rounded-full"></div>
                </div>
                <a href="#" class="mt-4 md:mt-0 inline-flex items-center text-rose-dark font-medium hover:text-gray-900 transition-colors">
                    View All Products
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <!-- Products Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <!-- Product Card 1 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=688&q=80" 
                            alt="Floral Maxi Dress" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <span class="absolute top-4 left-4 px-3 py-1 bg-rose-dark text-white text-xs font-medium rounded-full">
                            Bestseller
                        </span>
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center text-gray-600 hover:text-rose-dark hover:bg-white transition-all opacity-0 group-hover:opacity-100">
                           <a href="wishlist.php"><i class="far fa-heart text-lg"></i></a>
                        </button>
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="w-full py-3 bg-white text-gray-900 font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">
                            Floral Maxi Dress
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">Summer Collection</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$89.00</span>
                                <span class="text-sm text-gray-400 line-through">$120.00</span>
                            </div>
                            <div class="flex items-center text-yellow-400 text-sm">
                                <i class="fas fa-star"></i>
                                <span class="ml-1 text-gray-600">4.8</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Card 2 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=705&q=80" 
                            alt="Silk Blouse" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <span class="absolute top-4 left-4 px-3 py-1 bg-sage text-white text-xs font-medium rounded-full">
                            New
                        </span>
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center text-gray-600 hover:text-rose-dark hover:bg-white transition-all opacity-0 group-hover:opacity-100">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="w-full py-3 bg-white text-gray-900 font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">
                            Silk Blouse
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">Premium Collection</p>
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-900">$65.00</span>
                            <div class="flex items-center text-yellow-400 text-sm">
                                <i class="fas fa-star"></i>
                                <span class="ml-1 text-gray-600">4.9</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Card 3 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?ixlib=rb-4.0.3&auto=format&fit=crop&w=880&q=80" 
                            alt="Embroidered Kurti" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center text-gray-600 hover:text-rose-dark hover:bg-white transition-all opacity-0 group-hover:opacity-100">
                            <i class="far fa-heart"></i>
                        </button>
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="w-full py-3 bg-white text-gray-900 font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">
                            Embroidered Kurti
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">Ethnic Collection</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">$55.00</span>
                                <span class="text-sm text-gray-400 line-through">$75.00</span>
                            </div>
                            <div class="flex items-center text-yellow-400 text-sm">
                                <i class="fas fa-star"></i>
                                <span class="ml-1 text-gray-600">4.7</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Card 4 -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=687&q=80" 
                            alt="Gold Earrings Set" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <span class="absolute top-4 left-4 px-3 py-1 bg-champagne text-gray-800 text-xs font-medium rounded-full">
                            Trending
                        </span>
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center text-rose-dark hover:bg-white transition-all opacity-0 group-hover:opacity-100">
                            <i class="fas fa-heart"></i>
                        </button>
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="w-full py-3 bg-white text-gray-900 font-medium rounded-full hover:bg-rose-dark hover:text-white transition-colors">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-1 group-hover:text-rose-dark transition-colors">
                            Gold Earrings Set
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">Accessories</p>
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-900">$45.00</span>
                            <div class="flex items-center text-yellow-400 text-sm">
                                <i class="fas fa-star"></i>
                                <span class="ml-1 text-gray-600">5.0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== PROMOTIONAL BANNER ==================== -->
    <section class="relative py-20 overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0">
            <img 
                src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=2032&q=80" 
                alt="Summer Sale" 
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-rose-dark/90 to-rose/80"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center text-white">
                <span class="inline-block px-6 py-2 border-2 border-white/50 rounded-full text-sm font-medium mb-6 animate-pulse">
                    🌸 Limited Time Offer
                </span>
                <h2 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                    Summer Sale
                </h2>
                <p class="text-xl md:text-2xl font-light mb-4">
                    Up to <span class="font-bold text-3xl md:text-4xl">50% OFF</span>
                </p>
                <p class="text-white/80 mb-8 max-w-lg mx-auto">
                    Refresh your wardrobe with our stunning summer collection. 
                    From breezy dresses to chic accessories – all at irresistible prices.
                </p>
                
                <!-- Countdown Timer -->
                <div class="flex justify-center gap-4 mb-8">
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 min-w-[70px]">
                        <span class="block text-2xl md:text-3xl font-bold" id="days">05</span>
                        <span class="text-xs uppercase tracking-wider">Days</span>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 min-w-[70px]">
                        <span class="block text-2xl md:text-3xl font-bold" id="hours">12</span>
                        <span class="text-xs uppercase tracking-wider">Hours</span>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 min-w-[70px]">
                        <span class="block text-2xl md:text-3xl font-bold" id="minutes">45</span>
                        <span class="text-xs uppercase tracking-wider">Mins</span>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 min-w-[70px]">
                        <span class="block text-2xl md:text-3xl font-bold" id="seconds">30</span>
                        <span class="text-xs uppercase tracking-wider">Secs</span>
                    </div>
                </div>
                
                <a href="#" class="inline-flex items-center justify-center px-10 py-4 bg-white text-rose-dark font-semibold rounded-full hover:bg-gray-900 hover:text-white transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Shop the Sale
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURES SECTION ==================== -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="text-center group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-rose-light rounded-full flex items-center justify-center group-hover:bg-rose-dark group-hover:text-white transition-colors">
                        <i class="fas fa-shipping-fast text-2xl text-rose-dark group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-1">Free Shipping</h3>
                    <p class="text-sm text-gray-500">On orders over $50</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="text-center group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-rose-light rounded-full flex items-center justify-center group-hover:bg-rose-dark group-hover:text-white transition-colors">
                        <i class="fas fa-undo text-2xl text-rose-dark group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-1">Easy Returns</h3>
                    <p class="text-sm text-gray-500">30-day return policy</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="text-center group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-rose-light rounded-full flex items-center justify-center group-hover:bg-rose-dark group-hover:text-white transition-colors">
                        <i class="fas fa-lock text-2xl text-rose-dark group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-1">Secure Payment</h3>
                    <p class="text-sm text-gray-500">100% secure checkout</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="text-center group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-rose-light rounded-full flex items-center justify-center group-hover:bg-rose-dark group-hover:text-white transition-colors">
                        <i class="fas fa-headset text-2xl text-rose-dark group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-1">24/7 Support</h3>
                    <p class="text-sm text-gray-500">Dedicated support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== NEWSLETTER SECTION ==================== -->
    <section class="py-20 bg-cream">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white rounded-3xl p-8 md:p-12 shadow-lg">
                <span class="inline-block w-16 h-16 bg-rose-light rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-envelope text-2xl text-rose-dark"></i>
                </span>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Join Our Newsletter
                </h2>
                <p class="text-gray-600 mb-8 max-w-lg mx-auto">
                    Subscribe to get special offers, early access to new arrivals, 
                    and styling tips directly to your inbox.
                </p>
                
                <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input 
                        type="email" 
                        placeholder="Enter your email address" 
                        class="flex-1 px-6 py-4 border border-gray-200 rounded-full focus:outline-none focus:border-rose-dark focus:ring-2 focus:ring-rose-light transition-all"
                    >
                    <button 
                        type="submit" 
                        class="px-8 py-4 bg-rose-dark text-white font-medium rounded-full hover:bg-gray-900 transition-colors whitespace-nowrap"
                    >
                        Subscribe
                    </button>
                </form>
                
                <p class="text-xs text-gray-400 mt-4">
                    By subscribing, you agree to our Privacy Policy. Unsubscribe anytime.
                </p>
            </div>
        </div>
    </section>

    <!-- ==================== INSTAGRAM FEED ==================== -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-display text-3xl font-bold text-gray-900">
                    <i class="fab fa-instagram text-rose-dark mr-2"></i>
                    Follow Us @bloomfashion
                </h2>
            </div>
            
            <div class="grid grid-cols-3 md:grid-cols-6 gap-2 md:gap-4">
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1581044777550-4cfa60707c03?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg hidden md:block">
                    <img src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg hidden md:block">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <?php include'include/footer.php' ;?>