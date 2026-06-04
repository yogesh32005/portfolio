<footer class="bg-gray-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 w-4 h-4 bg-primary rounded-full"></div>
        <div class="absolute top-20 right-20 w-6 h-6 bg-secondary rounded-full"></div>
        <div class="absolute bottom-20 left-1/4 w-3 h-3 bg-accent rounded-full"></div>
        <div class="absolute bottom-10 right-10 w-5 h-5 bg-green-500 rounded-full"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 py-12 lg:py-16 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            <div class="lg:col-span-1 fade-in">
                <div class="flex items-center space-x-3 mb-6">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center">
                        <span id="footer-brand-initial" class="text-white font-bold text-lg">Y</span>
                    </div>
                    <h3 id="footer-brand-name" class="text-2xl font-bold gradient-text">Yogesh Mishra</h3>
                </div>
                <p id="footer-about-text" class="text-gray-400 leading-relaxed mb-6">
                    Full-stack developer crafting digital experiences that make a difference. Let's build something amazing together.
                </p>
                <div class="flex space-x-4">
                    <a id="footer-social-github" href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary hover:transform hover:scale-110 transition-all duration-300">
                        <i class="fab fa-github text-white"></i>
                    </a>
                    <a id="footer-social-linkedin" href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 hover:transform hover:scale-110 transition-all duration-300">
                        <i class="fab fa-linkedin-in text-white"></i>
                    </a>
                    <a id="footer-social-twitter" href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 hover:transform hover:scale-110 transition-all duration-300">
                        <i class="fab fa-twitter text-white"></i>
                    </a>
                    <a id="footer-social-instagram" href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 hover:transform hover:scale-110 transition-all duration-300">
                        <i class="fab fa-instagram text-white"></i>
                    </a>
                </div>
            </div>

            <div class="fade-in stagger-1">
                <h4 class="text-lg font-semibold text-white mb-6">Quick Links</h4>
                <ul id="footer-quick-links" class="space-y-3"></ul>
            </div>

            <div class="fade-in stagger-2">
                <h4 class="text-lg font-semibold text-white mb-6">Services</h4>
                <ul id="footer-services-list" class="space-y-3"></ul>
            </div>

            <div class="fade-in stagger-3">
                <h4 class="text-lg font-semibold text-white mb-6">Get In Touch</h4>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-primary text-sm"></i>
                        </div>
                        <div>
                            <p id="footer-address" class="text-gray-400 text-sm">Prayagraj, India</p>
                            <p id="footer-location-caption" class="text-gray-500 text-xs">Available worldwide</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div
                            class="w-8 h-8 bg-secondary/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-secondary text-sm"></i>
                        </div>
                        <div>
                            <a id="footer-contact-email" href="mailto:admin@yogeshmishra.com"
                                class="text-gray-400 text-sm hover:text-secondary transition-colors">
                                admin@yogeshmishra.com
                            </a>
                            <p id="footer-email-caption" class="text-gray-500 text-xs">Fast response guaranteed</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-accent/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-accent text-sm"></i>
                        </div>
                        <div>
                            <a id="footer-contact-phone" href="tel:+919876543210"
                                class="text-gray-400 text-sm hover:text-accent transition-colors">
                                +91 98765 43210
                            </a>
                            <p id="footer-phone-caption" class="text-gray-500 text-xs">Mon-Fri, 9AM-6PM</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h5 class="text-sm font-semibold text-white mb-3">Newsletter</h5>
                    <form id="newsletter-form" class="flex">
                        <input type="email" placeholder="Your email"
                            class="flex-1 px-3 py-2 bg-gray-800 border border-gray-700 rounded-l-lg text-white text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                        <button
                            class="bg-primary text-white px-4 py-2 rounded-r-lg hover:bg-secondary transition-colors text-sm">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 lg:mt-12 pt-8">
            <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
                <div class="text-gray-400 text-sm">
                    <p>&copy; <span data-year></span> <span id="footer-brand-name-bottom">Yogesh Mishra</span>. All rights reserved.</p>
                </div>

                <div id="footer-legal-links" class="flex flex-wrap justify-center space-x-6 text-sm"></div>

                <button id="back-to-top"
                    class="w-10 h-10 bg-primary rounded-full flex items-center justify-center hover:bg-secondary hover:transform hover:scale-110 transition-all duration-300">
                    <i class="fas fa-chevron-up text-white"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="absolute bottom-5 right-5 w-3 h-3 bg-primary rounded-full animate-ping"></div>
    <div class="absolute top-5 left-5 w-2 h-2 bg-secondary rounded-full animate-pulse"></div>
</footer>

<script src="<?= htmlspecialchars($frontendAssetBaseUrl ?? './assets', ENT_QUOTES, 'UTF-8') ?>/js/script.js"></script>

</body>

</html>

