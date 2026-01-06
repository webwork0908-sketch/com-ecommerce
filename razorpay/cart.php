<?php
session_start();
// 🔥 FORCE REMOVE CORRUPT CART ITEMS

// REMOVE INVALID CART ITEMS (₹0, empty products)
if (isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], function ($item) {
        return isset($item['id'], $item['name'], $item['price'], $item['qty'], $item['image'])
            && (int)$item['id'] > 0
            && (float)$item['price'] > 0
            && (int)$item['qty'] > 0
            && trim($item['name']) !== '';
    }));
}


/* ========== REMOVE ITEM (MUST BE FIRST) ========== */
if (isset($_GET['remove'])) {
    $index = (int) $_GET['remove'];

    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
    }

    header("Location: cart.php");
    exit;
}
    
?>

<?php include 'include/header.php'; ?>


    <!-- ==================== BREADCRUMB ==================== -->
    <div class="pt-20 md:pt-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm">
                <a href="#" class="text-gray-500 hover:text-rose-dark transition-colors">Home</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-3"></i>
                <span class="text-gray-900 font-medium">Shopping Cart</span>
            </nav>
        </div>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="bg-white min-h-screen pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Page Title -->
            <div class="py-8 border-b border-gray-100">
                <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900">Shopping Cart</h1>
                  <p class="text-gray-500 mt-2">
                        <?php
                        $itemCount = 0;
                        if (!empty($_SESSION['cart'])) {
                            $itemCount = array_sum(array_column($_SESSION['cart'], 'qty'));
                        }
                        ?>
                        <p class="text-gray-500 mt-2">
                            <?= $itemCount ?> items in your cart
                        </p>

                    </p>

                    </p>

            </div>

            <!-- Cart Content -->
            <div id="cart-content" class="grid lg:grid-cols-3 gap-8 lg:gap-12 py-8">
       
                <!-- ========== CART ITEMS ========== -->
                <div class="lg:col-span-2">
                    <!-- Free Shipping Progress -->
                    <div class="bg-rose-light rounded-2xl p-4 mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-truck text-rose-dark"></i>
                                <span class="text-sm font-medium text-gray-800">Free Shipping Progress</span>
                            </div>
                            <span class="text-sm text-gray-600">$<span id="remaining-amount">12</span> away</span>
                        </div>
                        <div class="h-2 bg-white rounded-full overflow-hidden">
                            <div id="shipping-progress" class="progress-fill h-full bg-rose-dark rounded-full" style="width: 76%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Add $12.00 more to qualify for <strong>FREE shipping!</strong></p>
                    </div>

                    <!-- Cart Items List -->
                    <div id="cart-items" class="space-y-6">

                            <?php
                            $subtotal = 0;

                            if (!empty($_SESSION['cart'])):
                            foreach ($_SESSION['cart'] as $index => $item):
                                $itemTotal = $item['price'] * $item['qty'];
                                $subtotal += $itemTotal;
                            ?>
                                <div class="bg-gray-50 rounded-2xl p-4 md:p-6">
                                    <div class="flex gap-6">

                                        <div class="w-24 h-32 rounded-xl overflow-hidden bg-gray-200">
                                            <img src="<?= $item['image'] ?>" class="w-full h-full object-cover">
                                        </div>

                                        <div class="flex-1">
                                            <div class="flex justify-between">
                                                <h3 class="font-medium"><?= htmlspecialchars($item['name']) ?></h3>
                                               <a href="cart.php?remove=<?= $index ?>" class="text-red-500">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <p class="font-semibold">₹<?= number_format($item['price']) ?></p>
                                                <p class="text-sm">Qty: <?= $item['qty'] ?></p>
                                                <p class="font-semibold">₹<?= number_format($itemTotal) ?></p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <p class="text-gray-500">Your cart is empty.</p>
                            <?php endif; ?>

                      </div>

                      
                     
                    <!-- Continue Shopping -->
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <a href="#" class="inline-flex items-center gap-2 text-rose-dark font-medium hover:text-gray-900 transition-colors">
                            <i class="fas fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- ========== ORDER SUMMARY ========== -->
               <?php
                    $shipping = $subtotal > 500 ? 0 : 99;
                    $tax = $subtotal * 0.05;
                    $total = $subtotal + $shipping + $tax;
                    ?>

                            <div class="lg:col-span-1">
                            <!-- Promo Code -->
                            <div class="mb-6">
                                <label class="text-sm font-medium text-gray-700 mb-2 block">Promo Code</label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <input 
                                            type="text" 
                                            id="promo-input"
                                            placeholder="Enter code" 
                                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-rose-dark focus:ring-1 focus:ring-rose-dark transition-colors"
                                        >
                                        <div id="promo-success" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-sage">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <button id="apply-promo" class="px-5 py-3 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-rose-dark transition-colors">
                                        Apply
                                    </button>
                                </div>
                                <p id="promo-message" class="text-xs mt-2 hidden"></p>
                                
                                <!-- Applied Promo Tag -->
                                <div id="applied-promo" class="hidden mt-3 p-3 bg-sage/10 rounded-xl">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-tag text-sage"></i>
                                            <span class="text-sm font-medium text-gray-800">SUMMER20</span>
                                        </div>
                                        <button id="remove-promo" class="text-gray-400 hover:text-red-500 transition-colors">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <p class="text-xs text-sage mt-1">20% off applied!</p>
                                </div>
                            </div>
                            
                            <!-- Summary Details -->
                            <div class="space-y-4 py-4 border-t border-gray-200">
                               <div class="flex justify-between text-sm">
                                    <span>Subtotal</span>
                                    <span>₹<?= number_format($subtotal) ?></span>
                                </div>

                                <div class="flex justify-between text-sm">
                                    <span>Shipping</span>
                                    <span>₹<?= number_format($shipping) ?></span>
                                </div>

                                <div class="flex justify-between text-sm">
                                    <span>Tax</span>
                                    <span>₹<?= number_format($tax) ?></span>
                                </div>

                                <div class="flex justify-between text-lg font-semibold mt-4">
                                    <span>Total</span>
                                    <span>₹<?= number_format($total) ?></span>
                                </div>

                            </div>
                            
                            <!-- Total -->
                            <div class="max-w-4xl mx-auto mt-6 p-6 bg-white rounded-2xl shadow">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-medium text-gray-600">Total Amount</span>
                                    <span class="text-2xl font-semibold text-black">
                                      ₹<?= number_format($total) ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Checkout Button -->
                            <form action="checkout.php" method="POST">
                               <input type="hidden" name="total" value="<?= $total ?>">
                                <button type="submit"
                                    class="w-full bg-black text-white py-4 rounded-full text-lg font-semibold">
                                    🔒 Proceed to Checkout
                                </button>
                            </form>

                            <!-- PayPal Button -->
                            <button class="w-full bg-yellow-400 text-black py-4 rounded-full text-lg font-semibold mt-3">
                               Pay ₹<?= number_format($total) ?> with PayPal

                            </button>

                            <!-- Trust Badges -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex items-center justify-center gap-4 mb-4">
                                    <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="h-6 opacity-70">
                                    <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="Mastercard" class="h-6 opacity-70">
                                    <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" class="h-6 opacity-70">
                                    <img src="https://img.icons8.com/color/48/apple-pay.png" alt="Apple Pay" class="h-6 opacity-70">
                                </div>
                                <div class="flex items-center justify-center gap-2 text-xs text-gray-500">
                                    <i class="fas fa-shield-alt text-sage"></i>
                                    Secure SSL Encrypted Payment
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delivery Info -->
                        <div class="mt-4 p-4 bg-rose-light rounded-2xl">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-truck text-rose-dark"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 text-sm">Estimated Delivery</h4>
                                    <p class="text-sm text-gray-600">Dec 20 - Dec 24</p>
                                    <p class="text-xs text-gray-500 mt-1">Free shipping on orders over $50</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Return Policy -->
                        <div class="mt-4 p-4 bg-gray-100 rounded-2xl">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-undo text-gray-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 text-sm">Easy Returns</h4>
                                    <p class="text-xs text-gray-500">30-day return policy. No questions asked.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== EMPTY CART STATE (Hidden by default) ========== -->
            <div id="empty-cart" class="hidden py-20 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-32 h-32 bg-rose-light rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-shopping-bag text-5xl text-rose-dark"></i>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-gray-900 mb-4">Your Cart is Empty</h2>
                    <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet. Start shopping to fill it up!</p>
                    <a href="#" class="inline-flex items-center gap-2 px-8 py-4 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-colors">
                        <i class="fas fa-shopping-bag"></i>
                        Start Shopping
                    </a>
                    
                    <!-- Quick Links -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h3 class="font-medium text-gray-900 mb-4">Popular Categories</h3>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">Dresses</a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">Tops</a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">Accessories</a>
                            <a href="#" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-rose-light hover:text-rose-dark transition-colors">Sale</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== SAVED FOR LATER ==================== -->
    <section class="bg-cream py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-display text-2xl font-bold text-gray-900">Saved for Later</h2>
                <span class="text-sm text-gray-500">2 items</span>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- Saved Item 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm group">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Chiffon Midi Dress" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-rose-dark shadow-sm hover:bg-rose-light transition-colors">
                            <i class="fas fa-heart text-sm"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Chiffon Midi Dress</h3>
                        <p class="text-sm font-semibold text-gray-900 mb-3">$98.00</p>
                        <button class="w-full py-2 bg-gray-900 text-white text-sm font-medium rounded-full hover:bg-rose-dark transition-colors">
                            Add to Cart
                        </button>
                    </div>
                </div>
                
                <!-- Saved Item 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm group">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Pearl Necklace" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-rose-dark shadow-sm hover:bg-rose-light transition-colors">
                            <i class="fas fa-heart text-sm"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Pearl Necklace</h3>
                        <p class="text-sm font-semibold text-gray-900 mb-3">$65.00</p>
                        <button class="w-full py-2 bg-gray-900 text-white text-sm font-medium rounded-full hover:bg-rose-dark transition-colors">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== YOU MAY ALSO LIKE ==================== -->
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold text-gray-900 mb-8">You May Also Like</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- Recommendation 1 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 group hover:shadow-lg transition-shadow">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1562137369-1a1a0bc66744?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Satin Evening Gown" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                        <span class="absolute top-3 left-3 px-2 py-1 bg-rose-dark text-white text-xs font-medium rounded-full">-15%</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Satin Evening Gown</h3>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">$169.00</span>
                            <span class="text-sm text-gray-400 line-through">$199.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Recommendation 2 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 group hover:shadow-lg transition-shadow">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Silk Blouse" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                        <span class="absolute top-3 left-3 px-2 py-1 bg-sage text-white text-xs font-medium rounded-full">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Silk Blouse</h3>
                        <span class="font-semibold text-gray-900">$65.00</span>
                    </div>
                </div>
                
                <!-- Recommendation 3 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 group hover:shadow-lg transition-shadow">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Embroidered Kurti" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Embroidered Kurti</h3>
                        <span class="font-semibold text-gray-900">$55.00</span>
                    </div>
                </div>
                
                <!-- Recommendation 4 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 group hover:shadow-lg transition-shadow">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                            alt="Little Black Dress" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                        <span class="absolute top-3 left-3 px-2 py-1 bg-gray-900 text-white text-xs font-medium rounded-full">Bestseller</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm mb-1 line-clamp-1">Little Black Dress</h3>
                        <span class="font-semibold text-gray-900">$98.00</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <?php  include'include/footer.php'; ?>