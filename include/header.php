<?php
$cartCount = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int) $item['qty'];
    }
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLOOM - Women's Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: {
                            50: '#FFF5F5',
                            100: '#FED7D7',
                            200: '#FEB2B2',
                            300: '#FC8181',
                            400: '#F56565',
                            500: '#E53E3E',
                        },
                        rose: {
                            light: '#FFEEF0',
                            DEFAULT: '#D4A5A5',
                            dark: '#C48B8B',
                        },
                        cream: '#FAF7F2',
                        champagne: '#F7E7CE',
                        sage: '#9CAF88',
                    },
                    fontFamily: {
                        'display': ['Playfair Display', 'serif'],
                        'body': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        * {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="font-body bg-cream text-gray-800">

    <!-- ==================== HEADER ==================== -->
    <header class="bg-white/90 backdrop-blur-md fixed w-full top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-600 hover:text-rose-dark transition-colors">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Logo -->
                <a href="#" class="flex items-center">
                    <span class="font-display text-2xl md:text-3xl font-semibold tracking-wide text-gray-800">
                        BLOOM
                    </span>
                    <span class="ml-1 w-2 h-2 bg-rose rounded-full"></span>
                </a>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-sm font-medium text-rose-dark border-b-2 border-rose-dark pb-1 transition-all duration-300">
                        Home
                    </a>
                    <a href="category.php" class="text-sm font-medium text-gray-600 hover:text-rose-dark transition-all duration-300 hover:border-b-2 hover:border-rose-dark pb-1">
                        Shop
                    </a>
                    <a href="about.php" class="text-sm font-medium text-gray-600 hover:text-rose-dark transition-all duration-300 hover:border-b-2 hover:border-rose-dark pb-1">
                        About
                    </a>
                    <a href="contact.php" class="text-sm font-medium text-gray-600 hover:text-rose-dark transition-all duration-300 hover:border-b-2 hover:border-rose-dark pb-1">
                        Contact
                    </a>
                </nav>
                
                <!-- Right Icons -->
                <div class="flex items-center space-x-4">
                    <button class="hidden md:block p-2 text-gray-600 hover:text-rose-dark transition-colors">
                        <i class="fas fa-search text-lg"></i>
                    </button>
                    <button class="hidden md:block p-2 text-gray-600 hover:text-rose-dark transition-colors">
                       <a href="wishlist.php"> <i class="far fa-heart text-lg"></i></a>
                    </button>
                    <button class="relative p-2 text-gray-600 hover:text-rose-dark transition-colors">
                        <a href="cart.php"><i class="fas fa-shopping-bag text-lg"></i></a>
                       <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-rose-dark text-white text-xs rounded-full flex items-center justify-center font-medium">
                            <?= $cartCount ?>
                        </span>
                      <?php endif; ?>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
            <div class="px-4 py-4 space-y-3">
                <a href="index.php" class="block py-2 text-rose-dark font-medium">Home</a>
                <a href="about.php" class="block py-2 text-gray-600 hover:text-rose-dark transition-colors">Shop</a>
                <a href="category.php" class="block py-2 text-gray-600 hover:text-rose-dark transition-colors">About</a>
                <a href="contact.php" class="block py-2 text-gray-600 hover:text-rose-dark transition-colors">Contact</a>
            </div>
        </div>
    </header>