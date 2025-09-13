<?php
include('header.php');
?>

<div class="register-main">
    <div class="register-container">
        <div class="register-logo">
            <h1>EventSphere</h1>
            <p>Your Gateway to Amazing Events</p>
        </div>

        <div class="register-title">
            <h2>Join EventSphere</h2>
            <p>Create your account today</p>
        </div>

        <div class="register-alert" id="registerAlert" style="display: none;"></div>

        <div class="register-progress">
            <div class="register-step register-step-active" id="registerStep1">1</div>
            <div class="register-step" id="registerStep2">2</div>
        </div>

        <form method="POST" enctype="multipart/form-data" action="submit.php" class="register-form">
            <div class="register-slides">
                <!-- Slide 1: Basic Information -->
                <div class="register-slide register-slide-active" id="registerSlide1">
                    <div class="register-field">
                        <label class="register-label">Full Name <span class="register-required">*</span></label>
                        <input type="text" name="fullName" class="register-input" placeholder="Enter your full name" required>
                    </div>

                    <div class="register-field">
                        <label class="register-label">Email Address <span class="register-required">*</span></label>
                        <input type="email" name="email" class="register-input" placeholder="Enter your email" required>
                    </div>

                    <div class="register-field">
                        <label class="register-label">Enrollment No. <span class="register-required">*</span></label>
                        <input type="text" name="enrollmentNo" class="register-input" placeholder="Enter your enrollment number" required>
                    </div>

                    <div class="register-nav">
                        <div></div>
                        <button type="button" class="register-btn register-btn-next" onclick="showRegisterSlide(2)">Next</button>
                    </div>
                </div>

                <!-- Slide 2: Additional Information -->
                <div class="register-slide" id="registerSlide2">
                    <div class="register-field">
                        <label class="register-label">Password <span class="register-required">*</span></label>
                        <div class="register-password-wrapper">
                            <input type="password" name="password" class="register-input" id="registerPassword" placeholder="Create a strong password" required onkeyup="checkRegisterPasswordStrength()">
                            <button type="button" class="register-password-toggle" onclick="toggleRegisterPassword('registerPassword', this)">Show</button>
                        </div>
                        <div class="register-strength">
                            <div class="register-strength-bar" id="registerStrengthBar"></div>
                        </div>
                    </div>

                    <div class="register-field">
                        <label class="register-label">Confirm Password <span class="register-required">*</span></label>
                        <div class="register-password-wrapper">
                            <input type="password" name="confirmPassword" class="register-input" id="registerConfirmPassword" placeholder="Confirm your password" required>
                            <button type="button" class="register-password-toggle" onclick="toggleRegisterPassword('registerConfirmPassword', this)">Show</button>
                        </div>
                    </div>

                    <div class="register-field">
                        <label class="register-label">Mobile Number</label>
                        <input type="tel" name="mobile" class="register-input" placeholder="Your mobile number">
                    </div>

                    <div class="register-field">
                        <label class="register-label">Department</label>
                        <input type="text" name="department" class="register-input" placeholder="Your department">
                    </div>

                    <div class="register-nav">
                        <button type="button" class="register-btn" onclick="showRegisterSlide(1)">Previous</button>
                        <button type="submit" class="register-btn register-btn-submit">Create Account</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="register-footer">
            <p>Already have an account?</p>
            <a href="login.php" class="register-link">Sign In</a>
        </div>
    </div>
</div>

<style>
.register-main {
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f8f9fc;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-container {
    background: #ffffff;
    border: 1px solid #e3e6f0;
    border-radius: 12px;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    padding: 40px;
    width: 100%;
    max-width: 500px;
}

.register-logo {
    text-align: center;
    margin-bottom: 30px;
}

.register-logo h1 {
    color: #4e73df;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.register-logo p {
    color: #858796;
    font-size: 0.9rem;
}

.register-title {
    text-align: center;
    margin-bottom: 30px;
}

.register-title h2 {
    color: #5a5c69;
    font-size: 1.6rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.register-title p {
    color: #858796;
    font-size: 0.9rem;
}

.register-alert {
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 0.875rem;
    text-align: center;
}

.register-alert.register-success {
    background-color: #d4edda;
    border: 1px solid #1cc88a;
    color: #155724;
}

.register-alert.register-error {
    background-color: #f8d7da;
    border: 1px solid #e74a3b;
    color: #721c24;
}

.register-progress {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 30px;
    position: relative;
}

.register-progress::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 2px;
    background: #e3e6f0;
}

.register-step {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e3e6f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #858796;
    font-weight: 600;
    font-size: 0.875rem;
    position: relative;
    z-index: 2;
}

.register-step-active {
    background: #4e73df;
    color: #ffffff;
}

.register-step-completed {
    background: #1cc88a;
    color: #ffffff;
}

.register-slides {
    position: relative;
    min-height: 400px;
}

.register-slide {
    position: absolute;
    width: 100%;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.register-slide-active {
    opacity: 1;
    pointer-events: all;
}

.register-field {
    margin-bottom: 20px;
    position: relative;
}

.register-label {
    display: block;
    font-weight: 600;
    color: #5a5c69;
    font-size: 0.875rem;
    margin-bottom: 8px;
}

.register-required {
    color: #e74a3b;
}

.register-input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #d1d3e2;
    border-radius: 6px;
    font-size: 0.875rem;
    background-color: #fff;
    color: #6e707e;
    transition: border-color 0.15s ease-in-out;
}

.register-input:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.register-password-wrapper {
    position: relative;
}

.register-password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #858796;
    cursor: pointer;
    font-size: 0.75rem;
    font-weight: 600;
}

.register-strength {
    height: 4px;
    background: #f8f9fc;
    border-radius: 2px;
    margin-top: 5px;
    overflow: hidden;
}

.register-strength-bar {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.register-strength-weak {
    width: 33%;
    background: #e74a3b;
}

.register-strength-medium {
    width: 66%;
    background: #f6c23e;
}

.register-strength-strong {
    width: 100%;
    background: #1cc88a;
}

.register-nav {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    gap: 15px;
}

.register-btn {
    padding: 12px 24px;
    border: 1px solid #d1d3e2;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
    background: #fff;
    color: #5a5c69;
}

.register-btn:hover {
    background: #f8f9fc;
    border-color: #858796;
}

.register-btn-next, .register-btn-submit {
    background-color: #4e73df;
    border-color: #4e73df;
    color: #fff;
}

.register-btn-next:hover, .register-btn-submit:hover {
    background-color: #2e59d9;
    border-color: #2653d4;
}

.register-footer {
    text-align: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e3e6f0;
}

.register-footer p {
    color: #858796;
    margin-bottom: 15px;
    font-size: 0.875rem;
}

.register-link {
    display: inline-block;
    padding: 10px 20px;
    background: transparent;
    color: #4e73df;
    text-decoration: none;
    border: 1px solid #4e73df;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.15s ease-in-out;
}

.register-link:hover {
    background: #4e73df;
    color: #fff;
}

@media (max-width: 576px) {
    .register-main {
        padding: 15px;
    }
    
    .register-container {
        padding: 30px 20px;
    }
    
    .register-logo h1 {
        font-size: 1.8rem;
    }
    
    .register-title h2 {
        font-size: 1.4rem;
    }
    
    .register-nav {
        flex-direction: column;
    }
    
    .register-btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<script>
function showRegisterSlide(slideNumber) {
    // Hide all slides
    document.querySelectorAll('.register-slide').forEach(slide => {
        slide.classList.remove('register-slide-active');
    });

    // Show the selected slide
    document.getElementById(`registerSlide${slideNumber}`).classList.add('register-slide-active');

    // Update progress steps
    document.querySelectorAll('.register-step').forEach((step, index) => {
        step.classList.remove('register-step-active', 'register-step-completed');
        if (index + 1 === slideNumber) {
            step.classList.add('register-step-active');
        } else if (index + 1 < slideNumber) {
            step.classList.add('register-step-completed');
        }
    });
}

function toggleRegisterPassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = 'Hide';
    } else {
        input.type = 'password';
        button.textContent = 'Show';
    }
}

function checkRegisterPasswordStrength() {
    const password = document.getElementById('registerPassword').value;
    const strengthBar = document.getElementById('registerStrengthBar');

    // Reset strength bar
    strengthBar.className = 'register-strength-bar';

    if (password.length === 0) {
        return;
    }

    // Check password strength
    let strength = 0;

    if (password.length >= 8) strength++;
    if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) strength++;
    if (password.match(/([0-9])/)) strength++;
    if (password.match(/([!,@,#,$,%,^,&,*,?,_,~])/)) strength++;

    // Update strength bar
    if (strength <= 2) {
        strengthBar.classList.add('register-strength-weak');
    } else if (strength === 3) {
        strengthBar.classList.add('register-strength-medium');
    } else {
        strengthBar.classList.add('register-strength-strong');
    }
}
</script>