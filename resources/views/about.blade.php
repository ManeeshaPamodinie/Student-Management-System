@include('component.head')
@include('component.navbar')

<div class="container py-5">

    <!-- Hero Section -->
    <div class="p-5 mb-5 text-white rounded-4 shadow text-center" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4f46e5 100%);">
        <span class="badge rounded-pill bg-white bg-opacity-25 px-3 py-2 mb-3 text-uppercase">
            Student Management Platform
        </span>
        <h1 class="display-5 fw-bold mb-3">Empowering Smarter Campus Management</h1>
        <p class="lead mx-auto mb-4 opacity-75" style="max-width: 650px;">
            A centralized, modern dashboard designed to streamline student records, attendance,
            academic tracking, and administrative workflows in one intuitive place.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#features" class="btn btn-light btn-lg fw-semibold px-4 text-primary">Explore Features</a>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-lg px-4">Back to Dashboard</a>
        </div>
    </div>

    <!-- Animated Stats Grid -->
    <div class="row g-4 mb-5 text-center" id="stats-section">
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <h2 class="fw-bold text-primary mb-1 stat-number" data-target="1500" data-suffix="+">0</h2>
                    <p class="text-muted mb-0 fw-medium">Active Students</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <h2 class="fw-bold text-primary mb-1 stat-number" data-target="120" data-suffix="+">0</h2>
                    <p class="text-muted mb-0 fw-medium">Faculty &amp; Staff</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <h2 class="fw-bold text-primary mb-1 stat-number" data-target="85" data-suffix="">0</h2>
                    <p class="text-muted mb-0 fw-medium">Courses Managed</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <h2 class="fw-bold text-primary mb-1 stat-number" data-target="99" data-suffix=".9%">0</h2>
                    <p class="text-muted mb-0 fw-medium">System Uptime</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Mission / Vision / Values Tabs (Bootstrap Pills) -->
    
<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-5">
    <ul class="nav nav-pills justify-content-center gap-2 mb-4" id="aboutTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold px-4" data-target-tab="mission" type="button">
                Our Mission
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold px-4" data-target-tab="vision" type="button">
                Our Vision
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold px-4" data-target-tab="values" type="button">
                Core Values
            </button>
        </li>
    </ul>

    <div class="tab-content text-center mx-auto" id="aboutTabContent" style="max-width: 720px;">
        <div class="tab-pane fade show active" id="mission" role="tabpanel">
            <h3 class="fw-bold mb-3">Simplifying Academic Administration</h3>
            <p class="text-muted fs-5 mb-0">
                Our mission is to eliminate repetitive paperwork and scattered spreadsheets by giving
                administrators, educators, and students a fast, reliable, and unified platform to focus
                on what truly matters—quality education.
            </p>
        </div>
        <div class="tab-pane fade" id="vision" role="tabpanel">
            <h3 class="fw-bold mb-3">Connected, Data-Driven Education</h3>
            <p class="text-muted fs-5 mb-0">
                We envision a future where every institution—regardless of size—has access to real-time
                academic insights, transparent communication, and effortless digital record management.
            </p>
        </div>
        <div class="tab-pane fade" id="values" role="tabpanel">
            <h3 class="fw-bold mb-3">Accuracy, Security &amp; Usability</h3>
            <p class="text-muted fs-5 mb-0">
                Every feature in this dashboard is built around three core principles: keeping student
                data secure, maintaining 100% record accuracy, and delivering a clean interface anyone
                can learn in minutes.
            </p>
        </div>
    </div>
</div>

    <!-- Core Features -->
    <div id="features" class="mb-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Built for Modern Institutions</h2>
            <p class="text-muted">Everything you need to manage students efficiently from enrollment to graduation.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-3">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h5 class="fw-bold">Centralized Profiles</h5>
                        <p class="text-muted small mb-0">Access complete student profiles, contact info, enrollment history, and documents in seconds.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-3">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </div>
                        <h5 class="fw-bold">Attendance Tracking</h5>
                        <p class="text-muted small mb-0">Record daily attendance quickly and spot absenteeism trends before they affect student performance.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-3">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M18 20V10"></path>
                                <path d="M12 20V4"></path>
                                <path d="M6 20v-6"></path>
                            </svg>
                        </div>
                        <h5 class="fw-bold">Academic Analytics</h5>
                        <p class="text-muted small mb-0">Monitor grades, course progress, and department summaries through structured, real-time reports.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-3">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <h5 class="fw-bold">Role-Based Security</h5>
                        <p class="text-muted small mb-0">Protect sensitive records with structured access controls tailored for admins, staff, and faculty.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive FAQ (Bootstrap Accordion) -->
    
<div class="mx-auto mb-5" style="max-width: 800px;">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Frequently Asked Questions</h2>
        <p class="text-muted">Quick answers about how the Student Management Dashboard works.</p>
    </div>

    <div class="accordion shadow-sm rounded-4 overflow-hidden" id="aboutFaq">
        <div class="accordion-item border-0 border-bottom">
            <h2 class="accordion-header">
                <button class="accordion-button fw-semibold" type="button" data-target-panel="faq1" aria-expanded="true">
                    How is student data kept secure?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show">
                <div class="accordion-body text-muted">
                    All records are stored securely in the database with authenticated session management,
                    CSRF protection, and role-based permissions so only authorized staff can view or edit data.
                </div>
            </div>
        </div>

        <div class="accordion-item border-0 border-bottom">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-semibold" type="button" data-target-panel="faq2" aria-expanded="false">
                    Can I update or export student records?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse">
                <div class="accordion-body text-muted">
                    Yes. Authorized administrators can add, update, filter, and manage student entries directly
                    from the main dashboard with instant database synchronization.
                </div>
            </div>
        </div>

        <div class="accordion-item border-0">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-semibold" type="button" data-target-panel="faq3" aria-expanded="false">
                    Who do I contact for technical support?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse">
                <div class="accordion-body text-muted">
                    If you encounter an issue or need account permissions updated, please reach out to your
                    system administrator or IT helpdesk via the support contact in your dashboard menu.
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- System Version Footer -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3 text-muted small">
            <div>
                <strong class="text-dark">Student Management Dashboard</strong> &bull; Version 1.0 &bull; Built with Laravel &amp; PHP
            </div>
            <div>
                &copy; {{ date('Y') }} All Rights Reserved
            </div>
        </div>
    </div>

</div>

<!-- Lightweight JS only for the animated stat counters -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.stat-number');
        const animateCounters = () => {
            counters.forEach(counter => {
                const target = +counter.dataset.target;
                const suffix = counter.dataset.suffix || '';
                const increment = target / 60;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target.toLocaleString() + suffix;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current).toLocaleString() + suffix;
                    }
                }, 20);
            });
        };

        const statsSection = document.getElementById('stats-section');
        if (statsSection && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                if (entries[0].isIntersecting) {
                    animateCounters();
                    obs.disconnect();
                }
            }, { threshold: 0.3 });
            observer.observe(statsSection);
        } else {
            animateCounters();
        }
    });
</script>

@include('component.script')