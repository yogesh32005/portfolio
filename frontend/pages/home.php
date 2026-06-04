<?php

declare(strict_types=1);

include_once __DIR__ . '/../includes/header.php';
?>


<main id="portfolio-app">
<?php
include_once __DIR__ . '/../components/hero.php';
if ($isPublicModuleEnabled('enable_about_module')) {
    include_once __DIR__ . '/../components/about.php';
}
if ($isPublicModuleEnabled('enable_skills_module')) {
    include_once __DIR__ . '/../components/skills2.php';
}
if ($isPublicModuleEnabled('enable_projects_module')) {
    include_once __DIR__ . '/../components/projects.php';
}
if ($isPublicModuleEnabled('enable_certificates_module')) {
    include_once __DIR__ . '/../components/certificates.php';
}
if ($isPublicModuleEnabled('enable_testimonials_module')) {
    include_once __DIR__ . '/../components/testimonials_dynamic.php';
}
if ($isPublicModuleEnabled('enable_blog_module')) {
    include_once __DIR__ . '/../components/blog.php';
}
if ($isPublicModuleEnabled('enable_contact_module')) {
    include_once __DIR__ . '/../components/contact.php';
}
if ($isPublicModuleEnabled('enable_team_module')) {
    include_once __DIR__ . '/../components/team.php';
}
if ($isPublicModuleEnabled('enable_services_module')) {
    include_once __DIR__ . '/../components/services.php';
}
if ($isPublicModuleEnabled('enable_clients_module')) {
    include_once __DIR__ . '/../components/clients.php';
}
if ($isPublicModuleEnabled('enable_achievements_module')) {
    include_once __DIR__ . '/../components/achievements_dynamic.php';
}
if ($isPublicModuleEnabled('enable_process_module')) {
    include_once __DIR__ . '/../components/process.php';
}
?>

<section id="cta" class="py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary/10 to-secondary/10"></div>
    <div class="container mx-auto px-4 sm:px-6 relative z-10">
        <div class="glass-card p-8 lg:p-12 rounded-2xl lg:rounded-3xl text-center max-w-4xl mx-auto">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
                <span id="cta-title-prefix">Ready to Start Your </span><span id="cta-title-highlight" class="gradient-text">Project</span><span id="cta-title-suffix">?</span>
            </h2>
            <p id="cta-description" class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">Let's work together to bring your ideas to life. Get in touch for a free consultation.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contact" class="btn-primary text-lg px-8 py-4">
                    <i class="fas fa-paper-plane mr-2"></i><span id="cta-primary-label">Start a Project</span>
                </a>
                <a href="#projects" class="btn-secondary text-lg px-8 py-4">
                    <i class="fas fa-eye mr-2"></i><span id="cta-secondary-label">View My Work</span>
                </a>
            </div>
            <p id="cta-response-text" class="text-gray-400 mt-6 text-sm">Typically respond within 2 hours</p>
        </div>
    </div>
</section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
