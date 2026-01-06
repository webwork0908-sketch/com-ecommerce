
 <?php include'include/header.php' ;?>
    <!-- ==================== HERO SECTION ==================== -->
    <section class="pt-24 md:pt-32 pb-12 md:pb-16 bg-gradient-to-b from-rose-light/30 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="fade-in-up delay-1 inline-block text-rose-dark font-medium text-sm tracking-widest uppercase mb-4">
                Get in Touch
            </span>
            
            <h1 class="fade-in-up delay-2 font-display text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                We'd Love to Hear
                <span class="text-rose-dark">From You</span>
            </h1>
            
            <p class="fade-in-up delay-3 text-lg text-gray-600 max-w-2xl mx-auto">
                Have a question, feedback, or just want to say hello? Our friendly team is here to help 
                and would love to connect with you.
            </p>=
        </div>
    </section>

    <!-- ==================== MAIN CONTENT ==================== -->
    <section class="py-12 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">
                
                <!-- ========== CONTACT FORM ========== -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-3xl p-6 md:p-10 shadow-lg border border-gray-100">
                        <div class="mb-8">
                            <h2 class="font-display text-2xl font-semibold text-gray-900 mb-2">Send Us a Message</h2>
                            <p class="text-gray-500">Fill out the form below and we'll get back to you within 24 hours.</p>
                        </div>
                        
                        <!-- Form -->
                        <form id="contact-form" class="space-y-6">
                            <!-- Name Fields -->
                            <div class="grid sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">
                                        First Name <span class="text-rose-dark">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="firstName" 
                                        name="firstName"
                                        placeholder="Your first name"
                                        required
                                        class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all"
                                    >
                                    <p class="error-message text-xs text-red-500 mt-1 hidden">Please enter your first name</p>
                                </div>
                                <div>
                                    <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">
                                        Last Name <span class="text-rose-dark">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="lastName" 
                                        name="lastName"
                                        placeholder="Your last name"
                                        required
                                        class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all"
                                    >
                                    <p class="error-message text-xs text-red-500 mt-1 hidden">Please enter your last name</p>
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address <span class="text-rose-dark">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email"
                                    placeholder="you@example.com"
                                    required
                                    class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all"
                                >
                                <p class="error-message text-xs text-red-500 mt-1 hidden">Please enter a valid email address</p>
                            </div>
                            
                            <!-- Subject -->
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                    Subject <span class="text-rose-dark">*</span>
                                </label>
                                <select 
                                    id="subject" 
                                    name="subject"
                                    required
                                    class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all bg-white appearance-none cursor-pointer"
                                    style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%236B7280%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 1rem center; background-size: 1em;"
                                >
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="order">Order Status</option>
                                    <option value="returns">Returns & Exchanges</option>
                                    <option value="sizing">Sizing Help</option>
                                    <option value="wholesale">Wholesale Inquiry</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                                <p class="error-message text-xs text-red-500 mt-1 hidden">Please select a subject</p>
                            </div>
                            
                            <!-- Order Number (Conditional) -->
                            <div id="order-number-field" class="hidden">
                                <label for="orderNumber" class="block text-sm font-medium text-gray-700 mb-2">
                                    Order Number
                                </label>
                                <input 
                                    type="text" 
                                    id="orderNumber" 
                                    name="orderNumber"
                                    placeholder="e.g., #BLM-2024-12345"
                                    class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all"
                                >
                            </div>
                            
                            <!-- Message -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Message <span class="text-rose-dark">*</span>
                                </label>
                                <textarea 
                                    id="message" 
                                    name="message"
                                    rows="5"
                                    placeholder="How can we help you today?"
                                    required
                                    class="form-input w-full px-4 py-3.5 border border-gray-200 rounded-xl text-sm transition-all"
                                ></textarea>
                                <div class="flex justify-between items-center mt-1">
                                    <p class="error-message text-xs text-red-500 hidden">Please enter your message</p>
                                    <p class="text-xs text-gray-400 text-right">
                                        <span id="char-count">0</span>/500 characters
                                    </p>
                                </div>
                            </div>
                            
                            <!-- File Attachment -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Attachment <span class="text-gray-400">(Optional)</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        type="file" 
                                        id="attachment" 
                                        name="attachment"
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="hidden"
                                    >
                                    <label 
                                        for="attachment" 
                                        class="flex items-center justify-center gap-3 w-full px-4 py-4 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-rose-dark hover:bg-rose-light/30 transition-all"
                                    >
                                        <i class="fas fa-cloud-upload-alt text-gray-400"></i>
                                        <span class="text-sm text-gray-500">
                                            <span id="file-name">Click to upload or drag and drop</span>
                                        </span>
                                    </label>
                                    <p class="text-xs text-gray-400 mt-2">PNG, JPG, or PDF (max. 5MB)</p>
                                </div>
                            </div>
                            
                            <!-- Newsletter Opt-in -->
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    name="newsletter"
                                    class="mt-0.5 w-5 h-5 rounded border-gray-300 text-rose-dark focus:ring-rose-dark cursor-pointer"
                                >
                                <span class="text-sm text-gray-600">
                                    Keep me updated with news and exclusive offers
                                </span>
                            </label>
                            
                            <!-- Submit Button -->
                            <button 
                                type="submit" 
                                id="submit-btn"
                                class="w-full py-4 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center justify-center gap-2"
                            >
                                <i class="fas fa-paper-plane"></i>
                                Send Message
                            </button>
                            
                            <!-- Privacy Note -->
                            <p class="text-xs text-gray-400 text-center">
                                By submitting this form, you agree to our 
                                <a href="#" class="text-rose-dark hover:underline">Privacy Policy</a>
                            </p>
                        </form>
                        
                        <!-- Success Message (Hidden by default) -->
                        <div id="success-message" class="hidden text-center py-12">
                            <div class="scale-in">
                                <div class="w-20 h-20 bg-sage/20 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-check text-sage text-3xl"></i>
                                </div>
                                <h3 class="font-display text-2xl font-semibold text-gray-900 mb-3">Message Sent!</h3>
                                <p class="text-gray-600 mb-6">
                                    Thank you for reaching out. We'll get back to you within 24 hours.
                                </p>
                                <button 
                                    id="send-another-btn"
                                    class="inline-flex items-center gap-2 px-6 py-3 border-2 border-gray-200 rounded-full text-gray-700 font-medium hover:border-rose-dark hover:text-rose-dark transition-colors"
                                >
                                    <i class="fas fa-plus"></i>
                                    Send Another Message
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ========== CONTACT INFO ========== -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Contact Cards -->
                    <div class="space-y-4">
                        <!-- Email -->
                        <a href="mailto:hello@bloom.com" class="contact-card block bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <div class="flex items-start gap-4">
                                <div class="contact-icon w-12 h-12 bg-rose-light rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-rose-dark"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900 mb-1">Email Us</h3>
                                    <p class="text-rose-dark font-medium">hello@bloom.com</p>
                                    <p class="text-sm text-gray-500 mt-1">We reply within 24 hours</p>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Phone -->
                        <a href="tel:+15551234567" class="contact-card block bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <div class="flex items-start gap-4">
                                <div class="contact-icon w-12 h-12 bg-rose-light rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-rose-dark"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900 mb-1">Call Us</h3>
                                    <p class="text-rose-dark font-medium">+1 (555) 123-4567</p>
                                    <p class="text-sm text-gray-500 mt-1">Mon-Fri, 9am-6pm EST</p>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Live Chat -->
                        <button class="contact-card block w-full text-left bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <div class="flex items-start gap-4">
                                <div class="contact-icon w-12 h-12 bg-rose-light rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-comments text-rose-dark"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-medium text-gray-900">Live Chat</h3>
                                        <span class="w-2 h-2 bg-sage rounded-full animate-pulse"></span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Available now</p>
                                    <p class="text-rose-dark text-sm font-medium mt-2">Start a conversation →</p>
                                </div>
                            </div>
                        </button>
                    </div>
                    
                    <!-- Business Hours -->
                    <div class="bg-champagne/30 rounded-2xl p-6">
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-clock text-rose-dark"></i>
                            Business Hours
                        </h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Monday - Friday</span>
                                <span class="font-medium text-gray-900">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Saturday</span>
                                <span class="font-medium text-gray-900">10:00 AM - 4:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Sunday</span>
                                <span class="font-medium text-gray-500">Closed</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-4">
                            All times are in Eastern Standard Time (EST)
                        </p>
                    </div>
                    
                    <!-- Location -->
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-rose-dark"></i>
                            Visit Our Showroom
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            123 Fashion Avenue<br>
                            Suite 456<br>
                            New York, NY 10001<br>
                            United States
                        </p>
                        <a href="#" class="inline-flex items-center gap-2 text-sm text-rose-dark font-medium hover:text-gray-900 transition-colors">
                            <i class="fas fa-directions"></i>
                            Get Directions
                        </a>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="bg-gray-900 rounded-2xl p-6 text-white">
                        <h3 class="font-medium mb-4">Connect With Us</h3>
                        <p class="text-gray-400 text-sm mb-6">
                            Follow us for style inspiration and exclusive updates
                        </p>
                        <div class="flex items-center gap-3">
                            <a href="#" class="w-11 h-11 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                            <a href="#" class="w-11 h-11 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                                <i class="fab fa-facebook-f text-lg"></i>
                            </a>
                            <a href="#" class="w-11 h-11 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                                <i class="fab fa-pinterest-p text-lg"></i>
                            </a>
                            <a href="#" class="w-11 h-11 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                                <i class="fab fa-twitter text-lg"></i>
                            </a>
                            <a href="#" class="w-11 h-11 bg-gray-800 rounded-full flex items-center justify-center hover:bg-rose-dark transition-colors">
                                <i class="fab fa-tiktok text-lg"></i>
                            </a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FAQ SECTION ==================== -->
    <section class="py-16 bg-cream">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-display text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-gray-600">Quick answers to common questions</p>
            </div>
            
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-medium text-gray-900">How long does shipping take?</span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>
                    <div class="faq-content">
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed">
                            Standard shipping takes 5-7 business days within the US. Express shipping (2-3 business days) 
                            and Next Day delivery are also available. International shipping typically takes 7-14 business days 
                            depending on the destination.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-medium text-gray-900">What is your return policy?</span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>
                    <div class="faq-content">
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed">
                            We offer a 30-day return policy for all unworn items with original tags attached. 
                            Returns are free for US orders. Simply initiate your return through your account 
                            or contact our support team for assistance.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-medium text-gray-900">How do I track my order?</span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>
                    <div class="faq-content">
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed">
                            Once your order ships, you'll receive a confirmation email with tracking information. 
                            You can also track your order by logging into your account and visiting the Order History section, 
                            or by entering your order number on our Track Order page.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-medium text-gray-900">Do you offer international shipping?</span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>
                    <div class="faq-content">
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed">
                            Yes! We ship to over 25 countries worldwide. Shipping rates and delivery times vary 
                            by destination. You can view the shipping cost for your country at checkout before 
                            completing your purchase.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 5 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-medium text-gray-900">How can I find my size?</span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>
                    <div class="faq-content">
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed">
                            Each product page includes a detailed size guide. We recommend measuring yourself 
                            and comparing to our size charts for the best fit. If you're between sizes, we generally 
                            recommend sizing up for a more comfortable fit. Feel free to contact us for personalized sizing advice!
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-10">
                <a href="#" class="inline-flex items-center gap-2 text-rose-dark font-medium hover:text-gray-900 transition-colors">
                    View all FAQs
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== MAP SECTION ==================== -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Map Placeholder -->
                <div class="relative">
                    <div class="aspect-[4/3] bg-gray-100 rounded-3xl overflow-hidden">
                        <!-- Using a static map image as placeholder -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.00425878428698!3d40.74076904379132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sus!4v1639676549498!5m2!1sen!2sus" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy"
                            class="rounded-3xl"
                        ></iframe>
                    </div>
                    
                    <!-- Location Badge -->
                    <div class="absolute bottom-6 left-6 bg-white rounded-2xl p-4 shadow-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center">
                                <i class="fas fa-store text-rose-dark"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 text-sm">BLOOM Showroom</p>
                                <p class="text-xs text-gray-500">New York, NY</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Visit Info -->
                <div>
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">Visit Us</span>
                    <h2 class="font-display text-3xl font-bold text-gray-900 mt-3 mb-6">
                        Our New York Showroom
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Experience BLOOM in person at our flagship showroom. Browse our collection, 
                        get personalized styling advice, and enjoy complimentary refreshments.
                    </p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-rose-dark"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Address</p>
                                <p class="text-gray-600 text-sm">123 Fashion Avenue, Suite 456, New York, NY 10001</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-rose-dark"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Showroom Hours</p>
                                <p class="text-gray-600 text-sm">Mon-Sat: 10am - 7pm | Sun: 12pm - 5pm</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-rose-light rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-calendar-check text-rose-dark"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Book an Appointment</p>
                                <p class="text-gray-600 text-sm">Schedule a private styling session with our experts</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-900 text-white font-medium rounded-full hover:bg-rose-dark transition-colors">
                            <i class="fas fa-calendar"></i>
                            Book Appointment
                        </a>
                        <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-gray-200 text-gray-700 font-medium rounded-full hover:border-rose-dark hover:text-rose-dark transition-colors">
                            <i class="fas fa-directions"></i>
                            Get Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== NEWSLETTER SECTION ==================== -->
    <section class="py-16 bg-gradient-to-r from-rose-light via-champagne to-rose-light">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-3xl font-bold text-gray-900 mb-4">Stay in Touch</h2>
            <p class="text-gray-600 mb-8">
                Subscribe to our newsletter for exclusive offers, style tips, and new arrivals.
            </p>
            
            <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                <input 
                    type="email" 
                    placeholder="Enter your email" 
                    class="flex-1 px-6 py-4 border border-gray-200 rounded-full focus:outline-none focus:border-rose-dark focus:ring-2 focus:ring-rose-light bg-white text-sm"
                >
                <button class="px-8 py-4 bg-gray-900 text-white font-medium rounded-full hover:bg-rose-dark transition-colors whitespace-nowrap">
                    Subscribe
                </button>
            </form>
            
            <p class="text-xs text-gray-500 mt-4">
                No spam, unsubscribe anytime. View our 
                <a href="#" class="text-rose-dark hover:underline">Privacy Policy</a>
            </p>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
     <?php include'include/footer.php' ;?>