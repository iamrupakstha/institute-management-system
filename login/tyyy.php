<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InstiFLOW - Login & Register</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
   <!-- <link rel="stylesheet" href="loginform.css">
    <link rel="stylesheet" href="maincontent.css">

-->
    <link rel="stylesheet" href="trying.css">
</head>
<body>
    <!-- Header -->
    <div class="top-row">
        <div class="logo">
            <a href="login1.php">
            Insti<span>FLOW</span>
        </a>
        </div>
        <div class="auth-buttons">
            <button onclick="showUserAuth()">User Login</button>
            <button onclick="showContactAdmin()">Contact Admin</button>
            <button onclick="showAdminAuth()">Admin Login</button>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
    <div class="error-message">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

    <!-- Main Content -->
   <div class="container">
        <!-- Hero Section -->
        <section class="about-section animate-fade">
            <h2>Transform Your Institute Management Experience</h2>
            <p class="animate-fade delay-1">Streamline operations, enhance communication, and simplify administration with our all-in-one institute management solution.</p>
            <button class="start animate-fade delay-2">Start Now</button>
        </section>

        <!-- Features Section -->
        <section class="features-section">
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
                    <h3>Attendance Tracking</h3>
                    <p>Automated attendance system with real-time reporting and notification features.</p>
                </div>
                <div class="feature-card animate-fade delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Academic Planning</h3>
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
                    <h3>Communication Portal</h3>
                    <p>Seamless communication between administration, teachers, students, and parents.</p>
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

        <!-- Testimonials Section -->
        <section class="testimonials-section">
            <h2 class="section-title">What Our Clients Say</h2>
            <div class="testimonial-card animate-fade">
                <div class="testimonial-content">
                    <p class="testimonial-text">InstiFLOW has revolutionized how we manage our school. The attendance tracking alone has saved us countless hours of administrative work.</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Sarah Johnson" class="author-avatar">
                        <div class="author-info">
                            <h4>Sarah Johnson</h4>
                            <p>Principal, Greenfield High School</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section animate-fade">
            <h2>Ready to Transform Your Institute?</h2>
            <p>Join hundreds of educational institutions that are already benefiting from our comprehensive management solution.</p>
            <div class="cta-buttons">
                <button class="cta-button primary-cta">Get Started Now</button>
                <button class="cta-button secondary-cta">Request Demo</button>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-column">
                <h3>About InstiFLOW</h3>
                <p>InstiFLOW is a comprehensive institute management system designed to streamline operations and enhance communication in educational institutions.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Features</h3>
                <ul class="footer-links">
                    <li><a href="#">Student Management</a></li>
                    <li><a href="#">Attendance System</a></li>
                    <li><a href="#">Fee Collection</a></li>
                    <li><a href="#">Exam Management</a></li>
                    <li><a href="#">Communication Tools</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Education St, Learning City</p>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> info@instiflow.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 InstiFLOW. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    
        












        <!-- Form Container -->
        <div class="form-container">
            <!-- User Auth Form -->
            <div id="user-auth" class="form-box active">
                <div class="button-box">
                    <div id="btn"></div>
                    <button type="button" class="toggle-btn active" onclick="login()">Log In</button>
                    <button type="button" class="toggle-btn" onclick="register()">Register</button>
                </div>

                <!-- Login Form -->
                <form id="login" class="input-group"  action="login.php" method="POST"  >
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
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <button type="submit" class="submit-btn">Login</button>
                    

                </form>

                <!-- Register Form -->
                 <form id="register" action="userregister.php" method="POST" class="input-group" style="display: none;">
    <!-- Username Field -->
    <div class="input-field">
        <i class='bx bx-user'></i>
        <input type="text" placeholder="Username" name="username" id="username" required 
               minlength="3" maxlength="30" 
               value="<?php echo isset($_SESSION['old_username']) ? htmlspecialchars($_SESSION['old_username']) : ''; ?>"
               oninput="checkUsernameAvailability(this.value)">
        <div id="usernameFeedback" class="feedback-message"></div>
    </div>
    
    <!-- Email Field -->
    <div class="input-field">
        <i class='bx bx-envelope'></i>
        <input type="email" placeholder="Email" name="email" id="email" required
               value="<?php echo isset($_SESSION['old_email']) ? htmlspecialchars($_SESSION['old_email']) : ''; ?>"
               oninput="checkEmailAvailability(this.value)">
        <div id="emailFeedback" class="feedback-message"></div>
    </div>
    
    <!-- Password Field -->
    <div class="input-field">
        <i class='bx bx-lock-alt'></i>
        <input type="password" placeholder="Password" name="password" id="password" required
               minlength="8" 
               oninput="checkPasswordStrength(this.value)">
        <i class='bx bx-show password-toggle' onclick="togglePasswordVisibility(this)"></i>
        <div id="passwordFeedback" class="feedback-message"></div>
    </div>
    
    <!-- Confirm Password Field -->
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
    <button type="submit" class="submit-btn">Register</button>
</form>
            </div>



<?php if (isset($_SESSION['register_message'])): ?>
<div id="popup" class="modal-overlay" style="display: flex;">
    <div class="modal-box">
        <p><?= $_SESSION['register_message'] ?></p>
        <button onclick="handlePopupClose()">OK</button>
    </div>
</div>

<script>
    function handlePopupClose() {
        document.getElementById("popup").style.display = "none";
        <?php if (isset($_SESSION['register_success']) && $_SESSION['register_success']): ?>
            // If successful, stay on page but clear form
            document.getElementById("register").reset();
        <?php else: ?>
            // If error, ensure register form is shown
            register();
        <?php endif; ?>
    }
    
    // Auto-show register form if coming from registration
    window.onload = function() {
        <?php if (isset($_GET['register']) || isset($_SESSION['register_message'])): ?>
            register();
            document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
        <?php endif; ?>
    };
</script>

<?php
// Clear the message after showing
unset($_SESSION['register_message']);
unset($_SESSION['register_success']);
endif;
?>
            <!-- Admin Auth Form -->
            <div id="admin-auth" class="form-box">
                <h2 style="text-align: center; margin-bottom: 20px; color: #2c3e50;">Admin Login</h2>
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
                    <button type="submit" class="submit-btn">Login</button>
                    <div class="error-message" id="admin-error"></div>
                </form>
            </div>

            <!-- Contact Admin Form -->
<div id="contact-admin" class="form-box">
    <h2 style="text-align: center; margin-bottom: 20px; color: #2c3e50;">Contact Admin</h2>
    
    <!-- Status Messages (for errors) -->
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
        <button type="submit" class="submit-btn">Send Message</button>
    </form>
</div>

<!-- The Modal -->
<div id="messagePopup" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
    <div class="modal-content" style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <span class="close" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 50px; color: #4CAF50; margin-bottom: 15px;">✓</div>
            <h2 style="color: #2c3e50;">Thank You!</h2>
            <p>Your message has been sent successfully. We'll contact you soon.</p>
            <button id="popupCloseBtn" style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; margin-top: 15px; border-radius: 4px; cursor: pointer;">OK</button>
        </div>
    </div>
</div>

<script>
    // Form submission handler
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
                // Show success popup
                showPopup();
                autoClosePopup();
                form.reset();
            } else {
                showStatus(`Error: ${data.message || 'Submission failed'}`, '#f44336');
            }
        } catch (error) {
            // Check specific error types
            if (error instanceof TypeError && error.message.includes('Failed to fetch')) {
                showStatus('Network error. Please check your internet connection.', '#f44336');
            } else {
                showStatus('An unexpected error occurred. Please try again later.', '#f44336');
            }
            
            console.error('Form submission error:', error);
            // Fallback: Submit form normally if JavaScript fails
            form.submit();
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Send Message';
        }
    });
    
    // Show status message (for errors)
    function showStatus(message, color) {
        const statusMessage = document.getElementById('status-message');
        statusMessage.textContent = message;
        statusMessage.style.backgroundColor = color;
        statusMessage.style.color = 'white';
        statusMessage.style.display = 'block';
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            statusMessage.style.display = 'none';
        }, 5000);
    }
    
    // Modal popup functions
    const modal = document.getElementById("messagePopup");
    const closeBtn = document.querySelector(".close");
    const popupCloseBtn = document.getElementById("popupCloseBtn");
    
    // Show popup
    function showPopup() {
        modal.style.display = "block";
    }
    
    // Hide popup
    function hidePopup() {
        modal.style.display = "none";
    }
    
    // Close when clicking X or OK button
    closeBtn.onclick = hidePopup;
    popupCloseBtn.onclick = hidePopup;
    
    // Close when clicking outside modal
    window.onclick = function(event) {
        if (event.target == modal) {
            hidePopup();
        }
    }
    
    // Auto-close after 10 seconds
    function autoClosePopup() {
        setTimeout(hidePopup, 10000);
    }
</script>

<!-- Keep Web3Forms fallback script -->
<script src="https://web3forms.com/client/script.js" async defer></script>
        </div>
    </div>



   
    <script>
        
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
        document.querySelectorAll('input[type="password"]').forEach(input => {
            input.addEventListener('input', function() {
                const strengthBar = this.closest('.input-field').nextElementSibling?.querySelector('.strength-bar');
                if (strengthBar) {
                    const strength = calculatePasswordStrength(this.value);
                    strengthBar.style.width = strength + '%';
                    strengthBar.style.backgroundColor = getStrengthColor(strength);
                    
                    const strengthText = strengthBar.nextElementSibling;
                    if (strengthText) {
                        strengthText.textContent = getStrengthText(strength);
                        strengthText.style.color = getStrengthColor(strength);
                    }
                }
            });
        });

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length > 0) strength += Math.min(password.length * 5, 30);
            if (/[A-Z]/.test(password)) strength += 15;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            return Math.min(strength, 100);
        }

        function getStrengthColor(strength) {
            if (strength < 40) return '#e53e3e';
            if (strength < 70) return '#dd6b20';
            return '#38a169';
        }

        function getStrengthText(strength) {
            if (strength < 40) return 'Weak';
            if (strength < 70) return 'Medium';
            return 'Strong';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            login(); // Show login form by default
        });



        // Add this to your existing script section
document.querySelector('.start').addEventListener('click', function() {
    // Show the user auth form
    document.getElementById("user-auth").classList.add("active");
    document.getElementById("admin-auth").classList.remove("active");
    document.getElementById("contact-admin").classList.remove("active");
    
    // Ensure login form is shown (in case register was active)
    login();
    
    // Optional: Scroll to the form if it's not visible
    document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
});


// Update these functions in your script
function showUserAuth() {
    document.getElementById("user-auth").classList.add("active");
    document.getElementById("admin-auth").classList.remove("active");
    document.getElementById("contact-admin").classList.remove("active");
    
    // Update button states
    const buttons = document.querySelectorAll('.auth-buttons button');
    buttons[0].classList.add('active');
    buttons[1].classList.remove('active');
    buttons[2].classList.remove('active');
}

function showContactAdmin() {
    document.getElementById("contact-admin").classList.add("active");
    document.getElementById("user-auth").classList.remove("active");
    document.getElementById("admin-auth").classList.remove("active");
    
    // Update button states
    const buttons = document.querySelectorAll('.auth-buttons button');
    buttons[1].classList.add('active');
    buttons[0].classList.remove('active');
    buttons[2].classList.remove('active');
}

function showAdminAuth() {
    document.getElementById("admin-auth").classList.add("active");
    document.getElementById("user-auth").classList.remove("active");
    document.getElementById("contact-admin").classList.remove("active");
    
    // Update button states
    const buttons = document.querySelectorAll('.auth-buttons button');
    buttons[2].classList.add('active');
    buttons[0].classList.remove('active');
    buttons[1].classList.remove('active');
}

// Initialize with User Login active
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.auth-buttons button').classList.add('active');
});

document.addEventListener('DOMContentLoaded', function () {
    const errorBox = document.querySelector('.error-message');
    if (errorBox) {
        setTimeout(() => {
            errorBox.style.transition = "opacity 0.5s ease";
            errorBox.style.opacity = 0;
            setTimeout(() => errorBox.remove(), 500);
        }, 5000); // Hide after 5 seconds
    }
});





 document.addEventListener('DOMContentLoaded', function() {
    const container = document.createElement('div');
    container.className = 'bg-connections';
    document.body.prepend(container);
    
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


    </script>
</body>
</html>