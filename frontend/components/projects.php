<section id="projects" class="py-16 lg:py-20 relative overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6">
            <!-- Section Header -->
            <div class="text-center mb-12 lg:mb-16 fade-in">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 lg:mb-6">
                    My <span class="gradient-text">Projects</span>
                </h2>
                <p class="text-base sm:text-lg lg:text-xl text-gray-400 max-w-2xl mx-auto px-4">
                    Here are some of my recent works that showcase my skills and creativity
                </p>
            </div>


            <div id="projects-grid" class="portfolio-scroll-row flex gap-4 sm:gap-6 overflow-x-auto pb-4 max-w-7xl mx-auto"></div>

            <div class="text-center mt-8 lg:mt-12 fade-in stagger-3">
                <a href="<?= htmlspecialchars(app_url('projects.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center px-8 py-3 text-base sm:text-lg">
                    <i class="fas fa-arrow-right mr-2"></i>View More Projects
                </a>
            </div>
        </div>
    </section>
