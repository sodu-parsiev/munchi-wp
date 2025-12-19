<?php
/**
 * Template Name: Munchi Onboarding
 * Description: Onboarding splash screens and signup for Munchi app
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Redirect logged-in users to home page
 if (is_user_logged_in()) {
     wp_redirect(home_url());
     exit;
 }

// Handle AJAX email availability check
if (isset($_GET['check_email']) && isset($_GET['email'])) {
    $email = sanitize_email($_GET['email']);
    
    if (!is_email($email)) {
        echo json_encode(['available' => false, 'message' => '🤔 That doesn\'t look like a valid email!']);
    } elseif (email_exists($email)) {
        echo json_encode(['available' => false, 'message' => '😅 This email is already registered! Try logging in instead.']);
    } else {
        $fun_messages = [
            '🎉 Great choice! This email is available!',
            '✨ Perfect! This email is ready to go!',
            '🚀 Nice! This email is free!',
            '💚 Awesome! This email is yours!',
            '🎊 Sweet! This email is available!'
        ];
        echo json_encode(['available' => true, 'message' => $fun_messages[array_rand($fun_messages)]]);
    }
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['munchi_login_nonce'])) {
    // Verify nonce
    if (!wp_verify_nonce($_POST['munchi_login_nonce'], 'munchi_login')) {
        $login_error = 'Security check failed. Please try again.';
    } else {
        $email = sanitize_email($_POST['munchi_login_email']);
        $password = $_POST['munchi_login_password'];
        
        // Get user by email
        $user = get_user_by('email', $email);
        
        if ($user && wp_check_password($password, $user->data->user_pass, $user->ID)) {
            // Login successful
            wp_set_current_user($user->ID);
            wp_set_auth_cookie($user->ID);
            
            // Redirect to home
            wp_redirect(home_url());
            exit;
        } else {
            $login_error = 'Invalid email or password. Please try again.';
        }
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['munchi_signup_nonce'])) {
    // Verify nonce
    if (!wp_verify_nonce($_POST['munchi_signup_nonce'], 'munchi_signup')) {
        $signup_error = 'Security check failed. Please try again.';
    } else {
        // Get form data
        $name = sanitize_text_field($_POST['munchi_name']);
        $email = sanitize_email($_POST['munchi_email']);
        $password = $_POST['munchi_password'];

        // Validate
        $errors = array();

        if (empty($name)) {
            $errors[] = 'Name is required.';
        }

        if (empty($email) || !is_email($email)) {
            $errors[] = 'Valid email is required.';
        }

        if (empty($password) || strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        // Check if email already exists
        if (email_exists($email)) {
            $errors[] = 'This email is already registered.';
        }

        // Create username from email
        $username = sanitize_user(current(explode('@', $email)));
        
        // Make sure username is unique
        $base_username = $username;
        $counter = 1;
        while (username_exists($username)) {
            $username = $base_username . $counter;
            $counter++;
        }

        // If no errors, create user
        if (empty($errors)) {
            $user_id = wp_create_user($username, $password, $email);

            if (!is_wp_error($user_id)) {
                // Update user meta
                wp_update_user(array(
                    'ID' => $user_id,
                    'display_name' => $name,
                    'first_name' => $name
                ));

                // Add initial points meta (for Munchi app)
                update_user_meta($user_id, 'munchi_points', 50); // Welcome bonus

                // Log the user in
                wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id);

                // Redirect to home page
                wp_redirect(home_url());
                exit;
            } else {
                $signup_error = $user_id->get_error_message();
            }
        } else {
            $signup_error = implode(' ', $errors);
        }
    }
}

// Remove header and footer
get_header('empty'); // This will look for header-empty.php, or you can use remove_action
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?> <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(180deg, #F3F4F6 0%, #E5E7EB 100%);
            min-height: 100vh;
            overflow: hidden;
        }

        /* Hide WordPress admin bar */
        #wpadminbar {
            display: none !important;
        }

        header {
            display: none !important;
        }

        html {
            margin-top: 0 !important;
        }

        .munchi-container {
            max-width: 420px;
            width: 100%;
            height: 100vh;
            margin: 0 auto;
            position: relative;
            background: white;
        }

        /* Splash Screens */
        .splash-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 60px 32px 40px;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .splash-screen.active {
            opacity: 1;
            transform: translateX(0);
        }

        .splash-screen.prev {
            opacity: 0;
            transform: translateX(-100%);
        }

        /* Content */
        .splash-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .splash-icon {
            width: 200px;
            height: 200px;
            margin-bottom: 40px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .splash-title {
            font-size: 28px;
            font-weight: 800;
            color: #1F2937;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .splash-description {
            font-size: 16px;
            color: #6B7280;
            line-height: 1.6;
            max-width: 320px;
            font-weight: 500;
        }

        .splash-highlight {
            color: #8B5CF6;
            font-weight: 700;
        }

        /* Dots Indicator */
        .dots-container {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #E5E7EB;
            transition: all 0.3s ease;
        }

        .dot.active {
            width: 24px;
            border-radius: 4px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
        }

        /* Buttons */
        .splash-actions {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
        }

        .btn-secondary {
            width: 100%;
            padding: 16px;
            background: transparent;
            color: #6B7280;
            border: none;
            border-radius: 16px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #F3F4F6;
        }

        /* Signup Screen */
        .signup-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            padding: 40px 32px;
            opacity: 0;
            transform: translateY(100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .signup-screen.active {
            opacity: 1;
            transform: translateY(0);
        }

        .signup-content-wrapper {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        .signup-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .signup-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        }

        .signup-logo svg {
            width: 40px;
            height: 40px;
        }

        .signup-title {
            font-size: 28px;
            font-weight: 800;
            color: #1F2937;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .signup-subtitle {
            font-size: 15px;
            color: #6B7280;
            font-weight: 500;
        }

        .signup-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            padding: 16px;
            border: 2px solid #E5E7EB;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 500;
            color: #1F2937;
            transition: all 0.2s ease;
            background: #F9FAFB;
        }

        .form-input:focus {
            outline: none;
            border-color: #8B5CF6;
            background: white;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .form-input::placeholder {
            color: #9CA3AF;
        }

        /* Email availability checker */
        .email-status {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 10px;
            animation: slideIn 0.3s ease;
        }

        .email-status.checking {
            background: #F3F4F6;
            color: #6B7280;
        }

        .email-status.available {
            background: #D1FAE5;
            color: #065F46;
        }

        .email-status.taken {
            background: #FEE2E2;
            color: #991B1B;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form mode toggle */
        .form-mode-toggle {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #6B7280;
        }

        .form-mode-link {
            color: #8B5CF6;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .form-mode-link:hover {
            color: #7C3AED;
            text-decoration: underline;
        }

        /* Hide forms by default */
        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
        }

        /* Password Strength Indicator */
        .password-strength-container {
            margin-top: 8px;
        }

        .password-strength-bar {
            width: 100%;
            height: 8px;
            background: #E5E7EB;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        .password-strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 4px;
            position: relative;
        }

        .password-strength-fill.weak {
            width: 33.33%;
            background: linear-gradient(90deg, #EF4444 0%, #DC2626 100%);
        }

        .password-strength-fill.medium {
            width: 66.66%;
            background: linear-gradient(90deg, #F59E0B 0%, #F97316 100%);
        }

        .password-strength-fill.strong {
            width: 100%;
            background: linear-gradient(90deg, #10B981 0%, #34D399 100%);
        }

        .password-strength-text {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .strength-label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .strength-label.weak {
            color: #EF4444;
        }

        .strength-label.medium {
            color: #F59E0B;
        }

        .strength-label.strong {
            color: #10B981;
        }

        .strength-icon {
            font-size: 16px;
            animation: bounceIn 0.3s ease;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .strength-tips {
            font-size: 12px;
            color: #6B7280;
            margin-top: 6px;
        }

        .strength-requirement {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 0;
            transition: all 0.2s ease;
        }

        .strength-requirement.met {
            color: #10B981;
        }

        .strength-requirement.met .req-icon {
            color: #10B981;
        }

        .req-icon {
            font-size: 12px;
            color: #9CA3AF;
            transition: all 0.2s ease;
        }

        /* Fun animated emojis for strength */
        .strength-emoji {
            font-size: 18px;
            display: inline-block;
            animation: wiggle 0.4s ease;
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .terms-text {
            font-size: 13px;
            color: #6B7280;
            text-align: center;
            line-height: 1.6;
            margin-top: 16px;
        }

        .terms-link {
            color: #8B5CF6;
            font-weight: 600;
            text-decoration: none;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: #F3F4F6;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .back-button:hover {
            background: #E5E7EB;
            transform: translateX(-2px);
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .loading-overlay.show {
            display: flex;
        }

        .loading-content {
            text-align: center;
            color: white;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 18px;
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 420px) {
            .munchi-container {
                max-width: 100%;
            }
        }
    </style>
</head>
<body <?php body_class('munchi-onboarding'); ?>>

    <div class="munchi-container">
        <!-- Splash Screen 1: Complete Tasks -->
        <div class="splash-screen active" data-screen="1">
            <div class="splash-content">
                <svg class="splash-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Checklist Paper -->
                    <rect x="40" y="20" width="120" height="160" rx="12" fill="#8B5CF6"/>
                    <rect x="50" y="30" width="100" height="140" rx="8" fill="white"/>
                    <circle cx="70" cy="55" r="8" fill="#10B981"/>
                    <path d="M67 55 L69 57 L73 53" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="70" cy="80" r="8" fill="#10B981"/>
                    <path d="M67 80 L69 82 L73 78" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="70" cy="105" r="8" fill="#E5E7EB"/>
                    <rect x="85" y="52" width="50" height="6" rx="3" fill="#F3F4F6"/>
                    <rect x="85" y="77" width="40" height="6" rx="3" fill="#F3F4F6"/>
                    <rect x="85" y="102" width="45" height="6" rx="3" fill="#F3F4F6"/>
                    
                    <!-- Large Floating Burger Icon -->
                    <g style="animation: float 2.5s ease-in-out infinite;">
                        <ellipse cx="30" cy="50" rx="22" ry="10" fill="#F59E0B"/>
                        <ellipse cx="30" cy="50" rx="20" ry="9" fill="#FBBF24"/>
                        <circle cx="24" cy="48" r="1.8" fill="#D97706"/>
                        <circle cx="32" cy="47" r="1.8" fill="#D97706"/>
                        <circle cx="28" cy="51" r="1.8" fill="#D97706"/>
                        <circle cx="35" cy="49" r="1.5" fill="#D97706"/>
                        <rect x="10" y="54" width="40" height="6" rx="2" fill="#10B981"/>
                        <rect x="8" y="60" width="44" height="8" rx="3" fill="#92400E"/>
                        <path d="M9 68 L51 68 L49 74 L11 74 Z" fill="#FBBF24"/>
                        <ellipse cx="30" cy="78" rx="22" ry="7" fill="#F59E0B"/>
                    </g>
                    
                    <!-- Large Floating Pizza Slice -->
                    <g style="animation: float 2.2s ease-in-out infinite 0.5s;">
                        <path d="M168 45 L190 95 L146 95 Z" fill="#F59E0B"/>
                        <path d="M168 45 L190 95 L146 95 Z" fill="#FBBF24" opacity="0.8"/>
                        <ellipse cx="163" cy="72" rx="5" ry="4" fill="#FEF3C7"/>
                        <ellipse cx="178" cy="78" rx="5" ry="4" fill="#FEF3C7"/>
                        <ellipse cx="170" cy="83" rx="4" ry="3" fill="#FEF3C7"/>
                        <ellipse cx="175" cy="68" rx="4" ry="3" fill="#FEF3C7"/>
                        <circle cx="168" cy="75" r="4" fill="#DC2626"/>
                        <circle cx="176" cy="82" r="4" fill="#DC2626"/>
                        <circle cx="160" cy="80" r="4" fill="#DC2626"/>
                        <circle cx="172" cy="68" r="3.5" fill="#DC2626"/>
                        <circle cx="168" cy="50" r="2.5" fill="#D97706" opacity="0.6"/>
                    </g>
                    
                    <!-- Large Floating Donut -->
                    <g style="animation: float 2.8s ease-in-out infinite 0.3s;">
                        <circle cx="165" cy="125" r="18" fill="#EC4899"/>
                        <circle cx="165" cy="123" r="18" fill="#F472B6"/>
                        <circle cx="165" cy="125" r="7" fill="white"/>
                        <rect x="157" y="117" width="4" height="2" rx="0.5" fill="#FEF3C7" transform="rotate(45 159 118)"/>
                        <rect x="167" y="119" width="4" height="2" rx="0.5" fill="#3B82F6" transform="rotate(-30 169 120)"/>
                        <rect x="162" y="131" width="4" height="2" rx="0.5" fill="#10B981" transform="rotate(20 164 132)"/>
                        <rect x="171" y="127" width="4" height="2" rx="0.5" fill="#F59E0B" transform="rotate(-45 173 128)"/>
                        <rect x="155" y="128" width="4" height="2" rx="0.5" fill="#8B5CF6" transform="rotate(60 157 129)"/>
                        <rect x="160" y="121" width="3" height="1.5" rx="0.5" fill="#EF4444" transform="rotate(15 161.5 121.75)"/>
                        <rect x="169" y="124" width="3" height="1.5" rx="0.5" fill="#FBBF24" transform="rotate(-60 170.5 124.75)"/>
                    </g>
                    
                    <!-- Small Floating Taco -->
                    <g style="animation: float 2s ease-in-out infinite 0.8s;">
                        <path d="M25 120 Q32 105 39 120 L37 126 Q32 115 27 126 Z" fill="#F59E0B"/>
                        <ellipse cx="32" cy="121" rx="5" ry="4" fill="#92400E"/>
                        <rect x="28" y="117" width="8" height="2.5" fill="#10B981"/>
                        <rect x="28" y="120" width="8" height="2" fill="#EF4444"/>
                        <rect x="28" y="122.5" width="8" height="1.5" fill="#FEF3C7"/>
                    </g>
                    
                    <!-- Small Floating French Fries -->
                    <g style="animation: float 2.4s ease-in-out infinite 0.6s;">
                        <path d="M168 155 L172 170 L188 170 L192 155 Z" fill="#DC2626"/>
                        <path d="M168 155 L172 170 L188 170 L192 155 Z" fill="#EF4444" opacity="0.7"/>
                        <rect x="174" y="145" width="3" height="25" rx="1.5" fill="#FBBF24"/>
                        <rect x="179" y="148" width="3" height="22" rx="1.5" fill="#F59E0B"/>
                        <rect x="184" y="146" width="3" height="24" rx="1.5" fill="#FBBF24"/>
                        <circle cx="175" cy="150" r="0.8" fill="white"/>
                        <circle cx="181" cy="153" r="0.8" fill="white"/>
                        <circle cx="186" cy="151" r="0.8" fill="white"/>
                    </g>
                    
                    <!-- Small Ice Cream Cone -->
                    <g style="animation: float 2.6s ease-in-out infinite 0.4s;">
                        <path d="M20 150 L28 175 L36 150 Z" fill="#F59E0B"/>
                        <path d="M21 152 L28 173 L35 152 Z" fill="#FBBF24"/>
                        <line x1="24" y1="155" x2="28" y2="172" stroke="#D97706" stroke-width="0.8"/>
                        <line x1="32" y1="155" x2="28" y2="172" stroke="#D97706" stroke-width="0.8"/>
                        <circle cx="28" cy="146" r="8" fill="#A855F7"/>
                        <circle cx="28" cy="144" r="8" fill="#C084FC"/>
                        <circle cx="28" cy="138" r="7" fill="#EC4899"/>
                        <circle cx="28" cy="136" r="7" fill="#F472B6"/>
                    </g>
                </svg>

                <h1 class="splash-title">Complete Simple Tasks</h1>
                <p class="splash-description">
                    Watch videos, answer surveys, and play games to earn <span class="splash-highlight">Munch Points</span>
                </p>
            </div>

            <div>
                <div class="dots-container">
                    <div class="dot active"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                </div>
                <div class="splash-actions">
                    <button class="btn-primary" onclick="nextScreen()">
                        Next
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <button class="btn-secondary" onclick="skipToSignup()">Skip</button>
                </div>
            </div>
        </div>

        <!-- Splash Screen 2: Earn Points -->
        <div class="splash-screen" data-screen="2">
            <div class="splash-content">
                <svg class="splash-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="100" cy="140" rx="50" ry="12" fill="#F59E0B" opacity="0.3"/>
                    <g style="animation: float 3s ease-in-out infinite;">
                        <ellipse cx="100" cy="120" rx="45" ry="10" fill="#F59E0B"/>
                        <rect x="55" y="110" width="90" height="10" fill="#F97316"/>
                        <ellipse cx="100" cy="110" rx="45" ry="10" fill="#FBBF24"/>
                    </g>
                    <g style="animation: float 3s ease-in-out infinite 0.2s;">
                        <ellipse cx="100" cy="95" rx="45" ry="10" fill="#F59E0B"/>
                        <rect x="55" y="85" width="90" height="10" fill="#F97316"/>
                        <ellipse cx="100" cy="85" rx="45" ry="10" fill="#FBBF24"/>
                    </g>
                    <g style="animation: float 3s ease-in-out infinite 0.4s;">
                        <ellipse cx="100" cy="70" rx="45" ry="10" fill="#F59E0B"/>
                        <rect x="55" y="60" width="90" height="10" fill="#F97316"/>
                        <ellipse cx="100" cy="60" rx="45" ry="10" fill="#FBBF24"/>
                        <text x="100" y="70" text-anchor="middle" font-size="24" font-weight="bold" fill="white">P</text>
                    </g>
                    
                    <!-- Large Floating Hot Dog -->
                    <g style="animation: float 2s ease-in-out infinite;">
                        <ellipse cx="35" cy="45" rx="26" ry="12" fill="#F59E0B"/>
                        <rect x="9" y="38" width="52" height="14" fill="#FBBF24"/>
                        <ellipse cx="35" cy="45" rx="22" ry="8" fill="#DC2626"/>
                        <path d="M18 42 Q24 40 30 42 Q36 40 42 42 Q48 40 54 42 Q60 40 66 42" stroke="#FBBF24" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <path d="M20 44 Q26 42 32 44 Q38 42 44 44 Q50 42 56 44" stroke="#F59E0B" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </g>
                    
                    <!-- Large Floating Sushi Roll -->
                    <g style="animation: float 2.3s ease-in-out infinite 0.5s;">
                        <rect x="150" y="35" width="35" height="24" rx="5" fill="white"/>
                        <rect x="152" y="37" width="31" height="20" fill="#F3F4F6"/>
                        <ellipse cx="167.5" cy="29" rx="19" ry="7" fill="#F87171"/>
                        <path d="M148 29 Q152 27 157 29 Q162 27 167 29 Q172 27 177 29 Q182 27 187 29" stroke="#EF4444" stroke-width="1.5" fill="none"/>
                        <rect x="161" y="48" width="13" height="5" fill="#1F2937"/>
                        <circle cx="160" cy="44" r="1" fill="#FEF3C7"/>
                        <circle cx="167" cy="43" r="1" fill="#FEF3C7"/>
                        <circle cx="175" cy="44" r="1" fill="#FEF3C7"/>
                    </g>
                    
                    <!-- Large Floating Cupcake -->
                    <g style="animation: float 2.5s ease-in-out infinite 0.3s;">
                        <path d="M25 120 L32 145 L48 145 L55 120 Z" fill="#EC4899"/>
                        <path d="M25 120 L30 140 L50 140 L55 120 Z" fill="#F472B6"/>
                        <line x1="28" y1="125" x2="31" y2="140" stroke="#DB2777" stroke-width="0.8"/>
                        <line x1="34" y1="123" x2="35" y2="140" stroke="#DB2777" stroke-width="0.8"/>
                        <line x1="40" y1="123" x2="39" y2="140" stroke="#DB2777" stroke-width="0.8"/>
                        <line x1="46" y1="125" x2="43" y2="140" stroke="#DB2777" stroke-width="0.8"/>
                        <line x1="52" y1="127" x2="47" y2="140" stroke="#DB2777" stroke-width="0.8"/>
                        <ellipse cx="40" cy="118" rx="10" ry="5" fill="#C084FC"/>
                        <path d="M30 118 Q33 111 37 118 Q40 112 43 118 Q46 111 50 118" fill="#A855F7"/>
                        <circle cx="40" cy="108" r="2" fill="#DC2626"/>
                        <ellipse cx="36" cy="111" rx="1.5" ry="1" fill="white" opacity="0.6"/>
                    </g>
                    
                    <!-- Large Cookie -->
                    <g style="animation: float 2.4s ease-in-out infinite 0.7s;">
                        <circle cx="165" cy="155" r="18" fill="#D97706"/>
                        <circle cx="165" cy="153" r="18" fill="#F59E0B"/>
                        <circle cx="160" cy="150" r="3" fill="#92400E"/>
                        <circle cx="170" cy="152" r="3" fill="#92400E"/>
                        <circle cx="165" cy="158" r="3" fill="#92400E"/>
                        <circle cx="172" cy="160" r="2.5" fill="#92400E"/>
                        <circle cx="158" cy="159" r="2.5" fill="#92400E"/>
                        <circle cx="169" cy="147" r="2" fill="#92400E"/>
                        <circle cx="161" cy="155" r="2" fill="#92400E"/>
                    </g>
                    
                    <!-- Small Candy -->
                    <g style="animation: float 2.1s ease-in-out infinite 0.6s;">
                        <rect x="160" y="30" width="6" height="3" fill="#EC4899"/>
                        <rect x="158" y="33" width="10" height="8" rx="3" fill="#EF4444"/>
                        <rect x="160" y="41" width="6" height="3" fill="#EC4899"/>
                        <line x1="160" y1="35" x2="166" y2="35" stroke="white" stroke-width="1" opacity="0.5"/>
                        <line x1="160" y1="37" x2="166" y2="37" stroke="white" stroke-width="1" opacity="0.5"/>
                        <line x1="160" y1="39" x2="166" y2="39" stroke="white" stroke-width="1" opacity="0.5"/>
                    </g>
                    
                    <!-- Small Lollipop -->
                    <g style="animation: float 2.7s ease-in-out infinite 0.4s;">
                        <rect x="27" y="168" width="2" height="15" fill="#D97706"/>
                        <circle cx="28" cy="165" r="8" fill="#F472B6"/>
                        <path d="M23 165 Q28 160 33 165 Q28 170 23 165" fill="white" opacity="0.3"/>
                    </g>
                    
                    <!-- Sparkles -->
                    <g style="animation: float 2s ease-in-out infinite;">
                        <path d="M185 25 L187 32 L194 34 L187 36 L185 43 L183 36 L176 34 L183 32 Z" fill="#8B5CF6"/>
                    </g>
                    <g style="animation: float 2s ease-in-out infinite 0.5s;">
                        <path d="M15 80 L17 87 L24 89 L17 91 L15 98 L13 91 L6 89 L13 87 Z" fill="#EC4899"/>
                    </g>
                    <g style="animation: float 2.3s ease-in-out infinite 0.3s;">
                        <path d="M180 100 L181 104 L185 105 L181 106 L180 110 L179 106 L175 105 L179 104 Z" fill="#FBBF24"/>
                    </g>
                </svg>

                <h1 class="splash-title">Stack Up Points Fast</h1>
                <p class="splash-description">
                    Every task completed adds to your balance. The more you do, the faster you <span class="splash-highlight">earn rewards!</span>
                </p>
            </div>

            <div>
                <div class="dots-container">
                    <div class="dot"></div>
                    <div class="dot active"></div>
                    <div class="dot"></div>
                </div>
                <div class="splash-actions">
                    <button class="btn-primary" onclick="nextScreen()">
                        Next
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <button class="btn-secondary" onclick="prevScreen()">Back</button>
                </div>
            </div>
        </div>

        <!-- Splash Screen 3: Redeem -->
        <div class="splash-screen" data-screen="3">
            <div class="splash-content">
                <svg class="splash-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Gift Card -->
                    <g style="animation: float 3s ease-in-out infinite;">
                        <rect x="30" y="60" width="140" height="90" rx="12" fill="#10B981"/>
                        <rect x="40" y="70" width="120" height="70" rx="8" fill="white"/>
                        <!-- Barcode -->
                        <rect x="50" y="110" width="4" height="30" fill="#1F2937"/>
                        <rect x="58" y="110" width="2" height="30" fill="#1F2937"/>
                        <rect x="64" y="110" width="6" height="30" fill="#1F2937"/>
                        <rect x="74" y="110" width="3" height="30" fill="#1F2937"/>
                        <rect x="81" y="110" width="4" height="30" fill="#1F2937"/>
                        <rect x="89" y="110" width="2" height="30" fill="#1F2937"/>
                        <rect x="95" y="110" width="5" height="30" fill="#1F2937"/>
                        <rect x="104" y="110" width="3" height="30" fill="#1F2937"/>
                        <rect x="111" y="110" width="6" height="30" fill="#1F2937"/>
                        <rect x="121" y="110" width="2" height="30" fill="#1F2937"/>
                        <rect x="127" y="110" width="4" height="30" fill="#1F2937"/>
                        <rect x="135" y="110" width="3" height="30" fill="#1F2937"/>
                        <rect x="142" y="110" width="4" height="30" fill="#1F2937"/>
                        <text x="100" y="95" text-anchor="middle" font-size="28" font-weight="bold" fill="#10B981">$10</text>
                    </g>
                    
                    <!-- Large Floating Burger -->
                    <g style="animation: float 2s ease-in-out infinite;">
                        <circle cx="30" cy="50" r="24" fill="#8B5CF6" opacity="0.15"/>
                        <circle cx="30" cy="50" r="22" fill="#8B5CF6"/>
                        <ellipse cx="30" cy="42" rx="16" ry="7" fill="#F59E0B"/>
                        <ellipse cx="30" cy="42" rx="14.5" ry="6" fill="#FBBF24"/>
                        <circle cx="25" cy="40" r="1.2" fill="#D97706"/>
                        <circle cx="32" cy="39" r="1.2" fill="#D97706"/>
                        <circle cx="28" cy="43" r="1.2" fill="#D97706"/>
                        <circle cx="34" cy="41" r="1" fill="#D97706"/>
                        <ellipse cx="30" cy="46" rx="14" ry="2.5" fill="#10B981"/>
                        <ellipse cx="30" cy="49" rx="15" ry="3.5" fill="#92400E"/>
                        <path d="M16 52 L44 52 L43 55 L17 55 Z" fill="#FBBF24"/>
                        <ellipse cx="30" cy="58" rx="16" ry="5" fill="#F59E0B"/>
                    </g>
                    
                    <!-- Large Floating Pizza Slice -->
                    <g style="animation: float 2.5s ease-in-out infinite 0.3s;">
                        <circle cx="170" cy="50" r="24" fill="#EC4899" opacity="0.15"/>
                        <circle cx="170" cy="50" r="22" fill="#EC4899"/>
                        <path d="M170 38 L182 62 L158 62 Z" fill="#F59E0B"/>
                        <path d="M170 38 L182 62 L158 62 Z" fill="#FBBF24" opacity="0.8"/>
                        <ellipse cx="168" cy="50" rx="3" ry="2" fill="#FEF3C7"/>
                        <ellipse cx="175" cy="54" rx="3" ry="2" fill="#FEF3C7"/>
                        <ellipse cx="170" cy="57" rx="2.5" ry="1.5" fill="#FEF3C7"/>
                        <circle cx="170" cy="51" r="2.5" fill="#DC2626"/>
                        <circle cx="174" cy="57" r="2.5" fill="#DC2626"/>
                        <circle cx="166" cy="56" r="2.5" fill="#DC2626"/>
                    </g>
                    
                    <!-- Large Floating Donut -->
                    <g style="animation: float 2.2s ease-in-out infinite 0.6s;">
                        <circle cx="30" cy="140" r="24" fill="#F59E0B" opacity="0.15"/>
                        <circle cx="30" cy="140" r="22" fill="#F59E0B"/>
                        <circle cx="30" cy="140" r="20" fill="#EC4899"/>
                        <circle cx="30" cy="138" r="20" fill="#F472B6"/>
                        <circle cx="30" cy="140" r="8" fill="white"/>
                        <rect x="23" y="132" width="4" height="2" rx="0.5" fill="#FEF3C7" transform="rotate(45 25 133)"/>
                        <rect x="32" y="134" width="4" height="2" rx="0.5" fill="#3B82F6" transform="rotate(-30 34 135)"/>
                        <rect x="27" y="145" width="4" height="2" rx="0.5" fill="#10B981" transform="rotate(20 29 146)"/>
                        <rect x="36" y="142" width="4" height="2" rx="0.5" fill="#F59E0B" transform="rotate(-45 38 143)"/>
                        <rect x="20" y="143" width="4" height="2" rx="0.5" fill="#8B5CF6" transform="rotate(60 22 144)"/>
                        <rect x="25" y="137" width="3" height="1.5" rx="0.5" fill="#EF4444" transform="rotate(15 26.5 137.75)"/>
                    </g>
                    
                    <!-- Large Floating Noodles Bowl -->
                    <g style="animation: float 2.4s ease-in-out infinite 0.4s;">
                        <circle cx="170" cy="140" r="24" fill="#3B82F6" opacity="0.15"/>
                        <circle cx="170" cy="140" r="22" fill="#3B82F6"/>
                        <ellipse cx="170" cy="146" rx="13" ry="5" fill="#DC2626"/>
                        <path d="M157 146 Q157 153 170 153 Q183 153 183 146" fill="#EF4444"/>
                        <path d="M162 143 Q165 134 168 143" stroke="#FBBF24" stroke-width="2" fill="none" stroke-linecap="round"/>
                        <path d="M168 143 Q171 136 174 143" stroke="#FEF3C7" stroke-width="2" fill="none" stroke-linecap="round"/>
                        <path d="M174 143 Q177 135 180 143" stroke="#FBBF24" stroke-width="2" fill="none" stroke-linecap="round"/>
                        <!-- Chopsticks -->
                        <rect x="178" y="130" width="1.5" height="13" rx="0.5" fill="#92400E" transform="rotate(25 178.75 136.5)"/>
                        <rect x="181" y="130" width="1.5" height="13" rx="0.5" fill="#92400E" transform="rotate(30 181.75 136.5)"/>
                    </g>
                    
                    <!-- Small Floating Ice Cream -->
                    <g style="animation: float 2.6s ease-in-out infinite 0.2s;">
                        <path d="M83 28 L90 48 L98 28 Z" fill="#F59E0B"/>
                        <path d="M84 30 L90 46 L96 30 Z" fill="#FBBF24"/>
                        <circle cx="90" cy="24" r="7" fill="#EC4899"/>
                        <circle cx="90" cy="22" r="7" fill="#F472B6"/>
                        <circle cx="90" cy="16" r="6" fill="#A855F7"/>
                        <circle cx="90" cy="14" r="6" fill="#C084FC"/>
                    </g>
                    
                    <!-- Small Floating Taco -->
                    <g style="animation: float 2.3s ease-in-out infinite 0.5s;">
                        <path d="M108 32 Q114 20 120 32 L118 37 Q114 28 110 37 Z" fill="#F59E0B"/>
                        <ellipse cx="114" cy="33" rx="4" ry="3" fill="#92400E"/>
                        <rect x="110" y="30" width="8" height="2" fill="#10B981"/>
                        <rect x="110" y="32" width="8" height="1.5" fill="#EF4444"/>
                    </g>
                    
                    <!-- Sparkles -->
                    <g style="animation: float 2s ease-in-out infinite;">
                        <path d="M100 20 L101.5 25 L106.5 26.5 L101.5 28 L100 33 L98.5 28 L93.5 26.5 L98.5 25 Z" fill="#FBBF24"/>
                    </g>
                    <g style="animation: float 2.2s ease-in-out infinite 0.4s;">
                        <path d="M60 90 L61 94 L65 95 L61 96 L60 100 L59 96 L55 95 L59 94 Z" fill="#8B5CF6"/>
                    </g>
                    <g style="animation: float 2.4s ease-in-out infinite 0.6s;">
                        <path d="M140 90 L141 94 L145 95 L141 96 L140 100 L139 96 L135 95 L139 94 Z" fill="#EC4899"/>
                    </g>
                </svg>

                <h1 class="splash-title">Get Free Food!</h1>
                <p class="splash-description">
                    Redeem your points for gift cards from <span class="splash-highlight">Wolt, Uber Eats, Foodora</span> and more
                </p>
            </div>

            <div>
                <div class="dots-container">
                    <div class="dot"></div>
                    <div class="dot"></div>
                    <div class="dot active"></div>
                </div>
                <div class="splash-actions">
                    <button class="btn-primary" onclick="showSignup()">
                        Get Started
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <button class="btn-secondary" onclick="prevScreen()">Back</button>
                </div>
            </div>
        </div>

        <!-- Signup Screen -->
        <div class="signup-screen">
            <button class="back-button" onclick="backToSplash()" style="font-size: 24px; line-height: 1;">
                ←
            </button>

            <div class="signup-content-wrapper">
                <div class="signup-header">
                    <div class="signup-logo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                            <path d="M20.52,12.05c-2.76,2.76-7.5,3.66-9.87,1.3S9.19,6.24,12,3.48a5.88,5.88,0,0,1,8.69-.12A5.88,5.88,0,0,1,20.52,12.05Z"/>
                            <path d="M12.43,14.43,8.84,18a1.94,1.94,0,0,0-.54,1.89,2,2,0,1,1-3.86,1.15,2.21,2.21,0,0,0-1.5-1.5A2,2,0,1,1,4.09,15.7,1.94,1.94,0,0,0,6,15.16l3.59-3.59"/>
                        </svg>
                    </div>
                    <h1 class="signup-title" id="authTitle">Join Munchi</h1>
                    <p class="signup-subtitle" id="authSubtitle">Start earning free food today!</p>
                </div>

                <!-- Signup Form -->
                <form class="signup-form auth-form active" id="munchiSignupForm" method="post">
                    <?php wp_nonce_field('munchi_signup', 'munchi_signup_nonce'); ?>
                    
                    <?php if (isset($signup_error)): ?>
                        <div style="background: #FEE2E2; color: #DC2626; padding: 12px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                            ⚠️ <?php echo esc_html($signup_error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label" for="munchi_name">Full Name</label>
                        <input 
                            type="text" 
                            id="munchi_name" 
                            name="munchi_name"
                            class="form-input" 
                            placeholder="John Doe"
                            value="<?php echo isset($_POST['munchi_name']) ? esc_attr($_POST['munchi_name']) : ''; ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="munchi_email">Email Address</label>
                        <input 
                            type="email" 
                            id="munchi_email"
                            name="munchi_email" 
                            class="form-input" 
                            placeholder="john@example.com"
                            value="<?php echo isset($_POST['munchi_email']) ? esc_attr($_POST['munchi_email']) : ''; ?>"
                            required
                        >
                        <div id="emailStatus"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="munchi_password">Password</label>
                        <input 
                            type="password" 
                            id="munchi_password"
                            name="munchi_password" 
                            class="form-input" 
                            placeholder="At least 8 characters"
                            minlength="8"
                            required
                        >
                        <div class="password-strength-container" id="passwordStrengthContainer" style="display: none;">
                            <div class="password-strength-bar">
                                <div class="password-strength-fill" id="passwordStrengthFill"></div>
                            </div>
                            <div class="password-strength-text">
                                <div class="strength-label" id="strengthLabel">
                                    <span class="strength-icon" id="strengthIcon">🔒</span>
                                    <span id="strengthText">Enter password</span>
                                </div>
                                <span class="strength-emoji" id="strengthEmoji"></span>
                            </div>
                            <div class="strength-tips">
                                <div class="strength-requirement" id="req-length">
                                    <span class="req-icon">○</span>
                                    <span>At least 8 characters</span>
                                </div>
                                <div class="strength-requirement" id="req-uppercase">
                                    <span class="req-icon">○</span>
                                    <span>One uppercase letter</span>
                                </div>
                                <div class="strength-requirement" id="req-number">
                                    <span class="req-icon">○</span>
                                    <span>One number</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 8px;">
                        Create Account
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M13.8 12H3"/>
                        </svg>
                    </button>

                    <div class="form-mode-toggle">
                        Already have an account? <a class="form-mode-link" onclick="switchToLogin()">Log in</a>
                    </div>
                </form>

                <!-- Login Form -->
                <form class="signup-form auth-form" id="munchiLoginForm" method="post">
                    <?php wp_nonce_field('munchi_login', 'munchi_login_nonce'); ?>
                    
                    <?php if (isset($login_error)): ?>
                        <div style="background: #FEE2E2; color: #DC2626; padding: 12px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                            ⚠️ <?php echo esc_html($login_error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label" for="munchi_login_email">Email Address</label>
                        <input 
                            type="email" 
                            id="munchi_login_email"
                            name="munchi_login_email" 
                            class="form-input" 
                            placeholder="john@example.com"
                            value="<?php echo isset($_POST['munchi_login_email']) ? esc_attr($_POST['munchi_login_email']) : ''; ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="munchi_login_password">Password</label>
                        <input 
                            type="password" 
                            id="munchi_login_password"
                            name="munchi_login_password" 
                            class="form-input" 
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 8px;">
                        Log In
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M13.8 12H3"/>
                        </svg>
                    </button>

                    <div class="form-mode-toggle">
                        Don't have an account? <a class="form-mode-link" onclick="switchToSignup()">Sign up</a>
                    </div>
                </form>

                <p class="terms-text">
                    By signing up, you agree to our<br>
                    <a href="<?php echo home_url('/terms'); ?>" class="terms-link">Terms of Service</a> and 
                    <a href="<?php echo home_url('/terms'); ?>" class="terms-link">Privacy Policy</a>
                </p>

                <p style="text-align: center; color: #9CA3AF; font-size: 12px; margin-top: 24px; font-weight: 500;">
                    © <?php echo date('Y'); ?> Happyship Fulfillment International Limited
                </p>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <div class="loading-text">Creating your account...</div>
        </div>
    </div>

    <script>
        let currentScreen = 1;

        function nextScreen() {
            if (currentScreen < 3) {
                const current = document.querySelector(`.splash-screen[data-screen="${currentScreen}"]`);
                current.classList.remove('active');
                current.classList.add('prev');
                
                currentScreen++;
                const next = document.querySelector(`.splash-screen[data-screen="${currentScreen}"]`);
                next.classList.add('active');
            }
        }

        function prevScreen() {
            if (currentScreen > 1) {
                const current = document.querySelector(`.splash-screen[data-screen="${currentScreen}"]`);
                current.classList.remove('active');
                
                currentScreen--;
                const prev = document.querySelector(`.splash-screen[data-screen="${currentScreen}"]`);
                prev.classList.remove('prev');
                prev.classList.add('active');
            }
        }

        function showSignup() {
            document.querySelector('.signup-screen').classList.add('active');
        }

        function skipToSignup() {
            showSignup();
        }

        function backToSplash() {
            document.querySelector('.signup-screen').classList.remove('active');
        }

        // Form submission
        document.getElementById('munchiSignupForm').addEventListener('submit', function(e) {
            // Show loading overlay while form is being submitted
            document.getElementById('loadingOverlay').classList.add('show');
            // Let the form submit naturally to PHP
        });

        document.getElementById('munchiLoginForm').addEventListener('submit', function(e) {
            // Show loading overlay while form is being submitted
            document.getElementById('loadingOverlay').classList.add('show');
            // Let the form submit naturally to PHP
        });

        // Form switching functions
        function switchToLogin() {
            document.getElementById('munchiSignupForm').classList.remove('active');
            document.getElementById('munchiLoginForm').classList.add('active');
            document.getElementById('authTitle').textContent = 'Welcome Back!';
            document.getElementById('authSubtitle').textContent = 'Log in to continue earning points';
        }

        function switchToSignup() {
            document.getElementById('munchiLoginForm').classList.remove('active');
            document.getElementById('munchiSignupForm').classList.add('active');
            document.getElementById('authTitle').textContent = 'Join Munchi';
            document.getElementById('authSubtitle').textContent = 'Start earning free food today!';
        }

        // Email availability checker
        let emailCheckTimeout;
        const emailInput = document.getElementById('munchi_email');
        const emailStatus = document.getElementById('emailStatus');

        emailInput.addEventListener('input', function() {
            const email = this.value;
            
            // Clear previous timeout
            clearTimeout(emailCheckTimeout);
            
            // Clear status if email is empty or invalid
            if (!email || email.length < 5) {
                emailStatus.innerHTML = '';
                return;
            }

            // Show checking status
            emailStatus.innerHTML = '<div class="email-status checking">🔍 Checking availability...</div>';
            
            // Check after user stops typing (500ms delay)
            emailCheckTimeout = setTimeout(() => {
                // Basic email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    emailStatus.innerHTML = '<div class="email-status taken">🤔 That doesn\'t look like a valid email!</div>';
                    return;
                }

                // Make AJAX request to check email
                fetch('<?php echo add_query_arg('check_email', '1', get_permalink()); ?>&email=' + encodeURIComponent(email))
                    .then(response => response.json())
                    .then(data => {
                        if (data.available) {
                            emailStatus.innerHTML = '<div class="email-status available">' + data.message + '</div>';
                        } else {
                            emailStatus.innerHTML = '<div class="email-status taken">' + data.message + '</div>';
                        }
                    })
                    .catch(error => {
                        console.error('Error checking email:', error);
                        emailStatus.innerHTML = '';
                    });
            }, 500);
        });

        <?php if (isset($signup_error)): ?>
        // Auto-show signup screen if there's an error
        document.addEventListener('DOMContentLoaded', function() {
            showSignup();
        });
        <?php endif; ?>

        <?php if (isset($login_error)): ?>
        // Auto-show login form if there's a login error
        document.addEventListener('DOMContentLoaded', function() {
            showSignup();
            switchToLogin();
        });
        <?php endif; ?>

        // Password Strength Checker
        const passwordInput = document.getElementById('munchi_password');
        const strengthContainer = document.getElementById('passwordStrengthContainer');
        const strengthFill = document.getElementById('passwordStrengthFill');
        const strengthLabel = document.getElementById('strengthLabel');
        const strengthText = document.getElementById('strengthText');
        const strengthIcon = document.getElementById('strengthIcon');
        const strengthEmoji = document.getElementById('strengthEmoji');

        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqNumber = document.getElementById('req-number');

        passwordInput.addEventListener('focus', () => {
            strengthContainer.style.display = 'block';
        });

        passwordInput.addEventListener('input', (e) => {
            const password = e.target.value;
            
            if (password.length === 0) {
                strengthContainer.style.display = 'none';
                return;
            }

            strengthContainer.style.display = 'block';

            // Check requirements
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);

            // Update requirement indicators
            updateRequirement(reqLength, hasLength);
            updateRequirement(reqUppercase, hasUppercase);
            updateRequirement(reqNumber, hasNumber);

            // Calculate strength
            let strength = 0;
            if (hasLength) strength++;
            if (hasUppercase) strength++;
            if (hasNumber) strength++;
            if (password.length >= 12) strength++;
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

            // Update UI based on strength
            strengthFill.className = 'password-strength-fill';
            strengthLabel.className = 'strength-label';

            if (strength <= 2) {
                strengthFill.classList.add('weak');
                strengthLabel.classList.add('weak');
                strengthText.textContent = 'Weak password';
                strengthIcon.textContent = '😰';
                strengthEmoji.textContent = '🔓';
            } else if (strength <= 4) {
                strengthFill.classList.add('medium');
                strengthLabel.classList.add('medium');
                strengthText.textContent = 'Good password';
                strengthIcon.textContent = '😊';
                strengthEmoji.textContent = '🔐';
            } else {
                strengthFill.classList.add('strong');
                strengthLabel.classList.add('strong');
                strengthText.textContent = 'Strong password!';
                strengthIcon.textContent = '🎉';
                strengthEmoji.textContent = '🔒';
            }

            // Trigger emoji animation
            strengthEmoji.style.animation = 'none';
            setTimeout(() => {
                strengthEmoji.style.animation = 'wiggle 0.4s ease';
            }, 10);
        });

        function updateRequirement(element, met) {
            const icon = element.querySelector('.req-icon');
            if (met) {
                element.classList.add('met');
                icon.textContent = '✓';
            } else {
                element.classList.remove('met');
                icon.textContent = '○';
            }
        }

        // Swipe gestures
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        });

        document.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        function handleSwipe() {
            const currentSplash = document.querySelector('.splash-screen.active');
            if (!currentSplash || document.querySelector('.signup-screen.active')) return;

            if (touchEndX < touchStartX - 50) {
                nextScreen();
            }
            
            if (touchEndX > touchStartX + 50) {
                prevScreen();
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (document.querySelector('.signup-screen.active')) return;

            if (e.key === 'ArrowRight') {
                nextScreen();
            } else if (e.key === 'ArrowLeft') {
                prevScreen();
            }
        });
    </script>

    <?php wp_footer(); ?>
</body>
</html>

<?php
// Don't call get_footer()
?>