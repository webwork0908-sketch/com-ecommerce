
  <?php 
  include'include/header.php';
  ?>
    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative min-h-[70vh] md:min-h-[80vh] flex items-center pt-20">
        <!-- Background -->
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                alt="Women's Fashion" 
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/95 to-white/70"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="max-w-2xl">
                <span class="fade-in-up delay-1 inline-block text-rose-dark font-medium text-sm tracking-widest uppercase mb-4">
                    Our Story
                </span>
                
                <h1 class="fade-in-up delay-2 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                    Where Elegance
                    <span class="block text-rose-dark">Meets Confidence</span>
                </h1>
                
                <p class="fade-in-up delay-3 text-lg md:text-xl text-gray-600 leading-relaxed mb-8">
                    We believe every woman deserves to feel beautiful, confident, and comfortable in what she wears. 
                    BLOOM was born from a simple idea — fashion should empower, not overwhelm.
                </p>
                
                <div class="fade-in-up delay-4 flex flex-col sm:flex-row gap-4">
                    <a href="#story" class="inline-flex items-center justify-center px-8 py-4 bg-gray-900 text-white font-medium rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-105">
                        Discover Our Story
                        <i class="fas fa-arrow-down ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#story" class="text-gray-400 hover:text-rose-dark transition-colors">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- ==================== BRAND STORY SECTION ==================== -->
    <section id="story" class="py-20 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <!-- Image -->
                <div class="reveal relative">
                    <div class="aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl">
                        <img 
                            src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                            alt="BLOOM Brand Story" 
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <!-- Decorative Element -->
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-rose-light rounded-3xl -z-10"></div>
                    <div class="absolute -top-6 -left-6 w-32 h-32 bg-champagne rounded-3xl -z-10"></div>
                </div>
                
                <!-- Content -->
                <div class="reveal">
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">The BLOOM Story</span>
                    
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-6">
                        Crafting Confidence, One Piece at a Time
                    </h2>
                    
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>
                            <strong class="text-gray-900">BLOOM began in 2018</strong> with a vision to create fashion that celebrates the modern woman — 
                            her strength, her grace, and her unique journey. We noticed something missing in the 
                            fashion world: pieces that truly understood women's lives.
                        </p>
                        
                        <p>
                            We design for the woman who wants to feel <em class="text-rose-dark">confident</em> in a boardroom meeting, 
                            <em class="text-rose-dark">comfortable</em> during a long day, and <em class="text-rose-dark">beautiful</em> at every moment in between. 
                            Our pieces are made to move with you, support you, and celebrate you.
                        </p>
                        
                        <p>
                            Every BLOOM piece is thoughtfully designed with premium fabrics, timeless silhouettes, 
                            and attention to the details that matter. Because you deserve fashion that works as hard as you do.
                        </p>
                    </div>
                    
                    <!-- Signature -->
                    <div class="mt-10 pt-8 border-t border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full bg-rose-light flex items-center justify-center">
                                <span class="font-display text-xl text-rose-dark font-semibold">EA</span>
                            </div>
                            <div>
                                <p class="font-display text-lg font-semibold text-gray-900">Emma Anderson</p>
                                <p class="text-sm text-gray-500">Founder & Creative Director</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== QUOTE SECTION ==================== -->
    <section class="py-20 bg-cream">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="reveal relative quote-mark">
                <blockquote class="relative z-10">
                    <p class="font-display text-2xl md:text-3xl lg:text-4xl text-gray-900 leading-relaxed italic">
                        Fashion fades, but style is eternal. We create pieces that become part of your story, 
                        not just your wardrobe.
                    </p>
                </blockquote>
                <div class="mt-8">
                    <div class="w-16 h-0.5 bg-rose-dark mx-auto mb-4"></div>
                    <p class="text-gray-500 font-medium">The BLOOM Philosophy</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== MISSION & VALUES ==================== -->
    <section class="py-20 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">What We Stand For</span>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-6">
                    Our Mission & Values
                </h2>
                <p class="text-lg text-gray-600">
                    Every decision we make is guided by our commitment to empowering women 
                    through fashion that's beautiful, sustainable, and made to last.
                </p>
            </div>
            
            <!-- Values Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Value 1: Confidence -->
                <div class="value-card reveal bg-gray-50 rounded-2xl p-8 text-center">
                    <div class="value-icon w-16 h-16 bg-rose-light rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-heart text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-gray-900 mb-3">Confidence</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        We design pieces that make you feel powerful and self-assured, 
                        enhancing your natural beauty and unique style.
                    </p>
                </div>
                
                <!-- Value 2: Comfort -->
                <div class="value-card reveal bg-gray-50 rounded-2xl p-8 text-center">
                    <div class="value-icon w-16 h-16 bg-rose-light rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-feather text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-gray-900 mb-3">Comfort</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Premium fabrics and thoughtful construction ensure you feel 
                        as good as you look, all day long.
                    </p>
                </div>
                
                <!-- Value 3: Quality -->
                <div class="value-card reveal bg-gray-50 rounded-2xl p-8 text-center">
                    <div class="value-icon w-16 h-16 bg-rose-light rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gem text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-gray-900 mb-3">Quality</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        We never compromise on materials or craftsmanship. 
                        Each piece is made to be treasured for years.
                    </p>
                </div>
                
                <!-- Value 4: Sustainability -->
                <div class="value-card reveal bg-gray-50 rounded-2xl p-8 text-center">
                    <div class="value-icon w-16 h-16 bg-rose-light rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-leaf text-rose-dark text-2xl"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-gray-900 mb-3">Sustainability</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        From eco-friendly fabrics to ethical manufacturing, 
                        we're committed to a better fashion future.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== WHAT MAKES US UNIQUE ==================== -->
    <section class="py-20 md:py-32 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <!-- Content -->
                <div class="reveal order-2 lg:order-1">
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">The BLOOM Difference</span>
                    
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-8">
                        What Makes Us Unique
                    </h2>
                    
                    <!-- Unique Points -->
                    <div class="space-y-6">
                        <!-- Point 1 -->
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                                <span class="font-display text-rose-dark font-bold">01</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Designed for Real Life</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    Our pieces transition seamlessly from work to weekend, 
                                    from morning coffee to evening occasions.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Point 2 -->
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                                <span class="font-display text-rose-dark font-bold">02</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Size-Inclusive Approach</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    Every body is beautiful. We offer an extended size range 
                                    designed to flatter and celebrate all figures.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Point 3 -->
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                                <span class="font-display text-rose-dark font-bold">03</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Artisan Craftsmanship</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    We partner with skilled artisans who share our passion 
                                    for quality and attention to detail.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Point 4 -->
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                                <span class="font-display text-rose-dark font-bold">04</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Community First</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    BLOOM is more than a brand — it's a community of women 
                                    supporting and inspiring each other.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Image Grid -->
                <div class="reveal order-1 lg:order-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="aspect-square rounded-2xl overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1581044777550-4cfa60707c03?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Fashion Detail" 
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                            <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Fashion Detail" 
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                        </div>
                        <div class="space-y-4 pt-8">
                            <div class="aspect-[4/3] rounded-2xl overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1509631179647-0177331693ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Fashion Detail" 
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                            <div class="aspect-square rounded-2xl overflow-hidden">
                                <img 
                                    src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                    alt="Fashion Detail" 
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== BY THE NUMBERS ==================== -->
    <section class="py-20 bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <!-- Stat 1 -->
                <div class="reveal">
                    <div class="font-display text-4xl md:text-5xl font-bold text-rose mb-2">50K+</div>
                    <p class="text-gray-400">Happy Customers</p>
                </div>
                
                <!-- Stat 2 -->
                <div class="reveal">
                    <div class="font-display text-4xl md:text-5xl font-bold text-rose mb-2">500+</div>
                    <p class="text-gray-400">Unique Designs</p>
                </div>
                
                <!-- Stat 3 -->
                <div class="reveal">
                    <div class="font-display text-4xl md:text-5xl font-bold text-rose mb-2">25+</div>
                    <p class="text-gray-400">Countries Shipped</p>
                </div>
                
                <!-- Stat 4 -->
                <div class="reveal">
                    <div class="font-display text-4xl md:text-5xl font-bold text-rose mb-2">4.9</div>
                    <p class="text-gray-400">Customer Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== MEET THE FOUNDER ==================== -->
    <section class="py-20 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <!-- Image -->
                <div class="reveal">
                    <div class="relative">
                        <div class="aspect-[3/4] rounded-3xl overflow-hidden">
                            <img 
                                src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                alt="Emma Anderson - Founder" 
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <!-- Decorative -->
                        <div class="absolute -bottom-4 -left-4 w-full h-full border-2 border-rose rounded-3xl -z-10"></div>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="reveal">
                    <span class="text-rose-dark font-medium text-sm tracking-widest uppercase">Meet Our Founder</span>
                    
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-6">
                        Emma Anderson
                    </h2>
                    
                    <p class="text-rose-dark font-medium mb-6">Founder & Creative Director</p>
                    
                    <div class="space-y-6 text-gray-600 leading-relaxed">
                        <p>
                            "I started BLOOM after years in the fashion industry, frustrated by 
                            brands that made women choose between style and comfort. I knew 
                            there had to be a better way."
                        </p>
                        
                        <p>
                            "Every collection starts with a simple question: How can we make 
                            women feel more confident? That answer guides everything we do — 
                            from fabric selection to fit, from design to delivery."
                        </p>
                        
                        <p>
                            "BLOOM isn't just my brand — it's a reflection of every woman 
                            who has ever felt overlooked by fashion. You inspire us every day."
                        </p>
                    </div>
                    
                    <!-- Social Links -->
                    <div class="flex items-center gap-4 mt-8 pt-8 border-t border-gray-100">
                        <span class="text-sm text-gray-500">Connect with Emma:</span>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-rose-light hover:text-rose-dark transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-rose-light hover:text-rose-dark transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-rose-light hover:text-rose-dark transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SUSTAINABILITY COMMITMENT ==================== -->
    <section class="py-20 bg-sage/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center reveal">
                <div class="w-16 h-16 bg-sage/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-seedling text-sage text-2xl"></i>
                </div>
                
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Our Commitment to the Planet
                </h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-10">
                    Fashion shouldn't cost the earth. We're committed to sustainable practices 
                    at every step — from sourcing eco-friendly materials to using recyclable packaging.
                </p>
                
                <div class="grid sm:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="font-display text-3xl font-bold text-sage mb-2">100%</div>
                        <p class="text-sm text-gray-600">Recyclable Packaging</p>
                    </div>
                    <div class="text-center">
                        <div class="font-display text-3xl font-bold text-sage mb-2">60%</div>
                        <p class="text-sm text-gray-600">Sustainable Fabrics</p>
                    </div>
                    <div class="text-center">
                        <div class="font-display text-3xl font-bold text-sage mb-2">Zero</div>
                        <p class="text-sm text-gray-600">Waste to Landfill</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CTA SECTION ==================== -->
    <section class="py-20 md:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-gradient-to-r from-rose-light via-champagne to-rose-light rounded-3xl overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-rose rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-champagne rounded-full blur-3xl"></div>
                </div>
                
                <!-- Content -->
                <div class="relative z-10 py-16 md:py-20 px-8 md:px-16 text-center">
                    <h2 class="font-display text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                        Ready to Bloom?
                    </h2>
                    
                    <p class="text-lg md:text-xl text-gray-700 max-w-2xl mx-auto mb-10">
                        Discover our curated collection of elegant, comfortable pieces 
                        designed to celebrate the unique, beautiful woman you are.
                    </p>
                    
                    <a href="#" class="inline-flex items-center justify-center px-10 py-5 bg-gray-900 text-white font-semibold rounded-full hover:bg-rose-dark transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        Explore Collection
                        <i class="fas fa-arrow-right ml-3"></i>
                    </a>
                    
                    <p class="text-sm text-gray-500 mt-6">
                        <i class="fas fa-truck mr-2"></i>Free shipping on orders over $50
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== INSTAGRAM FEED ==================== -->
    <section class="py-16 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="font-display text-2xl font-semibold text-gray-900">
                    Join Our Community
                </h2>
                <p class="text-gray-500 mt-2">
                    <a href="#" class="text-rose-dark hover:text-gray-900 transition-colors">
                        <i class="fab fa-instagram mr-2"></i>@bloomfashion
                    </a>
                </p>
            </div>
            
            <div class="grid grid-cols-3 md:grid-cols-6 gap-2 md:gap-4">
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1581044777550-4cfa60707c03?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg">
                    <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg hidden md:block">
                    <img src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg hidden md:block">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
                <a href="#" class="group relative aspect-square overflow-hidden rounded-lg hidden md:block">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-rose-dark/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fab fa-instagram text-white text-2xl"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <?php include'include/footer.php';?>