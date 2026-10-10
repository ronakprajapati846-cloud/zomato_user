<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart & Checkout — Cravingo Bite Rush</title>
<?php
require_once __DIR__ . '/../cashfree/config.php';
?>
    <!-- Cashfree JS SDK v3 -->
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    <link rel="stylesheet" href="zomato-common.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* =========================================================
           CRAVINGO CART & CHECKOUT — ULTRA MODERN DESIGN SYSTEM
           ========================================================= */
        :root {
            --primary: #e23744;
            --primary-hover: #cb202d;
            --primary-light: #fff5f5;
            --primary-gradient: linear-gradient(135deg, #e23744 0%, #ff5252 100%);
            --accent-green: #10b981;
            --accent-green-light: #ecfdf5;
            --accent-green-border: #a7f3d0;
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --text-subtle: #94a3b8;
            --border-light: #e2e8f0;
            --border-focus: #e23744;
            --shadow-subtle: 0 2px 10px rgba(0, 0, 0, 0.04);
            --shadow-card: 0 4px 20px rgba(0, 0, 0, 0.06);
            --shadow-elevated: 0 12px 32px rgba(226, 55, 68, 0.18);
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ── NAVBAR ── */
        .zomato-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border-light);
            padding: 0 40px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(10px);
        }

        .zomato-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-badge {
            width: 44px;
            height: 44px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            box-shadow: 0 4px 14px rgba(226, 55, 68, 0.35);
            transition: var(--transition);
        }

        .zomato-logo:hover .logo-badge {
            transform: scale(1.05) rotate(-3deg);
        }

        .logo-text .brand-name {
            font-size: 22px;
            font-weight: 900;
            color: var(--primary);
            letter-spacing: -0.5px;
            display: block;
            line-height: 1;
        }

        .logo-text .brand-tag {
            font-size: 10px;
            font-weight: 800;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-link {
            color: var(--text-main);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .header-link:hover {
            color: var(--primary);
            background: var(--primary-light);
        }

        .header-btn {
            background: var(--primary-gradient);
            color: #ffffff !important;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(226, 55, 68, 0.3);
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
        }

        .header-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(226, 55, 68, 0.45);
        }

        /* ── PROGRESS STEPPER ── */
        .stepper-bar-wrap {
            background: #ffffff;
            border-bottom: 1px solid var(--border-light);
            padding: 16px 20px;
        }

        .stepper-container {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .step-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            background: #f1f5f9;
            transition: var(--transition);
        }

        .step-pill.active {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid rgba(226, 55, 68, 0.2);
        }

        .step-pill.completed {
            background: var(--accent-green-light);
            color: var(--accent-green);
            border: 1px solid var(--accent-green-border);
        }

        .step-pill-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 900;
            background: #cbd5e1;
            color: #ffffff;
        }

        .step-pill.active .step-pill-num {
            background: var(--primary);
        }

        .step-pill.completed .step-pill-num {
            background: var(--accent-green);
        }

        .step-arrow {
            color: #cbd5e1;
            font-size: 16px;
        }

        /* ── MAIN CART LAYOUT ── */
        .cart-container {
            max-width: 1150px;
            width: 100%;
            margin: 35px auto 70px;
            padding: 0 25px;
            display: grid;
            grid-template-columns: 1fr 390px;
            gap: 32px;
            align-items: start;
        }

        /* ── CARD SECTIONS ── */
        .cart-box {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 28px 30px;
            box-shadow: var(--shadow-card);
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .cart-box-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .cart-title {
            font-size: 19px;
            font-weight: 900;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-title-icon {
            font-size: 20px;
        }

        .cart-count-badge {
            background: var(--primary-light);
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 50px;
            border: 1px solid rgba(226, 55, 68, 0.2);
        }

        .btn-clear-cart {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-clear-cart:hover {
            color: var(--primary);
            background: var(--primary-light);
        }

        /* ── CART ITEMS LIST ── */
        .cart-items-wrapper {
            display: flex;
            flex-direction: column;
        }

        .cart-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 0;
            border-bottom: 1px solid #f1f5f9;
            gap: 16px;
            transition: var(--transition);
        }

        .cart-item-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .item-main-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            min-width: 0;
        }

        .item-thumb-box {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-light);
        }

        .item-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .item-thumb-emoji {
            font-size: 28px;
        }

        .item-details {
            flex: 1;
            min-width: 0;
        }

        .item-meta-tags {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .badge-diet {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .badge-diet.veg {
            border: 1.5px solid #24963f;
        }
        .badge-diet.veg::after {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #24963f;
        }

        .badge-diet.nonveg {
            border: 1.5px solid #e23744;
        }
        .badge-diet.nonveg::after {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #e23744;
        }

        .item-name {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-main);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .item-stall-info {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-right-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1.5px solid rgba(226, 55, 68, 0.25);
            border-radius: 10px;
            padding: 4px 8px;
            box-shadow: 0 2px 8px rgba(226, 55, 68, 0.08);
            transition: var(--transition);
        }

        .qty-controls:hover {
            border-color: var(--primary);
        }

        .qty-btn {
            background: none;
            border: none;
            color: var(--primary);
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: var(--transition);
        }

        .qty-btn:hover {
            background: var(--primary-light);
            transform: scale(1.1);
        }

        .qty-val {
            font-weight: 800;
            color: var(--text-main);
            font-size: 14px;
            min-width: 20px;
            text-align: center;
            user-select: none;
        }

        .item-price-total {
            font-size: 16px;
            font-weight: 900;
            color: var(--text-main);
            min-width: 72px;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .btn-item-delete {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 16px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .btn-item-delete:hover {
            color: var(--primary);
            background: var(--primary-light);
            transform: scale(1.1);
        }

        /* ── INSTRUCTIONS BOX ── */
        .instructions-box {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed var(--border-light);
        }

        .instructions-toggle-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
        }

        .instructions-toggle-label:hover {
            color: var(--primary);
        }

        .chip-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .chip-tag {
            background: #f1f5f9;
            border: 1px solid var(--border-light);
            border-radius: 50px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            transition: var(--transition);
        }

        .chip-tag:hover, .chip-tag.active {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(226, 55, 68, 0.3);
        }

        .instruction-input {
            width: 100%;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: 13px;
            outline: none;
            transition: var(--transition);
            resize: vertical;
            min-height: 40px;
        }

        .instruction-input:focus {
            border-color: var(--border-focus);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(226, 55, 68, 0.08);
        }

        /* ── DELIVERY ADDRESS FORM ── */
        .address-type-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .type-pill-btn {
            flex: 1;
            padding: 9px 12px;
            border: 1.5px solid var(--border-light);
            background: #f8fafc;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .type-pill-btn.active, .type-pill-btn:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-label span.req {
            color: var(--primary);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            background: #f8fafc;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            transition: var(--transition);
        }

        .form-input:focus {
            border-color: var(--border-focus);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(226, 55, 68, 0.08);
        }

        .gps-detect-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px dashed var(--border-light);
        }

        .btn-gps-detect {
            background: #f1f5f9;
            border: 1px solid var(--border-light);
            color: var(--text-main);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-gps-detect:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ── PAYMENT METHODS ── */
        .payment-options-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .payment-option-card {
            border: 1.5px solid var(--border-light);
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            transition: var(--transition);
            background: #ffffff;
        }

        .payment-option-card:hover {
            border-color: #cbd5e1;
            background: #fafafa;
        }

        .payment-option-card.selected {
            border-color: var(--primary);
            background: var(--primary-light);
            box-shadow: 0 2px 10px rgba(226, 55, 68, 0.08);
        }

        .payment-option-card input[type="radio"] {
            accent-color: var(--primary);
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .pay-icon-box {
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pay-details {
            flex: 1;
        }

        .pay-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-main);
        }

        .pay-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .pay-badge-tag {
            background: var(--accent-green-light);
            color: var(--accent-green);
            border: 1px solid var(--accent-green-border);
            padding: 3px 8px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
        }

        /* ── RIGHT COLUMN: SUMMARY CARD ── */
        .summary-card {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-card);
            position: sticky;
            top: 92px;
            height: fit-content;
            transition: var(--transition);
        }

        .summary-resto-banner {
            background: #f8fafc;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .resto-icon {
            font-size: 22px;
        }

        .resto-name {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-main);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .resto-delivery-time {
            font-size: 11px;
            color: var(--accent-green);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── COUPON SECTION ── */
        .coupon-section {
            background: #fafafa;
            border: 1.5px dashed var(--border-light);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 22px;
            transition: var(--transition);
        }

        .coupon-header {
            font-size: 13px;
            font-weight: 800;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
        }

        .coupon-input-group {
            display: flex;
            gap: 8px;
        }

        .coupon-input {
            flex: 1;
            padding: 10px 14px;
            background: #ffffff;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            outline: none;
            letter-spacing: 0.5px;
        }

        .coupon-input:focus {
            border-color: var(--primary);
        }

        .btn-apply-coupon {
            background: #ffffff;
            border: 1.5px solid var(--primary);
            color: var(--primary);
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-apply-coupon:hover {
            background: var(--primary);
            color: #ffffff;
        }

        .quick-coupon-pills {
            display: flex;
            gap: 6px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .quick-coupon-chip {
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            cursor: pointer;
            transition: var(--transition);
        }

        .quick-coupon-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .coupon-msg-box {
            font-size: 12px;
            font-weight: 700;
            margin-top: 8px;
            display: none;
            align-items: center;
            justify-content: space-between;
        }

        .coupon-msg-box.success {
            display: flex;
            color: var(--accent-green);
        }

        .coupon-msg-box.error {
            display: flex;
            color: var(--primary);
        }

        .btn-remove-coupon {
            background: none;
            border: none;
            color: #ef4444;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: underline;
        }

        /* ── BILL BREAKDOWN ── */
        .bill-rows-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .bill-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: var(--text-muted);
        }

        .bill-val {
            font-weight: 800;
            color: var(--text-main);
            font-variant-numeric: tabular-nums;
        }

        .free-delivery-badge {
            color: var(--accent-green);
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
cravingo-login.php
        .free-delivery-badge strike {
            color: #94a3b8;
            font-weight: 600;
            margin-right: 4px;
        }

        .discount-row {
            color: var(--accent-green);
        }

        .discount-row .bill-val {
            color: var(--accent-green);
        }

        .bill-divider {
            border: none;
            border-top: 2px dashed #e2e8f0;
            margin: 14px 0;
        }

        .bill-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 19px;
            font-weight: 900;
            color: var(--text-main);
        }

        .grand-price {
            font-size: 24px;
            color: var(--primary);
            font-variant-numeric: tabular-nums;
        }

        .savings-callout {
            background: var(--accent-green-light);
            border: 1px solid var(--accent-green-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 800;
            color: var(--accent-green);
            text-align: center;
            margin-top: 14px;
            display: none;
        }

        /* ── ORDER BUTTON ── */
        .btn-order-place {
            width: 100%;
            padding: 16px;
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 16px;
            font-weight: 900;
            margin-top: 18px;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(226, 55, 68, 0.35);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.3px;
        }

        .btn-order-place:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 26px rgba(226, 55, 68, 0.5);
        }

        .btn-order-place:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .trust-badges-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 700;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ── EMPTY CART VIEW ── */
        .empty-cart-container {
            text-align: center;
            padding: 60px 20px;
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px dashed var(--border-light);
        }

        .empty-cart-icon {
            font-size: 64px;
            margin-bottom: 16px;
            animation: bounce 2s infinite ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .empty-cart-title {
            font-size: 22px;
            font-weight: 900;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .empty-cart-desc {
            font-size: 14px;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto 22px;
            line-height: 1.5;
        }

        .btn-browse-menu {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: var(--primary-gradient);
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(226, 55, 68, 0.35);
            transition: var(--transition);
        }

        .btn-browse-menu:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(226, 55, 68, 0.5);
        }

        /* ── TOAST NOTIFICATIONS ── */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast-pop {
            background: #1e293b;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid var(--primary);
            pointer-events: auto;
            opacity: 0;
            transform: translateY(12px);
            transition: var(--transition);
        }

        .toast-pop.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast-pop.success {
            border-left-color: var(--accent-green);
        }

        .toast-pop.error {
            border-left-color: var(--primary);
        }

        /* ── ORDER SUCCESS MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .order-modal-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 460px;
            padding: 36px 30px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            animation: modalPop 0.3s ease-out;
        }

        @keyframes modalPop {
            from { transform: scale(0.92); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-anim-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--accent-green-light);
            color: var(--accent-green);
            font-size: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border: 2px solid var(--accent-green-border);
        }

        .modal-order-title {
            font-size: 22px;
            font-weight: 900;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .modal-order-sub {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .modal-order-summary-box {
            background: #f8fafc;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 16px;
            text-align: left;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .modal-detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .modal-detail-row:last-child {
            margin-bottom: 0;
            padding-top: 8px;
            border-top: 1px dashed var(--border-light);
            font-weight: 800;
            color: var(--text-main);
        }

        .btn-modal-action {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(226, 55, 68, 0.35);
            text-decoration: none;
            display: inline-block;
            transition: var(--transition);
        }

        .btn-modal-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226, 55, 68, 0.45);
        }

        /* ── FOOTER ── */
        .footer-modern {
            margin-top: auto;
            background: #0f172a;
            color: #94a3b8;
            padding: 24px 20px;
            border-top: 1px solid #1e293b;
        }

        .footer-bottom {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-secure-tag {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
            font-weight: 600;
        }

        /* ── RESPONSIVE DESIGN ── */
        @media (max-width: 992px) {
            .cart-container {
                grid-template-columns: 1fr;
                padding: 0 20px;
                gap: 24px;
            }

            .summary-card {
                position: static;
            }

            .zomato-header {
                padding: 0 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .zomato-header {
                padding: 0 16px;
                height: 64px;
            }

            .logo-text .brand-name {
                font-size: 19px;
            }

            .cart-container {
                margin: 20px auto 50px;
                padding: 0 14px;
            }

            .cart-box, .summary-card {
                padding: 20px 18px;
                border-radius: var(--radius-md);
            }

            .header-link:not(.header-btn) {
                display: none;
            }

            .cart-item-row {
                flex-wrap: wrap;
                gap: 12px;
            }

            .item-right-actions {
                width: 100%;
                justify-content: space-between;
                padding-top: 8px;
                border-top: 1px solid #f8fafc;
            }

            .stepper-bar-wrap {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Cart & Checkout</span>
        </div>
    </a>

    <div class="header-right">
        <a href="cravingo-index.php" class="header-link">🏠 Home</a>
        <a href="cravingo-order.php" class="header-link">🍕 Menu</a>
        <a href="cravingo-account.php" class="header-link">👤 My Orders</a>
        <a href="cravingo-order.php" class="header-btn">← Add Dishes</a>
    </div>
</nav>

<!-- STEPPER PROGRESS BAR -->
<div class="stepper-bar-wrap">
    <div class="stepper-container">
        <div class="step-pill completed">
            <span class="step-pill-num">✓</span>
            <span>1. Review Food</span>
        </div>
        <span class="step-arrow">→</span>
        <div class="step-pill active">
            <span class="step-pill-num">2</span>
            <span>2. Delivery Address</span>
        </div>
        <span class="step-arrow">→</span>
        <div class="step-pill">
            <span class="step-pill-num">3</span>
            <span>3. Payment & Confirm</span>
        </div>
    </div>
</div>

<!-- MAIN CART & CHECKOUT CONTAINER -->
<main class="cart-container">

    <!-- LEFT COLUMN: CART ITEMS & DELIVERY DETAILS -->
    <section>

        <!-- CART REVIEW BOX -->
        <div class="cart-box">
            <div class="cart-box-header">
                <h1 class="cart-title">
                    <span class="cart-title-icon">🛍️</span>
                    <span>Review Order Items</span>
                    <span class="cart-count-badge" id="cartBadgeCount">0 items</span>
                </h1>
                <button type="button" class="btn-clear-cart" id="btnClearCart" onclick="clearCart()" style="display:none;">
                    <span>🗑️ Clear Cart</span>
                </button>
            </div>

            <!-- DYNAMIC ITEMS LIST -->
            <div id="cartItemsList">
                <div style="text-align:center;padding:40px;color:#94a3b8;">
                    Loading your delicious cart...
                </div>
            </div>

            <!-- SPECIAL INSTRUCTIONS ACCORDION -->
            <div class="instructions-box" id="instructionsSection" style="display:none;">
                <label class="instructions-toggle-label" for="specialNotes">
                    <span>📝 Cooking or Delivery Instructions (Optional)</span>
                </label>
                <div class="chip-tags">
                    <span class="chip-tag" onclick="appendInstruction('🌶️ Make it extra spicy')">🌶️ Extra Spicy</span>
                    <span class="chip-tag" onclick="appendInstruction('🧀 Add extra cheese')">🧀 Extra Cheese</span>
                    <span class="chip-tag" onclick="appendInstruction('🚪 Leave at doorstep')">🚪 Leave at Door</span>
                    <span class="chip-tag" onclick="appendInstruction('📞 Call before arriving')">📞 Call on Arrival</span>
                    <span class="chip-tag" onclick="appendInstruction('🔔 Avoid ringing bell')">🔔 Don't Ring Bell</span>
                </div>
                <input type="text" id="specialNotes" class="instruction-input" placeholder="e.g. Please send extra napkins, no plastic cutlery..." />
            </div>
        </div>

        <!-- DELIVERY ADDRESS BOX -->
        <div class="cart-box" id="addressBox">
            <div class="cart-box-header">
                <div class="cart-title">
                    <span class="cart-title-icon">📍</span>
                    <span>Delivery Address</span>
                </div>
                <span style="font-size:12px;font-weight:800;color:#10b981;background:#ecfdf5;border:1px solid #a7f3d0;padding:4px 10px;border-radius:50px;">
                    ⚡ 25-30 Mins Delivery
                </span>
            </div>

            <!-- ADDRESS TYPE PILLS -->
            <div class="address-type-selector">
                <button type="button" class="type-pill-btn active" onclick="setAddressType('Home', this)">
                    <span>🏠 Home</span>
                </button>
                <button type="button" class="type-pill-btn" onclick="setAddressType('Work', this)">
                    <span>💼 Work / Office</span>
                </button>
                <button type="button" class="type-pill-btn" onclick="setAddressType('Other', this)">
                    <span>📍 Other</span>
                </button>
            </div>

            <!-- FORM FIELDS -->
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="custName">
                        <span>Full Name</span>
                        <span class="req">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input type="text" id="custName" class="form-input" placeholder="e.g. Rohit Sharma" required />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="custPhone">
                        <span>Mobile Number</span>
                        <span class="req">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">📱</span>
                        <input type="tel" id="custPhone" class="form-input" placeholder="+91 98200 12345" required />
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label" for="custAddress">
                        <span>Complete Street Address / Flat / Building</span>
                        <span class="req">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">🏠</span>
                        <input type="text" id="custAddress" class="form-input" placeholder="Flat No., Wing, Building Name, Street, Landmark" required />
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label" for="custCity">
                        <span>City / Area</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">📍</span>
                        <input type="text" id="custCity" class="form-input" placeholder="Bandra West, Mumbai" />
                    </div>
                </div>
            </div>

            <div class="gps-detect-row">
                <span style="font-size:12px;color:#64748b;">Accurate address helps the rider reach you faster.</span>
                <button type="button" class="btn-gps-detect" onclick="detectGPSLocation()">
                    <span>🎯 Detect My GPS Location</span>
                </button>
            </div>
        </div>

        <!-- PAYMENT METHOD BOX -->
        <div class="cart-box" id="paymentBox">
            <div class="cart-box-header">
                <div class="cart-title">
                    <span class="cart-title-icon">💳</span>
                    <span>Payment Method</span>
                </div>
                <span class="pay-badge-tag">🔒 100% Encrypted</span>
            </div>

            <div class="payment-options-list">
                <!-- OPTION 1: COD -->
                <label class="payment-option-card selected" onclick="selectPaymentMethod('Cash on Delivery', this)">
                    <input type="radio" name="payment_method" value="Cash on Delivery" checked />
                    <div class="pay-icon-box">💵</div>
                    <div class="pay-details">
                        <div class="pay-title">Cash on Delivery (COD)</div>
                        <div class="pay-subtitle">Pay cash or UPI to rider upon delivery</div>
                    </div>
                    <span class="pay-badge-tag">Popular</span>
                </label>

                <!-- OPTION 2: UPI -->
                <label class="payment-option-card" onclick="selectPaymentMethod('UPI', this)">
                    <input type="radio" name="payment_method" value="UPI" />
                    <div class="pay-icon-box">⚡</div>
                    <div class="pay-details">
                        <div class="pay-title">UPI / QR Code</div>
                        <div class="pay-subtitle">Google Pay, PhonePe, Paytm, BHIM</div>
                    </div>
                </label>

                <!-- OPTION 3: ONLINE / CARD -->
                <label class="payment-option-card" onclick="selectPaymentMethod('Card', this)">
                    <input type="radio" name="payment_method" value="Card" />
                    <div class="pay-icon-box">💳</div>
                    <div class="pay-details">
                        <div class="pay-title">Credit / Debit Card</div>
                        <div class="pay-subtitle">Visa, Mastercard, RuPay, Maestro</div>
                    </div>
                </label>

                <!-- OPTION 4: CASHFREE PAYMENT GATEWAY -->
                <label class="payment-option-card" id="payopt-cashfree" onclick="selectPaymentMethod('Cashfree', this)">
                    <input type="radio" name="payment_method" value="Cashfree" />
                    <div class="pay-icon-box" style="background:#eef2ff;color:#4f46e5;font-weight:900;font-size:18px;">₹</div>
                    <div class="pay-details">
                        <div class="pay-title">Cashfree Payments</div>
                        <div class="pay-subtitle">UPI (GPay / PhonePe / Paytm), Cards & Net Banking</div>
                    </div>
                    <span class="pay-badge-tag" style="background:#eff6ff;color:#2563eb;border-color:#bfdbfe;">Instant</span>
                </label>
            </div>

            <!-- Cashfree info container -->
            <div id="cashfree-info-container" style="display:none; margin-top:16px;">
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px 16px;display:flex;align-items:flex-start;gap:12px;">
                    <div style="font-size:22px;line-height:1;">🧪</div>
                    <div>
                        <div style="font-size:13px;font-weight:800;color:#166534;">Cashfree Test (Sandbox) Mode</div>
                        <div style="font-size:12px;color:#15803d;margin-top:3px;line-height:1.5;">
                            Test payment pass karne ke liye popup me UPI ID <strong>testsuccess@gocash</strong> daalein ya <strong>Test Card</strong> use karein (real GPay scan live mode me chalta hai).
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- RIGHT COLUMN: BILL SUMMARY -->
    <aside>
        <div class="summary-card">

            <!-- RESTAURANT BADGE -->
            <div class="summary-resto-banner" id="summaryRestoBanner">
                <div class="resto-icon">🏪</div>
                <div style="flex:1;min-width:0;">
                    <div class="resto-name" id="summaryRestoName">Cravingo Partner Kitchen</div>
                    <div class="resto-delivery-time">⚡ 25-30 Mins • Contactless Safe</div>
                </div>
            </div>

            <!-- PROMO / COUPON CODE SECTION -->
            <div class="coupon-section">
                <div class="coupon-header">
                    <span>🏷️ Have a Coupon Code?</span>
                </div>
                <div class="coupon-input-group">
                    <input type="text" id="couponCodeInput" class="coupon-input" placeholder="Try CRAVE50" />
                    <button type="button" class="btn-apply-coupon" onclick="applyCoupon()">Apply</button>
                </div>
                <div class="quick-coupon-pills">
                    <span class="quick-coupon-chip" onclick="quickApplyCoupon('CRAVE50')">⚡ CRAVE50 (50% OFF)</span>
                    <span class="quick-coupon-chip" onclick="quickApplyCoupon('FREEPACK')">📦 FREEPACK</span>
                </div>
                <div id="couponMsg" class="coupon-msg-box">
                    <span id="couponMsgText"></span>
                    <button type="button" class="btn-remove-coupon" onclick="removeCoupon()">Remove</button>
                </div>
            </div>

            <!-- BILL BREAKDOWN -->
            <div class="cart-title" style="font-size:17px;margin-bottom:16px;">
                <span>🧾 Bill Summary</span>
            </div>

            <div class="bill-rows-container">
                <div class="bill-row">
                    <span>Item Total</span>
                    <span class="bill-val" id="subTotal">₹0</span>
                </div>

                <div class="bill-row">
                    <span>Delivery Fee (3.2 km)</span>
                    <span class="free-delivery-badge">
                        <strike>₹40</strike> FREE
                    </span>
                </div>

                <div class="bill-row">
                    <span>Restaurant Packaging</span>
                    <span class="bill-val" id="packagingFee">₹0</span>
                </div>

                <div class="bill-row">
                    <span>Govt Taxes & GST (5%)</span>
                    <span class="bill-val" id="taxVal">₹0</span>
                </div>

                <div class="bill-row discount-row" id="discountRow" style="display:none;">
                    <span>Coupon Discount</span>
                    <span class="bill-val" id="discountVal">-₹0</span>
                </div>
            </div>

            <hr class="bill-divider">

            <div class="bill-total-row">
                <span>To Pay</span>
                <span class="grand-price" id="grandTotal">₹0</span>
            </div>

            <div class="savings-callout" id="savingsCallout">
                🎉 You're saving ₹0 on this delicious order!
            </div>

            <!-- PLACE ORDER BUTTON -->
            <button type="button" class="btn-order-place" id="btnPlaceOrder" onclick="placeOrder()">
                <span>Place Delivery Order 🚀</span>
            </button>

            <!-- TRUST BADGES -->
            <div class="trust-badges-row">
                <div class="trust-item">
                    <span>🛡️</span>
                    <span>100% Safe</span>
                </div>
                <div class="trust-item">
                    <span>🧼</span>
                    <span>Sanitized</span>
                </div>
                <div class="trust-item">
                    <span>⚡</span>
                    <span>Fast Delivery</span>
                </div>
            </div>

        </div>
    </aside>

</main>

<!-- TOAST CONTAINER -->
<div class="toast-container" id="toastContainer"></div>

<!-- ORDER CONFIRMATION MODAL -->
<div class="modal-overlay" id="orderSuccessModal">
    <div class="order-modal-card">
        <div class="success-anim-icon">🎉</div>
        <h2 class="modal-order-title">Order Placed Successfully!</h2>
        <p class="modal-order-sub">Your favorite food is being prepared with utmost care.</p>

        <div class="modal-order-summary-box">
            <div class="modal-detail-row">
                <span>Order Code:</span>
                <strong id="modalOrderCode" style="color:#e23744;">CRV-123456</strong>
            </div>
            <div class="modal-detail-row">
                <span>Recipient:</span>
                <span id="modalCustomerName">Rohit Sharma</span>
            </div>
            <div class="modal-detail-row">
                <span>Estimated Delivery:</span>
                <span style="color:#10b981;font-weight:800;">25 - 30 Minutes</span>
            </div>
            <div class="modal-detail-row">
                <span>Total Amount:</span>
                <span id="modalGrandTotal">₹0</span>
            </div>
        </div>

        <a href="cravingo-account.php" class="btn-modal-action">
            Track Order in My Account 🛵
        </a>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer-modern">
    <div class="footer-bottom">
        <div>
            © 2026 Cravingo Bite Rush Ltd. All rights reserved.
        </div>
        <div class="footer-secure-tag">
            <span>🛡️ 256-Bit SSL Encrypted Checkout</span>
            <span>•</span>
            <span>100% Satisfaction Guarantee</span>
        </div>
    </div>
</footer>

<!-- FIREBASE & APPLICATION LOGIC -->
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import {
    getFirestore,
    collection,
    doc,
    setDoc,
    serverTimestamp
} from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";
import {
    getDatabase,
    ref,
    set
} from "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

const firebaseConfig = {
    apiKey: "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
    authDomain: "food-delivery-tracking-bbcd3.firebaseapp.com",
    databaseURL: "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId: "food-delivery-tracking-bbcd3",
    storageBucket: "food-delivery-tracking-bbcd3.firebasestorage.app",
    messagingSenderId: "650295728412",
    appId: "1:650295728412:web:62f087fb44e202f0c502d9",
    measurementId: "G-4WQHWE7XE1"
};

const app = initializeApp(firebaseConfig);
const firestoreDb = getFirestore(app);
const rtdb = getDatabase(app);

// Application State
let globalCartItems = [];
let appliedCouponCode = "";
let discountAmount = 0;
let selectedPayment = "Cash on Delivery";
let addressTag = "Home";

// Fallback images map
const fallbackImages = {
    chaat: "food-panipuri.png",
    momos: "food-momos.png",
    dosa: "food-dosa.png",
    biryani: "biryani-wala-stall.jpg",
    thali: "delicious-gujarati-kathiyawadi-thali-authentic-indian-meal-with-variety-dishes-cheese_1014870-8455.avif",
    chinese: "Veg-Hakka-Noodles-2-3.jpg",
    paneer: "Butter-Paneer.jpg",
    sushi: "realistic-of-sushi-close-up-foodgraphy-ai-generated-photo.jpg",
    default: "food-dosa.png"
};

function getDishImage(item) {
    if (item.image && typeof item.image === "string" && item.image.trim()) {
        return item.image;
    }
    if (item.img && typeof item.img === "string" && item.img.trim()) {
        return item.img;
    }
    const cat = (item.category || "").toLowerCase();
    return fallbackImages[cat] || fallbackImages.default;
}

function loadCartData() {
    const localData =
        localStorage.getItem("cravingo_cart") ||
        localStorage.getItem("zomatoCart");

    if (localData) {
        try {
            globalCartItems = JSON.parse(localData);
            if (!Array.isArray(globalCartItems)) {
                globalCartItems = [];
            }
        } catch (error) {
            console.error("Cart JSON parse error:", error);
            globalCartItems = [];
        }
    } else {
        globalCartItems = [];
    }

    // Auto-populate customer details if logged in
    try {
        const loggedIn = JSON.parse(localStorage.getItem("zomatoLoggedIn") || "null");
        if (loggedIn) {
            const nameEl = document.getElementById("custName");
            const phoneEl = document.getElementById("custPhone");
            if (nameEl && !nameEl.value && loggedIn.name) {
                nameEl.value = loggedIn.name;
            }
            if (phoneEl && !phoneEl.value && loggedIn.phone) {
                phoneEl.value = loggedIn.phone;
            }
        }
    } catch (e) {
        // silent catch
    }

    // If still blank, supply polite defaults
    const nameEl = document.getElementById("custName");
    const phoneEl = document.getElementById("custPhone");
    const addrEl = document.getElementById("custAddress");
    const cityEl = document.getElementById("custCity");

    if (nameEl && !nameEl.value) nameEl.value = "Rohit Sharma";
    if (phoneEl && !phoneEl.value) phoneEl.value = "+91 98200 12345";
    if (addrEl && !addrEl.value) addrEl.value = "Flat 302, Sea View Apartments, Hill Road";
    if (cityEl && !cityEl.value) cityEl.value = "Bandra West, Mumbai";

    renderCartPage();
}

function renderCartPage() {
    const list = document.getElementById("cartItemsList");
    const countBadge = document.getElementById("cartBadgeCount");
    const clearBtn = document.getElementById("btnClearCart");
    const instructionsSection = document.getElementById("instructionsSection");
    const btnPlaceOrder = document.getElementById("btnPlaceOrder");
    const packagingEl = document.getElementById("packagingFee");
    const summaryRestoName = document.getElementById("summaryRestoName");

    if (!list) return;

    const totalCount = globalCartItems.reduce((acc, item) => acc + Number(item.quantity || 1), 0);
    if (countBadge) countBadge.textContent = `${totalCount} item${totalCount === 1 ? '' : 's'}`;

    // EMPTY CART STATE
    if (!globalCartItems || globalCartItems.length === 0) {
        list.innerHTML = `
            <div class="empty-cart-container">
                <div class="empty-cart-icon">🛍️</div>
                <h2 class="empty-cart-title">Your Cart is Empty</h2>
                <p class="empty-cart-desc">
                    Good food is waiting for you! Explore our wide range of street food stalls,
                    cloud kitchens, and fine diners.
                </p>
                <a href="cravingo-order.php" class="btn-browse-menu">
                    Explore Menu & Dishes 🍕
                </a>
            </div>
        `;

        if (clearBtn) clearBtn.style.display = "none";
        if (instructionsSection) instructionsSection.style.display = "none";
        if (btnPlaceOrder) {
            btnPlaceOrder.disabled = true;
            btnPlaceOrder.innerHTML = `<span>Cart is Empty</span>`;
        }

        document.getElementById("subTotal").textContent = "₹0";
        if (packagingEl) packagingEl.textContent = "₹0";
        document.getElementById("taxVal").textContent = "₹0";
        document.getElementById("grandTotal").textContent = "₹0";

        const discountRow = document.getElementById("discountRow");
        if (discountRow) discountRow.style.display = "none";
        const savingsCallout = document.getElementById("savingsCallout");
        if (savingsCallout) savingsCallout.style.display = "none";

        if (summaryRestoName) summaryRestoName.textContent = "No Stall Selected";
        return;
    }

    // ACTIVE CART HAS ITEMS
    if (clearBtn) clearBtn.style.display = "inline-flex";
    if (instructionsSection) instructionsSection.style.display = "block";
    if (btnPlaceOrder) btnPlaceOrder.disabled = false;

    let itemTotal = 0;
    const firstResto = globalCartItems[0]?.restaurant_name || globalCartItems[0]?.restaurant || "Cravingo Partner Kitchen";
    if (summaryRestoName) summaryRestoName.textContent = firstResto;

    list.innerHTML = `
        <div class="cart-items-wrapper">
            ${globalCartItems.map((item, idx) => {
                const quantity = Math.max(1, Number(item.quantity || 1));
                const price = Number(item.price || 0);
                const rowTotal = price * quantity;
                itemTotal += rowTotal;

                const imgSrc = getDishImage(item);
                const isVeg = item.veg !== false && !item.nonveg && !((item.category || '').toLowerCase().includes('chicken'));
                const dietClass = isVeg ? "veg" : "nonveg";
                const stall = item.restaurant_name || item.restaurant || "Food Stall";

                return `
                    <div class="cart-item-row">
                        <div class="item-main-left">
                            <div class="item-thumb-box">
                                <img src="${escapeHtml(imgSrc)}" class="item-thumb-img" alt="${escapeHtml(item.name || 'Food')}" onerror="this.src='food-dosa.png';">
                            </div>
                            <div class="item-details">
                                <div class="item-meta-tags">
                                    <span class="badge-diet ${dietClass}" title="${isVeg ? 'Vegetarian' : 'Non-Vegetarian'}"></span>
                                    <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">
                                        ${isVeg ? 'Pure Veg' : 'Non-Veg'}
                                    </span>
                                </div>
                                <div class="item-name">${escapeHtml(item.name || "Food Item")}</div>
                                <div class="item-stall-info">
                                    <span>📍 ${escapeHtml(stall)}</span>
                                    <span>•</span>
                                    <span>₹${price} each</span>
                                </div>
                            </div>
                        </div>

                        <div class="item-right-actions">
                            <div class="qty-controls">
                                <button type="button" class="qty-btn" onclick="changeQty(${idx}, -1)" title="Decrease Quantity">−</button>
                                <span class="qty-val">${quantity}</span>
                                <button type="button" class="qty-btn" onclick="changeQty(${idx}, 1)" title="Increase Quantity">+</button>
                            </div>
                            <div class="item-price-total">₹${rowTotal}</div>
                            <button type="button" class="btn-item-delete" onclick="removeItem(${idx})" title="Remove Dish">✕</button>
                        </div>
                    </div>
                `;
            }).join("")}
        </div>
    `;

    // Calculate totals
    const packagingFee = 25;
    const tax = Math.round(itemTotal * 0.05);

    // Apply Coupon calculation
    let calculatedDiscount = 0;
    if (appliedCouponCode === "CRAVE50") {
        calculatedDiscount = Math.min(Math.round(itemTotal * 0.5), 100);
    } else if (appliedCouponCode === "FREEPACK") {
        calculatedDiscount = packagingFee;
    }
    discountAmount = calculatedDiscount;

    const grand = Math.max(0, itemTotal + packagingFee + tax - discountAmount);

    document.getElementById("subTotal").textContent = "₹" + itemTotal;
    if (packagingEl) packagingEl.textContent = "₹" + packagingFee;
    document.getElementById("taxVal").textContent = "₹" + tax;

    const discountRow = document.getElementById("discountRow");
    const discountVal = document.getElementById("discountVal");
    if (discountAmount > 0) {
        if (discountRow) discountRow.style.display = "flex";
        if (discountVal) discountVal.textContent = "-₹" + discountAmount;
    } else {
        if (discountRow) discountRow.style.display = "none";
    }

    document.getElementById("grandTotal").textContent = "₹" + grand;

    // Savings badge (Includes free delivery of ₹40 + discount)
    const totalSavings = 40 + discountAmount;
    const savingsCallout = document.getElementById("savingsCallout");
    if (savingsCallout && totalSavings > 0) {
        savingsCallout.style.display = "block";
        savingsCallout.textContent = `🎉 You're saving ₹${totalSavings} (Free Delivery ₹40${discountAmount > 0 ? ' + ₹' + discountAmount + ' coupon' : ''})!`;
    }

    if (btnPlaceOrder) {
        btnPlaceOrder.innerHTML = `<span>Place Delivery Order 🚀 • ₹${grand}</span>`;
    }
}

function changeQty(idx, delta) {
    if (!globalCartItems[idx]) return;

    const oldQty = Number(globalCartItems[idx].quantity || 1);
    const newQty = oldQty + delta;

    if (newQty <= 0) {
        const itemName = globalCartItems[idx].name || "Item";
        globalCartItems.splice(idx, 1);
        showToast(`🗑️ "${itemName}" removed from cart`);
    } else {
        globalCartItems[idx].quantity = newQty;
    }

    syncCartStorage();
    renderCartPage();
}

function removeItem(idx) {
    if (!globalCartItems[idx]) return;
    const itemName = globalCartItems[idx].name || "Item";
    globalCartItems.splice(idx, 1);
    syncCartStorage();
    renderCartPage();
    showToast(`🗑️ "${itemName}" removed`);
}

function clearCart() {
    if (!globalCartItems || globalCartItems.length === 0) return;
    if (confirm("Are you sure you want to clear all items from your cart?")) {
        globalCartItems = [];
        appliedCouponCode = "";
        discountAmount = 0;
        syncCartStorage();
        renderCartPage();
        showToast("🧹 Cart has been cleared");
    }
}

function syncCartStorage() {
    const cartJson = JSON.stringify(globalCartItems);
    localStorage.setItem("cravingo_cart", cartJson);
    localStorage.setItem("zomatoCart", cartJson);
}

function applyCoupon() {
    const input = document.getElementById("couponCodeInput");
    const code = (input.value || "").trim().toUpperCase();

    const msgBox = document.getElementById("couponMsg");
    const msgText = document.getElementById("couponMsgText");

    if (!code) {
        showToast("⚠️ Please enter a coupon code");
        return;
    }

    if (code === "CRAVE50") {
        appliedCouponCode = "CRAVE50";
        msgBox.className = "coupon-msg-box success";
        msgText.textContent = "✅ CRAVE50 applied! Flat 50% discount (up to ₹100)";
        showToast("🎉 Coupon CRAVE50 applied successfully!");
    } else if (code === "FREEPACK") {
        appliedCouponCode = "FREEPACK";
        msgBox.className = "coupon-msg-box success";
        msgText.textContent = "✅ FREEPACK applied! ₹25 packaging waived";
        showToast("🎉 Packaging fee waived!");
    } else {
        msgBox.className = "coupon-msg-box error";
        msgText.textContent = "❌ Invalid coupon code. Try CRAVE50";
        showToast("❌ Invalid coupon code");
        return;
    }

    renderCartPage();
}

function quickApplyCoupon(code) {
    const input = document.getElementById("couponCodeInput");
    if (input) input.value = code;
    applyCoupon();
}

function removeCoupon() {
    appliedCouponCode = "";
    discountAmount = 0;
    const input = document.getElementById("couponCodeInput");
    if (input) input.value = "";
    const msgBox = document.getElementById("couponMsg");
    if (msgBox) msgBox.className = "coupon-msg-box";
    renderCartPage();
    showToast("Coupon removed");
}

function appendInstruction(text) {
    const input = document.getElementById("specialNotes");
    if (!input) return;
    const current = input.value.trim();
    if (!current) {
        input.value = text;
    } else if (!current.includes(text)) {
        input.value = current + ", " + text;
    }
    input.focus();
}

function setAddressType(type, btn) {
    addressTag = type;
    document.querySelectorAll(".type-pill-btn").forEach(b => b.classList.remove("active"));
    if (btn) btn.classList.add("active");
}

function selectPaymentMethod(mode, card) {
    selectedPayment = mode;
    document.querySelectorAll(".payment-option-card").forEach(c => c.classList.remove("selected"));
    if (card) {
        card.classList.add("selected");
        const radio = card.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
    }

    // Show or hide Cashfree info notice
    const cfContainer = document.getElementById("cashfree-info-container");
    const placeBtn    = document.getElementById("btnPlaceOrder");
    if (mode === "Cashfree") {
        if (cfContainer) cfContainer.style.display = "block";
        if (placeBtn) {
            placeBtn.style.display = "flex";
            const btnSpan = placeBtn.querySelector("span");
            if (btnSpan) btnSpan.textContent = "Pay via Cashfree • Instant Checkout";
        }
    } else {
        if (cfContainer) cfContainer.style.display = "none";
        if (placeBtn) {
            placeBtn.style.display = "flex";
            const btnSpan = placeBtn.querySelector("span");
            if (btnSpan) btnSpan.textContent = "Place Order";
        }
    }
}

function detectGPSLocation() {
    if ("geolocation" in navigator) {
        showToast("📍 Fetching your GPS coordinates...");
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const addrEl = document.getElementById("custAddress");
                const cityEl = document.getElementById("custCity");
                if (addrEl && (!addrEl.value || addrEl.value.includes("Flat 302"))) {
                    addrEl.value = `Near GPS Lat: ${pos.coords.latitude.toFixed(4)}, Lng: ${pos.coords.longitude.toFixed(4)}`;
                }
                if (cityEl) cityEl.value = "Current Location (GPS Verified)";
                showToast("✅ GPS Location updated successfully!");
            },
            (err) => {
                console.warn("GPS error:", err);
                const cityEl = document.getElementById("custCity");
                if (cityEl) cityEl.value = "Bandra West, Mumbai";
                showToast("📍 Location set to default area: Bandra West");
            },
            { timeout: 7000 }
        );
    } else {
        showToast("📍 Geolocation not supported, default area used");
    }
}

async function placeOrder() {
    if (!globalCartItems || globalCartItems.length === 0) {
        showToast("⚠️ Your cart is empty! Please add dishes first.");
        return;
    }

    const name = (document.getElementById("custName").value || "").trim();
    const phone = (document.getElementById("custPhone").value || "").trim();
    const address = (document.getElementById("custAddress").value || "").trim();
    const city = (document.getElementById("custCity").value || "").trim();
    const notes = (document.getElementById("specialNotes")?.value || "").trim();

    if (!name || name.length < 2) {
        showToast("⚠️ Please enter your full name.");
        document.getElementById("custName").focus();
        return;
    }

    if (!phone || phone.replace(/\D/g, "").length < 10) {
        showToast("⚠️ Please enter a valid 10-digit mobile number.");
        document.getElementById("custPhone").focus();
        return;
    }

    if (!address || address.length < 5) {
        showToast("⚠️ Please enter complete street address & flat number.");
        document.getElementById("custAddress").focus();
        return;
    }

    const btn = document.getElementById("btnPlaceOrder");
    btn.disabled = true;
    btn.innerHTML = `<span>Placing your order... ⏳</span>`;

    const itemTotal = globalCartItems.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 1), 0);
    const packagingFee = 25;
    const deliveryFee = 0;
    const tax = Math.round(itemTotal * 0.05);
    const grandTotal = Math.max(0, itemTotal + packagingFee + tax + deliveryFee - discountAmount);

    const orderCode = "CRV" + Date.now().toString().slice(-8);

    const customerKey = name
        .replace(/[^a-zA-Z0-9_-]/g, "_")
        .replace(/_+/g, "_")
        .replace(/^_+|_+$/g, "") || "customer";

    const orderItems = globalCartItems.map(item => ({
        item_name: item.name || "Food Item",
        quantity: Number(item.quantity || 1),
        price: Number(item.price || 0),
        restaurant: item.restaurant_name || item.restaurant || "Food Stall"
    }));

    const restaurantName = orderItems[0]?.restaurant || "Food Stall";
    const now = new Date().toISOString();

    const orderData = {
        order_code: orderCode,
        customer_name: name,
        customer_phone: phone,
        delivery_address: `${addressTag}: ${address}${city ? ', ' + city : ''}${notes ? ' (Notes: ' + notes + ')' : ''}`,
        delivery_city: city,
        items: orderItems,
        item_total: itemTotal,
        packaging_fee: packagingFee,
        delivery_fee: deliveryFee,
        discount: discountAmount,
        coupon_code: appliedCouponCode,
        tax: tax,
        total_amount: grandTotal,
        payment_method: selectedPayment,
        status: "pending",
        restaurant_name: restaurantName,
        placed_at: now,
        created_at: now,
        updated_at: now
    };

    if (selectedPayment === "Cashfree") {
        await _initCashfreePayment({
            name, phone, address: orderData.delivery_address, city, notes,
            restaurantName, orderItems, itemTotal, packagingFee, deliveryFee,
            tax, grandTotal, appliedCouponCode, discountAmount, now, customerKey
        });
        return;
    }

    try {
        // 1. SAVE ORDER TO CLOUD FIRESTORE (Primary collection 'orders')
        const firestoreOrderData = {
            order_code: String(orderCode),
            orderId: String(orderCode),
            customer_name: String(name),
            customer_phone: String(phone),
            delivery_address: String(orderData.delivery_address || ""),
            delivery_city: String(city || ""),
            delivery_notes: String(notes || ""),
            address_type: String(addressTag || "Home"),
            items: orderItems.map(item => ({
                item_name: String(item.item_name || "Food Item"),
                quantity: Number(item.quantity || 1),
                price: Number(item.price || 0),
                restaurant: String(item.restaurant || "Food Stall")
            })),
            item_total: Number(itemTotal),
            packaging_fee: Number(packagingFee),
            delivery_fee: Number(deliveryFee),
            tax: Number(tax),
            discount: Number(discountAmount) || 0,
            coupon_code: String(appliedCouponCode || ""),
            total_amount: Number(grandTotal),
            grand_total: Number(grandTotal),
            payment_method: String(selectedPayment),
            status: "pending",
            restaurant_name: String(restaurantName),
            placed_at: now,
            created_at: now,
            createdAt: serverTimestamp(),
            timestamp: Date.now()
        };

        try {
            console.log("🔥 Writing order to Cloud Firestore collection 'orders' ->", orderCode);
            await setDoc(doc(firestoreDb, "orders", orderCode), firestoreOrderData);
            console.log("✅ Order successfully stored in Cloud Firestore (orders/" + orderCode + ")!");

            // Also store under user's subcollection if logged in
            const loggedInUser = JSON.parse(localStorage.getItem("zomatoLoggedIn") || "null");
            if (loggedInUser && loggedInUser.uid) {
                try {
                    await setDoc(doc(firestoreDb, "users", loggedInUser.uid, "orders", orderCode), firestoreOrderData);
                    console.log("✅ Order also saved to Firestore users/" + loggedInUser.uid + "/orders/" + orderCode);
                } catch (subErr) {
                    console.warn("User subcollection save note:", subErr);
                }
            }
        } catch (fsErr) {
            console.error("❌ Cloud Firestore Error:", fsErr);
            showToast("⚠️ Firestore warning: " + fsErr.message);
        }

        // 2. Realtime Firebase order write (for restaurant dashboard & tracking)
        try {
            const firebasePath = `orders/${customerKey}/${orderCode}`;
            await set(ref(rtdb, firebasePath), orderData);
            await set(ref(rtdb, `orders/${orderCode}`), orderData);
            console.log("✅ Order saved to Realtime Database:", firebasePath);
        } catch (rtErr) {
            console.warn("Realtime Database note:", rtErr);
        }

        // 3. Post to process_order.php (MySQL database for account order history)
        try {
            await fetch("process_order.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    customer: name,
                    phone: phone,
                    address: orderData.delivery_address,
                    city: city,
                    restaurant: restaurantName,
                    items: orderItems,
                    payment: selectedPayment.toLowerCase(),
                    coupon: appliedCouponCode,
                    discount: discountAmount
                })
            });
        } catch (dbErr) {
            console.warn("process_order.php notice:", dbErr);
        }

        // 4. Clear cart & save last order
        localStorage.removeItem("cravingo_cart");
        localStorage.removeItem("zomatoCart");
        localStorage.setItem("lastPlacedOrder", JSON.stringify(orderData));

        // 5. Show success modal
        document.getElementById("modalOrderCode").textContent = "#" + orderCode;
        document.getElementById("modalCustomerName").textContent = name;
        document.getElementById("modalGrandTotal").textContent = "₹" + grandTotal;

        const modal = document.getElementById("orderSuccessModal");
        if (modal) modal.classList.add("active");

        showToast("🎉 Order placed & stored in Firestore!");

    } catch (err) {
        console.error("Order save error:", err);

        // Fallback: Even if external write fails, save order locally so user doesn't lose it
        localStorage.removeItem("cravingo_cart");
        localStorage.removeItem("zomatoCart");
        localStorage.setItem("lastPlacedOrder", JSON.stringify(orderData));

        document.getElementById("modalOrderCode").textContent = "#" + orderCode;
        document.getElementById("modalCustomerName").textContent = name;
        document.getElementById("modalGrandTotal").textContent = "₹" + grandTotal;

        const modal = document.getElementById("orderSuccessModal");
        if (modal) modal.classList.add("active");
    }
}

function showToast(msg) {
    const container = document.getElementById("toastContainer");
    if (!container) return;

    const toast = document.createElement("div");
    toast.className = "toast-pop show";
    toast.textContent = msg;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 300);
    }, 2800);
}

function escapeHtml(value) {
    if (value === null || value === undefined) return "";
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// ─────────────────────────────────────────────────────────────
// CASHFREE PAYMENT GATEWAY INTEGRATION
// Cashfree JS SDK v3 Modal Checkout Flow
// ─────────────────────────────────────────────────────────────

async function _initCashfreePayment(orderParams) {
    const btn = document.getElementById("btnPlaceOrder");
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `<span>Connecting to Cashfree... 🔒</span>`;
    }

    try {
        // Step 1: Pre-create local MySQL order via process_order.php
        const localOrderResp = await fetch("process_order.php", {
            method : "POST",
            headers: { "Content-Type": "application/json" },
            body   : JSON.stringify({
                customer  : orderParams.name,
                phone     : orderParams.phone,
                address   : orderParams.address,
                city      : orderParams.city,
                restaurant: orderParams.restaurantName,
                items     : orderParams.orderItems,
                payment   : "cashfree",
                coupon    : orderParams.appliedCouponCode,
                discount  : orderParams.discountAmount,
            })
        });

        const localOrder = await localOrderResp.json();
        if (!localOrder.success || !localOrder.order_code) {
            throw new Error(localOrder.message || "Failed to create local order");
        }

        const localOrderCode = localOrder.order_code;

        // Step 2: Request Cashfree Payment Session from backend
        if (btn) btn.innerHTML = `<span>Opening Cashfree Secure Modal... ⚡</span>`;

        const cfOrderResp = await fetch("../cashfree/create-order.php", {
            method : "POST",
            headers: { "Content-Type": "application/json" },
            body   : JSON.stringify({
                local_order_code: localOrderCode
            })
        });

        const cfOrderData = await cfOrderResp.json();
        if (!cfOrderData.success || !cfOrderData.payment_session_id) {
            throw new Error(cfOrderData.message || "Could not generate Cashfree payment session");
        }

        // Step 3: Initialize Cashfree JS SDK and open checkout modal
        const cashfree = Cashfree({
            mode: "sandbox"
        });

        const checkoutOptions = {
            paymentSessionId: cfOrderData.payment_session_id,
            redirectTarget: "_modal"
        };

        cashfree.checkout(checkoutOptions).then(async function(result) {
            if (result.error) {
                console.error("[Cashfree Checkout Error]", result.error);
                showToast("⚠️ " + (result.error.message || "Payment cancelled or failed."));
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = `<span>Pay via Cashfree • Instant Checkout</span>`;
                }
                return;
            }

            // Step 4: Verify payment status on backend
            showToast("⏳ Verifying payment with Cashfree...");
            try {
                const verifyResp = await fetch("../cashfree/verify-payment.php", {
                    method : "POST",
                    headers: { "Content-Type": "application/json" },
                    body   : JSON.stringify({
                        cf_order_id     : cfOrderData.cf_order_id,
                        local_order_code: localOrderCode
                    })
                });
                const verifyData = await verifyResp.json();

                if (verifyData.success && verifyData.payment_status === "paid") {
                    // Also update Firestore order
                    try {
                        const fsOrderData = {
                            order_code: String(localOrderCode),
                            orderId: String(localOrderCode),
                            customer_name: String(orderParams.name),
                            customer_phone: String(orderParams.phone),
                            delivery_address: String(orderParams.address || ""),
                            delivery_city: String(orderParams.city || ""),
                            items: orderParams.orderItems,
                            total_amount: Number(orderParams.grandTotal),
                            payment_method: "Cashfree",
                            payment_status: "paid",
                            status: "pending",
                            restaurant_name: String(orderParams.restaurantName),
                            placed_at: orderParams.now,
                        };
                        await setDoc(doc(firestoreDb, "orders", localOrderCode), fsOrderData);
                    } catch (e) {
                        console.warn("Firestore sync warning:", e);
                    }

                    // Payment verified! Clear cart
                    localStorage.removeItem("cravingo_cart");
                    localStorage.removeItem("zomatoCart");
                    localStorage.setItem("lastPlacedOrder", JSON.stringify({
                        order_code: localOrderCode,
                        customer_name: orderParams.name,
                        customer_phone: orderParams.phone,
                        delivery_address: orderParams.address,
                        total_amount: orderParams.grandTotal,
                        payment_method: "Cashfree",
                        payment_status: "paid",
                        placed_at: orderParams.now
                    }));

                    document.getElementById("modalOrderCode").textContent    = "#" + localOrderCode;
                    document.getElementById("modalCustomerName").textContent = orderParams.name;
                    document.getElementById("modalGrandTotal").textContent   = "₹" + orderParams.grandTotal;

                    const modal = document.getElementById("orderSuccessModal");
                    if (modal) modal.classList.add("active");
                    showToast("🎉 Cashfree payment verified! Order confirmed.");
                } else {
                    showToast("⚠️ Payment not confirmed yet. Status: " + (verifyData.message || "Pending"));
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `<span>Retry Cashfree Payment • ₹${orderParams.grandTotal}</span>`;
                    }
                }
            } catch (vErr) {
                console.error("Verification error:", vErr);
                showToast("⚠️ Network issue while verifying payment.");
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = `<span>Retry Cashfree Payment • ₹${orderParams.grandTotal}</span>`;
                }
            }
        });

    } catch (err) {
        console.error("[Cashfree] Error:", err);
        showToast("❌ " + err.message);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<span>Pay via Cashfree • Instant Checkout</span>`;
        }
    }
}

// Expose Cashfree helpers globally
window._initCashfreePayment = _initCashfreePayment;

// ─────────────────────────────────────────────────────────────

// Expose functions globally for onclick handlers
window.changeQty = changeQty;
window.removeItem = removeItem;
window.clearCart = clearCart;
window.applyCoupon = applyCoupon;
window.quickApplyCoupon = quickApplyCoupon;
window.removeCoupon = removeCoupon;
window.appendInstruction = appendInstruction;
window.setAddressType = setAddressType;
window.selectPaymentMethod = selectPaymentMethod;
window.detectGPSLocation = detectGPSLocation;
window.placeOrder = placeOrder;

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", loadCartData);
} else {
    loadCartData();
}
</script>

</body>
</html>