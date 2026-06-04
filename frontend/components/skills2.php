<section id="skills" class="py-12 sm:py-16 lg:py-20 relative overflow-hidden bg-gradient-to-br from-slate-900 to-slate-800 px-4 sm:px-6">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-20 left-4 sm:left-10 w-3 h-3 sm:w-4 sm:h-4 bg-white rounded-full"></div>
        <div class="absolute top-40 right-8 sm:right-20 w-4 h-4 sm:w-6 sm:h-6 bg-primary rounded-full"></div>
        <div class="absolute bottom-20 left-1/4 w-2 h-2 sm:w-3 sm:h-3 bg-accent rounded-full"></div>
    </div>

    <div class="container mx-auto relative z-10">
        <div class="text-center mb-8 sm:mb-12 lg:mb-16 fade-in">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 lg:mb-6">
                My <span class="gradient-text">Skills</span>
            </h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-400 max-w-2xl mx-auto px-4">
                Continuously learning and adapting to new technologies in the ever-evolving web landscape
            </p>
        </div>

        <div class="space-y-10 max-w-7xl mx-auto">
            <div class="fade-in">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="text-xl sm:text-2xl font-bold gradient-text text-center sm:text-left">Technical Skills</h3>
                    <a href="<?= htmlspecialchars(app_url('skills.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center px-6 py-2.5 text-sm">
                        <i class="fas fa-arrow-right mr-2"></i>View More Skills
                    </a>
                </div>
                <div id="skills-technical-list" class="portfolio-scroll-row flex gap-4 sm:gap-6 overflow-x-auto pb-2"></div>
            </div>

            <div class="fade-in stagger-1">
                <h3 class="text-xl sm:text-2xl font-bold mb-6 gradient-text text-center sm:text-left">Professional Skills</h3>
                <div id="skills-soft-list" class="portfolio-scroll-row flex gap-4 sm:gap-6 overflow-x-auto pb-2"></div>

                <!-- Call to Action -->
                <div class="glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl mt-6 sm:mt-8 text-center">
                    <h4 class="font-semibold text-white mb-2 sm:mb-3 text-sm sm:text-base">Ready to Start Your Project?</h4>
                    <p class="text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4">Let's work together to bring your ideas to life</p>
                    <a href="#contact" class="btn-primary inline-block text-sm sm:text-base px-4 sm:px-6 py-2 sm:py-3">
                        <i class="fas fa-rocket mr-2"></i>Start Project
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
