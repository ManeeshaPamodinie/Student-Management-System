{{--about us script--}}

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Tabs Handler
        const tabButtons = document.querySelectorAll('#aboutTabs .nav-link');
        const tabPanels = document.querySelectorAll('#aboutTabContent .tab-pane');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanels.forEach(panel => panel.classList.remove('show', 'active'));

                button.classList.add('active');
                const target = document.getElementById(button.dataset.targetTab);
                if (target) target.classList.add('show', 'active');
            });
        });

        // 2. FAQ Accordion Handler (supports opening and closing with the arrow)
        const faqButtons = document.querySelectorAll('#aboutFaq .accordion-button');
        const faqPanels = document.querySelectorAll('#aboutFaq .accordion-collapse');

        faqButtons.forEach(button => {
            button.addEventListener('click', () => {
                const target = document.getElementById(button.dataset.targetPanel);
                const isAlreadyOpen = target.classList.contains('show');

                // Close all panels first
                faqPanels.forEach(panel => panel.classList.remove('show'));
                faqButtons.forEach(btn => {
                    btn.classList.add('collapsed');
                    btn.setAttribute('aria-expanded', 'false');
                });

                // Open the clicked panel only if it was closed
                if (!isAlreadyOpen) {
                    target.classList.add('show');
                    button.classList.remove('collapsed');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // 3. Animated Stat Counters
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

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/js/bootstrap.bundle.js') }}"></script>

<!-- DataTable Initialization -->
<script>
    $(document).ready(function () {
        $('#studentTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true,
            paging: true,
            info: true
        });
    });
</script>

</body>
</html>