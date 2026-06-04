const API_BASE = (window.PORTFOLIO_API_BASE || "./api").replace(/\/$/, "");
const ASSET_BASE = (window.PORTFOLIO_ASSET_BASE || "./assets").replace(/\/$/, "");
const SITE_BASE = (window.PORTFOLIO_SITE_BASE || ".").replace(/\/$/, "");
const DEFAULT_RESUME_URL = window.PORTFOLIO_DEFAULT_RESUME_URL || "./resume/Yogesh_mishra.pdf";
const DEFAULT_HERO_IMAGE = window.PORTFOLIO_DEFAULT_HERO_IMAGE || `${ASSET_BASE}/images/hero-image.jpg`;

const joinUrl = (base, path) => `${base.replace(/\/$/, "")}/${String(path).replace(/^\/+/, "")}`;

const normalizeFrontendUrl = (value, fallback = "") => {
    const candidate = String(value || "").trim();
    if (!candidate) {
        return fallback;
    }

    if (
        candidate.startsWith("http://") ||
        candidate.startsWith("https://") ||
        candidate.startsWith("//") ||
        candidate.startsWith("data:") ||
        candidate.startsWith("mailto:") ||
        candidate.startsWith("tel:") ||
        candidate.startsWith("#") ||
        candidate.startsWith("/")
    ) {
        return candidate;
    }

    if (candidate.startsWith("./assets/") || candidate.startsWith("assets/")) {
        return joinUrl(ASSET_BASE, candidate.replace(/^\.?\/?assets\//, ""));
    }

    if (candidate.startsWith("./resume/") || candidate.startsWith("resume/")) {
        return joinUrl(SITE_BASE, candidate.replace(/^\.?\/?/, ""));
    }

    return candidate;
};

const $ = (id) => document.getElementById(id);

const escapeHtml = (value) =>
    String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

const setText = (id, value) => {
    const element = $(id);
    if (element) {
        element.textContent = value ?? "";
    }
};

const setHref = (id, value, fallback = "#") => {
    const element = $(id);
    if (element) {
        element.href = value || fallback;
    }
};

const setImage = (id, src, alt) => {
    const element = $(id);
    if (!element) {
        return;
    }

    element.src = src || element.src;
    if (alt) {
        element.alt = alt;
    }
};

const parseArray = (value) => {
    if (Array.isArray(value)) {
        return value;
    }

    if (typeof value !== "string" || !value.trim()) {
        return [];
    }

    try {
        const parsed = JSON.parse(value);
        return Array.isArray(parsed) ? parsed : [];
    } catch (error) {
        return value
            .split(",")
            .map((item) => item.trim())
            .filter(Boolean);
    }
};

const formatDate = (value) => {
    if (!value) {
        return "";
    }

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return "";
    }

    return date.toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
};

const truncateText = (value, limit = 140) => {
    const text = String(value || "")
        .replace(/<[^>]*>/g, "")
        .trim();

    return text.length <= limit ? text : `${text.slice(0, limit - 3).trim()}...`;
};

const readingTime = (content) => {
    const words = String(content || "")
        .replace(/<[^>]*>/g, "")
        .split(/\s+/)
        .filter(Boolean).length;

    return Math.max(1, Math.ceil(words / 200));
};

const setting = (settings, key, fallback) => settings?.[key] || fallback;

const emptyStateCard = (message, isFullWidth = true) => `
    <div class="glass-card p-6 rounded-2xl text-center text-gray-400 ${isFullWidth ? "col-span-full" : ""}">
        ${escapeHtml(message)}
    </div>
`;

const renderList = (id, items, renderer, emptyMessage = "No data available right now.") => {
    const element = $(id);
    if (!element) {
        return;
    }

    if (!Array.isArray(items) || items.length === 0) {
        const listTags = ["ul", "ol"];
        element.innerHTML = listTags.includes(element.tagName.toLowerCase())
            ? `<li class="glass-card p-6 rounded-2xl text-center text-gray-400">${escapeHtml(emptyMessage)}</li>`
            : emptyStateCard(emptyMessage);
        return;
    }

    element.innerHTML = items.map(renderer).join("");
};

async function fetchApi(path) {
    const response = await fetch(`${API_BASE}${path}`);
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || `Unable to load ${path}`);
    }

    return payload.data || {};
}

function renderHero(data) {
    const settings = data.settings || {};
    const profile = data.profile || {};
    const social = data.social_links || {};
    const fullName = profile.full_name || settings.brand_name || "Yogesh Mishra";
    const heroTitle = settings.hero_title || `Hi, I'm ${fullName}`;
    const titlePrefix = heroTitle.includes(fullName) ? heroTitle.replace(fullName, "") : "Hi, I'm ";

    document.title = settings.site_title || document.title;

    ["brand-name", "footer-brand-name", "footer-brand-name-bottom"].forEach((id) => {
        setText(id, settings.brand_name || fullName);
    });

    ["brand-initial", "footer-brand-initial"].forEach((id) => {
        setText(id, (settings.brand_name || fullName).trim().charAt(0).toUpperCase() || "Y");
    });

    setText("hero-title-prefix", titlePrefix);
    setText("hero-title-name", fullName);
    setText(
        "hero-description",
        settings.hero_description || "I craft digital experiences that blend innovation with functionality."
    );

    setHref("hero-resume-link", normalizeFrontendUrl(data.resume_url, DEFAULT_RESUME_URL));
    setHref("hero-social-github", social.github);
    setHref("hero-social-linkedin", social.linkedin);
    setHref("hero-social-twitter", social.twitter);
    setImage("hero-profile-image", normalizeFrontendUrl(settings.profile_image_url, DEFAULT_HERO_IMAGE), fullName);
}

function renderAbout(data) {
    const settings = data.settings || {};
    const technicalSkills = data.skills?.technical || [];

    renderList(
        "about-timeline-list",
        data.about_timeline || [],
        (item) => `
            <a href="${escapeHtml(joinUrl(SITE_BASE, `about-detail.php?id=${encodeURIComponent(item.id || "")}`))}" class="portfolio-strip-card block rounded-2xl bg-gray-900/40 p-5 group timeline-item">
                <div class="flex items-start space-x-3 sm:space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br ${escapeHtml(
                            item.color_class || "from-primary to-secondary"
                        )} rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="${escapeHtml(item.icon_class || "fas fa-code")} text-white text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-base sm:text-lg font-semibold text-white mb-1 sm:mb-2">${escapeHtml(item.title)}</h4>
                        <p class="text-gray-400 text-sm sm:text-base mb-1 sm:mb-2">${escapeHtml(item.period_label)}</p>
                        <p class="text-gray-300 text-sm sm:text-base leading-relaxed">${escapeHtml(truncateText(item.description, 120))}</p>
                    </div>
                </div>
            </a>
        `,
        "Timeline content will appear here soon."
    );

    setText(
        "about-text-primary",
        settings.about_text ||
            data.profile?.bio ||
            "I'm Yogesh Mishra, a dedicated full-stack developer focused on clean code and practical problem solving."
    );
    setText(
        "about-text-secondary",
        settings.about_secondary_text ||
            "When I'm not coding, you'll find me exploring new technologies, contributing to open-source projects, or sharing knowledge with the developer community."
    );
    setText("about-stat-projects", setting(settings, "projects_done_count", "120+"));
    setText("about-stat-satisfaction", setting(settings, "client_satisfaction_rate", "95%"));
    setText("about-stat-clients", setting(settings, "happy_clients_count", "50+"));
    setText("about-stat-experience", setting(settings, "years_experience", "4+"));

    renderList(
        "about-tech-list",
        technicalSkills.slice(0, 6),
        (item) => `
            <a href="${escapeHtml(joinUrl(SITE_BASE, `skill-detail.php?id=${encodeURIComponent(item.id || "")}`))}" class="portfolio-strip-card-sm group text-center glass-card p-5 rounded-2xl">
                <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-primary/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto group-hover:transform group-hover:scale-110 group-hover:bg-primary/20 transition-all duration-300">
                    <i class="${escapeHtml(item.icon_class || "fas fa-code")} text-primary text-xl sm:text-2xl"></i>
                </div>
                <p class="text-center text-gray-400 text-xs sm:text-sm mt-1 sm:mt-2">${escapeHtml(item.name)}</p>
            </a>
        `,
        "Technology tags will appear here soon."
    );
}

function renderSkills(data) {
    renderList(
        "skills-technical-list",
        data.skills?.technical || [],
        (item) => `
            <a href="${escapeHtml(joinUrl(SITE_BASE, `skill-detail.php?id=${encodeURIComponent(item.id || "")}`))}" class="portfolio-strip-card glass-card p-5 sm:p-6 rounded-2xl group">
                <div class="flex justify-between mb-2 sm:mb-3">
                    <span class="font-semibold text-white flex items-center text-sm sm:text-base">
                        <i class="${escapeHtml(item.icon_class || "fas fa-code")} text-primary mr-2 text-base sm:text-lg"></i>
                        ${escapeHtml(item.name)}
                    </span>
                    <span class="font-semibold text-primary text-sm sm:text-base">${Number(item.proficiency || 0)}%</span>
                </div>
                <div class="w-full bg-gray-700 h-2 sm:h-3 rounded-full overflow-hidden">
                    <div class="skill-bar h-full rounded-full bg-gradient-to-r from-primary to-secondary" style="width:${Number(
                        item.proficiency || 0
                    )}%"></div>
                </div>
            </a>
        `,
        "Technical skills will be listed here soon."
    );

    renderList(
        "skills-soft-list",
        data.skills?.soft || [],
        (item) => `
            <a href="${escapeHtml(joinUrl(SITE_BASE, `skill-detail.php?id=${encodeURIComponent(item.id || "")}`))}" class="portfolio-strip-card-sm glass-card p-4 sm:p-6 rounded-xl sm:rounded-2xl text-center group hover:transform hover:scale-105 transition-all duration-300">
                <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 group-hover:bg-primary/30 transition-colors">
                    <i class="${escapeHtml(item.icon_class || "fas fa-star")} text-primary text-lg sm:text-xl lg:text-2xl"></i>
                </div>
                <h4 class="font-semibold text-white mb-1 sm:mb-2 text-sm sm:text-base">${escapeHtml(item.name)}</h4>
                <p class="text-gray-400 text-xs sm:text-sm">${Number(item.proficiency || 0)}% proficiency</p>
            </a>
        `,
        "Professional skills will be listed here soon."
    );
}

function renderProjects(data) {
    renderList(
        "projects-grid",
        data.projects || [],
        (item, index) => `
            <article class="glass-card portfolio-strip-card p-4 sm:p-6 rounded-2xl lg:rounded-3xl fade-in ${index > 0 ? `stagger-${index}` : ""} group">
                <div class="relative overflow-hidden rounded-xl mb-4">
                    <img src="${escapeHtml(
                        item.image_url ||
                            "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=500&q=80"
                    )}" alt="${escapeHtml(item.title)}" class="w-full h-48 sm:h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <span class="text-white text-sm font-medium">View Details</span>
                    </div>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3">${escapeHtml(item.title)}</h3>
                <p class="text-gray-400 text-sm sm:text-base mb-4 line-clamp-2">${escapeHtml(item.description)}</p>
                <div class="flex flex-wrap gap-2 mb-4">
                    ${parseArray(item.technologies)
                        .slice(0, 3)
                        .map(
                            (technology) =>
                                `<span class="px-2 py-1 bg-primary/20 text-primary text-xs rounded-full">${escapeHtml(
                                    technology
                                )}</span>`
                        )
                        .join("")}
                </div>
                <div class="flex gap-3">
                    <a href="${escapeHtml(joinUrl(SITE_BASE, `project-detail.php?slug=${encodeURIComponent(item.slug || item.id)}`))}" class="flex-1 btn-primary text-center py-2 sm:py-3 text-sm">
                        <i class="fas fa-eye mr-2"></i>View
                    </a>
                    <a href="${escapeHtml(item.demo_url || item.project_url || "#")}" class="flex-1 btn-secondary text-center py-2 sm:py-3 text-sm">
                        <i class="fas fa-external-link-alt mr-2"></i>Demo
                    </a>
                </div>
            </article>
        `,
        "Projects will appear here once they are published."
    );
}

function renderCertificates(data) {
    renderList(
        "certificates-row",
        data.certificates || [],
        (item, index) => `
            <article class="glass-card portfolio-strip-card p-4 sm:p-6 rounded-2xl lg:rounded-3xl fade-in ${index > 0 ? `stagger-${index}` : ""} group">
                <a href="${escapeHtml(joinUrl(SITE_BASE, `certificate-detail.php?slug=${encodeURIComponent(item.slug || item.id)}`))}" class="block">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="${escapeHtml(
                            item.image_url ||
                                "https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=700&q=80"
                        )}" alt="${escapeHtml(item.title)}" class="w-full h-48 sm:h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white text-sm font-medium">View Certificate</span>
                        </div>
                    </div>
                    <p class="text-primary text-sm font-medium mb-2">${escapeHtml(item.issuer || "Certificate")}</p>
                    <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3">${escapeHtml(item.title)}</h3>
                    <p class="text-gray-400 text-sm sm:text-base mb-4 line-clamp-2">${escapeHtml(item.description)}</p>
                    <div class="flex flex-wrap gap-2">
                        ${parseArray(item.skills)
                            .slice(0, 3)
                            .map((skill) => `<span class="px-2 py-1 bg-accent/20 text-accent text-xs rounded-full">${escapeHtml(skill)}</span>`)
                            .join("")}
                    </div>
                </a>
            </article>
        `,
        "Certificates will appear here once they are published."
    );
}

function stars(rating) {
    const normalized = Math.max(0, Math.min(5, Math.round(Number(rating || 0))));
    return Array.from(
        { length: 5 },
        (_, index) => `<i class="fas fa-star ${index < normalized ? "" : "text-gray-600"}"></i>`
    ).join("");
}

function renderTestimonials(data) {
    const settings = data.settings || {};

    renderList(
        "testimonials-grid",
        data.testimonials || [],
        (item, index) => `
            <a href="${escapeHtml(joinUrl(SITE_BASE, `testimonial-detail.php?id=${encodeURIComponent(item.id || "")}`))}" class="portfolio-strip-card glass-card p-6 sm:p-8 rounded-2xl lg:rounded-3xl fade-in ${index > 0 ? `stagger-${index}` : ""} testimonial-card">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0 mr-4">
                        <img src="${escapeHtml(
                            item.client_avatar ||
                                "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80"
                        )}" alt="${escapeHtml(item.client_name)}" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover">
                    </div>
                    <div>
                        <h4 class="text-lg sm:text-xl font-semibold text-white">${escapeHtml(item.client_name)}</h4>
                        <p class="text-primary text-sm sm:text-base">${escapeHtml(
                            [item.client_position, item.client_company].filter(Boolean).join(", ")
                        )}</p>
                        <div class="flex text-yellow-400 mt-1">${stars(item.rating)}</div>
                    </div>
                </div>
                <p class="text-gray-300 text-sm sm:text-base leading-relaxed italic mb-4">"${escapeHtml(truncateText(item.content, 150))}"</p>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Project: ${escapeHtml(item.project_title || "Client Project")}</span>
                    <span class="text-primary text-sm font-semibold">${Number(item.rating || 5).toFixed(1)}</span>
                </div>
            </a>
        `,
        "Testimonials will appear here after client approvals."
    );

    setText("testimonial-stat-clients", setting(settings, "happy_clients_count", "50+"));
    setText("testimonial-stat-satisfaction", setting(settings, "client_satisfaction_rate", "95%"));
    setText("testimonial-stat-projects", setting(settings, "projects_done_count", "120+"));
    setText("testimonial-stat-support", setting(settings, "support_label", "24/7"));
}

function renderBlog(data) {
    const posts = data.posts || [];
    const featured = posts[0];
    const otherPosts = posts.slice(1, 4);
    const featuredContainer = $("blog-featured-post");

    if (featuredContainer) {
        featuredContainer.innerHTML = featured
            ? `
                <div class="grid lg:grid-cols-2 gap-6 lg:gap-8">
                    <div class="relative overflow-hidden">
                        <img src="${escapeHtml(
                            featured.featured_image ||
                                "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80"
                        )}" alt="${escapeHtml(
                            featured.title || "Featured Blog Post"
                        )}" class="w-full h-64 lg:h-full object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute top-4 left-4">
                            <span class="bg-primary text-white px-3 py-1 rounded-full text-sm font-medium">Featured</span>
                        </div>
                    </div>
                    <div class="p-6 lg:p-8">
                        <div class="flex items-center text-gray-400 text-sm mb-4">
                            <span class="flex items-center mr-4"><i class="fas fa-calendar mr-2"></i>${escapeHtml(
                                formatDate(featured.created_at)
                            )}</span>
                            <span class="flex items-center"><i class="fas fa-clock mr-2"></i>${readingTime(
                                featured.content
                            )} min read</span>
                        </div>
                        <h3 class="text-2xl lg:text-3xl font-bold text-white mb-4">${escapeHtml(
                            featured.title || "Latest Article"
                        )}</h3>
                        <p class="text-gray-300 leading-relaxed mb-6">${escapeHtml(
                            featured.excerpt || truncateText(featured.content, 180)
                        )}</p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            ${parseArray(featured.tags)
                                .slice(0, 3)
                                .map(
                                    (tag) =>
                                        `<span class="px-3 py-1 bg-primary/20 text-primary text-xs rounded-full">${escapeHtml(
                                            tag
                                        )}</span>`
                                )
                                .join("")}
                        </div>
                        <a href="${escapeHtml(joinUrl(SITE_BASE, `blog-detail.php?slug=${encodeURIComponent(featured.slug || featured.id)}`))}" class="btn-primary inline-flex items-center">Read Full Article<i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>
            `
            : emptyStateCard("Featured blog content will appear here soon.");
    }

    renderList(
        "blog-posts-grid",
        otherPosts,
        (item, index) => `
            <article class="portfolio-strip-card glass-card rounded-2xl lg:rounded-3xl overflow-hidden group fade-in ${index > 0 ? `stagger-${index}` : ""} blog-card">
                <div class="relative overflow-hidden">
                    <img src="${escapeHtml(
                        item.featured_image ||
                            "https://images.unsplash.com/photo-1555066931-bf19f8fd1085?auto=format&fit=crop&w=500&q=80"
                    )}" alt="${escapeHtml(item.title)}" class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-gray-400 text-sm mb-3">
                        <span class="flex items-center mr-4"><i class="fas fa-calendar mr-1"></i>${escapeHtml(
                            formatDate(item.created_at)
                        )}</span>
                        <span class="flex items-center"><i class="fas fa-clock mr-1"></i>${readingTime(
                            item.content
                        )} min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-primary transition-colors duration-300">${escapeHtml(
                        item.title
                    )}</h3>
                    <p class="text-gray-300 text-sm leading-relaxed mb-4">${escapeHtml(
                        item.excerpt || truncateText(item.content, 120)
                    )}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex flex-wrap gap-1">
                            ${parseArray(item.tags)
                                .slice(0, 2)
                                .map(
                                    (tag) =>
                                        `<span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs rounded">${escapeHtml(
                                            tag
                                        )}</span>`
                                )
                                .join("")}
                        </div>
                        <a href="${escapeHtml(joinUrl(SITE_BASE, `blog-detail.php?slug=${encodeURIComponent(item.slug || item.id)}`))}" class="text-primary hover:text-secondary transition-colors duration-300 read-more">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </article>
        `,
        "Blog posts will appear here soon."
    );
}

function renderServices(data) {
    renderList(
        "services-grid",
        data.services || [],
        (item, index) => `
            <div class="glass-card p-6 lg:p-8 rounded-2xl lg:rounded-3xl text-center group fade-in ${index > 0 ? `stagger-${index}` : ""}">
                <div class="w-16 h-16 ${escapeHtml(
                    item.color_class || "bg-primary/20 text-primary group-hover:bg-primary/30"
                )} rounded-2xl flex items-center justify-center mx-auto mb-6 transition-colors">
                    <i class="${escapeHtml(item.icon_class || "fas fa-code")} text-2xl"></i>
                </div>
                <h3 class="text-xl lg:text-2xl font-bold text-white mb-4">${escapeHtml(item.title)}</h3>
                <p class="text-gray-400 leading-relaxed mb-6">${escapeHtml(item.description)}</p>
                <ul class="text-gray-300 text-sm space-y-2 text-left">
                    ${parseArray(item.features)
                        .map(
                            (feature) => `
                                <li class="flex items-center">
                                    <i class="fas fa-check ${escapeHtml(item.check_icon_class || "text-primary")} mr-2"></i>
                                    ${escapeHtml(feature)}
                                </li>
                            `
                        )
                        .join("")}
                </ul>
            </div>
        `,
        "Services will appear here soon."
    );
}

function renderClients(data) {
    renderList(
        "clients-grid",
        data.clients || [],
        (item) => `
            <div class="flex justify-center group">
                <a href="${escapeHtml(item.website_url || "#")}" class="text-2xl font-bold text-white ${escapeHtml(
                    item.text_color_class || "group-hover:text-primary"
                )} transition-colors">
                    ${escapeHtml(item.name)}
                </a>
            </div>
        `,
        "Client logos will appear here soon."
    );
}

function renderAchievements(data) {
    renderList(
        "achievements-grid",
        data.achievements || [],
        (item, index) => `
            <div class="glass-card p-6 rounded-2xl group fade-in ${index > 0 ? `stagger-${index}` : ""}">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 ${escapeHtml(
                        item.color_class || "bg-yellow-500/20 text-yellow-500"
                    )} rounded-full flex items-center justify-center">
                        <i class="${escapeHtml(item.icon_class || "fas fa-award")}"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2">${escapeHtml(item.title)}</h3>
                        <p class="text-gray-400 text-sm">${escapeHtml(item.meta_label)}</p>
                        <p class="text-gray-300 text-sm mt-2">${escapeHtml(item.description)}</p>
                    </div>
                </div>
            </div>
        `,
        "Achievements will appear here soon."
    );
}

function renderProcess(data) {
    renderList(
        "process-grid",
        data.process_steps || [],
        (item, index) => `
            <div class="text-center fade-in ${index > 0 ? `stagger-${index}` : ""}">
                <div class="w-20 h-20 ${escapeHtml(
                    item.color_class || "bg-primary/20 text-primary"
                )} rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold">${escapeHtml(item.step_number)}</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">${escapeHtml(item.title)}</h3>
                <p class="text-gray-400">${escapeHtml(item.description)}</p>
            </div>
        `,
        "Process steps will appear here soon."
    );
}

function renderTeam(data) {
    const settings = data.settings || {};
    const members = data.team_members || [];

    renderList(
        "team-grid",
        members,
        (item, index) => `
            <div class="glass-card p-6 rounded-2xl lg:rounded-3xl text-center group fade-in ${index > 0 ? `stagger-${index}` : ""} team-member">
                <div class="relative mb-6 mx-auto w-32 h-32 sm:w-36 sm:h-36">
                    <div class="absolute inset-0 bg-gradient-to-br ${escapeHtml(
                        item.accent_color_class || "from-primary to-secondary"
                    )} rounded-full opacity-20 group-hover:opacity-30 transition-opacity duration-300"></div>
                    <img src="${escapeHtml(item.image_url || DEFAULT_HERO_IMAGE)}" alt="${escapeHtml(
                        item.name
                    )}" class="w-full h-full object-cover rounded-full border-4 border-gray-700 ${escapeHtml(
                        item.border_hover_class || "group-hover:border-primary"
                    )} transition-all duration-300">
                    <div class="absolute bottom-2 right-2 w-4 h-4 ${escapeHtml(
                        item.status_color_class || "bg-green-500"
                    )} rounded-full border-2 border-dark"></div>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">${escapeHtml(item.name)}</h3>
                <p class="${escapeHtml(item.accent_text_class || "text-primary")} font-semibold mb-3">${escapeHtml(
                    item.role
                )}</p>
                <p class="text-gray-400 text-sm sm:text-base mb-6 leading-relaxed">${escapeHtml(item.bio)}</p>
                <div class="flex flex-wrap justify-center gap-2 mb-6">
                    ${parseArray(item.skills)
                        .map((skill) => {
                            const label = typeof skill === "object" ? skill.label : skill;
                            const badgeClass =
                                typeof skill === "object"
                                    ? skill.badge_class || "bg-primary/20 text-primary"
                                    : "bg-primary/20 text-primary";

                            return `<span class="px-3 py-1 ${escapeHtml(
                                badgeClass
                            )} text-xs rounded-full">${escapeHtml(label)}</span>`;
                        })
                        .join("")}
                </div>
                <div class="flex justify-center space-x-3">
                    ${parseArray(item.social_links)
                        .map(
                            (link) => `
                                <a href="${escapeHtml(link.url || "#")}" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center ${escapeHtml(
                                    link.button_class || "hover:bg-primary"
                                )} hover:transform hover:scale-110 transition-all duration-300 social-icon">
                                    <i class="${escapeHtml(link.icon_class || "fas fa-link")} text-white text-sm"></i>
                                </a>
                            `
                        )
                        .join("")}
                </div>
            </div>
        `,
        "Team members will appear here soon."
    );

    setText("team-stat-projects", setting(settings, "projects_done_count", "50+"));
    setText("team-stat-members", String(members.length));
    setText("team-stat-satisfaction", setting(settings, "client_satisfaction_rate", "95%"));
    setText("team-stat-support", setting(settings, "support_label", "24/7"));
    setText("team-cta-title", setting(settings, "team_cta_title", "Want to Join Our Team?"));
    setText(
        "team-cta-description",
        setting(
            settings,
            "team_cta_description",
            "We're always looking for talented individuals who are passionate about technology and innovation."
        )
    );
    setText("team-cta-primary", setting(settings, "team_cta_primary_label", "Open Positions"));
    setText("team-cta-secondary", setting(settings, "team_cta_secondary_label", "Contact HR"));
}

function renderContact(data) {
    const settings = data.settings || {};
    const profile = data.profile || {};
    const social = data.social_links || {};
    const subjects = data.contact_subjects || [];

    setText("contact-email", settings.contact_email || profile.email || "admin@yogeshmishra.com");
    setText("contact-phone", settings.phone_number || profile.phone || "+91 98765 43210");
    setText("contact-address", settings.address || profile.location || "Prayagraj, India");

    ["github", "linkedin", "twitter", "instagram"].forEach((network) => {
        setHref(`contact-social-${network}`, social[network]);
    });

    const subject = $("subject");
    if (subject) {
        subject.innerHTML =
            '<option value="" selected disabled>Select a subject</option>' +
            subjects
                .map(
                    (item) =>
                        `<option value="${escapeHtml(item.subject_value)}">${escapeHtml(item.subject_label)}</option>`
                )
                .join("");
    }
}

function renderFooter(data) {
    const settings = data.settings || {};
    const profile = data.profile || {};
    const social = data.social_links || {};
    const email = settings.contact_email || profile.email || "admin@yogeshmishra.com";
    const phone = settings.phone_number || profile.phone || "+91 98765 43210";

    setText(
        "footer-about-text",
        setting(
            settings,
            "footer_about_text",
            "Full-stack developer crafting digital experiences that make a difference. Let's build something amazing together."
        )
    );

    ["github", "linkedin", "twitter", "instagram"].forEach((network) => {
        setHref(`footer-social-${network}`, social[network]);
    });

    setText("footer-address", settings.address || profile.location || "Prayagraj, India");
    setText("footer-location-caption", setting(settings, "footer_location_caption", "Available worldwide"));
    setText("footer-email-caption", setting(settings, "footer_email_caption", "Fast response guaranteed"));
    setText("footer-phone-caption", setting(settings, "footer_phone_caption", "Mon-Fri, 9AM-6PM"));
    setText("footer-contact-email", email);
    setText("footer-contact-phone", phone);
    setHref("footer-contact-email", `mailto:${email}`);
    setHref("footer-contact-phone", `tel:${phone.replace(/\s+/g, "")}`);

    renderList(
        "footer-quick-links",
        data.footer_links?.quick_links || [],
        (item) => `
            <li>
                <a href="${escapeHtml(item.url)}" class="text-gray-400 hover:text-primary transition-colors duration-300 flex items-center group">
                    <i class="${escapeHtml(
                        item.icon_class || "fas fa-chevron-right"
                    )} text-primary text-xs mr-2 group-hover:translate-x-1 transition-transform"></i>
                    ${escapeHtml(item.label)}
                </a>
            </li>
        `,
        "Quick links will appear here soon."
    );

    renderList(
        "footer-services-list",
        (data.services || []).slice(0, 5),
        (item) => `
            <li>
                <a href="#services" class="text-gray-400 hover:text-secondary transition-colors duration-300 flex items-center group">
                    <i class="${escapeHtml(item.icon_class || "fas fa-code")} text-secondary text-xs mr-2"></i>
                    ${escapeHtml(item.title)}
                </a>
            </li>
        `,
        "Services will appear here soon."
    );

    renderList(
        "footer-legal-links",
        data.footer_links?.legal_links || [],
        (item) =>
            `<a href="${escapeHtml(item.url)}" class="text-gray-400 hover:text-primary transition-colors duration-300">${escapeHtml(
                item.label
            )}</a>`,
        "Legal links will appear here soon."
    );
}

function renderCta(data) {
    const settings = data.settings || {};

    setText("cta-title-prefix", setting(settings, "cta_title_prefix", "Ready to Start Your "));
    setText("cta-title-highlight", setting(settings, "cta_title_highlight", "Project"));
    setText("cta-title-suffix", setting(settings, "cta_title_suffix", "?"));
    setText(
        "cta-description",
        setting(settings, "cta_description", "Let's work together to bring your ideas to life. Get in touch for a free consultation.")
    );
    setText("cta-primary-label", setting(settings, "cta_primary_label", "Start a Project"));
    setText("cta-secondary-label", setting(settings, "cta_secondary_label", "View My Work"));
    setText("cta-response-text", setting(settings, "cta_response_text", "Typically respond within 2 hours"));
}

function showFormNotice(message, type) {
    const alert = $("contact-form-alert");
    if (!alert) {
        return;
    }

    alert.className = `rounded-xl px-4 py-3 text-sm ${
        type === "success"
            ? "bg-green-500/15 text-green-300 border border-green-500/30"
            : "bg-red-500/15 text-red-300 border border-red-500/30"
    }`;
    alert.textContent = message;
    alert.classList.remove("hidden");
}

function getContactValidationMessage(form) {
    const data = Object.fromEntries(new FormData(form).entries());
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phonePattern = /^[0-9+().\-\s]{7,40}$/;

    if (!String(data.name || "").trim()) {
        return "Please enter your full name.";
    }

    if (!emailPattern.test(String(data.email || "").trim())) {
        return "Please enter a valid email address.";
    }

    if (String(data.phone || "").trim() && !phonePattern.test(String(data.phone).trim())) {
        return "Please enter a valid phone number, or leave it blank.";
    }

    if (!String(data.subject || "").trim()) {
        return "Please select a subject.";
    }

    if (!String(data.message || "").trim()) {
        return "Please enter your message.";
    }

    return "";
}

function initUi() {
    const navbar = $("navbar");
    const menuToggle = $("menu-toggle");
    const mobileMenu = $("mobile-menu");
    const bars = ["bar1", "bar2", "bar3"];

    if (navbar) {
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("scrolled", window.scrollY > 100);
        });
    }

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
            menuToggle.classList.toggle("active");

            if (menuToggle.classList.contains("active")) {
                $("bar1").style.transform = "rotate(45deg) translate(6px, 6px)";
                $("bar2").style.opacity = "0";
                $("bar3").style.transform = "rotate(-45deg) translate(6px, -6px)";
                return;
            }

            bars.forEach((bar) => {
                $(bar).style.transform = "none";
                $(bar).style.opacity = "1";
            });
        });

        document.querySelectorAll("#mobile-menu .nav-link").forEach((link) => {
            link.addEventListener("click", () => {
                mobileMenu.classList.add("hidden");
                menuToggle.classList.remove("active");

                bars.forEach((bar) => {
                    $(bar).style.transform = "none";
                    $(bar).style.opacity = "1";
                });
            });
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener("click", (event) => {
            const target = document.querySelector(link.getAttribute("href"));
            if (!target) {
                return;
            }

            event.preventDefault();
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.pageYOffset - 80,
                behavior: "smooth",
            });
        });
    });

    const sections = document.querySelectorAll("section[id]");
    const navLinks = document.querySelectorAll(".nav-link");

    window.addEventListener("scroll", () => {
        const scrollY = window.pageYOffset;

        sections.forEach((section) => {
            const height = section.offsetHeight;
            const top = section.offsetTop - 100;
            const id = section.getAttribute("id");

            if (scrollY > top && scrollY <= top + height) {
                navLinks.forEach((link) => {
                    link.classList.toggle("active", link.getAttribute("href") === `#${id}`);
                });
            }
        });
    });

    const typewriter = $("typewriter");
    if (typewriter) {
        const words = [
            "Full Stack Developer",
            "Problem Solver",
            "Tech Innovator",
            "UI/UX Enthusiast",
            "Continuous Learner",
        ];

        let wordIndex = 0;
        let charIndex = 0;
        let deleting = false;

        const type = () => {
            const currentWord = words[wordIndex];

            if (deleting) {
                typewriter.textContent = currentWord.substring(0, charIndex--);
                if (charIndex < 0) {
                    deleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                    setTimeout(type, 500);
                    return;
                }

                setTimeout(type, 50);
                return;
            }

            typewriter.textContent = currentWord.substring(0, charIndex++);
            if (charIndex > currentWord.length) {
                deleting = true;
                setTimeout(type, 2000);
                return;
            }

            setTimeout(type, 100);
        };

        type();
    }

    const backToTop = $("back-to-top");
    if (backToTop) {
        backToTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        window.addEventListener("scroll", () => {
            const visible = window.scrollY > 500;
            backToTop.style.opacity = visible ? "1" : "0";
            backToTop.style.visibility = visible ? "visible" : "hidden";
            backToTop.style.transform = visible ? "translateY(0)" : "translateY(10px)";
        });
    }

    const newsletterForm = $("newsletter-form");
    if (newsletterForm) {
        newsletterForm.addEventListener("submit", (event) => {
            event.preventDefault();
            const button = newsletterForm.querySelector("button");
            const originalHtml = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            button.style.background = "#10b981";

            setTimeout(() => {
                button.innerHTML = originalHtml;
                button.style.background = "";
                newsletterForm.reset();
            }, 2000);
        });
    }

    document.querySelectorAll("[data-year]").forEach((element) => {
        element.textContent = new Date().getFullYear();
    });

    if ("ontouchstart" in window) {
        document.body.classList.add("touch-device");
        document.querySelectorAll(".nav-link, .btn-primary, .btn-secondary").forEach((element) => {
            element.style.minHeight = "44px";
            element.style.minWidth = "44px";
        });
    }

    if (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4) {
        document.body.classList.add("reduced-animations");
    }
}

function initHorizontalMovement() {
    document.querySelectorAll(".portfolio-scroll-row").forEach((row) => {
        if (row.dataset.horizontalReady === "1") {
            return;
        }

        const originalItems = Array.from(row.children).filter((child) => !child.classList.contains("portfolio-marquee-track"));
        if (originalItems.length < 2) {
            return;
        }

        row.dataset.horizontalReady = "1";
        const track = document.createElement("div");
        const computed = window.getComputedStyle(row);
        const gap = computed.columnGap && computed.columnGap !== "normal" ? computed.columnGap : "24px";
        track.className = "portfolio-marquee-track";
        track.style.gap = gap;

        originalItems.forEach((item) => track.appendChild(item));
        originalItems.forEach((item) => {
            const clone = item.cloneNode(true);
            clone.setAttribute("aria-hidden", "true");
            clone.querySelectorAll("a, button, input, select, textarea").forEach((focusable) => {
                focusable.setAttribute("tabindex", "-1");
            });
            track.appendChild(clone);
        });

        row.appendChild(track);

        const startMarquee = () => {
            const firstClone = track.children[originalItems.length];
            if (!firstClone) {
                return;
            }

            const distance = firstClone.offsetLeft;
            if (distance <= row.clientWidth) {
                return;
            }

            const speed = Number(row.dataset.scrollSpeed || 34);
            const duration = Math.max(18000, (distance / speed) * 1000);

            track.getAnimations().forEach((animation) => animation.cancel());
            track.animate(
                [
                    { transform: "translate3d(0, 0, 0)" },
                    { transform: `translate3d(-${distance}px, 0, 0)` },
                ],
                {
                    duration,
                    iterations: Infinity,
                    easing: "linear",
                }
            );
        };

        requestAnimationFrame(startMarquee);
        window.addEventListener("resize", startMarquee);
    });
}

function initPostRenderEffects() {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                }
            });
        },
        { threshold: 0.1 }
    );

    document.querySelectorAll(".fade-in").forEach((element) => observer.observe(element));

    const skillsSection = $("skills");
    if (skillsSection) {
        const skillsObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    skillsSection.querySelectorAll(".skill-bar").forEach((bar, index) => {
                        const width = bar.style.width;
                        bar.style.width = "0%";

                        setTimeout(() => {
                            bar.style.width = width;
                            bar.classList.add("loaded");
                        }, index * 200);
                    });

                    skillsObserver.unobserve(entry.target);
                });
            },
            { threshold: 0.2 }
        );

        skillsObserver.observe(skillsSection);
    }

    document.querySelectorAll(".team-member").forEach((member) => {
        member.onmouseenter = () => {
            member.style.transform = "translateY(-10px)";
        };

        member.onmouseleave = () => {
            member.style.transform = "translateY(0)";
        };
    });

    document.querySelectorAll(".social-icon").forEach((link) => {
        link.onmouseenter = () => {
            link.style.transform = "translateY(-3px) scale(1.1)";
        };

        link.onmouseleave = () => {
            link.style.transform = "translateY(0) scale(1)";
        };
    });

    document.querySelectorAll(".testimonial-card").forEach((card) => {
        card.onmouseenter = () => {
            card.style.transform = "translateY(-8px)";
        };

        card.onmouseleave = () => {
            card.style.transform = "translateY(0)";
        };
    });

    document.querySelectorAll(".blog-card").forEach((post) => {
        const readMore = post.querySelector(".read-more");
        const image = post.querySelector("img");

        post.onmouseenter = () => {
            if (image) {
                image.style.transform = "scale(1.1)";
            }

            if (readMore) {
                readMore.style.color = "#8b5cf6";
            }
        };

        post.onmouseleave = () => {
            if (image) {
                image.style.transform = "scale(1)";
            }

            if (readMore) {
                readMore.style.color = "#6366f1";
            }
        };
    });
}

async function loadHomePage() {
    if (!$("home")) {
        return;
    }

    const endpoints = {
        site: "/public/site",
        about: "/public/about",
        skills: "/public/skills",
        projects: "/public/projects?limit=6",
        certificates: "/public/certificates?limit=8",
        testimonials: "/public/testimonials?limit=4",
        posts: "/public/posts?limit=4",
        services: "/public/services",
        team: "/public/team",
        clients: "/public/clients",
        achievements: "/public/achievements",
        process: "/public/process",
        contact: "/public/contact",
        footer: "/public/footer",
        cta: "/public/cta",
    };

    const entries = Object.entries(endpoints);
    const settled = await Promise.allSettled(
        entries.map(async ([key, path]) => ({
            key,
            data: await fetchApi(path),
        }))
    );

    // console.log("API data load results:", settled);
    const pageData = {};
    const failures = [];

    settled.forEach((result, index) => {
        const [key] = entries[index];

        if (result.status === "fulfilled") {
            // console.log(`Loaded ${key} data:`, result.value.data);
            Object.assign(pageData, result.value.data);
            return;
        }

        failures.push({
            key,
            message: result.reason?.message || "Unknown error",
        });
    });

    if (!pageData.settings || !pageData.profile) {
        throw new Error("Core homepage content could not be loaded from the API.");
    }

    renderHero(pageData);
    renderAbout(pageData);
    renderSkills(pageData);
    renderProjects(pageData);
    renderCertificates(pageData);
    renderTestimonials(pageData);
    renderBlog(pageData);
    renderServices(pageData);
    renderClients(pageData);
    renderAchievements(pageData);
    renderProcess(pageData);
    renderTeam(pageData);
    renderContact(pageData);
        renderFooter(pageData);
        renderCta(pageData);
        initHorizontalMovement();

    
    if (failures.length > 0) {
        console.error("Some homepage sections failed to load:", failures);
        showFormNotice("Some homepage sections could not be loaded completely.", "error");
    }
}

function initContactForm() {
    const form = $("contact-form");
    const submitButton = $("contact-submit");

    if (!form || !submitButton) {
        return;
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        const validationMessage = getContactValidationMessage(form);
        if (validationMessage) {
            showFormNotice(validationMessage, "error");
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        const originalHtml = submitButton.innerHTML;

        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';

        try {
            const response = await fetch(`${API_BASE}/public/contact-messages`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify(payload),
            });

            const result = await response.json().catch(() => ({
                success: false,
                message: "The server returned an invalid response.",
            }));

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to send your message right now.");
            }

            showFormNotice(result.message || "Your message has been sent successfully.", "success");
            form.reset();
        } catch (error) {
            showFormNotice(error.message || "Unable to send your message right now.", "error");
        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = originalHtml;
        }
    });
}

document.addEventListener("DOMContentLoaded", async () => {
    initUi();

    try {
        await loadHomePage();
        initPostRenderEffects();
    } catch (error) {
        console.error(error);
        showFormNotice("Homepage data could not be loaded from the API.", "error");
    }

    initContactForm();
});
