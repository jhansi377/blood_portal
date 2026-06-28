// ============================================================
// FILE: assets/script.js
// PROJECT: Blood Donor & Emergency Request Portal
// COURSE: BCSPCC403 — DBMS, BIET Davangere
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ===== 1. NAVBAR MOBILE TOGGLE =====
    const navToggle = document.getElementById('navToggle');
    const navLinks  = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });
        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('open');
            }
        });
    }

    // ===== 2. DONOR FORM VALIDATION =====
    const donorForm = document.getElementById('donorRegisterForm');
    if (donorForm) {
        donorForm.addEventListener('submit', function (e) {
            let valid = true;

            // Clear previous errors
            document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
            document.querySelectorAll('input.is-invalid').forEach(el => el.classList.remove('is-invalid'));

            // Age check
            const ageInput = document.getElementById('age');
            if (ageInput) {
                const age = parseInt(ageInput.value, 10);
                if (isNaN(age) || age < 18) {
                    showFieldError('age-error', ageInput, 'Donor must be at least 18 years old.');
                    valid = false;
                }
            }

            // Phone check (exactly 10 digits)
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                const phone = phoneInput.value.trim();
                if (!/^\d{10}$/.test(phone)) {
                    showFieldError('phone-error', phoneInput, 'Phone must be exactly 10 digits.');
                    valid = false;
                }
            }

            // Name check
            const nameInput = document.getElementById('name');
            if (nameInput && nameInput.value.trim().length < 2) {
                showFieldError('name-error', nameInput, 'Please enter a valid name.');
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = donorForm.querySelector('.is-invalid');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    function showFieldError(errorId, inputEl, message) {
        const errorEl = document.getElementById(errorId);
        if (errorEl) errorEl.textContent = message;
        if (inputEl) inputEl.classList.add('is-invalid');
    }

    // ===== 3. EMERGENCY REQUEST CONFIRMATION =====
    const emergencyForm = document.getElementById('emergencyRequestForm');
    if (emergencyForm) {
        emergencyForm.addEventListener('submit', function (e) {
            const confirmed = confirm(
                'Are you sure you want to send this emergency blood request?\n\n' +
                'Please ensure all details are correct before submitting.'
            );
            if (!confirmed) {
                e.preventDefault();
            }
        });
    }

    // ===== 4. FLASH MESSAGE AUTO-DISMISS =====
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function (msg) {
        setTimeout(function () {
            msg.classList.add('flash-fade-out');
            setTimeout(function () {
                if (msg.parentNode) msg.parentNode.removeChild(msg);
            }, 400);
        }, 3000);
    });

    // ===== 5. ADMIN TABLE FILTER (client-side, no page reload) =====
    // Data-attribute based filtering for admin dashboard rows
    const adminFilterTabs = document.getElementById('adminFilterTabs');
    const adminTable      = document.getElementById('adminRequestsTable');

    if (adminFilterTabs && adminTable) {
        adminFilterTabs.addEventListener('click', function (e) {
            const tab = e.target.closest('.filter-tab');
            if (!tab) return;

            // Update active tab
            adminFilterTabs.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const filterValue = tab.dataset.filter;
            const rows        = adminTable.querySelectorAll('tbody tr');

            rows.forEach(function (row) {
                const rowStatus  = row.dataset.status;
                const rowUrgency = row.dataset.urgency;

                if (filterValue === 'all') {
                    row.style.display = '';
                } else if (filterValue === 'Critical') {
                    row.style.display = rowUrgency === 'Critical' ? '' : 'none';
                } else {
                    row.style.display = rowStatus === filterValue ? '' : 'none';
                }
            });
        });
    }

    // ===== 6. SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== 7. STAT COUNTER ANIMATION (landing page) =====
    const statNums = document.querySelectorAll('.stat-num[data-target]');
    if (statNums.length > 0) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNums.forEach(function (el) { observer.observe(el); });
    }

    function animateCounter(el) {
        const target   = parseInt(el.dataset.target, 10);
        const duration = 1200;
        const step     = Math.ceil(target / (duration / 16));
        let current    = 0;

        const timer = setInterval(function () {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = current;
        }, 16);
    }

    // ===== 8. INVENTORY UPDATE CONFIRMATION =====
    document.querySelectorAll('.table form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const input = form.querySelector('input[name="units_available"]');
            if (input && parseInt(input.value, 10) < 0) {
                e.preventDefault();
                alert('Units cannot be negative.');
            }
        });
    });

    // ===== 9. HIGHLIGHT CRITICAL ROWS =====
    document.querySelectorAll('tr[data-urgency="Critical"]').forEach(function (row) {
        row.style.background = '#FFF5F5';
    });

});
// ============================================================
// END OF script.js
// ============================================================
