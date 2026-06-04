<section id="blog" class="py-12 sm:py-16 lg:py-20 relative overflow-hidden">

    <!-- Background Elements (responsive size) -->
    <div class="absolute top-5 sm:top-10 right-5 sm:right-10 w-40 sm:w-64 h-40 sm:h-64 bg-primary/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-5 sm:bottom-10 left-5 sm:left-10 w-52 sm:w-80 h-52 sm:h-80 bg-accent/5 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Header -->
        <div class="text-center mb-10 sm:mb-12 lg:mb-16 fade-in">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 lg:mb-6">
                Latest <span class="gradient-text">Blog</span>
            </h2>

            <p class="text-sm sm:text-base md:text-lg lg:text-xl text-gray-400 max-w-3xl mx-auto">
                Insights, tutorials, and thoughts on web development, design, and technology trends.
            </p>
        </div>

        <!-- Featured Post -->
        <div id="blog-featured-post"
            class="glass-card rounded-xl sm:rounded-2xl lg:rounded-3xl overflow-hidden mb-8 sm:mb-12 lg:mb-16 fade-in">
        </div>

        <!-- Grid -->
        <div id="blog-posts-grid"
            class="portfolio-scroll-row flex gap-4 sm:gap-6 lg:gap-8 overflow-x-auto pb-3">
        </div>

        <!-- Button -->
        <div class="text-center mt-10 sm:mt-12 fade-in stagger-3">
            <a href="<?= htmlspecialchars(app_url('blog.php'), ENT_QUOTES, 'UTF-8') ?>"
                class="btn-secondary px-6 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base lg:text-lg inline-flex items-center justify-center">
                <i class="fas fa-newspaper mr-2"></i>
                View All Blog Posts
            </a>
        </div>

    </div>
</section>
