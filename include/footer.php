<!-- ==================== FOOTER ==================== -->
    <footer class="bg-gray-900 text-white">
        <!-- Main Footer -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Brand Column -->
                <div class="col-span-2 md:col-span-1">
                    <a href="#" class="flex items-center mb-6">
                        <span class="font-display text-2xl font-semibold text-white">BLOOM</span>
                        <span class="ml-1 w-2 h-2 bg-rose rounded-full"></span>
                    </a>
                    <p class="text-gray-400 text-sm mb-6">
                        Celebrating feminine elegance with curated fashion pieces 
                        that empower women to express their unique style.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="font-display font-semibold text-lg mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Home</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Shop All</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">New Arrivals</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Best Sellers</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Sale</a></li>
                    </ul>
                </div>
                
                <!-- Customer Service -->
                <div>
                    <h3 class="font-display font-semibold text-lg mb-6">Customer Care</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Contact Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Shipping Info</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Returns & Exchanges</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Size Guide</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">FAQs</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="font-display font-semibold text-lg mb-6">Contact</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-rose"></i>
                            123 Fashion Street, NYC 10001
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-rose"></i>
                            +1 (555) 123-4567
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-rose"></i>
                            hello@bloomfashion.com
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3 text-rose"></i>
                            Mon-Fri: 9AM - 6PM EST
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-gray-400 text-sm">
                        © 2024 BLOOM. All rights reserved.
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Privacy Policy</a>
                        <span class="text-gray-600">|</span>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Terms of Service</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="h-6 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="Mastercard" class="h-6 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="https://img.icons8.com/color/48/paypal.png" alt="PayPal" class="h-6 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="https://img.icons8.com/color/48/apple-pay.png" alt="Apple Pay" class="h-6 opacity-60 hover:opacity-100 transition-opacity">
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const icon = mobileMenuBtn.querySelector('i');

            icon.classList.toggle('fa-times');
        });

        // Countdown Timer
        function updateCountdown() {
            const endDate = new Date();
            endDate.setDate(endDate.getDate() + 5);
            endDate.setHours(endDate.getHours() + 12);
            
            const now = new Date();
            const diff = endDate - now;
            
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Scroll Header Effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        });
    </script>

</body>
</html>