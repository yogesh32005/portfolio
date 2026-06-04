<section id="testimonials" class="py-16 lg:py-20 relative overflow-hidden bg-gradient-to-br from-slate-900 to-slate-800">
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-secondary/5 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 sm:px-6 relative z-10">
        <div class="text-center mb-12 lg:mb-16 fade-in">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 lg:mb-6">
                Client <span class="gradient-text">Testimonials</span>
            </h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-400 max-w-3xl mx-auto px-4">
                Don't just take our word for it. Here's what our clients say about working with us.
            </p>
        </div>

        <div class="max-w-6xl mx-auto">
            <div id="testimonials-grid" class="portfolio-scroll-row flex gap-6 lg:gap-8 overflow-x-auto pb-3 mb-8 lg:mb-12"></div>

            <div class="text-center mb-8 lg:mb-12 fade-in stagger-3">
                <a href="<?= htmlspecialchars(app_url('testimonials.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center px-8 py-3 text-base">
                    <i class="fas fa-arrow-right mr-2"></i>View More Testimonials
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6 fade-in stagger-4">
                <div class="glass-card p-4 sm:p-6 text-center rounded-2xl group hover:transform hover:scale-105 transition-all duration-300">
                    <div id="testimonial-stat-clients" class="text-2xl sm:text-3xl font-bold text-primary mb-2">50+</div>
                    <div class="text-gray-400 text-sm sm:text-base">Happy Clients</div>
                </div>
                <div class="glass-card p-4 sm:p-6 text-center rounded-2xl group hover:transform hover:scale-105 transition-all duration-300">
                    <div id="testimonial-stat-satisfaction" class="text-2xl sm:text-3xl font-bold text-secondary mb-2">95%</div>
                    <div class="text-gray-400 text-sm sm:text-base">Satisfaction Rate</div>
                </div>
                <div class="glass-card p-4 sm:p-6 text-center rounded-2xl group hover:transform hover:scale-105 transition-all duration-300">
                    <div id="testimonial-stat-projects" class="text-2xl sm:text-3xl font-bold text-accent mb-2">120+</div>
                    <div class="text-gray-400 text-sm sm:text-base">Projects Done</div>
                </div>
                <div class="glass-card p-4 sm:p-6 text-center rounded-2xl group hover:transform hover:scale-105 transition-all duration-300">
                    <div id="testimonial-stat-support" class="text-2xl sm:text-3xl font-bold text-green-500 mb-2">24/7</div>
                    <div class="text-gray-400 text-sm sm:text-base">Support</div>
                </div>
            </div>
        </div>
    </div>
</section>
