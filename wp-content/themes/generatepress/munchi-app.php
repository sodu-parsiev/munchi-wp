<?php
/**
 * Template Name: Munchi App
 * Description: One-page web app interface for Munchi (Tasks + Wallet)
 */

defined('ABSPATH') || exit;

// 🔐 Handle custom logout without WP confirm screen
if ( isset($_GET['munchi_logout']) && $_GET['munchi_logout'] === '1' ) {
    wp_logout();
    wp_safe_redirect( home_url('/welcome') );
    exit;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munchi! | Earn Free Food</title>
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
            overflow-x: hidden;
            padding-bottom: 70px;
        }
h1 {
    margin-bottom: unset !important;
}
        .container {
            max-width: 420px;
            margin: 0 auto;
            position: relative;
        }

        /* Header */
        .header {
            padding: 12px 16px 16px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .header-title {
            font-size: 24px;
            font-weight: 800;
            color: #1F2937;
            letter-spacing: -0.3px;
        }

        .referral-badge {
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            padding: 6px 16px;
            border-radius: 16px;
            color: white;
            font-weight: 700;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.25);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .referral-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(139, 92, 246, 0.35);
        }

        .referral-badge svg {
            width: 14px;
            height: 14px;
        }

        /* Progress Bar */
        .progress-wrapper {
            background: white;
            border-radius: 20px;
            padding: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 6px;
        }

        .progress-container {
            background: #E5E7EB;
            border-radius: 16px;
            height: 44px;
            position: relative;
            overflow: visible;
            padding: 3px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #10B981 0%, #34D399 100%);
            height: 100%;
            border-radius: 13px;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
            position: relative;
        }

        .progress-icon {
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.15);
            font-size: 24px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .progress-icon:hover {
            transform: translateY(-50%) scale(1.1);
        }

        .progress-icon.wiggle {
            animation: wiggle 0.4s ease;
        }

        @keyframes wiggle {
            0%, 100% { transform: translateY(-50%) rotate(0deg); }
            25% { transform: translateY(-50%) rotate(-10deg); }
            75% { transform: translateY(-50%) rotate(10deg); }
        }

        .points-display {
            text-align: center;
            margin-top: 10px;
        }

        .points-badge {
            background: rgba(139, 92, 246, 0.08);
            display: inline-block;
            padding: 6px 20px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 800;
            color: #8B5CF6;
        }

        /* Content */
        .content {
            padding: 0 16px;
        }

        /* Delivery Apps */
        .delivery-section {
            background: white;
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .section-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-icon svg {
            width: 16px;
            height: 16px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: #1F2937;
        }

        .apps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
.app-card {
    background: #F9FAFB;
    padding: 12px 6px;
    border-radius: 14px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 90px;
    
    /* Center everything */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    /* Prevent stretch weirdness */
    flex-shrink: 0;
}

.app-card:hover {
    transform: translateY(-2px);
    background: #F3F4F6;
}
/* The icon wrapper */
.app-icon {
    width: 62px;
    height: 62px;
    border-radius: 18px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: visible !important;
    padding: 8px;
    margin-bottom: 6px;

    /* ensures centering inside card */
    flex-shrink: 0;
}

/* Logo itself */
.app-icon img {
    width: 100%;
    height: auto;
    max-height: 100%;
    object-fit: contain !important;
    border-radius: 0 !important;
}


        .app-icon svg {
            width: 20px;
            height: 20px;
        }
/* Name */
.app-name {
    font-weight: 700;
    color: #1F2937;
    font-size: 11px;
    text-align: center;

    /* keeps name centered perfectly */
    width: 100%;
}

        /* Tasks */
        .tasks-header {
            font-size: 20px;
            font-weight: 800;
            color: #1F2937;
            margin: 0 0 4px 0;
            letter-spacing: -0.3px;
        }

        .tasks-subtitle {
            font-size: 13px;
            color: #9CA3AF;
            margin: 0 0 12px 0;
            font-weight: 500;
        }

        .sort-buttons {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .sort-btn {
            padding: 8px 18px;
            background: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            color: #6B7280;
            cursor: pointer;
            font-size: 13px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .sort-btn.active {
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.25);
        }

        .task-card {
            background: white;
            padding: 14px;
            border-radius: 16px;
            margin-bottom: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .task-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .task-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .task-icon svg {
            width: 22px;
            height: 22px;
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-weight: 800;
            color: #1F2937;
            font-size: 14px;
            margin-bottom: 2px;
            letter-spacing: -0.2px;
        }

        .task-subtitle {
            font-size: 12px;
            color: #9CA3AF;
            font-weight: 500;
        }

        .task-tag {
            background: linear-gradient(135deg, #F59E0B 0%, #F97316 100%);
            color: white;
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.25);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .task-tag svg {
            width: 12px;
            height: 12px;
        }

        .task-button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.25);
            transition: all 0.2s ease;
        }

        .task-button:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(139, 92, 246, 0.3);
        }

        .task-button:disabled {
            background: #E5E7EB;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Wallet */
        .wallet-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 16px;
        }

        .wallet-title {
            font-size: 20px;
            font-weight: 800;
            color: #1F2937;
            margin-bottom: 16px;
        }

        .wallet-points {
            text-align: center;
        }

        .wallet-points-value {
            font-size: 48px;
            font-weight: 800;
            color: #8B5CF6;
            margin-bottom: 6px;
        }

        .wallet-points-label {
            font-size: 14px;
            color: #9CA3AF;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .wallet-menu {
            margin-top: 0;
        }

        .wallet-menu-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: white;
            border-radius: 14px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .wallet-menu-item:hover {
            background: #F9FAFB;
            transform: translateX(4px);
        }

        .wallet-menu-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .wallet-menu-icon svg {
            width: 22px;
            height: 22px;
        }

        .wallet-menu-content {
            flex: 1;
        }

        .wallet-menu-title {
            font-weight: 700;
            color: #1F2937;
            font-size: 15px;
            margin-bottom: 2px;
        }

        .wallet-menu-subtitle {
            font-size: 12px;
            color: #9CA3AF;
            font-weight: 500;
        }

        .wallet-menu-arrow {
            width: 20px;
            height: 20px;
            color: #9CA3AF;
        }

        .wallet-menu-item.highlight {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%);
            border: 2px solid #8B5CF6;
        }

        .wallet-menu-item.highlight .wallet-menu-title {
            color: #8B5CF6;
        }

        .wallet-menu-item.danger:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .wallet-menu-item.danger .wallet-menu-title {
            color: #EF4444;
        }

        .redeem-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .redeem-button svg {
            width: 18px;
            height: 18px;
        }

        .redeem-button.active {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
        }

        .redeem-button.active:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 12px rgba(16, 185, 129, 0.4);
        }

        .redeem-button.inactive {
            background: #E5E7EB;
            color: white;
            cursor: not-allowed;
        }

        /* Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            max-width: 420px;
            width: 100%;
            background: white;
            border-radius: 20px 20px 0 0;
            padding: 12px 16px;
            display: flex;
            justify-content: space-around;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.06);
        }

        .nav-btn {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            background: none;
            border: none;
            cursor: pointer;
            color: #9CA3AF;
            transition: all 0.2s ease;
        }

        .nav-btn.active {
            color: #10B981;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 700;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
            animation: fadeIn 0.2s ease;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            background: white;
            padding: 28px 24px;
            border-radius: 24px;
            max-width: 360px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-icon svg {
            width: 32px;
            height: 32px;
        }

        .modal-title {
            font-size: 22px;
            font-weight: 800;
            color: #1F2937;
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .modal-subtitle {
            font-size: 14px;
            color: #6B7280;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .modal-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .modal-button svg {
            width: 18px;
            height: 18px;
        }

        .modal-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(139, 92, 246, 0.4);
        }

        /* Referral Modal */
        .referral-code-box {
            background: #F9FAFB;
            padding: 16px;
            border-radius: 14px;
            margin: 20px 0;
            border: 2px dashed #8B5CF6;
        }

        .referral-code-label {
            font-size: 12px;
            font-weight: 600;
            color: #6B7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .referral-code {
            font-size: 20px;
            font-weight: 800;
            color: #8B5CF6;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        .referral-link-box {
            background: #F9FAFB;
            padding: 12px;
            border-radius: 12px;
            margin: 16px 0;
            word-break: break-all;
        }

        .referral-link {
            font-size: 13px;
            color: #3B82F6;
            font-weight: 600;
        }

        .share-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
        }

        .share-button svg {
            width: 20px;
            height: 20px;
        }

        .share-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.4);
        }

        /* Redeem Modal */
        .redeem-modal {
            max-width: 380px;
        }

        .redeem-section {
            margin-bottom: 20px;
            text-align: left;
        }

        .redeem-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #6B7280;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .redeem-apps-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .redeem-app-card {
            background: #F9FAFB;
            padding: 12px;
            border-radius: 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .redeem-app-card:hover {
            background: #F3F4F6;
        }

        .redeem-app-card.selected {
            background: rgba(139, 92, 246, 0.1);
            border-color: #8B5CF6;
        }

        .redeem-app-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .redeem-app-icon svg {
            width: 22px;
            height: 22px;
        }

        .redeem-app-name {
            font-weight: 700;
            color: #1F2937;
            font-size: 13px;
        }

        .amount-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .amount-btn {
            padding: 12px;
            background: #F9FAFB;
            border: 2px solid transparent;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            color: #1F2937;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .amount-btn:hover {
            background: #F3F4F6;
        }

        .amount-btn.selected {
            background: rgba(139, 92, 246, 0.1);
            border-color: #8B5CF6;
            color: #8B5CF6;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-btn-secondary {
            flex: 1;
            padding: 12px;
            background: #F3F4F6;
            color: #6B7280;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-btn-secondary:hover {
            background: #E5E7EB;
        }

        .modal-btn-primary {
            flex: 2;
            padding: 12px;
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
        }

        .modal-btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.4);
        }

        .modal-btn-primary:disabled {
            background: #E5E7EB;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Confetti */
        .confetti {
            position: fixed;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 2000;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }

        @keyframes confettiFall {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }

        .hidden {
            display: none !important;
        }

        .apps-scroll {
    display: flex;
    overflow-x: auto;
    gap: 12px;
    padding-bottom: 6px;
    scroll-snap-type: x mandatory;
}

.apps-scroll .app-card {
    min-width: 90px;
    scroll-snap-align: start;
}

.modal-icon-app {
    width: 60px;
  height: 60px;
  margin: 0 auto 16px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-points-button {
    width: 100%;
  padding: 12px;
  background: white;
  color: #733CD2;
  border: none;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

/* Horizontal scroll wrapper */
.redeem-scroll-x {
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    padding-bottom: 6px;
    -webkit-overflow-scrolling: touch;
}

/* Make children display inline so they scroll horizontally */
.redeem-scroll-x .redeem-apps-grid,
.redeem-scroll-x .amount-grid {
    display: inline-flex;
    gap: 10px;
}

/* Optional: smooth scrollbar style */
.redeem-scroll-x::-webkit-scrollbar {
    height: 6px;
}
.redeem-scroll-x::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}



    </style>










</head>
<body <?php body_class(); ?>>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
<div style="display: flex; align-items: center; gap: 8px;">
    <img src="https://munchiapp.co/wp-content/uploads/2025/12/munchi-logo-png-e1764778609967.png" 
         alt="Munchi" 
         style="height: 25px; width: auto; display: block;">

</div>

<div class="referral-badge" onclick="showRedeemModal()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
        <path d="M16 3H5a3 3 0 0 0-3 3v1h20V6a3 3 0 0 0-3-3z"/>
        <path d="M18 12h.01"/>
    </svg>
    <span>Redeem</span>
</div>


            </div>







<?php
// --- CONFIG ---
$milestones = [1000, 1500, 2000, 2500, 3000, 4000, 5000, 10000]; 

$points = 0;

// Get wallet (TeraWallet) balance safely
if ( function_exists('woo_wallet') && is_user_logged_in() ) {
    try {
        $raw_balance = woo_wallet()->wallet->get_wallet_balance( get_current_user_id() );

        // Remove € symbol, commas, whitespace etc.
        $numeric_balance = floatval( preg_replace('/[^0-9.]/', '', $raw_balance) );

        // Convert EUR → points
        $points = max(0, (int) round($numeric_balance * 100));

    } catch (Throwable $e) {
        $points = 0;
    }
}

// Determine next milestone
$next_milestone = null;
foreach ($milestones as $m) {
    if ($points < $m) {
        $next_milestone = $m;
        break;
    }
}

// If all milestones passed → stay at last
if ($next_milestone === null) {
    $next_milestone = end($milestones);
}

// Progress % toward the NEXT milestone (important!)
$progress_percent = min( ($points / $next_milestone) * 100, 100 );

// Build milestone unlock status for JS
$milestone_status = [];
foreach ($milestones as $m) {
    $milestone_status[] = [
        "value" => $m,
        "unlocked" => $points >= $m
    ];
}
?>



<!-- Progress Bar -->
<div class="progress-wrapper">
    <div class="progress-container">
        <div class="progress-bar"
             id="progressBar"
             style="width: <?php echo esc_attr($progress_percent); ?>%;">
            <div class="progress-icon" id="progressIcon" onclick="showProgressModal()">
                🍔
            </div>
        </div>
    </div>
</div>

<!-- Points Display -->
<div class="points-display">
    <div class="points-badge">
        <span id="pointsText">
            <?php echo esc_html($points); ?> / <?php echo esc_html($next_milestone); ?> points
        </span>
    </div>
</div>

<!-- Inject PHP→JS -->
<script>
    let points = <?php echo (int) $points; ?>;
    let nextMilestone = <?php echo (int) $next_milestone; ?>;

    // Milestones w/ unlocked = true/false
    let milestoneStatus = <?php echo json_encode($milestone_status); ?>;

    /*
        Example milestoneStatus array:
        [
            { value: 100, unlocked: true },
            { value: 250, unlocked: false },
            { value: 500, unlocked: false }
        ]
    */
</script>




        </div>

        <!-- Content -->
        <div class="content">
            <!-- Tasks Tab -->
            <div id="tasksTab">
<!-- Delivery Apps (Dynamic) -->
<div class="delivery-section">
    <div class="section-header">
        <div class="section-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <rect x="3" y="8" width="18" height="12" rx="2"/>
                <path d="M12 8v-4l3 4h-6l3-4z"/>
            </svg>
        </div>
        <h2 class="section-title">Get Food From</h2>
    </div>

<?php
// Detect user country using WooCommerce geolocation
$geo  = WC_Geolocation::geolocate_ip();
$cat  = strtolower( $geo['country'] );   

// fallback
if ( empty( $cat ) ) {
    $cat = 'se';
}

// Query both country category + Worldwide
$q = new WP_Query([
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'tax_query'      => [
        'relation' => 'OR',
        [
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $cat,
        ],
        [
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => 'worldwide',
        ]
    ]
]);

$all_products_json = [];
$seen_ids = []; // to avoid duplicates
?>

<?php if ( $q->have_posts() ): ?>

<div class="apps-scroll">
    <div class="apps-grid">

<?php while ($q->have_posts()): $q->the_post(); 
    global $product;

    $pid = get_the_ID();

    // Prevent duplicates (product appearing in both categories)
    if ( isset( $seen_ids[$pid] ) ) {
        continue;
    }
    $seen_ids[$pid] = true;

    $title = get_the_title();
    $img   = get_the_post_thumbnail_url($pid, 'medium') ?: wc_placeholder_img_src();
    $desc  = wp_strip_all_tags($product->get_short_description());

    // Build variations
    $variations = [];
    if ($product->is_type('variable')) {
        foreach ($product->get_available_variations() as $v) {
            $variation_price = floatval($v['display_price']);
            $variation_name = '';
            foreach ($v['attributes'] as $att_key => $att_val) {
                $variation_name = $att_val;
            }

            $variations[] = [
                'id'    => $v['variation_id'],
                'name'  => $variation_name,
                'price' => $variation_price
            ];
        }
    }

    // Push product to JS
    $all_products_json[] = [
        'id'         => $pid,
        'name'       => $title,
        'image'      => $img,
        'desc'       => $desc,
        'variations' => $variations
    ];
?>

    <div class="app-card" data-product-id="<?php echo $pid; ?>">
        <div class="app-icon">
            <img src="<?php echo esc_url($img); ?>" style="object-fit:contain;">
        </div>
        <div class="app-name"><?php echo esc_html($title); ?></div>
    </div>

<?php endwhile; wp_reset_postdata(); ?>

    </div>
</div>

<?php else: ?>

<p style="padding: 10px 0; text-align:center; color:#555;">
    No apps available for your region.
</p>

<?php endif; ?>

</div><!-- /.delivery-section -->

<script>
window.deliveryProducts = <?php echo json_encode($all_products_json); ?>;
</script>




                <!-- Tasks -->
                <div>
                    <h2 class="tasks-header">Complete Tasks</h2>
                    <p class="tasks-subtitle">Earn points for free food!</p>

                    <!-- Sort Buttons -->
                    <div class="sort-buttons">
                        <button class="sort-btn active" data-sort="Best">Best</button>
                        <button class="sort-btn" data-sort="Easy">Easy</button>
                        <button class="sort-btn" data-sort="Hot">Hot</button>
                    </div>

                    <!-- Task Cards -->
                    <div id="tasksList"></div>
                </div>
            </div>

            <!-- Wallet Tab -->
            <div id="walletTab" class="hidden">
                <div class="wallet-card">
                    <h2 class="wallet-title">Your Wallet</h2>
                    <div class="wallet-points">
                        <div class="wallet-points-value" id="walletPoints">50</div>
                        <div class="wallet-points-label">Total Points</div>
                        <button id="redeemButton" class="redeem-button inactive">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                            <span>50 points to go</span>
                        </button>
                    </div>
                </div>

                <!-- Wallet Menu - Separate Container -->
                <div class="wallet-menu">
                    <div class="wallet-menu-item highlight" onclick="showReferralModal()">
                        <div class="wallet-menu-icon" style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                                <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                                <circle cx="8.5" cy="7" r="4"/>
                                <path d="M20 8v6M23 11h-6"/>
                            </svg>
                        </div>
                        <div class="wallet-menu-content">
                            <div class="wallet-menu-title">Invite A Friend!</div>
                            <div class="wallet-menu-subtitle">Earn 50 points per referral</div>
                        </div>
                        <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </div>

<div class="wallet-menu-item" onclick="showCouponsModal()">
    <div class="wallet-menu-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #F97316 100%);">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
            <circle cx="12" cy="10" r="3"/>
        </svg>
    </div>
    <div class="wallet-menu-content">
        <div class="wallet-menu-title">Coupons</div>
        <div class="wallet-menu-subtitle">View unlocked discount codes</div>
    </div>
    <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 18l6-6-6-6"/>
    </svg>
</div>


                    <div class="wallet-menu-item" onclick="showGuideModal()">

                        <div class="wallet-menu-icon" style="background: #3B82F6;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3"/>
                                <path d="M12 17h.01"/>
                            </svg>
                        </div>
                        <div class="wallet-menu-content">
                            <div class="wallet-menu-title">Guide</div>
                            <div class="wallet-menu-subtitle">How to earn points</div>
                        </div>
                        <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </div>

                    <div class="wallet-menu-item" onclick="showSupportModal()">

                        <div class="wallet-menu-icon" style="background: #10B981;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                            </svg>
                        </div>
                        <div class="wallet-menu-content">
                            <div class="wallet-menu-title">Support</div>
                            <div class="wallet-menu-subtitle">Get help & contact us</div>
                        </div>
                        <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </div>

<div class="wallet-menu-item" onclick="showTermsModal()">
    <div class="wallet-menu-icon" style="background: #F59E0B;">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <path d="M14 2v6h6"/>
            <path d="M16 13H8"/>
            <path d="M16 17H8"/>
            <path d="M10 9H8"/>
        </svg>
    </div>
    <div class="wallet-menu-content">
        <div class="wallet-menu-title">Terms</div>
        <div class="wallet-menu-subtitle">Terms & Privacy Policy</div>
    </div>
    <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 18l6-6-6-6"/>
    </svg>
</div>


<div class="wallet-menu-item danger" onclick="openLogoutModal()">
    <div class="wallet-menu-icon" style="background: #EF4444;">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
            <path d="M16 17l5-5-5-5"/>
            <path d="M21 12H9"/>
        </svg>
    </div>
    <div class="wallet-menu-content">
        <div class="wallet-menu-title">Sign Out</div>
        <div class="wallet-menu-subtitle">Logout from your account</div>
    </div>
    <svg class="wallet-menu-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 18l6-6-6-6"/>
    </svg>
</div>


                </div>
            </div>
        </div>
<br><br><br>
        <!-- Bottom Navigation -->
        <div class="bottom-nav">
            <button class="nav-btn active" data-tab="tasks">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M9 6h11M9 12h11M9 18h11M5 6h.01M5 12h.01M5 18h.01"/>
                    </svg>
                </div>
                <div class="nav-label">Tasks</div>
            </button>
            <button class="nav-btn" data-tab="wallet">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <path d="M16 9h2a2 2 0 012 2v2a2 2 0 01-2 2h-2"/>
                    </svg>
                </div>
                <div class="nav-label">Wallet</div>
            </button>
        </div>
    </div>

    <!-- Terms Modal -->
<div class="modal-overlay" id="termsModalOverlay">
    <div class="modal" style="max-height:80vh;overflow-y:auto;text-align:left;">
        
        <div class="modal-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #F97316 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                <path d="M14 2v6h6"/>
            </svg>
        </div>

        <h2 class="modal-title">Terms & Privacy</h2>
        <p class="modal-subtitle">Please read the following information:</p>

        <div id="termsContent" style="
            background:#F9FAFB;
            border-radius:14px;
            padding:16px;
            color:#1F2937;
            font-size:14px;
            line-height:1.5;
            max-height:50vh;
            overflow-y:auto;
        ">
            Loading...
        </div>

        <button class="modal-button" onclick="closeTermsModal()">
            Close
        </button>
    </div>
</div>


    <!-- Guide Modal -->
<div class="modal-overlay" id="guideModalOverlay">
    <div class="modal">
        <div class="modal-icon" style="background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <path d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 7H20M4 12h16"/>
            </svg>
        </div>

        <h2 class="modal-title">How to Earn Points</h2>
        <p class="modal-subtitle">Your simple guide to getting free food</p>

        <div style="
            background:#F9FAFB;
            padding:16px;
            border-radius:14px;
            text-align:left;
            font-size:14px;
            color:#374151;
            line-height:1.55;
            max-height:260px;
            overflow-y:auto;
            border:1px solid #E5E7EB;
        ">
            <p><strong>1. Complete Tasks</strong><br>
            Install apps, try demos, answer questions, or complete simple actions.</p>

            <p><strong>2. Earn Munch Points</strong><br>
            Each task gives points. 100 points = €1 food value.</p>

            <p><strong>3. Level Up</strong><br>
            Unlock milestones at 1000, 1500, 2000, 2500, and more.</p>

            <p><strong>4. Redeem Gift Cards</strong><br>
            Exchange your points for real Foodora, Wolt, Uber Eats, and Bolt Food (and others) gift cards.</p>

            <p><strong>5. Get Personal Coupons</strong><br>
            After redemption, we process your order and display your code once completed.</p>

            <p><strong>6. Invite Friends</strong><br>
            Earn 50 points for every friend that joins using your code.</p>
        </div>

        <button class="modal-button" onclick="closeGuideModal()">
            Close
        </button>
    </div>
</div>

<!-- Support Modal -->
<div class="modal-overlay" id="supportModalOverlay">
    <div class="modal">
        <div class="modal-icon" style="background: linear-gradient(135deg,#10B981 0%,#059669 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
            </svg>
        </div>

        <h2 class="modal-title">Need Help?</h2>
        <p class="modal-subtitle">We're here for you! Contact our support team:</p>

        <?php 
            $domain = parse_url(home_url(), PHP_URL_HOST);
            $email  = 'contact@' . $domain;
        ?>

        <a href="mailto:<?php echo $email; ?>" style="
            display:block;
            background:#F9FAFB;
            padding:16px;
            border-radius:14px;
            text-align:center;
            font-size:16px;
            font-weight:800;
            color:#10B981;
            border:2px dashed #10B981;
            margin-bottom:20px;
            text-decoration:none;
        ">
            <?php echo $email; ?>
        </a>

        <button class="modal-button" onclick="closeSupportModal()">
            Close
        </button>
    </div>
</div>



<!-- Logout Confirmation Modal -->
<div class="modal-overlay" id="logoutModalOverlay">
    <div class="modal">
        <div class="modal-icon" style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                <path d="M16 17l5-5-5-5"/>
                <path d="M21 12H9"/>
            </svg>
        </div>

        <h2 class="modal-title">Sign Out?</h2>
        <p class="modal-subtitle">Are you sure you want to log out?</p>

        <div class="modal-actions" style="display:flex;gap:10px;margin-top:20px;">
            <button class="modal-btn-secondary" onclick="closeLogoutModal()">
                Cancel
            </button>

            <button class="modal-btn-primary" onclick="confirmLogout()">
                Sign Out
            </button>
        </div>
    </div>
</div>



    <!-- Standard Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-icon" id="modalIcon">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                    <path d="M4 12h16M4 12c0-2.2 1.8-4 4-4h8c2.2 0 4 1.8 4 4M4 12v4c0 2.2 1.8 4 4 4h8c2.2 0 4-1.8 4-4v-4M8 8V6M12 8V6M16 8V6"/>
                </svg>
            </div>
            <h2 class="modal-title" id="modalTitle">You got 50 points!</h2>
            <p class="modal-subtitle" id="modalSubtitle">50 more points to unlock your €10 gift card!</p>
            <button class="modal-button" onclick="closeModal()">
                <span>Got it!</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
                </svg>
            </button>
        </div>
    </div>


<!-- Coupons Modal -->
<div class="modal-overlay" id="couponsModalOverlay">
    <div class="modal">
        <div class="modal-icon" style="background: linear-gradient(135deg,#F59E0B 0%,#F97316 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
        </div>

        <h2 class="modal-title">Your Coupons</h2>
        <p class="modal-subtitle">Unlocked rewards and discount codes</p>

        <?php
        // ---------------------------------------------------------
        // GET ALL ORDERS FOR THIS USER (processing + completed)
        // ---------------------------------------------------------
        $user_id = get_current_user_id();
        $orders = wc_get_orders([
            'limit'       => -1,
            'customer_id' => $user_id,
            'orderby'     => 'date',
            'order'       => 'DESC',
            'status'      => ['processing', 'completed'],
        ]);

        $coupon_items = [];

        foreach ($orders as $order) {

            $order_id = $order->get_id();
            $status   = $order->get_status();

            // Get WooCommerce "Custom Field" called 'code'
            $gift_code = $order->get_meta('code', true);

            foreach ($order->get_items() as $item) {
                $coupon_items[] = [
                    'order_id' => $order_id,
                    'status'   => $status,
                    'product'  => $item->get_name(),
                    'code'     => $gift_code,
                ];
            }
        }
        ?>

        <div id="couponList" style="
            background:#F9FAFB;
            border-radius:14px;
            padding:14px;
            text-align:left;
            font-size:14px;
            color:#1F2937;
            font-weight:600;
            max-height:260px;
            overflow-y:auto;">

            <?php if (empty($coupon_items)): ?>

                <div style="color:#6B7280;font-size:13px;text-align:center;">
                    No coupons unlocked yet.
                </div>

            <?php else: ?>

                <?php foreach ($coupon_items as $c): ?>
                <div style="margin-bottom:12px;padding:12px;background:white;border-radius:12px;border:1px solid #E5E7EB;">

                    <div style="font-size:13px;color:#6B7280;margin-bottom:4px;">
                        Order #<?php echo $c['order_id']; ?>
                    </div>

                    <div style="font-weight:700;font-size:15px;margin-bottom:6px;">
                        <?php echo esc_html($c['product']); ?>
                    </div>

                    <?php if ($c['status'] === 'processing'): ?>

                        <div style="color:#F59E0B;font-size:14px;font-weight:700;">
                            Pending…
                        </div>

                    <?php elseif ($c['status'] === 'completed'): ?>

                        <div style="color:#10B981;font-size:14px;font-weight:700;">
                            Redeemed
                        </div>

                        <div style="margin-top:6px;display:flex;align-items:center;gap:8px;">
                            <div style="color:#1F2937;font-size:16px;font-weight:800;">
                                <?php echo $c['code'] ? esc_html($c['code']) : 'No code found'; ?>
                            </div>

                            <?php if ( ! empty( $c['code'] ) ) : ?>
                                <button
                                    type="button"
                                    onclick="copyCouponCode(this, '<?php echo esc_js($c['code']); ?>')"
                                    style="
                                        border:none;
                                        background:#EEF2FF;
                                        border-radius:999px;
                                        padding:6px;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        cursor:pointer;
                                    "
                                    aria-label="Copy code"
                                >
                                    <!-- Clipboard SVG -->
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#4F46E5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="3" width="13" height="18" rx="2" ry="2"></rect>
                                        <path d="M5 7H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1"></path>
                                    </svg>
                                </button>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>

                        <div style="color:#6B7280;font-size:13px;">
                            Status: <?php echo esc_html($c['status']); ?>
                        </div>

                    <?php endif; ?>

                </div>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <button class="modal-button" onclick="closeCouponsModal()">
            Close
        </button>
    </div>
</div>

<script>
function copyCouponCode(btn, code) {
    if (!code) return;

    const doFeedback = () => {
        const originalHTML = btn.innerHTML;
        btn.innerHTML = `
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#16A34A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6L9 17l-5-5"></path>
            </svg>
        `;
        setTimeout(() => {
            btn.innerHTML = originalHTML;
        }, 1200);
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(doFeedback).catch(() => {
            // Fallback if clipboard API fails
            const ta = document.createElement('textarea');
            ta.value = code;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            doFeedback();
        });
    } else {
        // Legacy fallback
        const ta = document.createElement('textarea');
        ta.value = code;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        doFeedback();
    }
}
</script>



<script>
function showCouponsModal() {
    document.getElementById("couponsModalOverlay").classList.add("show");
}
function closeCouponsModal() {
    document.getElementById("couponsModalOverlay").classList.remove("show");
}
</script>




<!-- Food App Modal -->
<div class="modal-overlay" id="foodAppModalOverlay">
    <div class="modal" id="foodAppModal">
        
        <!-- Dynamic Icon -->
        <div class="modal-icon-app" id="foodAppModalIcon">
            <!-- Logo injected here -->
        </div>

        <!-- Dynamic Title -->
        <h2 class="modal-title" id="foodAppModalTitle">Food App</h2>

        <!-- Dynamic Subtitle -->
        <p class="modal-subtitle" id="foodAppModalSubtitle">
            Available in your country
        </p>

        <!-- Product Description -->
        <p class="modal-subtitle" id="foodAppModalDescription" style="margin-top:-10px;">
            <!-- Injected -->
        </p>

        <!-- Variations -->
        <div id="foodAppVariations"></div>

        <!-- Close Button -->
        <button class="modal-button" onclick="closeFoodAppModal()">
            <span>Close</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
            </svg>
        </button>

    </div>
</div>


    <!-- Referral Modal -->
    <div class="modal-overlay" id="referralModalOverlay">
        <div class="modal">
            <div class="modal-icon" style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                    <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <path d="M20 8v6M23 11h-6"/>
                </svg>
            </div>
            <h2 class="modal-title">Invite Friends!</h2>
            <p class="modal-subtitle">Share your referral code and earn 50 points for each friend who joins</p>

            <div class="referral-code-box">
                <div class="referral-code-label">Your Referral Code</div>
                <div class="referral-code">COMINGSOON</div>
            </div>

            <div class="referral-link-box">
                <div class="referral-link" id="referralLink">https://coming.soon</div>
            </div>

            <button class="share-button" onclick="shareReferral()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="18" cy="5" r="3"/>
                    <circle cx="6" cy="12" r="3"/>
                    <circle cx="18" cy="19" r="3"/>
                    <path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/>
                </svg>
                <span>Share!</span>
            </button>
        </div>
    </div>

    <!-- Progress Modal -->
    <div class="modal-overlay" id="progressModalOverlay">
        <div class="modal">
            <div class="modal-icon" style="background: linear-gradient(135deg, #10B981 0%, #34D399 100%);">
                <span style="font-size: 36px;" id="progressModalEmoji">🍔</span>
            </div>
            <h2 class="modal-title">You have <span id="modalPointsValue" style="color: #8B5CF6;">50</span> Munch Points!</h2>
            <p class="modal-subtitle">Complete more tasks to earn Munch Points and get free food!</p>
            <button class="modal-button" onclick="closeProgressModal()" style="background: linear-gradient(135deg, #10B981 0%, #34D399 100%);">
                <span>Got it!</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
                </svg>
            </button>
        </div>
    </div>

<!-- Redeem Modal -->
<div class="modal-overlay" id="redeemModalOverlay">
    <div class="modal redeem-modal">
        <div class="modal-icon" style="background: linear-gradient(135deg, #10B981 0%, #34D399 100%);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                <rect x="3" y="8" width="18" height="12" rx="2"/>
                <path d="M12 8v-4l3 4h-6l3-4z"/>
            </svg>
        </div>

        <h2 class="modal-title">Redeem Gift Card</h2>
        <p class="modal-subtitle">Choose your delivery app and amount</p>

        <!-- Select App -->
        <div class="redeem-section">
            <div class="redeem-section-title">Select Delivery App</div>

            <div class="redeem-scroll-x">
                <div class="redeem-apps-grid" id="redeemAppsList"></div>
            </div>
        </div>

        <!-- Select Amount -->
        <div class="redeem-section">
            <div class="redeem-section-title">Select Amount</div>

            <div class="redeem-scroll-x">
                <div class="amount-grid" id="amountsList"></div>
            </div>
        </div>

        <!-- Actions -->
        <div class="modal-actions">
            <button class="modal-btn-secondary" onclick="closeRedeemModal()">Cancel</button>
            <button class="modal-btn-primary" id="confirmRedeemBtn" onclick="confirmRedeem()" disabled>
                Confirm Redeem
            </button>
        </div>
    </div>
</div>


    <script>
        // SVG Icons Library
        const icons = {
            phone: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>',
            document: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>',
            video: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M10 9l5 3-5 3z"/></svg>',
            question: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/></svg>',
            share: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/></svg>',
            game: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M6 11l4-4 4 4 4-4"/><rect x="2" y="5" width="20" height="14" rx="2"/></svg>',
            fire: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3-1 5-1 8 0 3 3 6 3 9-1 2-4 3-6 3s-5-1-6-3c0-3 3-6 3-9 0-3-2-5-1-8 1 1 3 2 4 4 1-2 3-3 4-4z"/></svg>',
            burger: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M4 12h16M4 12c0-2.2 1.8-4 4-4h8c2.2 0 4 1.8 4 4M4 12v4c0 2.2 1.8 4 4 4h8c2.2 0 4-1.8 4-4v-4"/></svg>',
            car: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><rect x="1" y="6" width="15" height="12" rx="2"/><path d="M16 8h2l3 3-3 3h-2"/><circle cx="6" cy="19" r="2"/><circle cx="12" cy="19" r="2"/></svg>',
            star: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M12 2l3 7h7l-5.5 4.5 2 7-6.5-5-6.5 5 2-7L2 9h7z"/></svg>',
            lightning: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>'
        };

        // Delivery apps data
        const deliveryApps = [
            { id: 'wolt', name: 'Wolt', icon: 'burger', color: '#8B5CF6' },
            { id: 'uber', name: 'Uber Eats', icon: 'car', color: '#EC4899' },
            { id: 'foodora', name: 'Foodora', icon: 'star', color: '#3B82F6' },
            { id: 'bolt', name: 'Bolt Food', icon: 'lightning', color: '#10B981' }
        ];

        const amounts = ['$10', '$15', '$20', '$25', '$30', '$50'];

        // Food emojis for progress icon rotation
        const foodEmojis = ['🍔', '🍗', '🍟', '🍕', '🌮', '🌯', '🍣', '🌭', '🍫', '🍱', '🍛', '🥡', '🧇'];
        let currentEmojiIndex = 0;

// App State (real wallet points from PHP)
let completedTasks = [];
let currentSort = 'Best';
let showIntroModal = false;
let selectedApp = null;
let selectedAmount = null;
// points is already defined via PHP injection


        const tasks = [
            { id: 1, title: 'Install MusicStream Pro', subtitle: 'Download and sign up', reward: 120, icon: 'phone', color: '#3B82F6', tag: 'HOT' },
            { id: 2, title: 'Demo', subtitle: 'Demo', reward: 80, icon: 'document', color: '#8B5CF6', tag: null },
            { id: 3, title: 'Demo', subtitle: 'Demo', reward: 40, icon: 'video', color: '#EC4899', tag: null },
            { id: 4, title: 'Demo', subtitle: 'Demo', reward: 50, icon: 'question', color: '#F59E0B', tag: null },
            { id: 5, title: 'Demo', subtitle: 'Demo', reward: 100, icon: 'share', color: '#10B981', tag: null },
            { id: 6, title: 'Demo', subtitle: 'Demo', reward: 60, icon: 'game', color: '#EF4444', tag: null }
        ];

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            renderTasks();
            updateProgress();
            
            // Start food emoji rotation
            setInterval(rotateFoodEmoji, 2500);
            
 
            // Sort button listeners
            document.querySelectorAll('.sort-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentSort = btn.dataset.sort;
                    renderTasks();
                });
            });

            // Nav button listeners
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    
                    const tab = btn.dataset.tab;
                    if (tab === 'tasks') {
                        document.getElementById('tasksTab').classList.remove('hidden');
                        document.getElementById('walletTab').classList.add('hidden');
                    } else {
                        document.getElementById('tasksTab').classList.add('hidden');
                        document.getElementById('walletTab').classList.remove('hidden');
                    }
                });
            });

document.getElementById('redeemButton').addEventListener('click', () => {
    if (points >= 1000) { // same threshold as your progress logic
        showRedeemModal();
    }
});

        });

        // Rotate food emoji
        function rotateFoodEmoji() {
            const iconElement = document.getElementById('progressIcon');
            iconElement.classList.add('wiggle');
            setTimeout(() => {
                currentEmojiIndex = (currentEmojiIndex + 1) % foodEmojis.length;
                iconElement.textContent = foodEmojis[currentEmojiIndex];
            }, 200);
            setTimeout(() => iconElement.classList.remove('wiggle'), 400);
        }

        // Show progress modal
        function showProgressModal() {
            document.getElementById('progressModalEmoji').textContent = document.getElementById('progressIcon').textContent;
            document.getElementById('modalPointsValue').textContent = points;
            document.getElementById('progressModalOverlay').classList.add('show');
        }

        // Close progress modal
        function closeProgressModal() {
            document.getElementById('progressModalOverlay').classList.remove('show');
        }

        // Render tasks
        function renderTasks() {
            const sortedTasks = [...tasks].sort((a, b) => {
                if (currentSort === 'Best') return b.reward - a.reward;
                if (currentSort === 'Easy') return a.reward - b.reward;
                return 0;
            });

            const tasksList = document.getElementById('tasksList');
            tasksList.innerHTML = sortedTasks.map(task => `
                <div class="task-card">
                    <div class="task-header">
                        <div class="task-icon" style="background: ${task.color};">
                            ${icons[task.icon]}
                        </div>
                        <div class="task-info">
                            <div class="task-title">${task.title}</div>
                            <div class="task-subtitle">${task.subtitle}</div>
                        </div>
                        ${task.tag ? `<div class="task-tag">${icons.fire} ${task.tag}</div>` : ''}
                    </div>
                    <button class="task-button" onclick="completeTask(${task.id})" ${completedTasks.includes(task.id) ? 'disabled' : ''}>
                        ${completedTasks.includes(task.id) ? '✓ Completed' : `Start • +${task.reward} pts`}
                    </button>
                </div>
            `).join('');
        }

        // Complete task
        function completeTask(taskId) {
            if (completedTasks.includes(taskId)) return;
            const task = tasks.find(t => t.id === taskId);
            completedTasks.push(taskId);
            points += task.reward;
            updateProgress();
            renderTasks();
            showModal('Task Completed!', `You earned ${task.reward} points!`, 'sparkles', true);
        }

        // Update progress
        function updateProgress() {

    // Use REAL milestone from PHP
    const progressPercent = Math.min((points / nextMilestone) * 100, 100);

    // Update progress bar width
    document.getElementById('progressBar').style.width = `${progressPercent}%`;

    // Update text
    document.getElementById('pointsText').textContent =
        `${points} / ${nextMilestone} points`;

    // Update wallet section
    document.getElementById('walletPoints').textContent = points;

    // Redeem button (unlocks at 1000 points)
    const redeemBtn = document.getElementById('redeemButton');

    if (points >= 1000) {
        redeemBtn.className = 'redeem-button active';
        redeemBtn.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <rect x="3" y="8" width="18" height="12" rx="2"/>
                <path d="M12 8v-4l3 4h-6l3-4z"/>
            </svg>
            <span>Redeem Gift Card</span>
        `;
    } else {
        redeemBtn.className = 'redeem-button inactive';
        redeemBtn.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
            <span>${1000 - points} points to go</span>
        `;
    }
}


        // Show referral modal
        function showReferralModal() {
            document.getElementById('referralModalOverlay').classList.add('show');
        }

        // Share referral
        function shareReferral() {
            const referralLink = document.getElementById('referralLink').textContent;
            const shareText = 'Join Munchi and earn free food! Use my referral code: MUNCHI2024';
            
            if (navigator.share) {
                navigator.share({
                    title: 'Join Munchi!',
                    text: shareText,
                    url: referralLink
                }).then(() => {
                    document.getElementById('referralModalOverlay').classList.remove('show');
                    showModal('Link Shared!', 'Thanks for sharing Munchi with your friends!', 'gift', true);
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(`${shareText}\n${referralLink}`).then(() => {
                    document.getElementById('referralModalOverlay').classList.remove('show');
                    showModal('Link Copied!', 'Referral link copied to clipboard!', 'gift', false);
                });
            }
        }

     // ------------------------------------------------------------------
// ------------------------------------------------------------------
// REDEEM MODAL – USES REAL PRODUCT DATA (apps + variations)
// ------------------------------------------------------------------

let selectedProduct   = null;  // full product {id, name, image, variations}
let selectedVariation = null;  // {id, name, price, pointsCost}

// products injected from PHP
const deliveryProducts = window.deliveryProducts || [];

// ------------------------------
// OPEN REDEEM MODAL
// ------------------------------
function showRedeemModal() {

    const appsList    = document.getElementById('redeemAppsList');
    const amountsList = document.getElementById('amountsList');
    const confirmBtn  = document.getElementById('confirmRedeemBtn');

    // reset state
    selectedProduct   = null;
    selectedVariation = null;
    appsList.innerHTML    = '';
    amountsList.innerHTML = '';
    confirmBtn.disabled   = true;
    confirmBtn.innerHTML  = 'Confirm Redeem';

    // build app cards from deliveryProducts
    deliveryProducts.forEach((app, index) => {
        appsList.innerHTML += `
            <div class="redeem-app-card"
                 data-index="${index}"
                 onclick="selectRedeemApp(${index}, this)">
                <div class="redeem-app-icon" style="background:#fff;">
                    <img src="${app.image}" style="border-radius:50%;object-fit:cover;">
                </div>
                <div class="redeem-app-name">${app.name}</div>
            </div>
        `;
    });

    document.getElementById('redeemModalOverlay').classList.add('show');
}

// ------------------------------
// SELECT APP
// ------------------------------
function selectRedeemApp(productIndex, el) {

    selectedProduct   = deliveryProducts[productIndex] || null;
    selectedVariation = null;

    // highlight selected card
    document.querySelectorAll('.redeem-app-card')
        .forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    const amountsList = document.getElementById('amountsList');
    amountsList.innerHTML = '';

    if (!selectedProduct || !selectedProduct.variations || !selectedProduct.variations.length) {
        amountsList.innerHTML = `
            <p style="font-size:13px;color:#6B7280;">
                No gift card values configured for this app yet.
            </p>
        `;
        updateRedeemConfirmButton();
        return;
    }

    // build amount buttons from variations
    selectedProduct.variations.forEach((v, index) => {
        const price      = parseFloat(v.price);
        const pointsCost = Math.round(price * 100); // 1 EUR = 100 pts

        amountsList.innerHTML += `
            <button class="amount-btn"
                    data-index="${index}"
                    onclick="selectRedeemAmount(${index}, this)">
                €${price} / ${pointsCost} pts
            </button>
        `;
    });

    updateRedeemConfirmButton();
}

// ------------------------------
// SELECT VARIATION
// ------------------------------
function selectRedeemAmount(variationIndex, el) {

    if (!selectedProduct || !selectedProduct.variations) return;

    const v = selectedProduct.variations[variationIndex];

    selectedVariation = {
        id:        v.id,                  // variation_id from PHP
        name:      v.name,
        price:     parseFloat(v.price),   // EUR
        pointsCost: Math.round(parseFloat(v.price) * 100),
    };

    document.querySelectorAll('.amount-btn')
        .forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');

    updateRedeemConfirmButton();
}

// ------------------------------
// ENABLE / DISABLE CONFIRM BUTTON
// ------------------------------
function updateRedeemConfirmButton() {
    const btn = document.getElementById('confirmRedeemBtn');

    if (!selectedProduct || !selectedVariation) {
        btn.disabled = true;
        btn.innerHTML = 'Confirm Redeem';
        return;
    }

    if (points < selectedVariation.pointsCost) {
        btn.disabled = true;
        btn.innerHTML = `Need ${selectedVariation.pointsCost - points} more points`;
        return;
    }

    btn.disabled = false;
    btn.innerHTML = 'Confirm Redeem';
}

// ------------------------------
// CONFIRM REDEEM → AJAX TO PHP
// ------------------------------
async function confirmRedeem() {
    if (!selectedProduct || !selectedVariation) return;

    const btn = document.getElementById('confirmRedeemBtn');
    btn.disabled = true;
    btn.innerText = 'Processing...';

    try {
        const response = await fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                action:       'munchi_redeem_giftcard',
                product_id:   selectedProduct.id,
                variation_id: selectedVariation.id,
                price:        selectedVariation.price,
            })
        });

        const res = await response.json();

        document.getElementById('redeemModalOverlay').classList.remove('show');

        if (res.success) {
            showModal(
                'Gift Card Redeemed!',
                'Your order #' + res.data.order_id + ' has been created. You will receive an email shortly.',
                'gift',
                true
            );

            // subtract used points from UI
            points = points - selectedVariation.pointsCost;
            if (points < 0) points = 0;
            updateProgress();

        } else {
            showModal('Error', res.data.msg || 'Something went wrong.', 'sparkles', false);
        }

    } catch (e) {
        document.getElementById('redeemModalOverlay').classList.remove('show');
        showModal('Error', 'Server error during redeem.', 'sparkles', false);
    } finally {
        btn.disabled = false;
        btn.innerText = 'Confirm Redeem';
    }
}

// ------------------------------
// CLOSE MODAL
// ------------------------------
function closeRedeemModal() {
    document.getElementById('redeemModalOverlay').classList.remove('show');
}


        // Close redeem modal
        function closeRedeemModal() {
            document.getElementById('redeemModalOverlay').classList.remove('show');
        }

        // Show modal
        function showModal(title, subtitle, iconType, showConfetti = false) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalSubtitle').textContent = subtitle;
            
            const modalIcon = document.getElementById('modalIcon');
            if (iconType === 'burger') {
                modalIcon.innerHTML = icons.burger;
            } else if (iconType === 'sparkles') {
                modalIcon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M12 3l2 7 7 2-7 2-2 7-2-7-7-2 7-2z"/><path d="M5 3l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/><path d="M19 17l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/></svg>';
            } else {
                modalIcon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M12 8v13"/><path d="M7 8c0-1.1.9-2 2-2h6c1.1 0 2 .9 2 2"/><path d="M9 6c0-1.1-.9-2-2-2s-2 .9-2 2 .9 2 2 2h6c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2"/></svg>';
            }
            
            document.getElementById('modalOverlay').classList.add('show');
            
            if (showConfetti) {
                createConfetti();
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('show');
            
            if (!showIntroModal) {
                showIntroModal = true;
                setTimeout(() => {
                    showModal('Get free food!', 'Complete tasks to earn points and redeem gift cards.', 'gift', false);
                }, 400);
            }
        }

        // Create confetti
        function createConfetti() {
            const colors = ['#10B981', '#8B5CF6', '#F59E0B', '#EC4899', '#3B82F6'];
            const container = document.body;
            
            for (let i = 0; i < 30; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animation = `confettiFall ${2 + Math.random()}s ease-out ${Math.random() * 0.3}s forwards`;
                container.appendChild(confetti);
                
                setTimeout(() => confetti.remove(), 3000);
            }
        }

        // Close modals on overlay click
        document.getElementById('modalOverlay').addEventListener('click', (e) => {
            if (e.target.id === 'modalOverlay') closeModal();
        });

        document.getElementById('referralModalOverlay').addEventListener('click', (e) => {
            if (e.target.id === 'referralModalOverlay') document.getElementById('referralModalOverlay').classList.remove('show');
        });

        document.getElementById('progressModalOverlay').addEventListener('click', (e) => {
            if (e.target.id === 'progressModalOverlay') closeProgressModal();
        });

        document.getElementById('redeemModalOverlay').addEventListener('click', (e) => {
            if (e.target.id === 'redeemModalOverlay') closeRedeemModal();
        });

document.addEventListener("DOMContentLoaded", () => {
    const appCards      = document.querySelectorAll(".app-card");
    const modalOverlay  = document.getElementById("foodAppModalOverlay");
    const iconEl        = document.getElementById("foodAppModalIcon");
    const titleEl       = document.getElementById("foodAppModalTitle");
    const subtitleEl    = document.getElementById("foodAppModalSubtitle");
    const descEl        = document.getElementById("foodAppModalDescription");
    const variationsEl  = document.getElementById("foodAppVariations");

    appCards.forEach(card => {
        card.addEventListener("click", () => {

            const productId = parseInt(card.dataset.productId, 10);
            const product = (window.deliveryProducts || []).find(
                p => parseInt(p.id, 10) === productId
            );

            if (!product) {
                console.warn("Product not found for id", productId);
                return;
            }

            iconEl.innerHTML =
                `<img src="${product.image}" style="border-radius:50%;object-fit:cover;">`;

            titleEl.textContent    = product.name;
            subtitleEl.textContent = "Available in your country";
            descEl.textContent     = product.desc || "";

            let html = "";

            if (product.variations && product.variations.length) {
                product.variations.forEach(v => {
                    const price  = parseFloat(v.price);
                    const points = Math.round(price * 100);

                    html += `
                        <div style="margin-bottom:8px;font-size:14px;font-weight:600;">
                            ${v.name} – €${price} / ${points} points
                        </div>
                    `;
                });
            } else {
                html = `
                    <p style="font-size:13px;color:#6B7280;">
                        No gift card values configured yet.
                    </p>
                `;
            }

            variationsEl.innerHTML = html;
            modalOverlay.classList.add("show");
        });
    });
});

function closeFoodAppModal() {
    document.getElementById("foodAppModalOverlay").classList.remove("show");
}



function showCouponsModal() {
    // No need to build HTML in JS anymore — PHP already injected the coupons.
    document.getElementById("couponsModalOverlay").classList.add("show");
}

function closeCouponsModal() {
    document.getElementById("couponsModalOverlay").classList.remove("show");
}

function openLogoutModal() {
    document.getElementById("logoutModalOverlay").classList.add("show");
}

function closeLogoutModal() {
    document.getElementById("logoutModalOverlay").classList.remove("show");
}

function confirmLogout() {
    // 🔁 Call this same page with ?munchi_logout=1
    window.location.href = "<?php echo esc_url( add_query_arg(
        'munchi_logout',
        '1',
        get_permalink()
    ) ); ?>";
}

function showGuideModal() {
    document.getElementById('guideModalOverlay').classList.add('show');
}
function closeGuideModal() {
    document.getElementById('guideModalOverlay').classList.remove('show');
}

function showSupportModal() {
    document.getElementById('supportModalOverlay').classList.add('show');
}
function closeSupportModal() {
    document.getElementById('supportModalOverlay').classList.remove('show');
}


function showTermsModal() {
    const overlay = document.getElementById("termsModalOverlay");
    const content = document.getElementById("termsContent");

    content.innerHTML = "Loading...";

    // Fetch the Terms page HTML
    fetch("/terms")
        .then(res => res.text())
        .then(html => {
            // Create a DOM parser to extract content
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            // WordPress content lives inside .entry-content
            let main = doc.querySelector(".entry-content");

            // If theme uses different container, fallback
            if (!main) main = doc.querySelector(".post-content");
            if (!main) main = doc.body;

            content.innerHTML = main.innerHTML;
        })
        .catch(() => {
            content.innerHTML = "Unable to load terms right now.";
        });

    overlay.classList.add("show");
}

function closeTermsModal() {
    document.getElementById("termsModalOverlay").classList.remove("show");
}


    </script>

    <?php wp_footer(); ?>
</body>
</html>