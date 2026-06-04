<section id="contact" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-slate-900 to-slate-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Heading -->
        <div class="text-center mb-10 sm:mb-12 lg:mb-16 fade-in">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 lg:mb-6">
                Get In <span class="gradient-text">Touch</span>
            </h2>
            <p class="text-sm sm:text-base md:text-lg lg:text-xl text-gray-400 max-w-2xl mx-auto">
                Ready to start your project? Let's discuss how we can work together
            </p>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12 max-w-6xl mx-auto">

            <!-- Contact Info -->
            <div class="fade-in">
                <div class="glass-card p-5 sm:p-6 md:p-8 rounded-2xl lg:rounded-3xl h-full">
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-6 gradient-text">Let's Connect</h3>

                    <div class="space-y-5 sm:space-y-6">
                        
                        <!-- Item -->
                        <div class="flex items-start space-x-3 sm:space-x-4 group">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0 bg-primary/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-envelope text-primary text-base sm:text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-sm sm:text-base">Email</h4>
                                <p id="contact-email" class="text-gray-400 text-sm break-all">admin@yogeshmishra.com</p>
                                <p class="text-gray-400 text-xs sm:text-sm">Typically replies within 2 hours</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start space-x-3 sm:space-x-4 group">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0 bg-secondary/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-phone text-secondary text-base sm:text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-sm sm:text-base">Phone</h4>
                                <p id="contact-phone" class="text-gray-400 text-sm">+91 98765 43210</p>
                                <p class="text-gray-400 text-xs sm:text-sm">Mon-Fri from 9am to 6pm</p>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start space-x-3 sm:space-x-4 group">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0 bg-accent/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-accent text-base sm:text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-sm sm:text-base">Location</h4>
                                <p id="contact-address" class="text-gray-400 text-sm">Prayagraj, India</p>
                                <p class="text-gray-400 text-xs sm:text-sm">Available for remote work worldwide</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social -->
                    <div class="mt-6 sm:mt-8 pt-6 border-t border-gray-700">
                        <h4 class="font-semibold text-white mb-4 text-sm sm:text-base">Follow Me</h4>
                        <div class="flex flex-wrap gap-3 sm:gap-4">
                            <a id="contact-social-github" href="#" aria-label="GitHub" class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full glass-card">
                                <i class="fab fa-github text-base sm:text-xl"></i>
                            </a>
                            <a id="contact-social-linkedin" href="#" aria-label="LinkedIn" class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full glass-card">
                                <i class="fab fa-linkedin text-base sm:text-xl"></i>
                            </a>
                            <a id="contact-social-twitter" href="#" aria-label="Twitter" class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full glass-card">
                                <i class="fab fa-twitter text-base sm:text-xl"></i>
                            </a>
                            <a id="contact-social-instagram" href="#" aria-label="Instagram" class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full glass-card">
                                <i class="fab fa-instagram text-base sm:text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="fade-in stagger-1">
                <div class="glass-card p-5 sm:p-6 md:p-8 rounded-2xl lg:rounded-3xl">
                    <div id="contact-form-alert" class="hidden rounded-xl px-4 py-3 text-sm mb-4" role="alert" aria-live="polite"></div>
                    <form id="contact-form" class="space-y-4 sm:space-y-5" method="post" action="<?= htmlspecialchars(app_url('api/public/contact-messages'), ENT_QUOTES, 'UTF-8') ?>" novalidate>

                        <input id="name" name="name" type="text" placeholder="Full Name" autocomplete="name" required maxlength="120"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm sm:text-base">

                        <input id="email" name="email" type="email" placeholder="Email Address" autocomplete="email" required maxlength="190"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm sm:text-base">

                        <input id="phone" name="phone" type="tel" placeholder="Phone Number (optional)" autocomplete="tel" maxlength="40"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm sm:text-base">

                        <select id="subject" name="subject" required
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm sm:text-base">
                            <option value="" selected disabled>Select Subject</option>
                            <option value="project">Project Inquiry</option>
                            <option value="consultation">Consultation</option>
                            <option value="collaboration">Collaboration</option>
                            <option value="other">Other</option>
                        </select>

                        <textarea id="message" name="message" rows="4" placeholder="Tell me about your project..." required maxlength="5000"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm sm:text-base"></textarea>

                        <button id="contact-submit" type="submit" class="w-full py-2.5 sm:py-3 text-sm sm:text-base font-semibold btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
