<?php
session_start();
include'include/header.php';
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}



// Save order temporarily (later DB)
$_SESSION['checkout_total'] = $total;
?>


<h1>Checkout Page</h1>
<p>Total Amount: ₹<?= number_format($total) ?></p>


    <!-- ==================== PROGRESS STEPS ==================== -->
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-center">
                <div class="flex items-center">
                    <!-- Step 1: Cart -->
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-sage text-white rounded-full flex items-center justify-center text-sm font-medium">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium text-gray-900 hidden sm:block">Cart</span>
                    </div>
                    
                    <!-- Connector -->
                    <div class="w-12 sm:w-24 h-0.5 bg-sage mx-2 sm:mx-4"></div>
                    
                    <!-- Step 2: Checkout (Active) -->
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-rose-dark text-white rounded-full flex items-center justify-center text-sm font-medium">
                            2
                        </div>
                        <span class="ml-2 text-sm font-medium text-rose-dark hidden sm:block">Checkout</span>
                    </div>
                    
                    <!-- Connector -->
                    <div class="w-12 sm:w-24 h-0.5 bg-gray-200 mx-2 sm:mx-4"></div>
                    
                    <!-- Step 3: Confirmation -->
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">
                            3
                        </div>
                        <span class="ml-2 text-sm font-medium text-gray-400 hidden sm:block">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Mobile Order Summary Toggle -->
        <div class="lg:hidden mb-6">
            <button id="mobile-summary-toggle" class="w-full bg-white rounded-xl p-4 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-shopping-bag text-rose-dark"></i>
                    <span class="font-medium text-gray-900">Order Summary</span>
                    <span class="text-sm text-gray-500">(3 items)</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-bold text-gray-900">$308.23</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform" id="summary-chevron"></i>
                </div>
            </button>
            
            <!-- Mobile Summary Content -->
            <div id="mobile-summary-content" class="summary-content bg-white rounded-b-xl shadow-sm -mt-2">
                <div class="p-4 pt-6 border-t border-gray-100">
                    <!-- Items Preview -->
                    <div class="space-y-4 mb-4">
                        <div class="flex gap-3">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Silk Wrap Dress" class="w-16 h-20 object-cover rounded-lg">
                                <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Silk Wrap Dress</p>
                                <p class="text-xs text-gray-500">Ruby Red / M</p>
                                <p class="text-sm font-medium text-gray-900 mt-1">$144.00</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Floral Maxi Dress" class="w-16 h-20 object-cover rounded-lg">
                                <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Floral Maxi Dress</p>
                                <p class="text-xs text-gray-500">Blush Pink / S</p>
                                <p class="text-sm font-medium text-gray-900 mt-1">$89.00</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Totals -->
                    <div class="space-y-2 pt-4 border-t border-gray-100 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">$278.00</span>
                        </div>
                        <div class="flex justify-between text-sage">
                            <span>Discount (SUMMER20)</span>
                            <span>-$55.60</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium text-sage">FREE</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-medium">$17.79</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-5 gap-8 lg:gap-12">
            
            <!-- ==================== CHECKOUT FORM ==================== -->
            <div class="lg:col-span-3">
                   <form id="checkout-form" method="POST" action="place-order.php">
                 <input type="hidden" name="total" value="<?= $total ?>">

                    <!-- ========== EXPRESS CHECKOUT ========== -->
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-4">Express Checkout</h2>
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" class="py-3 px-4 bg-black text-white rounded-xl font-medium hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                                <i class="fab fa-apple text-xl"></i>
                                <span class="hidden sm:inline">Pay</span>
                            </button>
                            <button type="button" class="py-3 px-4 bg-[#5A31F4] text-white rounded-xl font-medium hover:bg-[#4925d1] transition-colors flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12.5 3.5c-4.1 0-7.5 3.4-7.5 7.5s3.4 7.5 7.5 7.5 7.5-3.4 7.5-7.5-3.4-7.5-7.5-7.5z"/>
                                </svg>
                                <span class="hidden sm:inline">Shop Pay</span>
                            </button>
                            <button type="button" class="py-3 px-4 bg-[#FFC439] text-[#003087] rounded-xl font-medium hover:bg-[#f5bb35] transition-colors flex items-center justify-center gap-2">
                                <i class="fab fa-paypal text-xl"></i>
                                <span class="hidden sm:inline">PayPal</span>
                            </button>
                        </div>
                        
                        <!-- Divider -->
                        <div class="flex items-center gap-4 my-6">
                            <div class="flex-1 h-px bg-gray-200"></div>
                            <span class="text-sm text-gray-400">or continue with</span>
                            <div class="flex-1 h-px bg-gray-200"></div>
                        </div>
                        
                        <!-- Guest Checkout Notice -->
                        <p class="text-sm text-gray-500 text-center">
                            Already have an account? 
                            <a href="#" class="text-rose-dark font-medium hover:underline">Log in</a>
                            for faster checkout
                        </p>
                    </div>

                    <!-- ========== CONTACT INFORMATION ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-display text-xl font-semibold text-gray-900">Contact Information</h2>
                            <span class="text-xs text-gray-400">* Required</span>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address <span class="text-rose-dark">*</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email"
                                        placeholder="you@example.com"
                                        required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                    >
                                    <div class="validation-icon absolute right-4 top-1/2 -translate-y-1/2 hidden">
                                        <i class="fas fa-check-circle text-sage"></i>
                                    </div>
                                </div>
                                <p class="error-message text-xs text-red-500 mt-1 hidden">Please enter a valid email address</p>
                            </div>
                            
                            <!-- Name Fields -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">
                                        First Name <span class="text-rose-dark">*</span>
                                    </label>
                                    <input type="text" name="first_name" placeholder="First Name" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all">
                                </div>
                                <div>
                                    <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">
                                        Last Name <span class="text-rose-dark">*</span>
                                    </label>
                                  <input type="text" 
                                  name="last_name" 
                                  placeholder="Last Name" required
                                 
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all">


                                </div>
                            </div>
                            
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-rose-dark">*</span>
                                </label>
                                <div class="flex">
                                    <select class="px-3 py-3 border border-gray-200 rounded-l-xl text-sm bg-gray-50 border-r-0 focus:ring-0">
                                        <option value="+1">🇺🇸 +1</option>
                                        <option value="+44">🇬🇧 +44</option>
                                        <option value="+91">🇮🇳 +91</option>
                                        <option value="+61">🇦🇺 +61</option>
                                    </select>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone"
                                        placeholder="(555) 123-4567"
                                        required
                                        class="flex-1 px-4 py-3 border border-gray-200 rounded-r-xl text-sm transition-all"
                                    >
                                </div>
                                <p class="text-xs text-gray-400 mt-1">For delivery updates and notifications</p>
                            </div>
                            
                            <!-- Newsletter Opt-in -->
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="text-sm text-gray-600">
                                    Email me with news and exclusive offers
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- ========== SHIPPING ADDRESS ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="font-display text-xl font-semibold text-gray-900 mb-6">Shipping Address</h2>
                        
                        <div class="space-y-4">
                            <!-- Country -->
                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                    Country/Region <span class="text-rose-dark">*</span>
                                </label>
                                <select 
                                    id="country" 
                                    name="country"
                                    required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all bg-white"
                                >
                                    <option value="">Select country</option>
                                    <option value="US" selected>United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="IN">India</option>
                                </select>
                            </div>
                            
                            <!-- Address Line 1 -->
                            <div>
                                <label for="address1" class="block text-sm font-medium text-gray-700 mb-2">
                                    Street Address <span class="text-rose-dark">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="address1" 
                                    name="address" required
                                    placeholder="Apt 4B"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                >
                            </div>
                            
                            <!-- Address Line 2 -->
                            <div>
                                <label for="address2" class="block text-sm font-medium text-gray-700 mb-2">
                                    Apartment, suite, etc. <span class="text-gray-400">(Optional)</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="address2" 
                                    name="address2"
                                    placeholder="Apt 4B"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                >
                            </div>
                            
                            <!-- City, State, Zip -->
                            <div class="grid grid-cols-6 gap-4">
                                <div class="col-span-6 sm:col-span-2">
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                        City <span class="text-rose-dark">*</span>
                                    </label>
                                   <input type="text" 
                                         id="city"
                                         name="city" required
                                         placeholder="Apt 4B"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all">


                                </div>
                                <div class="col-span-3 sm:col-span-2">
                                    <label for="state" class="block text-sm font-medium text-gray-700 mb-2">
                                        State <span class="text-rose-dark">*</span>
                                    </label>
                                    <select 
                                        id="state" 
                                        name="state"
                                        required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all bg-white"
                                    >
                                        <option value="">Select</option>
                                        <option value="NY">New York</option>
                                        <option value="CA">California</option>
                                        <option value="TX">Texas</option>
                                        <option value="FL">Florida</option>
                                        <option value="IL">Illinois</option>
                                    </select>
                                </div>
                                <div class="col-span-3 sm:col-span-2">
                                    <label for="zip" class="block text-sm font-medium text-gray-700 mb-2">
                                        ZIP Code <span class="text-rose-dark">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="pin" 
                                        name="pincode"
                                        placeholder="Apt 4B"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                    >
                                </div>
                            </div>
                            
                            <!-- Save Address -->
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" checked class="mt-1 w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="text-sm text-gray-600">
                                    Save this address for future orders
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- ========== DELIVERY METHOD ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="font-display text-xl font-semibold text-gray-900 mb-6">Delivery Method</h2>
                        
                        <div class="space-y-3">
                            <!-- Standard Delivery -->
                            <div>
                                <input type="radio" name="delivery" id="delivery-standard" value="standard" class="custom-radio sr-only" checked>
                                <label for="delivery-standard" class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-xl cursor-pointer transition-all hover:border-rose">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Standard Delivery</p>
                                            <p class="text-sm text-gray-500">5-7 business days</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-sage">FREE</p>
                                        <p class="text-xs text-gray-400">Orders $50+</p>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Express Delivery -->
                            <div>
                                <input type="radio" name="delivery" id="delivery-express" value="express" class="custom-radio sr-only">
                                <label for="delivery-express" class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-xl cursor-pointer transition-all hover:border-rose">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Express Delivery</p>
                                            <p class="text-sm text-gray-500">2-3 business days</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">$12.99</p>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Next Day Delivery -->
                            <div>
                                <input type="radio" name="delivery" id="delivery-nextday" value="nextday" class="custom-radio sr-only">
                                <label for="delivery-nextday" class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-xl cursor-pointer transition-all hover:border-rose">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div>
                                                <p class="font-medium text-gray-900">Next Day Delivery</p>
                                                <p class="text-sm text-gray-500">Order within 4h 23m for tomorrow</p>
                                            </div>
                                            <span class="px-2 py-0.5 bg-rose-light text-rose-dark text-xs font-medium rounded-full">Fast</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">$24.99</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Estimated Delivery Date -->
                        <div class="mt-4 p-3 bg-sage/10 rounded-xl flex items-center gap-3">
                            <i class="fas fa-truck text-sage"></i>
                            <p class="text-sm text-gray-700">
                                Estimated delivery: <strong>December 20 - 24, 2024</strong>
                            </p>
                        </div>
                    </div>

                    <!-- ========== PAYMENT METHOD ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">   
                        <!-- Payment Options Tabs -->
                        <div class="space-y-3">
                            
                            <!-- Credit/Debit Card -->
                            <div class="border-2 border-gray-200 rounded-xl overflow-hidden transition-all" id="payment-card-wrapper">
                                <input type="radio" name="payment_method" id="payment-card" value="card" class="custom-radio sr-only" checked>
                                <label for="payment-card" class="flex items-center justify-between p-4 cursor-pointer bg-white">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <i class="fas fa-credit-card text-gray-600"></i>
                                            <span class="font-medium text-gray-900">Credit / Debit Card</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="h-6">
                                        <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="Mastercard" class="h-6">
                                        <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" class="h-6">
                                    </div>
                                </label>
                                
                                <!-- Card Details Form -->
                                <div id="card-details" class="payment-content active">
                                    <div class="p-4 pt-0 space-y-4 border-t border-gray-100">
                                        <!-- Card Number -->
                                        <div>
                                            <label for="cardNumber" class="block text-sm font-medium text-gray-700 mb-2">
                                                Card Number
                                            </label>
                                            <div class="relative">
                                                <input 
                                                    type="text" 
                                                    id="cardNumber" 
                                                    name="cardNumber"
                                                    placeholder="1234 5678 9012 3456"
                                                    maxlength="19"
                                                    inputmode="numeric"
                                                    class="card-input w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all pr-12"
                                                >
                                                <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                                    <i class="fas fa-lock text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Expiry & CVV -->
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label for="expiry" class="block text-sm font-medium text-gray-700 mb-2">
                                                    Expiry Date
                                                </label>
                                                <input 
                                                    type="text" 
                                                    id="expiry" 
                                                    name="expiry"
                                                    placeholder="MM / YY"
                                                    maxlength="7"
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                                >
                                            </div>
                                            <div>
                                                <label for="cvv" class="block text-sm font-medium text-gray-700 mb-2">
                                                    CVV
                                                    <button type="button" class="ml-1 text-gray-400 hover:text-gray-600" title="3-digit code on back of card">
                                                        <i class="fas fa-question-circle text-xs"></i>
                                                    </button>
                                                </label>
                                                <input 
                                                    type="text" 
                                                    id="cvv" 
                                                    name="cvv"
                                                    placeholder="123"
                                                    maxlength="4"
                                                    inputmode="numeric"
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                                >
                                            </div>
                                        </div>
                                        
                                        <!-- Name on Card -->
                                        <div>
                                            <label for="cardName" class="block text-sm font-medium text-gray-700 mb-2">
                                                Name on Card
                                            </label>
                                            <input 
                                                type="text" 
                                                id="cardName" 
                                                name="cardName"
                                                placeholder="JOHN DOE"
                                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all uppercase"
                                            >
                                        </div>
                                        
                                        <!-- Save Card -->
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-rose-dark focus:ring-rose-dark">
                                            <span class="text-sm text-gray-600">Save card for future purchases</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- UPI Payment -->
                            <div class="border-2 border-gray-200 rounded-xl overflow-hidden transition-all" id="payment-upi-wrapper">
                                <input type="radio" name="payment_method" id="payment-upi" value="upi" class="custom-radio sr-only">
                                <label for="payment-upi" class="flex items-center justify-between p-4 cursor-pointer bg-white">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-6 h-6 bg-gray-100 rounded flex items-center justify-center">
                                                <span class="text-xs font-bold text-gray-600">UPI</span>
                                            </div>
                                            <span class="font-medium text-gray-900">UPI Payment</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1200px-UPI-Logo-vector.svg.png" alt="UPI" class="h-5">
                                    </div>
                                </label>
                                
                                <!-- UPI Details -->
                                <div id="upi-details" class="payment-content">
                                    <div class="p-4 pt-0 space-y-4 border-t border-gray-100">
                                        <div>
                                            <label for="upiId" class="block text-sm font-medium text-gray-700 mb-2">
                                                UPI ID
                                            </label>
                                            <input 
                                                type="text" 
                                                id="upiId" 
                                                name="upiId"
                                                placeholder="yourname@upi"
                                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all"
                                            >
                                        </div>
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            You'll receive a payment request on your UPI app
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Cash on Delivery -->
                            <div class="border-2 border-gray-200 rounded-xl overflow-hidden transition-all" id="payment-cod-wrapper">
                                <input type="radio" name="payment_method" id="payment-cod" value="cod" class="custom-radio sr-only">
                                <label for="payment-cod" class="flex items-center justify-between p-4 cursor-pointer bg-white">
                                    <div class="flex items-center gap-4">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <div class="radio-dot w-2.5 h-2.5 rounded-full transition-colors"></div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <i class="fas fa-money-bill-wave text-gray-600"></i>
                                            <span class="font-medium text-gray-900">Cash on Delivery</span>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-500">+$2.99 fee</span>
                                </label>
                                
                                <!-- COD Info -->
                                <div id="cod-details" class="payment-content">
                                    <div class="p-4 pt-0 border-t border-gray-100">
                                        <div class="p-3 bg-champagne/50 rounded-xl">
                                            <p class="text-sm text-gray-700">
                                                <i class="fas fa-info-circle text-amber-600 mr-2"></i>
                                                Pay with cash when your order is delivered. A small fee of $2.99 applies for cash handling.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     
                        <!-- Security Notice -->
                        <div class="mt-6 flex items-center gap-3 text-sm text-gray-500">
                            <i class="fas fa-shield-alt text-sage"></i>
                            <span>Your payment info is encrypted and secure. We never store your full card details.</span>
                        </div>
                    </div>

                    <!-- ========== BILLING ADDRESS ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">Billing Address</h2>
                        
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="billing" value="same" checked class="w-4 h-4 border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="text-sm text-gray-700">Same as shipping address</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="billing" value="different" class="w-4 h-4 border-gray-300 text-rose-dark focus:ring-rose-dark">
                                <span class="text-sm text-gray-700">Use a different billing address</span>
                            </label>
                        </div>
                    </div>

                    <!-- ========== ORDER NOTES ========== -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">Order Notes <span class="text-sm font-normal text-gray-400">(Optional)</span></h2>
                        
                        <textarea 
                            id="orderNotes"
                            name="orderNotes"
                            rows="3"
                            placeholder="Add any special instructions for your order..."
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm transition-all resize-none"
                        ></textarea>
               </div>
            </div>
           </form>
            <!-- ==================== ORDER SUMMARY (Desktop) ==================== -->
            <div class="hidden lg:block lg:col-span-2">
                <div class="sticky top-24">
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-display text-xl font-semibold text-gray-900">Order Summary</h2>
                            <a href="#" class="text-sm text-rose-dark hover:underline">Edit Cart</a>
                        </div>
                        
                        <!-- Cart Items -->
                        <div class="space-y-4 pb-6 border-b border-gray-100 max-h-64 overflow-y-auto">
                            <!-- Item 1 -->
                            <div class="flex gap-4">
                                <div class="relative flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Silk Wrap Dress" class="w-16 h-20 object-cover rounded-lg">
                                    <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">Silk Wrap Dress</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Ruby Red / M</p>
                                    <p class="text-sm font-medium text-gray-900 mt-1">$144.00</p>
                                </div>
                            </div>
                            
                            <!-- Item 2 -->
                            <div class="flex gap-4">
                                <div class="relative flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Floral Maxi Dress" class="w-16 h-20 object-cover rounded-lg">
                                    <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">Floral Maxi Dress</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Blush Pink / S</p>
                                    <p class="text-sm font-medium text-gray-900 mt-1">$89.00</p>
                                </div>
                            </div>
                            
                            <!-- Item 3 -->
                            <div class="flex gap-4">
                                <div class="relative flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Gold Earrings" class="w-16 h-20 object-cover rounded-lg">
                                    <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">Gold Earrings Set</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Rose Gold / One Size</p>
                                    <p class="text-sm font-medium text-gray-900 mt-1">$45.00</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Discount Code Applied -->
                        <div class="py-4 border-b border-gray-100">
                            <div class="flex items-center justify-between p-3 bg-sage/10 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-tag text-sage"></i>
                                    <span class="text-sm font-medium text-gray-800">SUMMER20</span>
                                </div>
                                <span class="text-sm font-medium text-sage">-$55.60</span>
                            </div>
                        </div>
                        
                        <!-- Pricing -->
                        <div class="py-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium text-gray-900">$278.00</span>
                            </div>
                            <div class="flex justify-between text-sage">
                                <span>Discount</span>
                                <span>-$55.60</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-medium text-sage">FREE</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax</span>
                                <span class="font-medium text-gray-900">$17.79</span>
                            </div>
                        </div>
                        
                        <!-- Total -->
                        <div class="flex justify-between items-center py-4 border-t border-gray-200">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-gray-900">$240.19</span>
                        </div>
                        
                        <!-- Place Order Button -->
                        <button type="submit" form="checkout-form" id="place-order-btn" class="w-full py-4 bg-rose-dark text-white font-semibold rounded-full hover:bg-gray-900 transition-all duration-300 flex items-center justify-center gap-2 mt-4 pulse-shadow">
                            <i class="fas fa-lock text-sm"></i>
                            Place Order
                        </button>
                        
                        <!-- Terms -->
                        <p class="text-xs text-gray-500 text-center mt-4">
                            By placing this order, you agree to our 
                            <a href="#" class="text-rose-dark hover:underline">Terms of Service</a> 
                            and 
                            <a href="#" class="text-rose-dark hover:underline">Privacy Policy</a>
                        </p>
                        
                        <!-- Trust Badges -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <i class="fas fa-shield-alt text-sage"></i>
                                    </div>
                                    <p class="text-xs text-gray-500">Secure Payment</p>
                                </div>
                                <div>
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <i class="fas fa-undo text-sage"></i>
                                    </div>
                                    <p class="text-xs text-gray-500">Easy Returns</p>
                                </div>
                                <div>
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <i class="fas fa-headset text-sage"></i>
                                    </div>
                                    <p class="text-xs text-gray-500">24/7 Support</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Secure Checkout Badge -->
                    <div class="mt-4 flex items-center justify-center gap-4 text-xs text-gray-400">
                        <div class="flex items-center gap-1">
                            <i class="fas fa-lock"></i>
                            <span>256-bit SSL</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="fas fa-check-circle"></i>
                            <span>PCI Compliant</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== MOBILE FIXED BOTTOM BAR ==================== -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-2xl z-40">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-600">Total</span>
            <span class="text-xl font-bold text-gray-900">$240.19</span>
        </div>
        <button type="submit" form="checkout-form" class="w-full py-4 bg-rose-dark text-white font-semibold rounded-full hover:bg-gray-900 transition-colors flex items-center justify-center gap-2">
            <i class="fas fa-lock text-sm"></i>
            Place Order
        </button>
    </div>

    <!-- Add padding at bottom for mobile fixed bar -->
    <div class="lg:hidden h-32"></div>

    <!-- ==================== LOADING OVERLAY ==================== -->
    <div id="loading-overlay" class="fixed inset-0 bg-white/90 backdrop-blur-sm z-50 hidden flex items-center justify-center">
        <div class="text-center">
            <div class="w-16 h-16 border-4 border-rose-light border-t-rose-dark rounded-full animate-spin mx-auto mb-4"></div>
            <p class="text-gray-600 font-medium">Processing your order...</p>
            <p class="text-sm text-gray-400 mt-1">Please don't close this page</p>
        </div>
    </div>

    <!-- ==================== JAVASCRIPT ==================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const radios = document.querySelectorAll('input[name="payment_method"]');

    radios.forEach(radio => {
        radio.addEventListener("change", function () {

            // Remove green border from all
            document.querySelectorAll('[id^="payment-"][id$="-wrapper"]').forEach(box => {
                box.classList.remove("border-green-500", "bg-green-50");
                box.classList.add("border-gray-200");
            });

            // Add green border to selected
            const wrapper = document.getElementById(this.id + "-wrapper");
            if (wrapper) {
                wrapper.classList.remove("border-gray-200");
                wrapper.classList.add("border-green-500", "bg-green-50");
            }

            // Hide all payment details
            document.querySelectorAll(".payment-content").forEach(el => {
                el.style.display = "none";
            });

            // Show selected payment details
            if (this.value === "card") {
                document.getElementById("card-details").style.display = "block";
            }
            if (this.value === "upi") {
                document.getElementById("upi-details").style.display = "block";
            }
            if (this.value === "cod") {
                document.getElementById("cod-details").style.display = "block";
            }
        });
    });

    // Trigger default selection
    document.getElementById("payment-card").dispatchEvent(new Event("change"));
});
</script>

<?php  
  include'include/footer.php'; 
  ?>
  <style>
/* Default radio dot (not selected) */
/* Default */
.radio-dot {
    background-color: transparent;
}

/* Checked radio → blue dot */
.custom-radio:checked + label .radio-dot {
    background-color: #2563eb; /* blue */
}
</style>
