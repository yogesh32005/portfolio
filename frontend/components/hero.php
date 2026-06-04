<?php
declare(strict_types=1);

$heroResumeUrl = $frontendDefaultResumeUrl ?? './resume/Yogesh_mishra.pdf';
$heroImageUrl = ($frontendAssetBaseUrl ?? './assets') . '/images/hero-image.jpg';
?>
<section id="home" class="min-h-screen flex items-center justify-center relative hero-bg pt-20">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                <!-- Hero Content -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <div class="fade-in">
                        <h2 class="text-5xl lg:text-7xl font-bold mb-6">
                            <span id="hero-title-prefix">Hi, I'm </span><span id="hero-title-name" class="gradient-text">Yogesh Mishra</span>
                        </h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mb-8 mx-auto lg:mx-0"></div>
                        <p class="text-xl lg:text-2xl mb-6 text-gray-300">
                            <span id="typewriter" class="font-semibold text-accent"></span>
                        </p>
                        <p id="hero-description" class="text-lg lg:text-xl text-gray-400 mb-8 leading-relaxed">I craft digital experiences that blend innovation with functionality.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start fade-in stagger-1">
                        <a href="#contact" class="btn-primary text-white text-center">
                            <i class="fas fa-paper-plane mr-2"></i>Get in Touch
                        </a>
                        <a id="hero-resume-link" href="<?= htmlspecialchars($heroResumeUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary text-center">
                            <i class="fas fa-download mr-2"></i>My Resume
                        </a>
                    </div>

                    <!-- Social Links -->
                    <div class="flex justify-center lg:justify-start space-x-6 mt-8 fade-in stagger-2">
                        <a id="hero-social-github" href="#"
                            class="w-12 h-12 glass-card rounded-full flex items-center justify-center hover:transform hover:scale-110 transition-all duration-300">
                            <i class="fab fa-github text-xl"></i>
                        </a>
                        <a id="hero-social-linkedin" href="#"
                            class="w-12 h-12 glass-card rounded-full flex items-center justify-center hover:transform hover:scale-110 transition-all duration-300">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <!-- <a id="hero-social-twitter" href="#"
                            class="w-12 h-12 glass-card rounded-full flex items-center justify-center hover:transform hover:scale-110 transition-all duration-300">
                            <i class="fab fa-twitter text-xl"></i>
                        </a> -->
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="lg:w-1/2 flex justify-center relative">
                    <div class="relative floating">
                        <div class="w-80 h-80 lg:w-96 lg:h-96 relative">
                            <!-- Profile Image Container -->
                            <div class="w-full h-full rounded-full glass-card p-4">
                                <div class="w-full h-full rounded-full overflow-hidden">
                                    <img id="hero-profile-image" src="<?= htmlspecialchars($heroImageUrl, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="Yogesh Mishra" class="w-full h-full object-cover" />
                                </div>
                            </div>

                            <!-- Floating Elements -->
                            <div class="absolute -top-4 -right-4 w-20 h-20 bg-primary rounded-full flex items-center justify-center opacity-80 floating"
                                style="animation-delay: 1s;">
                                <i class="fas fa-code text-white text-2xl"></i>
                            </div>
                            <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-secondary rounded-full flex items-center justify-center opacity-80 floating"
                                style="animation-delay: 2s;">
                                <i class="fas fa-rocket text-white text-xl"></i>
                            </div>
                            <div class="absolute top-1/2 -right-8 w-12 h-12 bg-accent rounded-full flex items-center justify-center opacity-80 floating"
                                style="animation-delay: 1.5s;">
                                <i class="fas fa-star text-white text-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
            <a href="#about"
                class="flex flex-col items-center text-gray-400 hover:text-primary transition-colors duration-300">
                <span class="text-sm mb-2">Scroll Down</span>
                <i class="fas fa-chevron-down animate-bounce"></i>
            </a>
        </div>
    </section>




   
