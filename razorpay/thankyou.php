<?php
session_start();
require 'include/db.php';

if (!isset($_GET['order_id'])) {
    die("Order not found");
}

$order_id = (int)$_GET['order_id'];

/* ===== FETCH ORDER ===== */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Invalid order");
}

/* ===== FETCH ORDERED PRODUCTS ===== */
$stmt = $pdo->prepare("
    SELECT * FROM ordered_products WHERE order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===== HEADER AFTER EVERYTHING IS VALID ===== */
include 'include/header.php';
?>



    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        
        <!-- ========== SUCCESS HERO SECTION ========== -->
        <div class="text-center mb-12">
            <!-- Success Checkmark -->
            <div class="success-checkmark w-24 h-24 md:w-32 md:h-32 bg-sage rounded-full flex items-center justify-center mx-auto mb-8 shadow-lg">
                <svg class="w-12 h-12 md:w-16 md:h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <!-- Thank You Message -->
            <div class="fade-in-up fade-in-up-1">
                <h1 class="font-display text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Thank You For Your Order!  🎉
                </h1>
                <p class="text-lg md:text-xl text-gray-600 mb-6 max-w-2xl mx-auto">
                    Your order has been confirmed and is being prepared with care. 
                    We can't wait for you to receive your new pieces!
                </p>
            </div>
            
            <!-- Order Number -->
            <div class="fade-in-up fade-in-up-2 inline-block bg-white rounded-2xl px-6 py-4 shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 mb-1">Order Number</p>
                <p class="font-mono text-xl md:text-2xl font-bold text-gray-900 tracking-wider">
                        #ORDER-<?= htmlspecialchars($order['id']) ?>
                    </p>

                <button class="mt-2 text-sm text-rose-dark hover:text-gray-900 transition-colors flex items-center gap-1 mx-auto" onclick="copyOrderNumber()">
                    <i class="far fa-copy"></i>
                    Copy
                </button>
            </div>
            
            <!-- Confirmation Email Notice -->
            <p class="fade-in-up fade-in-up-2 text-sm text-gray-500 mt-6">
                <i class="fas fa-envelope text-rose-dark mr-2"></i>
                A confirmation email has been sent to <strong>sarah@example.com</strong>
            </p>
        </div>

        <!-- ========== ORDER TIMELINE ========== -->
        <div class="fade-in-up fade-in-up-3 bg-white rounded-2xl p-6 md:p-8 shadow-sm mb-8">
            <h2 class="font-display text-xl font-semibold text-gray-900 mb-6 text-center">Order Status</h2>
            
            <div class="relative">
                <!-- Timeline -->
                <div class="flex justify-between items-center">
                    <!-- Step 1: Order Placed -->
                    <div class="timeline-step active flex flex-col items-center relative z-10">
                        <div class="timeline-dot w-10 h-10 md:w-12 md:h-12 rounded-full border-2 flex items-center justify-center bg-sage border-sage text-white shadow-md">
                            <i class="fas fa-check text-sm md:text-base"></i>
                        </div>
                        <p class="text-xs md:text-sm font-medium text-gray-900 mt-2 text-center">Order Placed</p>
                        <p class="text-xs text-gray-500 hidden md:block">Dec 15, 2024</p>
                    </div>
                    
                    <!-- Connector 1 -->
                    <div class="timeline-connector active flex-1 h-1 bg-sage mx-2 rounded-full"></div>
                    
                    <!-- Step 2: Processing -->
                    <div class="timeline-step active flex flex-col items-center relative z-10">
                        <div class="timeline-dot w-10 h-10 md:w-12 md:h-12 rounded-full border-2 flex items-center justify-center bg-sage border-sage text-white shadow-md">
                            <i class="fas fa-box text-sm md:text-base"></i>
                        </div>
                        <p class="text-xs md:text-sm font-medium text-gray-900 mt-2 text-center">Processing</p>
                        <p class="text-xs text-gray-500 hidden md:block">In progress</p>
                    </div>
                    
                    <!-- Connector 2 -->
                    <div class="timeline-connector flex-1 h-1 bg-gray-200 mx-2 rounded-full"></div>
                    
                    <!-- Step 3: Shipped -->
                    <div class="timeline-step upcoming flex flex-col items-center relative z-10">
                        <div class="timeline-dot w-10 h-10 md:w-12 md:h-12 rounded-full border-2 flex items-center justify-center border-gray-200 bg-white text-gray-400">
                            <i class="fas fa-truck text-sm md:text-base"></i>
                        </div>
                        <p class="text-xs md:text-sm font-medium text-gray-400 mt-2 text-center">Shipped</p>
                        <p class="text-xs text-gray-400 hidden md:block">Pending</p>
                    </div>
                    
                    <!-- Connector 3 -->
                    <div class="timeline-connector flex-1 h-1 bg-gray-200 mx-2 rounded-full"></div>
                    
                    <!-- Step 4: Delivered -->
                    <div class="timeline-step upcoming flex flex-col items-center relative z-10">
                        <div class="timeline-dot w-10 h-10 md:w-12 md:h-12 rounded-full border-2 flex items-center justify-center border-gray-200 bg-white text-gray-400">
                            <i class="fas fa-home text-sm md:text-base"></i>
                        </div>
                        <p class="text-xs md:text-sm font-medium text-gray-400 mt-2 text-center">Delivered</p>
                        <p class="text-xs text-gray-400 hidden md:block">Est. Dec 20-24</p>
                    </div>
                </div>
            </div>
            
            <!-- Current Status Message -->
            <div class="mt-8 p-4 bg-sage/10 rounded-xl text-center">
                <p class="text-gray-700">
                    <i class="fas fa-info-circle text-sage mr-2"></i>
                    <strong>Currently:</strong> Your order is being carefully packaged by our team.
                </p>
            </div>
        </div>

        <!-- ========== ORDER DETAILS GRID ========== -->
        <div class="fade-in-up fade-in-up-4 grid md:grid-cols-2 gap-6 mb-8">
            
            <!-- Order Summary -->
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-lg font-semibold text-gray-900">Order Summary</h2>
                    <span class="text-sm text-gray-500">3 items</span>
                </div>
                
                <!-- Items List -->
                <div class="space-y-4 mb-6">
                    <!-- Item 1 -->
                    <div class="flex gap-4">
                        <div class="w-16 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" alt="Silk Wrap Dress" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-gray-900 text-sm truncate">Silk Wrap Dress</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Ruby Red / M</p>
                            <p class="text-xs text-gray-500">Qty: 1</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">$144.00</p>
                        </div>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="flex gap-4">
                        <div class="w-16 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" alt="Floral Maxi Dress" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-gray-900 text-sm truncate">Floral Maxi Dress</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Blush Pink / S</p>
                            <p class="text-xs text-gray-500">Qty: 1</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">$89.00</p>
                        </div>
                    </div>
                    
                    <!-- Item 3 -->
                    <div class="flex gap-4">
                        <div class="w-16 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" alt="Gold Earrings" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-gray-900 text-sm truncate">Gold Earrings Set</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Rose Gold / One Size</p>
                            <p class="text-xs text-gray-500">Qty: 1</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">$45.00</p>
                        </div>
                    </div>
                </div>
                
                <!-- Price Breakdown -->
                <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">$278.00</span>
                    </div>
                    <div class="flex justify-between text-sage">
                        <span>Discount (SUMMER20)</span>
                        <span>-$55.60</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="text-gray-900">FREE</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="text-gray-900">$17.79</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-gray-100">
                        <span class="font-semibold text-gray-900">Total Paid</span>
                        <span class="font-bold text-lg text-gray-900">$240.19</span>
                    </div>
                </div>
            </div>
            
            <!-- Shipping & Payment Info -->
            <div class="space-y-6">
                <!-- Estimated Delivery -->
                <div class="bg-gradient-to-br from-rose-light to-champagne rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-sm">
                            <i class="fas fa-truck text-rose-dark text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Estimated Delivery</p>
                            <p class="font-display text-xl font-bold text-gray-900">December 20 - 24, 2024</p>
                            <p class="text-xs text-gray-500 mt-1">Standard Shipping (Free)</p>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Address -->
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <h3 class="font-medium text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-rose-dark"></i>
                        Shipping Address
                    </h3>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p class="font-medium text-gray-900">Sarah Anderson</p>
                        <p>123 Fashion Avenue, Apt 4B</p>
                        <p>New York, NY 10001</p>
                        <p>United States</p>
                        <p class="text-gray-500">+1 (555) 123-4567</p>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <h3 class="font-medium text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-credit-card text-rose-dark"></i>
                        Payment Method
                    </h3>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-8 bg-gray-100 rounded flex items-center justify-center">
                            <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="h-5">
                        </div>
                        <div class="text-sm">
                            <p class="text-gray-900">Visa ending in 4242</p>
                            <p class="text-gray-500">Exp: 12/26</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== WHAT'S NEXT SECTION ========== -->
        <div class="fade-in-up fade-in-up-5 bg-white rounded-2xl p-6 md:p-8 shadow-sm mb-8">
            <h2 class="font-display text-xl font-semibold text-gray-900 mb-6 text-center">What Happens Next?</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-rose-light rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-2">Order Preparation</h3>
                    <p class="text-sm text-gray-600">Our team is carefully packaging your items with love and attention to detail.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-rose-light rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shipping-fast text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-2">Shipping Updates</h3>
                    <p class="text-sm text-gray-600">You'll receive an email with tracking info once your order ships.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-rose-light rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gift text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-2">Enjoy Your Purchase!</h3>
                    <p class="text-sm text-gray-600">Unbox your beautiful new pieces and share your style with us!</p>
                </div>
            </div>
        </div>

        <!-- ========== ACTION BUTTONS ========== -->
        <div class="fade-in-up fade-in-up-5 flex flex-col sm:flex-row gap-4 justify-center mb-12 no-print">
            <a href="category.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-shopping-bag"></i>
                Continue Shopping
            </a>
            <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-rose-dark hover:text-rose-dark transition-all">
                <i class="fas fa-print"></i>
                Print Receipt
            </button>
            <a href="#" class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-rose-dark hover:text-rose-dark transition-all">
                <i class="fas fa-location-arrow"></i>
                Track Order
            </a>
        </div>

        <!-- ========== SHARE YOUR STYLE ========== -->
        <div class="bg-gradient-to-r from-rose-light via-champagne to-rose-light rounded-2xl p-6 md:p-8 text-center mb-8 no-print">
            <h3 class="font-display text-xl font-semibold text-gray-900 mb-2">Share Your Style</h3>
            <p class="text-gray-600 mb-6">Tag us when your order arrives for a chance to be featured!</p>
            
            <div class="flex items-center justify-center gap-4">
                <a href="#" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-pink-500 hover:shadow-md transition-all">
                    <i class="fab fa-instagram text-xl"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-blue-500 hover:shadow-md transition-all">
                    <i class="fab fa-facebook-f text-xl"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-sky-500 hover:shadow-md transition-all">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 hover:shadow-md transition-all">
                    <i class="fab fa-pinterest-p text-xl"></i>
                </a>
            </div>
            
            <p class="text-sm text-gray-500 mt-4">
                <i class="fas fa-hashtag text-rose-dark"></i> #BLOOMstyle #BLOOMfashion
            </p>
        </div>

        <!-- ========== SUPPORT SECTION ========== -->
        <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm mb-8">
            <div class="text-center mb-6">
                <h3 class="font-display text-xl font-semibold text-gray-900 mb-2">Need Help?</h3>
                <p class="text-gray-600">Our friendly support team is here for you</p>
            </div>
            
            <div class="grid sm:grid-cols-3 gap-4">
                <!-- Email Support -->
                <a href="mailto:support@bloom.com" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-rose-light transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <i class="fas fa-envelope text-rose-dark"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Email Us</p>
                        <p class="text-sm text-gray-500">support@bloom.com</p>
                    </div>
                </a>
                
                <!-- Phone Support -->
                <a href="tel:+15551234567" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-rose-light transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <i class="fas fa-phone text-rose-dark"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Call Us</p>
                        <p class="text-sm text-gray-500">+1 (555) 123-4567</p>
                    </div>
                </a>
                
                <!-- Live Chat -->
                <button class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-rose-light transition-colors group text-left w-full">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <i class="fas fa-comments text-rose-dark"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Live Chat</p>
                        <p class="text-sm text-gray-500">Available 24/7</p>
                    </div>
                </button>
            </div>
            
            <!-- FAQ Link -->
            <div class="text-center mt-6">
                <a href="#" class="text-sm text-rose-dark hover:text-gray-900 transition-colors">
                    <i class="fas fa-question-circle mr-1"></i>
                    Visit our FAQ for common questions
                </a>
            </div>
        </div>

        <!-- ========== RECOMMENDATIONS ========== -->
        <div class="no-print">
            <h2 class="font-display text-2xl font-semibold text-gray-900 mb-6 text-center">Complete Your Look</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Product 1 -->
                <a href="#" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Pearl Necklace" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 truncate group-hover:text-rose-dark transition-colors">Pearl Necklace</h3>
                        <p class="text-sm font-semibold text-gray-900 mt-1">$65.00</p>
                    </div>
                </a>
                
                <!-- Product 2 -->
                <a href="#" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Silk Blouse" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 truncate group-hover:text-rose-dark transition-colors">Silk Blouse</h3>
                        <p class="text-sm font-semibold text-gray-900 mt-1">$75.00</p>
                    </div>
                </a>
                
                <!-- Product 3 -->
                <a href="#" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Embroidered Kurti" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 truncate group-hover:text-rose-dark transition-colors">Embroidered Kurti</h3>
                        <p class="text-sm font-semibold text-gray-900 mt-1">$55.00</p>
                    </div>
                </a>
                
                <!-- Product 4 -->
                <a href="#" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Chiffon Dress" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 truncate group-hover:text-rose-dark transition-colors">Chiffon Midi Dress</h3>
                        <p class="text-sm font-semibold text-gray-900 mt-1">$98.00</p>
                    </div>
                </a>
            </div>
        </div>

    </main>

    <!-- ==================== FOOTER (Minimal) ==================== -->
    <?php  include'include/footer.php'; ?>