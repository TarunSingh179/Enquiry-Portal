// ===== PARTICLE SYSTEM =====
function createParticles() {
    const container = document.getElementById('particles');
    if (!container) return;
    const count = window.innerWidth < 600 ? 25 : 50;

    for (let i = 0; i < count; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        particle.style.left = Math.random() * 100 + '%';
        particle.style.width = (Math.random() * 3 + 1) + 'px';
        particle.style.height = particle.style.width;
        particle.style.animationDuration = (Math.random() * 15 + 10) + 's';
        particle.style.animationDelay = (Math.random() * 10) + 's';
        particle.style.opacity = Math.random() * 0.5 + 0.1;
        container.appendChild(particle);
    }
}

// ===== ANIMATED STAT COUNTERS =====
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const startTime = Date.now();

                function updateCounter() {
                    const elapsed = Date.now() - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Ease-out cubic
                    const eased = 1 - Math.pow(1 - progress, 3);
                    counter.textContent = Math.floor(target * eased);

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                }

                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

// ===== FORM SUBMISSION — REDIRECT TO WHATSAPP =====
document.getElementById('enquiryForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const alertBox = document.getElementById('alert-box');
    const originalBtnText = submitBtn.innerHTML;

    // Get form values
    const name = document.getElementById('name').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const course = document.getElementById('course').value;
    const message = document.getElementById('message').value.trim();

    // Validate required fields
    if (!name || !phone || !course) {
        alertBox.textContent = 'Please fill in all required fields.';
        alertBox.style.display = 'block';
        alertBox.className = 'alert alert-error';
        alertBox.style.animation = 'none';
        alertBox.offsetHeight;
        alertBox.style.animation = 'alertSlide 0.5s ease-out';
        return;
    }

    // Build WhatsApp message
    const whatsappNumber = '917008564002';
    let whatsappMsg = `Hello, I would like to enquire about admissions at RITE.\n\n`;
    whatsappMsg += `*Name:* ${name}\n`;
    whatsappMsg += `*Phone:* ${phone}\n`;
    whatsappMsg += `*Course Interested:* ${course}\n`;
    if (message) {
        whatsappMsg += `*Message:* ${message}\n`;
    }

    const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(whatsappMsg)}`;

    // Show loading briefly
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fab fa-whatsapp fa-spin"></i> <span class="btn-text">Redirecting...</span>';
    submitBtn.style.opacity = '0.8';
    alertBox.style.display = 'none';

    // Short delay for visual feedback, then redirect
    setTimeout(() => {
        // Show success modal
        const modal = document.getElementById('successModal');
        const modalMessage = document.getElementById('modalMessage');
        modalMessage.textContent = 'Redirecting you to WhatsApp to complete your enquiry!';
        modal.classList.add('active');

        // Close modal handler
        document.getElementById('modalCloseBtn').onclick = function () {
            modal.classList.remove('active');
        };

        // Click outside to close
        modal.addEventListener('click', function (ev) {
            if (ev.target === modal) {
                modal.classList.remove('active');
            }
        });

        // Open WhatsApp in new tab
        window.open(whatsappURL, '_blank');

        // Reset form & button
        form.reset();
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        submitBtn.style.opacity = '1';
    }, 600);
});

// ===== STAGGER FORM FIELD ANIMATIONS =====
function animateFormFields() {
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(15px)';
        group.style.transition = `opacity 0.5s ease ${index * 0.08 + 0.4}s, transform 0.5s ease ${index * 0.08 + 0.4}s`;

        // Trigger after a small delay
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                group.style.opacity = '1';
                group.style.transform = 'translateY(0)';
            });
        });
    });
}

// ===== INPUT RIPPLE ON FOCUS =====
document.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('focus', function () {
        this.parentElement.classList.add('focused');
    });
    input.addEventListener('blur', function () {
        this.parentElement.classList.remove('focused');
    });
});

// ===== PARALLAX ON MOUSE MOVE (Desktop only) =====
if (window.innerWidth > 900) {
    document.addEventListener('mousemove', function (e) {
        const shapes = document.querySelectorAll('.shape');
        const x = (e.clientX / window.innerWidth - 0.5) * 2;
        const y = (e.clientY / window.innerHeight - 0.5) * 2;

        shapes.forEach((shape, index) => {
            const speed = (index + 1) * 8;
            shape.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
        });
    });
}

// ===== INITIALIZE =====
document.addEventListener('DOMContentLoaded', function () {
    createParticles();
    animateCounters();
    animateFormFields();
});
