<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InstiFlow - Institute Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" href="login2.css">
    <link rel="stylesheet" href="footer2.css">
</head> 
<body>
   
    <div class="bg-connections"></div>
    
    <header>
        <div class="container navbar">
            <a href="#" class="logo">
                <i class='bx bxs-school'></i>
                <span>InstiFlow</span>
            </a>
            <div class="nav-links">
                <a href="#home"><i class='bx bx-home'></i> Home</a>
                <a href="#about"><i class='bx bx-info-circle'></i> About</a>
                <div class="dropdown">
                    <button class="dropdown-btn"><i class='bx bx-log-in'></i> Login <i class="fas fa-chevron-down"></i></button>
                    <div class="dropdown-content">
                        <a href="#" onclick="showUserAuth()"><i class='bx bx-user'></i> User</a>
                        <a href="#" onclick="showAdminAuth()"><i class='bx bx-shield'></i> Admin</a>
                    </div>
                </div>
                <a href="#" onclick="openHelpModal()"><i class='bx bx-help-circle'></i> Help & Support</a>
               
            </div>
        </div>
    </header>
    

    <section class="hero" id="home">
        <div class="container">
            <p>"Access student portals, admin tools, and more with our comprehensive institute management platform."</p>
            <h1>MANAGE YOUR INSTITUTE SMARTER</h1>
            <div class="login-options">
                <a href="#" class="login-btn" onclick="showUserAuth()">
                    <i class='bx bx-rocket'></i> Get Started
                </a>
            </div>
        </div>
    </section>


    <div class="container">
        

        <!-- Features Section -->
        <section class="features-section" id="about">
            <h2 class="section-title">Why Choose InstiFLOW?</h2>
            <div class="features-grid">
                <div class="feature-card animate-fade delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Student Management</h3>
                    <p>Comprehensive tools to manage student records, attendance, and performance all in one place.</p>
                </div>
                <div class="feature-card animate-fade delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Staff Management </h3>
                    <p>To manage the all staff members.</p>
                </div>
                <div class="feature-card animate-fade delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Automated Paperwork</h3>
                    <p>Create and manage academic schedules, curriculum, and examination timetables effortlessly.</p>
                </div>
                <div class="feature-card animate-fade delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-comments-dollar"></i>
                    </div>
                    <h3>Fee Management</h3>
                    <p>Automated fee collection, receipts generation, and outstanding payment tracking.</p>
                </div>
                <div class="feature-card animate-fade delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3>Library Management</h3>
                    <p>Seamless management of institute books.</p>
                </div>
                <div class="feature-card animate-fade delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Analytics & Reports</h3>
                    <p>Powerful analytics to track performance and generate detailed reports with a single click.</p>
                </div>
            </div>
        </section>

    
    <!-- Form Container -->
    <div class="form-container" id="auth-container">
        <!-- User Auth Form -->
        <div id="user-auth" class="form-box active">
            <div class="button-box">
                <div id="btn"></div>
                <button type="button" class="toggle-btn active" onclick="login()">Log In</button>
                <button type="button" class="toggle-btn" onclick="register()">Register</button>
            </div>

            <!-- Login Form -->
            <form id="login" class="input-group" action="login.php" method="POST">
                <?php if (isset($_GET['error'])): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" placeholder="Username" name="username" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Password" name="password" required>
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                </div>
                <div class="checkbox-container">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <button type="submit" class="submit-btn">
                    <i class='bx bx-log-in'></i> Login
                </button>
            </form>

            <!-- Register Form -->
            <form id="register" action="userregister.php" method="POST" class="input-group">
                <?php if (isset($_SESSION['register_error'])): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($_SESSION['register_error']); ?>
                    </div>
                <?php endif; ?>
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" placeholder="Username" name="username" id="username" required 
                           minlength="3" maxlength="30"
                           value="<?php echo isset($_SESSION['old_username']) ? htmlspecialchars($_SESSION['old_username']) : ''; ?>"
                           oninput="checkUsernameAvailability(this.value)">
                    <div id="usernameFeedback" class="feedback-message"></div>
                </div>
                
                <div class="input-field">
                    <i class='bx bx-envelope'></i>
                    <input type="email" placeholder="Email" name="email" id="email" required
                           value="<?php echo isset($_SESSION['old_email']) ? htmlspecialchars($_SESSION['old_email']) : ''; ?>"
                           oninput="checkEmailAvailability(this.value)">
                    <div id="emailFeedback" class="feedback-message"></div>
                </div>
                
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Password" name="password" id="password" required
                           minlength="8" 
                           oninput="checkPasswordStrength(this.value)">
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                    <div id="passwordFeedback" class="feedback-message"></div>
                </div>
                
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Confirm Password" name="confirm_password" id="confirm_password" required
                           oninput="checkPasswordMatch()">
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                    <div id="confirmPasswordFeedback" class="feedback-message"></div>
                </div>
                <div class="password-strength">
                    <div class="strength-bar"></div>
                    <div class="strength-text">Password strength</div>
                </div>
                <div class="checkbox-container">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">I agree to the terms & conditions</label>
                </div>
                <button type="submit" class="submit-btn">
                    <i class='bx bx-user-plus'></i> Register
                </button>
            </form>
        </div>

        <!-- Admin Auth Form -->
        <div id="admin-auth" class="form-box">
            <h2 style="text-align: center; margin-bottom: 20px; color: #2c3e50;">
                <i class='bx bx-shield'></i> Admin Login
            </h2>
            <?php if (isset($_GET['admin_error'])): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($_GET['admin_error']); ?>
                </div>
            <?php endif; ?>
            <form class="input-group" method="POST" action="login.php">
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" placeholder="Admin Username" name="admin_username" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Admin Password" name="admin_password" required>
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                </div>
                <div class="g-recaptcha" data-sitekey="your-site-key" style="margin: 15px 0;"></div>
                <button type="submit" class="submit-btn">
                    <i class='bx bx-log-in'></i> Login
                </button>
               <!-- <button type="button" class="admin-register-btn" onclick="showAdminRegister()">
                    Don't have an admin account? Register here
                </button>
                -->
            </form>
        </div>
            
        <!-- Admin Registration Form--> 
        <div id="admin-register" class="form-box">
            <h2 style="text-align: center; margin-bottom: 20px; color: #2c3e50;">
                <i class='bx bx-shield-plus'></i> Admin Registration
            </h2>
            <div id="admin-register-status"></div>
            <form id="admin-register-form" class="input-group" method="POST" action="admin_register.php">
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" placeholder="Full Name" name="admin_fullname" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-envelope'></i>
                    <input type="email" placeholder="Official Email" name="admin_email" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" placeholder="Username" name="admin_username" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Password" name="admin_password" id="admin_password" required
                           oninput="checkAdminPasswordStrength(this.value)">
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                </div>
                <div class="input-field">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" placeholder="Confirm Password" name="admin_confirm_password" required>
                    <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
                </div>
                <div class="input-field">
                    <i class='bx bx-key'></i>
                    <input type="text" placeholder="Admin Registration Key" name="admin_key" required>
                </div>
                <div class="password-strength">
                    <div class="strength-bar" id="admin-strength-bar"></div>
                    <div class="strength-text" id="admin-strength-text">Password strength</div>
                </div>
                <div class="checkbox-container">
                    <input type="checkbox" id="admin-terms" required>
                    <label for="admin-terms">I agree to the admin terms & conditions</label>
                </div>
                <button type="submit" class="submit-btn">
                    <i class='bx bx-user-plus'></i> Register Admin
                </button>
                <button type="button" class="admin-register-btn" onclick="showAdminAuth()">
                    Already have an admin account? Login here
                </button>
            </form>
        </div>

        <!-- Contact Admin Form -->
        <div id="contact-admin" class="form-box">
            <h2 style="text-align: center; margin-bottom: 20px; color: #2c3e50;">
                <i class='bx bx-headphone'></i> Contact Admin
            </h2>
            <div id="status-message" style="display: none; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center;"></div>
            <form id="contact-form" action="https://api.web3forms.com/submit" method="POST" class="input-group">
                <input type="hidden" name="access_key" value="e6027513-2ebc-436a-9a7b-82c6f2e58b51">
                <input type="hidden" name="subject" value="New Contact From Website">
                <input type="hidden" name="to" value="im.rupak23@gmail.com">
                
                <div class="input-field">
                    <i class='bx bx-user'></i>
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="input-field">
                    <i class='bx bx-envelope'></i>
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="input-field" style="align-items: flex-start; padding: 15px;">
                    <i class='bx bx-message' style="margin-top: 3px;"></i>
                    <textarea name="message" placeholder="Your Message" style="width: 100%; border: none; resize: none; min-height: 100px;" required></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <i class='bx bx-send'></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- Help & Support Modal -->
    <div id="helpModal" class="help-modal">
        <div class="help-content">
            <span class="close-help" onclick="closeHelpModal()">&times;</span>
            <h2><i class='bx bx-help-circle'></i> Help & Support</h2>
            
            <div class="help-tabs">
                <div class="help-tab active" onclick="openHelpTab(event, 'readme')">Readme</div>
                <div class="help-tab" onclick="openHelpTab(event, 'documentation')">Documentation</div>
                <div class="help-tab" onclick="openHelpTab(event, 'contact')">Contact Admin</div>
            </div>
            
            <div id="readme" class="help-tab-content active">
                <h3>InstiFlow Quick Start Guide</h3>
                <p>Welcome to InstiFlow, your comprehensive institute management system. Here's how to get started:</p>
                
                <h4>For Users:</h4>
                <ol>
                    <li>Click on "Get Started" to register as a new user</li>
                    <li>Fill in your details and create an account</li>
                    <li>After registration, login with your credentials</li>
                    <li>Access your dashboard to manage students, course, teachers, finance, library, report and more..</li>
                </ol>
                
                <h4>For Admins:</h4>
                <ol>
                    <li>Click on "Admin Login" in the navigation</li>
                    <li>Enter your admin credentials</li>
                    <li>Access the admin dashboard to manage users</li>
                    <li>Use the admin panel to generate reports and manage the system</li>
                </ol>
                
                <p>For more detailed information, please check the Documentation tab.</p>
            </div>
            
            <div id="documentation" class="help-tab-content">
                <div class="documentation-content">
                    <h3>InstiFlow Documentation</h3>
                    <p>Comprehensive guide to using InstiFlow's features:</p>
                    
                    <h4>User Features:</h4>
                    <ul>
                        <li><strong>Dashboard:</strong> View your courses, grades, and announcements</li>
                         <li><strong>Profile Management:</strong> Update your personal information</li>
                        <li><strong>Students management:</strong> CRUD operations</li>
                        <li><strong>Course Registration:</strong> Enroll in available courses</li>
                        <li><strong>Teacher Management:</strong> Enroll in Teachers</li>
                        <li><strong>Financial Management:</strong> Manage income, expenses</li>
                         <li><strong>Library Management:</strong> Manage library system</li>

                    </ul>
                    
                    <h4>Admin Features:</h4>
                    <ul>
                        <li><strong>User Management:</strong> Create, view, and manage user accounts</li>
                        <li><strong>Course Management:</strong> Add, edit, and manage courses</li>
                        <li><strong>Reporting:</strong> Generate various institutional reports</li>
                        <li><strong>System Settings:</strong> Configure institute-wide settings</li>
                    </ul>
                    
                    <h4>API Documentation:</h4>
                    <p>For developers integrating with InstiFlow:</p>
                    <pre>
// Example API call to get user data
fetch('https://api.instiflow.com/users/123', {
    headers: {
        'Authorization': 'Bearer YOUR_ACCESS_TOKEN'
    }
})
.then(response => response.json())
.then(data => console.log(data));</pre>
                </div>
            </div>
            
            <div id="contact" class="help-tab-content">
                <h3>Contact Admin Support</h3>
                <p>Having issues or need assistance? Contact the admin team directly:</p>
                
                <div id="help-status-message" style="display: none; margin: 15px 0;"></div>
                
                <form id="help-contact-form" style="margin-top: 20px;">
                    <div class="input-field">
                        <i class='bx bx-user'></i>
                        <input type="text" placeholder="Your Name" required>
                    </div>
                    <div class="input-field">
                        <i class='bx bx-envelope'></i>
                        <input type="email" placeholder="Your Email" required>
                    </div>
                    <div class="input-field">
                        <i class='bx bx-category'></i>
                        <select style="width: 100%; border: none; outline: none; background: transparent;">
                            <option value="">Select Issue Type</option>
                            <option value="technical">Technical Issue</option>
                            <option value="account">Account Problem</option>
                            <option value="feature">Feature Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="input-field" style="align-items: flex-start; padding: 15px;">
                        <i class='bx bx-message' style="margin-top: 3px;"></i>
                        <textarea placeholder="Describe your issue" style="width: 100%; border: none; resize: none; min-height: 100px;" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn" style="margin-top: 10px;">
                        <i class='bx bx-send'></i> Send Help Request
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div id="messagePopup" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <span class="close" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 50px; color: #4CAF50; margin-bottom: 15px;">✓</div>
                <h2 style="color: #2c3e50;">Thank You!</h2>
                <p>Your message has been sent successfully. We'll contact you soon.</p>
                <button id="popupCloseBtn" style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; margin-top: 15px; border-radius: 4px; cursor: pointer;">OK</button>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['register_message'])): ?>
    <div id="popup" class="modal-overlay" style="display: flex;">
        <div class="modal-box">
            <p><?= $_SESSION['register_message'] ?></p>
            <button onclick="handlePopupClose()">OK</button>
        </div>
    </div>
    <?php 
        unset($_SESSION['register_message']);
        unset($_SESSION['register_success']);
    endif; ?>

   <footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h3><i class='bx bxs-school'></i> InstiFlow</h3>
                <p>Comprehensive institute management system for modern educational institutions.</p>
                <div class="contact">
                    <span><i class='bx bx-phone'></i> 9706375558</span>
                    <span><i class='bx bx-envelope'></i> im.rupak23@gmail.com</span>
                </div>
            </div>
            
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#"><i class='bx bx-chevron-right'></i> Home</a></li>
                    <li><a href="#"><i class='bx bx-chevron-right'></i> About</a></li>
                    <li><a href="#" onclick="showUserAuth()"><i class='bx bx-chevron-right'></i> User Login</a></li>
                    <li><a href="#" onclick="showAdminAuth()"><i class='bx bx-chevron-right'></i> Admin Login</a></li>
                    <li><a href="#" onclick="openHelpModal()"><i class='bx bx-chevron-right'></i> Help</a></li>
                </ul>
            </div>
            
            <div class="footer-section social">
                <h3>Connect With Us</h3>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-linkedin'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-youtube'></i></a>
                </div>
                <div class="newsletter">
                    <h4>Subscribe to Newsletter</h4>
                    <form>
                        <input type="email" placeholder="Your Email">
                        <button type="submit"><i class='bx bx-send'></i></button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="copyright">
                <p>&copy; 2025 InstiFlow. All rights reserved. | Designed with <i class='bx bx-heart'></i> RUPAK SHRESTHA</p>
            </div>
            <div class="legal-links">
                <a href="#">Privacy Policy</a> | 
                <a href="#">Terms of Service</a> | 
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
</body>
    <script>
        // Background connections animation
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.bg-connections');
            
            // Create dots
            const dots = [];
            for (let i = 0; i < 30; i++) {
                const dot = document.createElement('div');
                dot.className = 'connection-dot';
                
                // Random position
                const left = Math.random() * 100;
                const top = Math.random() * 100;
                
                dot.style.left = `${left}%`;
                dot.style.top = `${top}%`;
                
                container.appendChild(dot);
                dots.push({element: dot, x: left, y: top});
            }
            
            // Create connections between nearby dots
            dots.forEach(dot1 => {
                dots.forEach(dot2 => {
                    if (dot1 !== dot2) {
                        const distance = Math.sqrt(
                            Math.pow(dot1.x - dot2.x, 2) + 
                            Math.pow(dot1.y - dot2.y, 2)
                        );
                        
                        if (distance < 20) { // Only connect nearby dots
                            const line = document.createElement('div');
                            line.className = 'connection-line';
                            
                            const angle = Math.atan2(dot2.y - dot1.y, dot2.x - dot1.x) * 180 / Math.PI;
                            const length = distance * 0.8; // 80% of actual distance
                            
                            line.style.width = `${length}%`;
                            line.style.left = `${dot1.x}%`;
                            line.style.top = `${dot1.y}%`;
                            line.style.transform = `rotate(${angle}deg)`;
                            line.style.opacity = 1 - (distance / 20); // Fade out with distance
                            
                            container.appendChild(line);
                        }
                    }
                });
            });
        });

        // Login/Register Toggle
        function login() {
            document.getElementById("login").style.display = "block";
            document.getElementById("register").style.display = "none";
            document.getElementById("btn").style.left = "0";
            document.querySelectorAll(".toggle-btn")[0].classList.add("active");
            document.querySelectorAll(".toggle-btn")[1].classList.remove("active");
        }

        function register() {
            document.getElementById("login").style.display = "none";
            document.getElementById("register").style.display = "block";
            document.getElementById("btn").style.left = "50%";
            document.querySelectorAll(".toggle-btn")[0].classList.remove("active");
            document.querySelectorAll(".toggle-btn")[1].classList.add("active");
        }

        // Password Visibility Toggle
        function togglePasswordVisibility(icon) {
            const input = icon.previousElementSibling;
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('bx-show', 'bx-hide');
            } else {
                input.type = "password";
                icon.classList.replace('bx-hide', 'bx-show');
            }
        }

        // Password Strength Indicator
        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length > 0) strength += Math.min(password.length * 5, 30);
            if (/[A-Z]/.test(password)) strength += 15;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            return Math.min(strength, 100);
        }

        function getStrengthColor(strength) {
            if (strength < 40) return 'var(--error-color)';
            if (strength < 70) return 'var(--warning-color)';
            return 'var(--success-color)';
        }

        function getStrengthText(strength) {
            if (strength < 40) return 'Weak';
            if (strength < 70) return 'Medium';
            return 'Strong';
        }

        function checkPasswordStrength(password) {
            const strength = calculatePasswordStrength(password);
            const strengthBar = document.querySelector('.strength-bar');
            if (strengthBar) {
                strengthBar.style.width = strength + '%';
                strengthBar.style.backgroundColor = getStrengthColor(strength);
                
                const strengthText = strengthBar.nextElementSibling;
                if (strengthText) {
                    strengthText.textContent = getStrengthText(strength);
                    strengthText.style.color = getStrengthColor(strength);
                }
            }
            return strength;
        }

        function checkAdminPasswordStrength(password) {
            const strength = calculatePasswordStrength(password);
            const strengthBar = document.getElementById('admin-strength-bar');
            if (strengthBar) {
                strengthBar.style.width = strength + '%';
                strengthBar.style.backgroundColor = getStrengthColor(strength);
                
                const strengthText = document.getElementById('admin-strength-text');
                if (strengthText) {
                    strengthText.textContent = getStrengthText(strength);
                    strengthText.style.color = getStrengthColor(strength);
                }
            }
            return strength;
        }

        // Form validation functions
        function checkUsernameAvailability(username) {
            const feedback = document.getElementById('usernameFeedback');
            if (username.length < 3) {
                feedback.textContent = 'Username too short';
                feedback.style.color = 'var(--error-color)';
                return;
            }
            
            // Simulate AJAX check (replace with real API call)
            setTimeout(() => {
                feedback.textContent = username.length > 5 ? 'Username available' : 'Keep typing...';
                feedback.style.color = username.length > 5 ? 'var(--success-color)' : 'var(--warning-color)';
            }, 300);
        }

        function checkEmailAvailability(email) {
            const feedback = document.getElementById('emailFeedback');
            if (!email.includes('@')) {
                feedback.textContent = 'Invalid email format';
                feedback.style.color = 'var(--error-color)';
                return;
            }
            
            // Simulate AJAX check (replace with real API call)
            setTimeout(() => {
                feedback.textContent = email.length > 5 ? 'Email valid' : 'Keep typing...';
                feedback.style.color = email.length > 5 ? 'var(--success-color)' : 'var(--warning-color)';
            }, 300);
        }

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const feedback = document.getElementById('confirmPasswordFeedback');
            
            if (confirmPassword.length === 0) {
                feedback.textContent = '';
                return;
            }
            
            if (password === confirmPassword) {
                feedback.textContent = 'Passwords match';
                feedback.style.color = 'var(--success-color)';
            } else {
                feedback.textContent = 'Passwords do not match';
                feedback.style.color = 'var(--error-color)';
            }
        }

        // Auth form toggles
        function showUserAuth() {
            document.getElementById("user-auth").classList.add("active");
            document.getElementById("admin-auth").classList.remove("active");
            document.getElementById("admin-register").classList.remove("active");
            document.getElementById("contact-admin").classList.remove("active");
            document.getElementById("auth-container").style.display = "block";
            login();
            scrollToForm();
        }

        function showAdminAuth() {
            document.getElementById("admin-auth").classList.add("active");
            document.getElementById("user-auth").classList.remove("active");
            document.getElementById("admin-register").classList.remove("active");
            document.getElementById("contact-admin").classList.remove("active");
            document.getElementById("auth-container").style.display = "block";
            scrollToForm();
        }

        function showAdminRegister() {
            document.getElementById("admin-register").classList.add("active");
            document.getElementById("admin-auth").classList.remove("active");
            document.getElementById("user-auth").classList.remove("active");
            document.getElementById("contact-admin").classList.remove("active");
            document.getElementById("auth-container").style.display = "block";
            scrollToForm();
        }

        function showContactAdmin() {
            document.getElementById("contact-admin").classList.add("active");
            document.getElementById("user-auth").classList.remove("active");
            document.getElementById("admin-auth").classList.remove("active");
            document.getElementById("admin-register").classList.remove("active");
            document.getElementById("auth-container").style.display = "block";
            scrollToForm();
        }

        function scrollToForm() {
            document.getElementById("auth-container").scrollIntoView({ behavior: 'smooth' });
        }

        // Help & Support Modal Functions
        function openHelpModal() {
            document.getElementById('helpModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeHelpModal() {
            document.getElementById('helpModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function openHelpTab(evt, tabName) {
            const tabContents = document.getElementsByClassName('help-tab-content');
            for (let i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove('active');
            }

            const tabs = document.getElementsByClassName('help-tab');
            for (let i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove('active');
            }

            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }

        // Contact form handling
        document.getElementById('contact-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = this;
            const submitBtn = form.querySelector('.submit-btn');
            const statusMessage = document.getElementById('status-message');
            
            // Reset status
            statusMessage.style.display = 'none';
            
            // Change button state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showPopup();
                    autoClosePopup();
                    form.reset();
                } else {
                    showStatus(`Error: ${data.message || 'Submission failed'}`, '#f44336');
                }
            } catch (error) {
                showStatus('Network error. Please try again later.', '#f44336');
                console.error('Form submission error:', error);
                form.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send Message';
            }
        });

        // Help contact form handling
        document.getElementById('help-contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const submitBtn = form.querySelector('.submit-btn');
            const statusMessage = document.getElementById('help-status-message');
            
            // Change button state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            
            // Simulate form submission
            setTimeout(() => {
                statusMessage.textContent = 'Your help request has been submitted successfully!';
                statusMessage.style.backgroundColor = 'var(--success-color)';
                statusMessage.style.color = 'white';
                statusMessage.style.display = 'block';
                
                form.reset();
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send Help Request';
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    statusMessage.style.display = 'none';
                }, 5000);
            }, 1500);
        });

        // Admin registration form handling
        document.getElementById('admin-register-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const submitBtn = form.querySelector('.submit-btn');
            const statusDiv = document.getElementById('admin-register-status');
            
            // Get form values
            const password = form.querySelector('input[name="admin_password"]').value;
            const confirmPassword = form.querySelector('input[name="admin_confirm_password"]').value;
            
            // Validate password match
            if (password !== confirmPassword) {
                statusDiv.innerHTML = '<div class="error-message">Passwords do not match</div>';
                return;
            }
            
            // Validate password strength
            const strength = checkAdminPasswordStrength(password);
            if (strength < 70) {
                statusDiv.innerHTML = '<div class="warning-message">Password is too weak. Please use a stronger password.</div>';
                return;
            }
            
            // Change button state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Registering...';
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(() => {
                statusDiv.innerHTML = '<div class="success-message">Admin registration successful! Please wait for approval.</div>';
                form.reset();
                submitBtn.disabled = false;
                submitBtn.textContent = 'Register Admin';
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    statusDiv.innerHTML = '';
                }, 5000);
            }, 2000);
        });

        // Modal popup functions
        const modal = document.getElementById("messagePopup");
        const closeBtn = document.querySelector(".close");
        const popupCloseBtn = document.getElementById("popupCloseBtn");
        
        function showPopup() {
            modal.style.display = "flex";
            document.body.style.overflow = 'hidden';
        }
        
        function hidePopup() {
            modal.style.display = "none";
            document.body.style.overflow = 'auto';
        }
        
        closeBtn.onclick = hidePopup;
        popupCloseBtn.onclick = hidePopup;
        
        window.onclick = function(event) {
            if (event.target == modal) {
                hidePopup();
            }
            if (event.target == document.getElementById('helpModal')) {
                closeHelpModal();
            }
        }
        
        function autoClosePopup() {
            setTimeout(hidePopup, 10000);
        }

        function showStatus(message, color) {
            const statusMessage = document.getElementById('status-message');
            statusMessage.textContent = message;
            statusMessage.style.backgroundColor = color;
            statusMessage.style.color = 'white';
            statusMessage.style.display = 'block';
            
            setTimeout(() => {
                statusMessage.style.display = 'none';
            }, 5000);
        }

        function handlePopupClose() {
            document.getElementById("popup").style.display = "none";
            <?php if (isset($_SESSION['register_success']) && $_SESSION['register_success']): ?>
                document.getElementById("register").reset();
            <?php else: ?>
                register();
            <?php endif; ?>
        }

        // Initialize with login form
        document.addEventListener('DOMContentLoaded', function() {
            login();
            
            // Show form if there's an error or coming from registration
            <?php if (isset($_GET['error']) || isset($_GET['admin_error']) || isset($_SESSION['register_message'])): ?>
                document.getElementById("auth-container").style.display = "block";
                <?php if (isset($_GET['admin_error'])): ?>
                    showAdminAuth();
                <?php elseif (isset($_SESSION['register_message'])): ?>
                    register();
                <?php endif; ?>
            <?php endif; ?>
            
            // Auto-hide error messages after 5 seconds
            const errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(msg => {
                setTimeout(() => {
                    msg.style.transition = "opacity 0.5s ease";
                    msg.style.opacity = 0;
                    setTimeout(() => msg.remove(), 500);
                }, 5000);
            });
        });
    </script>
    <script src="https://web3forms.com/client/script.js" async defer></script>
</body>
</html>