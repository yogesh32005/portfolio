<section id="about" class="py-12 sm:py-16 lg:py-20 relative overflow-hidden px-4 sm:px-6">
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-48 h-48 sm:w-72 sm:h-72 bg-primary rounded-full filter blur-3xl opacity-10 animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-64 h-64 sm:w-96 sm:h-96 bg-secondary rounded-full filter blur-3xl opacity-10 animate-pulse"
        style="animation-delay: 2s;"></div>

    <div class="container mx-auto relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-8 sm:mb-12 lg:mb-16 fade-in">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 lg:mb-6">
                About <span class="gradient-text">Me</span>
            </h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-400 max-w-2xl mx-auto px-4">
                Passionate developer with a knack for turning complex problems into elegant solutions
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-start">
            <!-- Left Column - Timeline -->
            <div class="fade-in order-2 lg:order-1">
                <div class="glass-card p-6 sm:p-8 rounded-2xl lg:rounded-3xl">
                    <h3 class="text-xl sm:text-2xl font-bold mb-6 text-center gradient-text">My Journey</h3>

                    <!-- Modern Timeline -->
                    <div id="about-timeline-list" class="portfolio-scroll-row flex gap-4 overflow-x-auto pb-2"></div>
                </div>
            </div>

            <!-- Right Column - Skills & Stats -->
            <div class="fade-in stagger-1 order-1 lg:order-2">
                <!-- About Text -->
                <div class="glass-card p-6 sm:p-8 rounded-2xl lg:rounded-3xl mb-6 sm:mb-8">
                    <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 gradient-text">My Passion</h3>
                    <p id="about-text-primary" class="text-gray-300 text-sm sm:text-base leading-relaxed mb-4 sm:mb-6">I'm Yogesh Mishra, a dedicated full-stack developer focused on clean code and practical problem solving.</p>
                    <p id="about-text-secondary" class="text-gray-300 text-sm sm:text-base leading-relaxed">When I'm not coding, you'll find me exploring new technologies, contributing to open-source projects, or sharing knowledge with the developer community.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl text-center group hover:transform hover:scale-105 transition-all duration-300">
                        <div id="about-stat-projects" class="text-2xl sm:text-3xl font-bold text-primary mb-1 sm:mb-2">120+</div>
                        <div class="text-gray-400 text-sm sm:text-base font-medium">Projects Done</div>
                    </div>
                    <!-- <div class="glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl text-center group hover:transform hover:scale-105 transition-all duration-300">
                        <div id="about-stat-satisfaction" class="text-2xl sm:text-3xl font-bold text-secondary mb-1 sm:mb-2">95%</div>
                        <div class="text-gray-400 text-sm sm:text-base font-medium">Client Satisfaction</div>
                    </div> -->
                    <!-- <div class="glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl text-center group hover:transform hover:scale-105 transition-all duration-300">
                        <div id="about-stat-clients" class="text-2xl sm:text-3xl font-bold text-accent mb-1 sm:mb-2">50+</div>
                        <div class="text-gray-400 text-sm sm:text-base font-medium">Happy Clients</div>
                    </div> -->
                    <div class="glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl text-center group hover:transform hover:scale-105 transition-all duration-300">
                        <div id="about-stat-experience" class="text-2xl sm:text-3xl font-bold text-green-500 mb-1 sm:mb-2">4+</div>
                        <div class="text-gray-400 text-sm sm:text-base font-medium">Years Experience</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technologies I Work With -->
        <div class="mt-12 sm:mt-16 fade-in stagger-2">
            <div class="mb-6 sm:mb-8 flex flex-col gap-4 text-center sm:flex-row sm:items-end sm:justify-between sm:text-left">
                <h3 class="text-2xl sm:text-3xl font-bold gradient-text">Technologies I Love</h3>
                <a href="<?= htmlspecialchars(app_url('about.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center px-6 py-2.5 text-sm">
                    <i class="fas fa-arrow-right mr-2"></i>View More About
                </a>
            </div>
            <div id="about-tech-list" class="portfolio-scroll-row flex gap-4 sm:gap-6 overflow-x-auto pb-2"></div>
        </div>
    </div>
</section>
<!-- === END OF ABOUT SECTION === -->
