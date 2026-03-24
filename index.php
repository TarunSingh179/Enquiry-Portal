<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Enquiry - RITE India</title>
    <meta name="description" content="Submit your admission enquiry for Radhakrishna Institute of Technology and Engineering. Explore B.Tech, M.Tech, MCA, MBA and Diploma programs.">
    <link rel="stylesheet" href="style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <!-- Animated Particle Background -->
    <div class="particles" id="particles"></div>

    <!-- Floating Geometric Shapes -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <!-- Header -->
    <header>
        <a href="https://riteindia.edu.in/index.php" class="logo">
            <img src="logo.png.png" alt="RITE Logo">
            <div class="logo-text">
                <span class="logo-title">RITE</span>
                <span class="logo-subtitle">Radhakrishna Institute of Technology & Engineering</span>
            </div>
        </a>
        <div class="header-cta">
            <a href="https://riteindia.edu.in" class="visit-site-btn" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>Visit Website</span>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <!-- Left Info Panel (visible on larger screens) -->
            <div class="info-panel">
                <div class="info-badge">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Admissions Open 2025-26</span>
                </div>
                <h1 class="hero-title">Shape Your <span class="gradient-text">Future</span> With Us</h1>
                <p class="hero-desc">Join one of the leading engineering institutes and unlock a world of opportunities in technology and innovation.</p>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number" data-target="15">0</div>
                        <div class="stat-label">Programs</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="500">0</div>
                        <div class="stat-label">Students</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="95">0</div>
                        <div class="stat-label">% Placement</div>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="fas fa-pen-to-square"></i>
                    </div>
                    <h2>Admission Enquiry</h2>
                    <p class="subtitle">Fill in your details and we'll get back to you shortly.</p>
                </div>
                
                <div id="alert-box" class="alert"></div>

                <form id="enquiryForm">
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name">
                        <div class="input-highlight"></div>
                    </div>

                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                        <input type="tel" id="phone" name="phone" required placeholder="+91 98765 43210">
                        <div class="input-highlight"></div>
                    </div>

                    <div class="form-group">
                        <label for="course"><i class="fas fa-book-open"></i> Interested Course</label>
                        <select id="course" name="course" required>
                            <option value="" disabled selected>Select a Course</option>
                            <optgroup label="B.Tech Programs">
                                <option value="B.Tech Computer Science">B.Tech Computer Science</option>
                                <option value="B.Tech AI/ML">B.Tech AI/ML</option>
                                <option value="B.Tech Civil Engineering">B.Tech Civil Engineering</option>
                                <option value="B.Tech Mechanical Engineering">B.Tech Mechanical Engineering</option>
                                <option value="B.Tech Electrical Engineering">B.Tech Electrical Engineering</option>
                                <option value="B.Tech Mining Engineering">B.Tech Mining Engineering</option>
                            </optgroup>
                            <optgroup label="M.Tech Programs">
                                <option value="M.Tech CSE">M.Tech CSE</option>
                                <option value="M.Tech Mechanical System Design">M.Tech Mechanical System Design</option>
                            </optgroup>
                            <optgroup label="Other Programs">
                                <option value="MCA">MCA</option>
                                <option value="MBA">MBA</option>
                                <option value="Diploma">Diploma</option>
                            </optgroup>
                        </select>
                        <div class="input-highlight"></div>
                    </div>

                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment-dots"></i> Message <span class="optional">(Optional)</span></label>
                        <textarea id="message" name="message" placeholder="Any specific questions or requirements?"></textarea>
                        <div class="input-highlight"></div>
                    </div>

                    <button type="submit" id="submitBtn">
                        <span class="btn-text">Enquire on WhatsApp</span>
                        <span class="btn-icon"><i class="fab fa-whatsapp"></i></span>
                        <div class="btn-ripple"></div>
                    </button>
                </form>

                <p class="form-footer-text">
                    <i class="fas fa-lock"></i> Your information is secure and will not be shared.
                </p>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="modal-content">
            <div class="success-checkmark">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Thank You!</h3>
            <p id="modalMessage">Your enquiry has been submitted successfully.</p>
            <button class="modal-close-btn" id="modalCloseBtn">Got it!</button>
        </div>
    </div>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/917008564002?text=Hello%2C%20I%20would%20like%20to%20enquire%20about%20admissions%20at%20RITE." target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-tooltip">Chat with us</span>
    </a>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <i class="fas fa-university"></i>
                <span>RITE India</span>
            </div>
            <p>&copy; 2025 Radhakrishna Institute of Technology and Engineering. All Rights Reserved.</p>
            <div class="footer-links">
                <a href="https://riteindia.edu.in" target="_blank">Website</a>
                <a href="mailto:principal@riteindia.edu.in">Contact</a>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
