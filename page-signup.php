<?php
/*
Template Name: Signup Page
*/
get_header();
?>

<main class="signup-wrapper">
    <div class="signup-box">

        <h1 class="signup-title">Create Account</h1>
        <p class="signup-subtitle">Join us today. It's free!</p>

        <div class="signup-form">

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" placeholder="Enter your full name" />
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" placeholder="Enter your email" />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Create a password" />
            </div>

            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" placeholder="Repeat your password" />
            </div>

            <button class="signup-btn">Sign Up</button>

            <p class="login-link">
                Already have an account? 
                <a href="<?php echo esc_url( wp_login_url() ); ?>">Login here</a>
            </p>

        </div>
    </div>
</main>

<?php get_footer(); ?>