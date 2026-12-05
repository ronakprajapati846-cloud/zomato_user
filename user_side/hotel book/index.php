<?php
session_start();

/*
=========================================================
CRAVINGO TABLE BOOKING
Supabase Cloud Database
=========================================================

Your login should set these PHP session values:
$_SESSION['user_id']
$_SESSION['user_name']
$_SESSION['user_email']
$_SESSION['user_phone']

If your login uses different names, change them below.
*/

$userSession = $_SESSION['user'] ?? [];
$account = [
    "id"    => $_SESSION["user_id"] ?? ($userSession["id"] ?? ($userSession["uid"] ?? "")),
    "name"  => $_SESSION["user_name"] ?? ($_SESSION["name"] ?? ($userSession["name"] ?? "")),
    "email" => $_SESSION["user_email"] ?? ($_SESSION["email"] ?? ($userSession["email"] ?? "")),
    "phone" => $_SESSION["user_phone"] ?? ($_SESSION["phone"] ?? ($userSession["phone"] ?? ""))
];
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Table Booking — Cravingo Bite Rush</title>

<!-- Google Fonts & Common CSS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../zomato-common.css">

<style>

/* =========================================================
   RESET & SYSTEM
========================================================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;
}

body{
    background:#f8fafc;
    color:#1e293b;
    min-height:100vh;
}


/* =========================================================
   HERO
========================================================= */

.hero{
    min-height:390px;

    background:
        linear-gradient(
            rgba(0,0,0,.52),
            rgba(0,0,0,.60)
        ),
        url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1800&q=85");

    background-size:cover;
    background-position:center;

    color:white;

    padding:80px 6% 55px;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.hero h1{
    font-size:52px;
    font-weight:900;
    line-height:1.15;
    letter-spacing:-0.5px;
    margin-bottom:12px;
}

.hero p{
    font-size:19px;
    color:rgba(255,255,255,.9);
    margin-bottom:30px;
}

.hero-features{
    display:flex;
    flex-wrap:wrap;
    gap:50px;
}

.hero-feature{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:17px;
}

.hero-feature-icon{
    font-size:27px;
}


/* =========================================================
   BOOKING BAR
========================================================= */

.booking-bar{
    width:90%;
    margin:-42px auto 40px;

    background:white;

    border-radius:16px;

    padding:20px;

    display:grid;

    grid-template-columns:
        1fr 1fr 1fr 1fr;

    gap:13px;

    position:relative;
    z-index:20;

    box-shadow:
        0 8px 30px rgba(0,0,0,.13);
}

.booking-input{
    border:1px solid #dedede;

    border-radius:10px;

    padding:10px 16px;

    display:flex;
    align-items:center;

    gap:12px;

    background:#fff;
}

.booking-input-icon{
    font-size:25px;
}

.booking-input-content{
    width:100%;
}

.booking-input-content label{
    display:block;
    color:#777;
    font-size:12px;
    margin-bottom:4px;
}

.booking-input-content input,
.booking-input-content select{
    width:100%;
    border:none;
    outline:none;
    background:white;
    font-size:15px;
    color:#222;
}

.availability-btn{
    border:none;
    background:#e23744;
    color:white;

    border-radius:10px;

    font-size:15px;
    font-weight:700;

    cursor:pointer;

    transition:.2s;
}

.availability-btn:hover{
    background:#c92d39;
}


/* =========================================================
   MAIN
========================================================= */

.main-container{
    width:90%;
    max-width:1450px;
    margin:auto;
}

.booking-layout{
    display:grid;

    grid-template-columns:
        270px
        minmax(0,1fr)
        320px;

    gap:25px;

    align-items:start;
}

.section-title{
    font-family:Georgia,serif;
    font-size:27px;
    margin-bottom:17px;
}


/* =========================================================
   TABLE TYPE
========================================================= */

.table-types{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.table-type{
    background:white;

    border:1px solid #e2e2e2;

    border-radius:12px;

    padding:10px;

    display:flex;
    align-items:center;

    gap:12px;

    cursor:pointer;

    transition:.2s;
}

.table-type:hover{
    transform:translateY(-2px);
    border-color:#e23744;
}

.table-type.active{
    border:2px solid #e23744;
    background:#fff7f7;
}

.table-type img{
    width:90px;
    height:68px;

    object-fit:cover;

    border-radius:8px;
}

.table-type-info h3{
    font-size:15px;
    margin-bottom:5px;
}

.table-type-info p{
    font-size:12px;
    color:#777;
}


/* =========================================================
   FLOOR HEADER
========================================================= */

.floor-header{
    display:flex;
    justify-content:space-between;
    align-items:center;

    gap:15px;

    margin-bottom:15px;
}

.legend{
    display:flex;
    gap:14px;
    flex-wrap:wrap;

    font-size:12px;
}

.legend-item{
    display:flex;
    align-items:center;
    gap:5px;
}

.legend-dot{
    width:12px;
    height:12px;
    border-radius:50%;
}

.available-dot{
    background:#10b981;
}

.booked-dot{
    background:#64748b;
}

.selected-dot{
    background:#e23744;
}


/* =========================================================
   ARCHITECTURAL FLOOR PLAN & REALISTIC TABLES
========================================================= */

.floor-plan{
    width:100%;
    min-height:650px;
    background-color:#f8fafc;
    background-image:
        radial-gradient(#cbd5e1 1.2px, transparent 1.2px),
        radial-gradient(#e2e8f0 1.2px, #f8fafc 1.2px);
    background-size:24px 24px;
    background-position:0 0, 12px 12px;
    border:2px solid #e2e8f0;
    border-radius:20px;
    padding:50px 30px 45px 55px;
    position:relative;
    overflow:hidden;
    box-shadow:inset 0 2px 12px rgba(0,0,0,0.03);
}

/* Plants */
.floor-plant{
    position:absolute;
    font-size:28px;
    z-index:1;
    filter:drop-shadow(0 4px 6px rgba(0,0,0,0.1));
}

.plant-1{
    top:14px;
    left:16px;
}

.plant-2{
    top:14px;
    right:16px;
}

.plant-3{
    bottom:14px;
    left:16px;
}

.plant-4{
    bottom:14px;
    right:16px;
}


/* =========================================================
   ENTRANCE
========================================================= */

.entrance{
    position:absolute;
    left:0;
    top:160px;
    width:34px;
    height:140px;
    background:linear-gradient(180deg,#ffffff,#f1f5f9);
    border:1.5px solid #cbd5e1;
    border-left:none;
    border-radius:0 8px 8px 0;
    display:flex;
    justify-content:center;
    align-items:center;
    writing-mode:vertical-rl;
    font-weight:800;
    font-size:11px;
    color:#475569;
    letter-spacing:1.5px;
    text-transform:uppercase;
    z-index:10;
    box-shadow:2px 4px 10px rgba(0,0,0,0.06);
}


/* =========================================================
   TABLE GRID
========================================================= */

.tables-grid{
    width:100%;
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    grid-template-rows:repeat(5,1fr);
    column-gap:26px;
    row-gap:42px;
    position:relative;
    z-index:5;
    align-items:center;
    justify-items:center;
}


/* =========================================================
   COMMON REALISTIC TABLE DESIGN SYSTEM
========================================================= */

.restaurant-table,
.booth-table,
.vip-table{
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    user-select:none;
    transition:transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, border-color 0.2s ease, background 0.25s ease;
    flex-shrink:0;
    text-align:center;
}

.restaurant-table .tbl-num,
.booth-table .tbl-num,
.vip-table .tbl-num{
    font-size:14px;
    font-weight:900;
    line-height:1.1;
    color:#ffffff;
    letter-spacing:-0.2px;
    text-shadow:0 1px 2px rgba(0,0,0,0.25);
}

.restaurant-table .tbl-seats,
.booth-table .tbl-seats,
.vip-table .tbl-seats{
    font-size:9.5px;
    font-weight:700;
    opacity:0.92;
    color:#ffffff;
    margin-top:2px;
    letter-spacing:0.3px;
    text-transform:uppercase;
}


/* =========================================================
   1. ROUND TABLE (2 SEATER / ROMANTIC TOP)
========================================================= */

.round-table{
    width:76px;
    height:76px;
    border-radius:50%;
    background:linear-gradient(135deg,#10b981 0%,#059669 100%);
    border:3.5px solid #ffffff;
    box-shadow:0 6px 16px rgba(16,185,129,0.28), 0 2px 6px rgba(0,0,0,0.08);
}

.round-table:hover:not(.booked){
    transform:translateY(-4px) scale(1.05);
    box-shadow:0 12px 24px rgba(16,185,129,0.38);
}

/* 2 Curved Chairs Top and Bottom */
.round-table::before,
.round-table::after{
    content:"";
    position:absolute;
    width:32px;
    height:9px;
    border-radius:5px;
    background:#047857;
    border:1.5px solid #ffffff;
    box-shadow:0 2px 5px rgba(0,0,0,0.12);
    left:50%;
    transform:translateX(-50%);
    transition:all 0.25s ease;
}

.round-table::before{
    top:-11px;
}

.round-table::after{
    bottom:-11px;
}


/* =========================================================
   2. RECTANGLE TABLE (4 SEATER STANDARD)
========================================================= */

.rectangle-table{
    width:104px;
    height:60px;
    border-radius:12px;
    background:linear-gradient(135deg,#10b981 0%,#059669 100%);
    border:3.5px solid #ffffff;
    box-shadow:0 6px 16px rgba(16,185,129,0.28), 0 2px 6px rgba(0,0,0,0.08);
}

.rectangle-table:hover:not(.booked){
    transform:translateY(-4px) scale(1.04);
    box-shadow:0 12px 24px rgba(16,185,129,0.38);
}

/* 4 Chairs: 2 on top, 2 on bottom */
.rectangle-table::before{
    content:"";
    position:absolute;
    top:-11px;
    left:14px;
    width:26px;
    height:8px;
    border-radius:4px;
    background:#047857;
    border:1.5px solid #ffffff;
    box-shadow:42px 0 0 #047857, 0 2px 4px rgba(0,0,0,0.1);
    transition:all 0.25s ease;
}

.rectangle-table::after{
    content:"";
    position:absolute;
    bottom:-11px;
    left:14px;
    width:26px;
    height:8px;
    border-radius:4px;
    background:#047857;
    border:1.5px solid #ffffff;
    box-shadow:42px 0 0 #047857, 0 2px 4px rgba(0,0,0,0.1);
    transition:all 0.25s ease;
}


/* =========================================================
   3. LARGE TABLE (6 SEATER BANQUET)
========================================================= */

.large-table{
    width:126px;
    height:60px;
    border-radius:12px;
    background:linear-gradient(135deg,#10b981 0%,#059669 100%);
    border:3.5px solid #ffffff;
    box-shadow:0 6px 16px rgba(16,185,129,0.28), 0 2px 6px rgba(0,0,0,0.08);
}

.large-table:hover:not(.booked){
    transform:translateY(-4px) scale(1.04);
    box-shadow:0 12px 24px rgba(16,185,129,0.38);
}

/* 6 Chairs: 3 on top, 3 on bottom */
.large-table::before{
    content:"";
    position:absolute;
    top:-11px;
    left:12px;
    width:24px;
    height:8px;
    border-radius:4px;
    background:#047857;
    border:1.5px solid #ffffff;
    box-shadow:36px 0 0 #047857, 72px 0 0 #047857, 0 2px 4px rgba(0,0,0,0.1);
    transition:all 0.25s ease;
}

.large-table::after{
    content:"";
    position:absolute;
    bottom:-11px;
    left:12px;
    width:24px;
    height:8px;
    border-radius:4px;
    background:#047857;
    border:1.5px solid #ffffff;
    box-shadow:36px 0 0 #047857, 72px 0 0 #047857, 0 2px 4px rgba(0,0,0,0.1);
    transition:all 0.25s ease;
}


/* =========================================================
   4. BOOTH TABLE (COZY BANQUETTE SOFA)
========================================================= */

.booth-table{
    width:114px;
    height:66px;
    border-radius:12px;
    background:linear-gradient(135deg,#d97706 0%,#b45309 100%);
    border:3.5px solid #ffffff;
    box-shadow:0 6px 18px rgba(180,83,9,0.3), 0 2px 6px rgba(0,0,0,0.08);
}

.booth-table:hover:not(.booked){
    transform:translateY(-4px) scale(1.04);
    box-shadow:0 12px 24px rgba(180,83,9,0.4);
}

/* Banquette Sofa Back Wrap */
.booth-table::before{
    content:"";
    position:absolute;
    top:-12px;
    left:-4px;
    right:-4px;
    height:12px;
    background:#92400e;
    border-radius:8px 8px 0 0;
    box-shadow:0 -2px 6px rgba(0,0,0,0.15);
    border:1.5px solid #ffffff;
    border-bottom:none;
    transition:all 0.25s ease;
}

.booth-table::after{
    content:"";
    position:absolute;
    bottom:-10px;
    left:16px;
    right:16px;
    height:8px;
    background:#92400e;
    border-radius:0 0 5px 5px;
    border:1.5px solid #ffffff;
    border-top:none;
    transition:all 0.25s ease;
}


/* =========================================================
   5. VIP ROYAL SUITE TABLE
========================================================= */

.vip-table{
    width:124px;
    height:66px;
    border-radius:16px;
    background:linear-gradient(135deg,#eab308 0%,#ca8a04 100%);
    border:3.5px solid #ffffff;
    box-shadow:0 6px 20px rgba(202,138,4,0.35), 0 2px 8px rgba(0,0,0,0.1);
}

.vip-table:hover:not(.booked){
    transform:translateY(-4px) scale(1.04);
    box-shadow:0 14px 28px rgba(202,138,4,0.45);
}

/* VIP Velvet Armchair Cushions */
.vip-table::before{
    content:"";
    position:absolute;
    top:-11px;
    left:16px;
    width:28px;
    height:8px;
    border-radius:4px;
    background:#a16207;
    border:1.5px solid #ffffff;
    box-shadow:56px 0 0 #a16207, 0 2px 4px rgba(0,0,0,0.12);
    transition:all 0.25s ease;
}

.vip-table::after{
    content:"";
    position:absolute;
    bottom:-11px;
    left:16px;
    width:28px;
    height:8px;
    border-radius:4px;
    background:#a16207;
    border:1.5px solid #ffffff;
    box-shadow:56px 0 0 #a16207, 0 2px 4px rgba(0,0,0,0.12);
    transition:all 0.25s ease;
}


/* =========================================================
   SELECTED STATE (CRAVINGO BRAND RED GLOW)
========================================================= */

.restaurant-table.selected,
.booth-table.selected,
.vip-table.selected{
    background:linear-gradient(135deg,#e23744 0%,#ff5252 100%) !important;
    border-color:#ffffff !important;
    box-shadow:0 0 0 4px rgba(226,55,68,0.35), 0 10px 25px rgba(226,55,68,0.45) !important;
    transform:translateY(-4px) scale(1.06) !important;
    z-index:10;
}

.round-table.selected::before,
.round-table.selected::after,
.rectangle-table.selected::before,
.rectangle-table.selected::after,
.large-table.selected::before,
.large-table.selected::after,
.booth-table.selected::before,
.booth-table.selected::after,
.vip-table.selected::before,
.vip-table.selected::after{
    background:#be123c !important;
    border-color:#ffffff !important;
}

.rectangle-table.selected::before,
.rectangle-table.selected::after{
    box-shadow:42px 0 0 #be123c !important;
}

.large-table.selected::before,
.large-table.selected::after{
    box-shadow:36px 0 0 #be123c, 72px 0 0 #be123c !important;
}

.vip-table.selected::before,
.vip-table.selected::after{
    box-shadow:56px 0 0 #be123c !important;
}


/* =========================================================
   BOOKED / OCCUPIED STATE
========================================================= */

.restaurant-table.booked,
.booth-table.booked,
.vip-table.booked{
    background:linear-gradient(135deg,#64748b 0%,#475569 100%) !important;
    border-color:#e2e8f0 !important;
    cursor:not-allowed !important;
    opacity:0.68 !important;
    transform:none !important;
    box-shadow:0 2px 6px rgba(0,0,0,0.08) !important;
}

.round-table.booked::before,
.round-table.booked::after,
.rectangle-table.booked::before,
.rectangle-table.booked::after,
.large-table.booked::before,
.large-table.booked::after,
.booth-table.booked::before,
.booth-table.booked::after,
.vip-table.booked::before,
.vip-table.booked::after{
    background:#334155 !important;
    border-color:#cbd5e1 !important;
}

.rectangle-table.booked::before,
.rectangle-table.booked::after{
    box-shadow:42px 0 0 #334155 !important;
}

.large-table.booked::before,
.large-table.booked::after{
    box-shadow:36px 0 0 #334155, 72px 0 0 #334155 !important;
}

.vip-table.booked::before,
.vip-table.booked::after{
    box-shadow:56px 0 0 #334155 !important;
}


/* =========================================================
   SELECTED CARD
========================================================= */

.selected-card{

    background:white;

    border-radius:15px;

    padding:18px;

    box-shadow:
        0 5px 20px rgba(0,0,0,.06);
}

.selected-card h2{

    font-family:Georgia,serif;

    font-size:25px;

    margin-bottom:18px;
}

.selected-image-wrapper{
    position:relative;
}

.selected-image{

    width:100%;

    height:175px;

    object-fit:cover;

    border-radius:10px;

    display:block;
}

.selected-table-number{

    position:absolute;

    top:12px;
    right:12px;

    background:#e23744;

    color:white;

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:700;
}


/* =========================================================
   DETAILS
========================================================= */

.booking-details{

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:20px 8px;

    margin:20px 0;
}

.booking-detail{

    display:flex;

    align-items:center;

    gap:8px;
}

.detail-icon{
    font-size:21px;
}

.booking-detail small{

    display:block;

    color:#777;

    font-size:11px;

    margin-bottom:3px;
}

.booking-detail strong{

    display:block;

    font-size:13px;
}


/* =========================================================
   CONFIRM
========================================================= */

.confirm-btn{

    width:100%;

    border:none;

    background:#e23744;

    color:white;

    padding:14px;

    border-radius:9px;

    font-size:15px;

    font-weight:700;

    cursor:pointer;

    transition:.2s;
}

.confirm-btn:hover{
    background:#c92d39;
}


/* =========================================================
   BOTTOM FEATURES
========================================================= */

.bottom-features{

    margin:35px 0;

    background:#fff1ee;

    border-radius:15px;

    padding:23px;

    display:grid;

    grid-template-columns:
        repeat(4,1fr);
}

.bottom-feature{

    display:flex;

    align-items:center;

    justify-content:center;

    gap:13px;

    border-right:1px solid #ddd;

    padding:5px 15px;
}

.bottom-feature:last-child{
    border-right:none;
}

.bottom-feature-icon{

    color:#e23744;

    font-size:30px;
}

.bottom-feature h4{

    font-size:15px;

    margin-bottom:4px;
}

.bottom-feature p{

    font-size:12px;

    color:#777;
}


/* =========================================================
   MODAL
========================================================= */

.modal{

    display:none;

    position:fixed;

    inset:0;

    background:rgba(0,0,0,.65);

    z-index:1000;

    justify-content:center;

    align-items:center;

    padding:20px;
}

.modal.show{
    display:flex;
}

.modal-box{

    width:450px;

    max-width:100%;

    background:white;

    border-radius:16px;

    padding:28px;

    position:relative;
}

.close-modal{

    position:absolute;

    top:12px;

    right:18px;

    font-size:28px;

    cursor:pointer;

    color:#555;
}

.modal-box h2{

    font-family:Georgia,serif;

    margin-bottom:8px;
}

.modal-subtitle{

    color:#777;

    font-size:14px;

    margin-bottom:18px;
}

.booking-summary{

    background:#f7f7f7;

    padding:16px;

    border-radius:10px;

    line-height:2;

    margin:15px 0 20px;

    font-size:14px;
}

.booking-summary span{

    font-weight:700;

    color:#e23744;
}


/* =========================================================
   SUCCESS
========================================================= */

.success-box{

    text-align:center;

    display:none;
}

.success-icon{

    width:70px;
    height:70px;

    border-radius:50%;

    background:#e8f8ed;

    color:#27b85b;

    font-size:45px;

    display:flex;

    justify-content:center;

    align-items:center;

    margin:0 auto 18px;
}

.success-box h2{

    color:#27a956;

    margin-bottom:10px;
}

.success-box p{

    color:#777;

    margin-bottom:20px;
}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:1200px){

    .booking-layout{

        grid-template-columns:
            240px
            minmax(0,1fr);
    }

    .selected-section{

        grid-column:1/-1;
    }

    .booking-bar{

        grid-template-columns:
            1fr 1fr;
    }

    .tables-grid{

        column-gap:25px;
    }
}


/* =========================================================
   TABLET / SMALL LAPTOP
========================================================= */

@media(max-width:900px){

    .booking-layout{

        grid-template-columns:1fr;
    }

    .floor-plan{

        min-height:650px;
    }

    .tables-grid{

        grid-template-columns:
            repeat(4,minmax(90px,1fr));

        column-gap:20px;
    }

    .bottom-features{

        grid-template-columns:
            1fr 1fr;

        gap:15px;
    }

    .bottom-feature{

        border-right:none;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:650px){

    .hero{

        min-height:430px;

        padding:60px 25px 45px;
    }

    .hero h1{

        font-size:42px;
    }

    .hero p{

        font-size:18px;
    }

    .hero-features{

        display:grid;

        grid-template-columns:
            1fr 1fr;

        gap:18px;
    }

    .booking-bar{

        width:92%;

        grid-template-columns:1fr;
    }

    .main-container{

        width:92%;
    }

    .floor-plan{

        overflow-x:auto;

        padding:45px 30px;

    }

    /*
       Mobile floor plan gets a fixed internal width
       so tables never overlap/cut.
    */

    .tables-grid{

        min-width:570px;

        grid-template-columns:
            repeat(4,110px);

        column-gap:20px;

        row-gap:45px;

        justify-content:center;
    }

    .floor-header{

        flex-direction:column;

        align-items:flex-start;
    }

    .bottom-features{

        grid-template-columns:1fr;
    }

    .bottom-feature{

        justify-content:flex-start;

        border-bottom:1px solid #ddd;

        padding:15px;
    }

    .bottom-feature:last-child{

        border-bottom:none;
    }

}


/* =========================================================
   VERY SMALL MOBILE
========================================================= */

@media(max-width:400px){

    .hero h1{
        font-size:36px;
    }

    .hero-features{
        grid-template-columns:1fr;
    }

    .tables-grid{

        min-width:570px;

        grid-template-columns:
            repeat(4,110px);

        column-gap:18px;
    }

}



/* =========================================================
   CRAVINGO NAVIGATION - COPIED FROM ORDER FOOD PAGE
========================================================= */
.zomato-header{
background:#fff;border-bottom:1px solid #e8e8e8;padding:0 40px;height:72px;
display:flex;justify-content:space-between;align-items:center;position:sticky;
top:0;z-index:5000;box-shadow:0 2px 8px rgba(0,0,0,.04)
}
.zomato-logo{display:flex;align-items:center;gap:10px;text-decoration:none}
.logo-badge{width:42px;height:42px;background:linear-gradient(135deg,#e23744,#ff5252);
border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#fff}
.logo-text .brand-name{font-size:22px;font-weight:900;color:#e23744;letter-spacing:-.5px;display:block;line-height:1}
.logo-text .brand-tag{font-size:10px;font-weight:700;color:#696969;letter-spacing:2px;text-transform:uppercase;display:block;margin-top:3px}
.header-center-location{display:flex;align-items:center;gap:8px;background:#f1f5f9;border:1px solid #e2e8f0;padding:7px 16px;border-radius:50px;cursor:pointer}
.location-icon{color:#e23744}.location-text{font-size:13px;font-weight:700}
.header-right{display:flex;align-items:center;gap:16px}
.header-link{color:#333;text-decoration:none;font-size:14px;font-weight:600;padding:8px 14px;border-radius:8px;display:inline-flex;align-items:center;gap:6px}
.header-link:hover{color:#e23744;background:#fff5f5}
.cart-wrap{position:relative;display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:#f8fafc;border:1px solid #e8e8e8;border-radius:10px;text-decoration:none;font-size:18px;color:#333}
.cart-badge{position:absolute;top:-6px;right:-6px;background:#e23744;color:#fff;border-radius:50%;width:20px;height:20px;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid #fff}
.header-btn{background:linear-gradient(135deg,#e23744,#ff5252);color:#fff!important;padding:9px 20px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 4px 14px rgba(226,55,68,.3)}
@media(max-width:1100px){.header-center-location{display:none}.header-link{display:inline-flex}}
@media(max-width:700px){
.zomato-header{padding:0 15px;overflow-x:auto;justify-content:flex-start;gap:20px}
.zomato-logo{flex:0 0 auto}.header-right{flex:0 0 auto}
.header-link{display:inline-flex}.header-center-location{display:none}
}

/* =========================================================
   PROPER BOOKING DETAILS FORM
========================================================= */
.booking-person-section{
    margin:18px 0 20px;
    padding:18px;
    background:#fff;
    border:1px solid #e5e5e5;
    border-radius:14px;
}

.booking-person-section h3{
    font-size:18px;
    margin:0 0 6px;
}

.booking-person-subtitle{
    color:#777;
    font-size:12px;
    margin-bottom:15px;
}

.account-box{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:12px;
    padding:14px;
    margin-bottom:14px;
}

.account-box-title{
    font-size:12px;
    color:#777;
    margin-bottom:8px;
    font-weight:700;
}

.account-detail{
    display:flex;
    gap:8px;
    margin:6px 0;
    font-size:13px;
}

.account-detail strong{
    min-width:55px;
    color:#333;
}

.person-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-top:12px;
}

.person-action-btn{
    border:1px solid #e23744;
    background:white;
    color:#e23744;
    border-radius:9px;
    padding:9px 13px;
    font-size:13px;
    font-weight:700;
    cursor:pointer;
}

.person-action-btn.active,
.person-action-btn:hover{
    background:#e23744;
    color:white;
}

.other-person-form{
    display:none;
    margin-top:16px;
    padding:18px;
    border:1px solid #ececec;
    border-radius:14px;
    background:linear-gradient(180deg,#fff,#fafafa);
    box-shadow:0 5px 18px rgba(0,0,0,.05);
}

.other-person-form.show{
    display:block;
    animation:otherPersonFormIn .2s ease;
}

@keyframes otherPersonFormIn{
    from{opacity:0;transform:translateY(-5px)}
    to{opacity:1;transform:translateY(0)}
}

.other-form-header{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:17px;
}

.other-form-icon{
    width:42px;
    height:42px;
    border-radius:11px;
    background:#fff0f0;
    color:#e23744;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    flex-shrink:0;
}

.other-form-header h4{
    margin:0;
    font-size:16px;
    color:#222;
}

.other-form-header p{
    margin:3px 0 0;
    font-size:11px;
    color:#777;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:13px;
}

.form-group{
    margin-bottom:13px;
}

.form-group.full{
    grid-column:1/-1;
}

.form-group label{
    display:flex;
    align-items:center;
    gap:4px;
    font-size:12px;
    font-weight:700;
    margin-bottom:6px;
    color:#444;
}

.form-required{
    color:#e23744;
}

.form-input-wrap{
    position:relative;
}

.form-input-icon{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    font-size:15px;
    opacity:.75;
    pointer-events:none;
}

.form-group input{
    width:100%;
    height:44px;
    padding:11px 12px 11px 38px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    background:#fff;
    font-size:13px;
    transition:.2s;
}

.form-group input:focus{
    border-color:#e23744;
    box-shadow:0 0 0 3px rgba(226,55,68,.08);
}

.form-group input::placeholder{
    color:#aaa;
}

.form-alert{
    display:none;
    padding:11px 12px;
    margin-top:4px;
    border-radius:10px;
    background:#fff4f4;
    border:1px solid #ffd7d7;
    color:#c92d39;
    font-size:12px;
    line-height:1.5;
}

.form-alert.show{
    display:block;
}

.other-form-note{
    display:flex;
    gap:8px;
    align-items:flex-start;
    margin-top:5px;
    padding:10px 11px;
    border-radius:9px;
    background:#fff8e8;
    color:#806000;
    font-size:11px;
    line-height:1.45;
}

.other-form-note span:first-child{
    font-size:14px;
}

@media(max-width:600px){
    .form-row{
        grid-template-columns:1fr;
        gap:0;
    }

    .other-person-form{
        padding:14px;
    }
}

.booking-status-msg, .firebase-status{
    font-size:11px;
    margin-top:10px;
    color:#777;
}

@media(max-width:600px){
    .form-row{
        grid-template-columns:1fr;
    }
}



/* =========================================================
   COMPACT ANOTHER PERSON FORM / BOOKING MODAL
========================================================= */
.modal-box{
    width:500px;
    max-width:calc(100vw - 28px);
    max-height:92vh;
    overflow-y:auto;
    padding:20px;
    border-radius:14px;
}

.modal-box::-webkit-scrollbar{width:5px}
.modal-box::-webkit-scrollbar-thumb{background:#ddd;border-radius:10px}

.booking-summary{
    padding:11px 13px;
    margin:10px 0 13px;
    line-height:1.75;
    font-size:12px;
}

.account-box{
    padding:11px;
    margin-bottom:10px;
    border-radius:10px;
}

.account-box-title{
    font-size:10px;
    margin-bottom:6px;
}

.account-detail{
    gap:6px;
    margin:4px 0;
    font-size:11px;
}

.account-detail strong{min-width:48px}

.person-actions{
    gap:7px;
    margin-top:9px;
}

.person-action-btn{
    padding:7px 10px;
    border-radius:7px;
    font-size:11px;
}

.other-person-form{
    margin-top:9px;
    padding:11px;
    border-radius:10px;
    box-shadow:0 3px 12px rgba(0,0,0,.04);
}

.other-form-header{
    gap:8px;
    margin-bottom:10px;
}

.other-form-icon{
    width:30px;
    height:30px;
    border-radius:8px;
    font-size:15px;
}

.other-form-header h4{font-size:12px}
.other-form-header p{
    margin-top:2px;
    font-size:9px;
    line-height:1.3;
}

.form-row{gap:8px}
.form-group{margin-bottom:8px}

.form-group label{
    gap:2px;
    font-size:9px;
    margin-bottom:4px;
}

.form-input-icon{
    left:8px;
    font-size:11px;
}

.form-group input{
    height:34px;
    padding:7px 8px 7px 27px;
    border-radius:7px;
    font-size:10px;
}

.form-alert{
    padding:7px 8px;
    margin-top:2px;
    border-radius:7px;
    font-size:9px;
}

.other-form-note{
    gap:5px;
    margin-top:3px;
    padding:7px 8px;
    border-radius:7px;
    font-size:8px;
    line-height:1.35;
}

.other-form-note span:first-child{font-size:11px}

.booking-status-msg, .firebase-status{
    font-size:9px;
    margin-top:6px;
}

@media(max-width:600px){
    .modal{padding:10px}
    .modal-box{
        width:100%;
        max-width:360px;
        padding:15px;
        border-radius:12px;
    }

    .modal-box h2{font-size:20px}
    .modal-subtitle{font-size:11px;margin-bottom:10px}

    .other-person-form{padding:10px}
    .form-row{gap:7px}
}

</style>


<!-- =========================================================
     SUPABASE INTEGRATION & USER AUTH SYNC
========================================================= -->
<script type="module">
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

const supabaseClient = createClient(
    'https://vjdlktpozthgdxcxytqg.supabase.co',
    'sb_publishable_dC16UwcXBE0FsLYpMjZFRw_BPoXprbD'
);
window.supabaseAuthClient = supabaseClient;
window.cravingoSupabaseReady = true;
console.log("⚡ Supabase ready for table bookings & user auth!");

if (typeof syncAndLoadUser === 'function') {
    syncAndLoadUser();
}
</script>

</head>


<body>

<!-- ── CRAVINGO COMMON HEADER ── -->
<nav class="zomato-header">
    <a href="../cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Bite Rush</span>
        </div>
    </a>
    <div class="header-right">
        <a href="../cravingo-index.php" class="header-link">🏠 Home</a>
        <a href="../cravingo-dining.php" class="header-link">🍽️ Dining</a>
        <a href="../bar/index.php" class="header-link">🍸 Nightlife</a>
        <a href="index.php" class="header-link active">🏨 Hotel Booking</a>
        <a href="../cravingo-cart.php" class="cart-wrap">🛒<span class="cart-badge" id="cartCount">0</span></a>
        <a href="../cravingo-account.php" class="header-link">👤 Account</a>
    </div>
</nav>



<!-- =========================================================
     HERO
========================================================= -->

<section class="hero">

    <h1>
        Book Your Table
    </h1>

    <p>
        Enjoy a great dining experience with your family and friends.
    </p>


    <div class="hero-features">

        <div class="hero-feature">

            <span class="hero-feature-icon">
                🍴
            </span>

            <span>
                Delicious Food
            </span>

        </div>


        <div class="hero-feature">

            <span class="hero-feature-icon">
                👥
            </span>

            <span>
                Comfortable Seating
            </span>

        </div>


        <div class="hero-feature">

            <span class="hero-feature-icon">
                ♡
            </span>

            <span>
                Best Ambience
            </span>

        </div>


        <div class="hero-feature">

            <span class="hero-feature-icon">
                ☆
            </span>

            <span>
                Family Friendly
            </span>

        </div>

    </div>

</section>


<!-- =========================================================
     BOOKING BAR
========================================================= -->

<div class="booking-bar">

    <div class="booking-input">
        <div class="booking-input-icon">
            🍕
        </div>
        <div class="booking-input-content">
            <label>
                Restaurant / Venue
            </label>
            <select id="bookingRestaurant" onchange="updateBookingDetails()">
                <option value="Pizza Palace" selected>Pizza Palace</option>
                <option value="Grand Cravingo Hotel & Dining">Grand Cravingo Hotel & Dining</option>
                <option value="Skyline Lounge">Skyline Lounge</option>
                <option value="Neon Dreams">Neon Dreams</option>
            </select>
        </div>
    </div>

    <div class="booking-input">

        <div class="booking-input-icon">
            📅
        </div>

        <div class="booking-input-content">

            <label>
                Date
            </label>

            <input
                type="date"
                id="bookingDate"
            >

        </div>

    </div>


    <div class="booking-input">

        <div class="booking-input-icon">
            🕐
        </div>

        <div class="booking-input-content">

            <label>
                Time
            </label>

            <select id="bookingTime">

                <option>06:00 PM</option>

                <option>06:30 PM</option>

                <option selected>07:00 PM</option>

                <option>07:30 PM</option>

                <option>08:00 PM</option>

                <option>08:30 PM</option>

                <option>09:00 PM</option>

                <option>09:30 PM</option>

                <option>10:00 PM</option>

            </select>

        </div>

    </div>


    <div class="booking-input">

        <div class="booking-input-icon">
            👥
        </div>

        <div class="booking-input-content">

            <label>
                Guests
            </label>

            <select id="guests">

                <option>1 Person</option>

                <option>2 People</option>

                <option selected>4 People</option>

                <option>6 People</option>

                <option>8 People</option>

                <option>10 People</option>

                <option>12 People</option>

            </select>

        </div>

    </div>


    <button
        class="availability-btn"
        onclick="checkAvailability()"
    >
        Check Availability →
    </button>

</div>


<!-- =========================================================
     MAIN
========================================================= -->

<div class="main-container">

<div class="booking-layout">


<!-- =========================================================
     TABLE TYPES
========================================================= -->

<section>

    <h2 class="section-title">
        Select Table Type
    </h2>


    <div class="table-types">


        <div
            class="table-type active"
            onclick="selectTableType(this,'2 Seater')"
        >

            <img
                src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=400&q=80"
                alt="2 Seater"
            >

            <div class="table-type-info">

                <h3>2 Seater</h3>

                <p>
                    Perfect for couples
                </p>

            </div>

        </div>


        <div
            class="table-type"
            onclick="selectTableType(this,'4 Seater')"
        >

            <img
                src="https://images.unsplash.com/photo-1579684947550-22e945225d9a?auto=format&fit=crop&w=400&q=80"
                alt="4 Seater"
            >

            <div class="table-type-info">

                <h3>4 Seater</h3>

                <p>
                    Ideal for small groups
                </p>

            </div>

        </div>


        <div
            class="table-type"
            onclick="selectTableType(this,'6 Seater')"
        >

            <img
                src="https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=400&q=80"
                alt="6 Seater"
            >

            <div class="table-type-info">

                <h3>6 Seater</h3>

                <p>
                    Great for families
                </p>

            </div>

        </div>


        <div
            class="table-type"
            onclick="selectTableType(this,'VIP Table')"
        >

            <img
                src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=400&q=80"
                alt="VIP Table"
            >

            <div class="table-type-info">

                <h3>VIP Table</h3>

                <p>
                    Premium dining experience
                </p>

            </div>

        </div>


    </div>

</section>


<!-- =========================================================
     FLOOR PLAN
========================================================= -->

<section>


    <div class="floor-header">

        <h2 class="section-title">
            Restaurant Floor Plan
        </h2>


        <div class="legend">

            <div class="legend-item">

                <span class="legend-dot available-dot"></span>

                Available

            </div>


            <div class="legend-item">

                <span class="legend-dot booked-dot"></span>

                Booked

            </div>


            <div class="legend-item">

                <span class="legend-dot selected-dot"></span>

                Selected

            </div>

        </div>

    </div>


    <div class="floor-plan">


        <div class="floor-plant plant-1">
            🌿
        </div>

        <div class="floor-plant plant-2">
            🌿
        </div>

        <div class="floor-plant plant-3">
            🌿
        </div>

        <div class="floor-plant plant-4">
            🌿
        </div>


        <div class="entrance">
            Entrance
        </div>


        <!-- =================================================
             20 TABLES
        ================================================= -->

        <div class="tables-grid">

            <!-- ROW 1 -->
            <div class="restaurant-table round-table" onclick="selectTable(this,1)" title="Table 1 - 2 Seater">
                <span class="tbl-num">1</span>
                <span class="tbl-seats">2 Seats</span>
            </div>

            <div class="restaurant-table rectangle-table" onclick="selectTable(this,2)" title="Table 2 - 4 Seater">
                <span class="tbl-num">2</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <div class="restaurant-table round-table" onclick="selectTable(this,3)" title="Table 3 - 2 Seater">
                <span class="tbl-num">3</span>
                <span class="tbl-seats">2 Seats</span>
            </div>

            <div class="restaurant-table rectangle-table" onclick="selectTable(this,4)" title="Table 4 - 4 Seater">
                <span class="tbl-num">4</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <!-- ROW 2 -->
            <div class="restaurant-table rectangle-table" onclick="selectTable(this,5)" title="Table 5 - 4 Seater">
                <span class="tbl-num">5</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <div class="restaurant-table large-table" onclick="selectTable(this,6)" title="Table 6 - 6 Seater">
                <span class="tbl-num">6</span>
                <span class="tbl-seats">6 Seats</span>
            </div>

            <div class="restaurant-table round-table selected" onclick="selectTable(this,7)" title="Table 7 - Selected">
                <span class="tbl-num">7</span>
                <span class="tbl-seats">2 Seats</span>
            </div>

            <div class="restaurant-table rectangle-table" onclick="selectTable(this,8)" title="Table 8 - 4 Seater">
                <span class="tbl-num">8</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <!-- ROW 3 -->
            <div class="restaurant-table large-table" onclick="selectTable(this,9)" title="Table 9 - 6 Seater">
                <span class="tbl-num">9</span>
                <span class="tbl-seats">6 Seats</span>
            </div>

            <div class="restaurant-table round-table" onclick="selectTable(this,10)" title="Table 10 - 2 Seater">
                <span class="tbl-num">10</span>
                <span class="tbl-seats">2 Seats</span>
            </div>

            <div class="restaurant-table rectangle-table" onclick="selectTable(this,11)" title="Table 11 - 4 Seater">
                <span class="tbl-num">11</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <div class="restaurant-table large-table" onclick="selectTable(this,12)" title="Table 12 - 6 Seater">
                <span class="tbl-num">12</span>
                <span class="tbl-seats">6 Seats</span>
            </div>

            <!-- ROW 4 -->
            <div class="restaurant-table round-table" onclick="selectTable(this,13)" title="Table 13 - 2 Seater">
                <span class="tbl-num">13</span>
                <span class="tbl-seats">2 Seats</span>
            </div>

            <div class="restaurant-table rectangle-table" onclick="selectTable(this,14)" title="Table 14 - 4 Seater">
                <span class="tbl-num">14</span>
                <span class="tbl-seats">4 Seats</span>
            </div>

            <div class="restaurant-table large-table" onclick="selectTable(this,15)" title="Table 15 - 6 Seater">
                <span class="tbl-num">15</span>
                <span class="tbl-seats">6 Seats</span>
            </div>

            <div class="booth-table" onclick="selectTable(this,16)" title="Table 16 - Booth">
                <span class="tbl-num">16</span>
                <span class="tbl-seats">Booth (4-6)</span>
            </div>

            <!-- ROW 5 -->
            <div class="booth-table" onclick="selectTable(this,17)" title="Table 17 - Booth">
                <span class="tbl-num">17</span>
                <span class="tbl-seats">Booth (4-6)</span>
            </div>

            <div class="vip-table" onclick="selectTable(this,18)" title="VIP Table 18">
                <span class="tbl-num">⭐ VIP 18</span>
                <span class="tbl-seats">Royal Suite</span>
            </div>

            <div class="booth-table" onclick="selectTable(this,19)" title="Table 19 - Booth">
                <span class="tbl-num">19</span>
                <span class="tbl-seats">Booth (4-6)</span>
            </div>

            <div class="vip-table" onclick="selectTable(this,20)" title="VIP Table 20">
                <span class="tbl-num">⭐ VIP 20</span>
                <span class="tbl-seats">Royal Suite</span>
            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     SELECTED TABLE
========================================================= -->

<section class="selected-section">

    <div class="selected-card">

        <h2>
            Selected Table
        </h2>


        <div class="selected-image-wrapper">

            <img
                class="selected-image"
                src="https://images.unsplash.com/photo-1544148103-0773bf10d330?auto=format&fit=crop&w=700&q=80"
                alt="Selected Table"
            >


            <div class="selected-table-number">

                Table
                <span id="selectedTableNumber">
                    7
                </span>

            </div>

        </div>


        <div class="booking-details">


            <div class="booking-detail">

                <div class="detail-icon">
                    👥
                </div>

                <div>

                    <small>
                        Table Type
                    </small>

                    <strong id="selectedTableType">
                        2 Seater
                    </strong>

                </div>

            </div>


            <div class="booking-detail">

                <div class="detail-icon">
                    👥
                </div>

                <div>

                    <small>
                        Guest
                    </small>

                    <strong id="selectedGuests">
                        4 People
                    </strong>

                </div>

            </div>


            <div class="booking-detail">

                <div class="detail-icon">
                    📅
                </div>

                <div>

                    <small>
                        Date
                    </small>

                    <strong id="selectedDate">
                        -
                    </strong>

                </div>

            </div>


            <div class="booking-detail">

                <div class="detail-icon">
                    🕐
                </div>

                <div>

                    <small>
                        Time
                    </small>

                    <strong id="selectedTime">
                        07:00 PM
                    </strong>

                </div>

            </div>


        </div>


        <button
            class="confirm-btn"
            onclick="openConfirmModal()"
        >
            Confirm Booking →
        </button>


    </div>

</section>


</div>


<!-- =========================================================
     BOTTOM FEATURES
========================================================= -->

<div class="bottom-features">


    <div class="bottom-feature">

        <div class="bottom-feature-icon">
            📅
        </div>

        <div>

            <h4>
                Easy Booking
            </h4>

            <p>
                Book in just a few clicks
            </p>

        </div>

    </div>


    <div class="bottom-feature">

        <div class="bottom-feature-icon">
            ✓
        </div>

        <div>

            <h4>
                Instant Confirmation
            </h4>

            <p>
                Get instant booking details
            </p>

        </div>

    </div>


    <div class="bottom-feature">

        <div class="bottom-feature-icon">
            ☆
        </div>

        <div>

            <h4>
                Best Ambience
            </h4>

            <p>
                Enjoy a great atmosphere
            </p>

        </div>

    </div>


    <div class="bottom-feature">

        <div class="bottom-feature-icon">
            🎁
        </div>

        <div>

            <h4>
                Special Occasions
            </h4>

            <p>
                Celebrate your special moments
            </p>

        </div>

    </div>


</div>

</div>


<!-- =========================================================
     CONFIRM MODAL
========================================================= -->

<div
    class="modal"
    id="confirmModal"
>


    <div class="modal-box">


        <span
            class="close-modal"
            onclick="closeConfirmModal()"
        >
            ×
        </span>


        <div id="bookingConfirmation">


            <h2>
                Confirm Your Booking
            </h2>


            <p class="modal-subtitle">
                Please check your table booking details.
            </p>


            <div class="booking-summary">

                <div>
                    Restaurant:
                    <span id="modalRestaurant" style="color:#e23744;font-weight:800;">
                        Pizza Palace
                    </span>
                </div>

                <div>
                    Table:
                    <span id="modalTable">
                        7
                    </span>
                </div>


                <div>
                    Table Type:
                    <span id="modalTableType">
                        2 Seater
                    </span>
                </div>


                <div>
                    Guests:
                    <span id="modalGuests">
                        4 People
                    </span>
                </div>


                <div>
                    Date:
                    <span id="modalDate">
                        -
                    </span>
                </div>


                <div>
                    Time:
                    <span id="modalTime">
                        07:00 PM
                    </span>
                </div>


            </div>


            <!-- =====================================================
                 BOOKING DETAILS FORM
            ====================================================== -->
            <div class="booking-person-section">

                <h3>Booking Details</h3>
                <div class="booking-person-subtitle">
                    Your logged-in account is selected automatically.
                </div>

                <div class="account-box">

                    <div class="account-box-title" style="display:flex;align-items:center;justify-content:space-between;">
                        <span>LOGGED-IN ACCOUNT</span>
                        <span id="accountStatusBadge"></span>
                    </div>

                    <div class="account-detail">
                        <strong>Name:</strong>
                        <span id="accountName"><?php echo htmlspecialchars($account["name"]); ?></span>
                    </div>

                    <div class="account-detail">
                        <strong>Email:</strong>
                        <span id="accountEmail"><?php echo htmlspecialchars($account["email"]); ?></span>
                    </div>

                    <div class="account-detail">
                        <strong>Phone:</strong>
                        <span id="accountPhone"><?php echo htmlspecialchars($account["phone"]); ?></span>
                    </div>

                    <div class="person-actions">
                        <button type="button"
                                class="person-action-btn active"
                                id="bookForMeBtn"
                                onclick="selectBookingPerson('self')">
                            Book for My Account
                        </button>

                        <button type="button"
                                class="person-action-btn"
                                id="bookForOtherBtn"
                                onclick="selectBookingPerson('other')">
                            Edit / Another Person
                        </button>
                    </div>

                </div>

                <div id="otherPersonForm" class="other-person-form">

    <div class="other-form-header">
        <div class="other-form-icon">👤</div>
        <div>
            <h4 id="personFormTitle">Customer Details</h4>
            <p id="personFormSubtitle">Please verify or enter the details for this table booking.</p>
        </div>
    </div>

    <div class="form-row">

        <div class="form-group full">
            <label>
                Full Name <span class="form-required">*</span>
            </label>
            <div class="form-input-wrap">
                <span class="form-input-icon">👤</span>
                <input
                    id="otherPersonName"
                    type="text"
                    autocomplete="name"
                    placeholder="Enter full name"
                >
            </div>
        </div>

        <div class="form-group">
            <label>
                Email <span class="form-required">*</span>
            </label>
            <div class="form-input-wrap">
                <span class="form-input-icon">✉️</span>
                <input
                    id="otherPersonEmail"
                    type="email"
                    autocomplete="email"
                    placeholder="Enter email address"
                >
            </div>
        </div>

        <div class="form-group">
            <label>
                Phone Number <span class="form-required">*</span>
            </label>
            <div class="form-input-wrap">
                <span class="form-input-icon">📱</span>
                <input
                    id="otherPersonPhone"
                    type="tel"
                    maxlength="15"
                    autocomplete="tel"
                    placeholder="Enter phone number"
                >
            </div>
        </div>

    </div>

    <div id="personFormAlert" class="form-alert"></div>

    <div class="other-form-note">
        <span>⚠️</span>
        <span>
            These details will be saved with this booking.
            Please enter correct information.
        </span>
    </div>

</div>

                <div class="form-group full" style="margin-top:14px;text-align:left;">
                    <label style="font-size:13px;font-weight:700;color:#334155;margin-bottom:6px;display:block;">
                        Special Requests (Optional)
                    </label>
                    <textarea id="bookingSpecialRequests" rows="2" placeholder="e.g., Window seat, quiet corner, anniversary celebration..." style="width:100%;padding:10px 12px;border:1.5px solid #CBD5E1;border-radius:10px;font-family:inherit;font-size:13px;outline:none;resize:vertical;"></textarea>
                </div>

                <div class="booking-status-msg" id="bookingStatusMsg">
                    Booking will be sent to the restaurant for approval.
                </div>

            </div>

            <button
                class="confirm-btn"
                onclick="completeBooking()"
            >
                Confirm Booking
            </button>


        </div>


        <!-- SUCCESS -->

        <div
            class="success-box"
            id="successBox"
        >


            <div class="success-icon">
                ✓
            </div>


            <h2>
                Booking Confirmed!
            </h2>


            <p>
                Your table has been successfully reserved.
            </p>


            <button
                class="confirm-btn"
                onclick="closeConfirmModal()"
            >
                Done
            </button>


        </div>


    </div>

</div>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

/* =========================================================
   VARIABLES
========================================================= */

let selectedTable = 7;

let selectedTableType = "2 Seater";


/* =========================================================
   DATE
========================================================= */

const dateInput =
    document.getElementById(
        "bookingDate"
    );


const today =
    new Date();


const year =
    today.getFullYear();


const month =
    String(
        today.getMonth() + 1
    ).padStart(2,"0");


const day =
    String(
        today.getDate()
    ).padStart(2,"0");


const todayString =
    year +
    "-" +
    month +
    "-" +
    day;


dateInput.min =
    todayString;


dateInput.value =
    todayString;


/* =========================================================
   SELECT TABLE
========================================================= */

function selectTable(
    element,
    tableNumber
){

    if(
        element.classList.contains(
            "booked"
        )
    ){

        alert(
            "Sorry, Table " +
            tableNumber +
            " is already booked."
        );

        return;
    }


    /*
       Remove selected from every type
    */

    document
        .querySelectorAll(
            ".restaurant-table.selected, .booth-table.selected, .vip-table.selected"
        )
        .forEach(
            function(table){

                table.classList.remove(
                    "selected"
                );

            }
        );


    /*
       Select current table
    */

    element.classList.add(
        "selected"
    );


    selectedTable =
        tableNumber;


    /*
       Update selected table
    */

    document.getElementById(
        "selectedTableNumber"
    ).innerText =
        tableNumber;


    updateBookingDetails();

}


/* =========================================================
   SELECT TABLE TYPE
========================================================= */

function selectTableType(
    element,
    tableType
){

    document
        .querySelectorAll(
            ".table-type"
        )
        .forEach(
            function(item){

                item.classList.remove(
                    "active"
                );

            }
        );


    element.classList.add(
        "active"
    );


    selectedTableType =
        tableType;


    document.getElementById(
        "selectedTableType"
    ).innerText =
        tableType;

}


/* =========================================================
   UPDATE BOOKING
========================================================= */

function updateBookingDetails(){

    const date =
        document.getElementById(
            "bookingDate"
        ).value;


    const time =
        document.getElementById(
            "bookingTime"
        ).value;


    const guests =
        document.getElementById(
            "guests"
        ).value;


    document.getElementById(
        "selectedDate"
    ).innerText =
        formatDate(date);


    document.getElementById(
        "selectedTime"
    ).innerText =
        time;


    document.getElementById(
        "selectedGuests"
    ).innerText =
        guests;

}


/* =========================================================
   FORMAT DATE
========================================================= */

function formatDate(
    dateString
){

    if(!dateString){

        return "-";

    }


    const date =
        new Date(
            dateString +
            "T00:00:00"
        );


    return date.toLocaleDateString(
        "en-GB",
        {
            day:"2-digit",
            month:"short",
            year:"numeric"
        }
    );

}


/* =========================================================
   INPUT EVENTS
========================================================= */

document
    .getElementById(
        "bookingDate"
    )
    .addEventListener(
        "change",
        updateBookingDetails
    );


document
    .getElementById(
        "bookingTime"
    )
    .addEventListener(
        "change",
        updateBookingDetails
    );


document
    .getElementById(
        "guests"
    )
    .addEventListener(
        "change",
        updateBookingDetails
    );


/* =========================================================
   CHECK AVAILABILITY
========================================================= */

function checkAvailability(){

    const date =
        document.getElementById(
            "bookingDate"
        ).value;


    const time =
        document.getElementById(
            "bookingTime"
        ).value;


    const guests =
        document.getElementById(
            "guests"
        ).value;


    if(!date){

        alert(
            "Please select booking date."
        );

        return;
    }


    alert(

        "Availability checked successfully!\n\n" +

        "Date: " +
        formatDate(date) +

        "\nTime: " +
        time +

        "\nGuests: " +
        guests

    );

}


/* =========================================================
   USER ACCOUNT SYNC & POPULATION
========================================================= */

let currentAppUser = {
    id: <?php echo json_encode($account["id"] ?? ""); ?> || "",
    name: <?php echo json_encode($account["name"] ?? ""); ?> || "",
    email: <?php echo json_encode($account["email"] ?? ""); ?> || "",
    phone: <?php echo json_encode($account["phone"] ?? ""); ?> || ""
};

async function syncAndLoadUser() {
    // 1. Check localStorage (instant)
    try {
        const ls = JSON.parse(localStorage.getItem('zomatoLoggedIn') || 'null');
        if (ls && typeof ls === 'object') {
            if (!currentAppUser.name && ls.name) currentAppUser.name = ls.name.trim();
            if (!currentAppUser.email && ls.email) currentAppUser.email = ls.email.trim();
            if (!currentAppUser.phone && ls.phone) currentAppUser.phone = String(ls.phone).trim();
            if (!currentAppUser.id && (ls.id || ls.uid)) currentAppUser.id = ls.id || ls.uid;
        }
    } catch(e) {}

    // 2. Check Supabase session (client-side JS)
    try {
        if (window.supabaseAuthClient && window.supabaseAuthClient.auth) {
            const { data } = await window.supabaseAuthClient.auth.getSession();
            const session = data ? data.session : null;
            if (session && session.user) {
                const su = session.user;
                const meta = su.user_metadata || {};
                let sName = (meta.first_name || '') + ' ' + (meta.last_name || '');
                sName = sName.trim() || meta.name || meta.full_name || '';
                if (!sName && su.email) {
                    sName = su.email.split('@')[0].replace(/[._-]/g, ' ');
                    sName = sName.charAt(0).toUpperCase() + sName.slice(1);
                }
                const sPhone = String(meta.phone || su.phone || '').replace(/\D/g, '');

                if (!currentAppUser.id) currentAppUser.id = su.id || '';
                if (!currentAppUser.email && su.email) currentAppUser.email = su.email;
                if (!currentAppUser.name && sName) currentAppUser.name = sName;
                if (!currentAppUser.phone && sPhone) currentAppUser.phone = sPhone;
            }
        }
    } catch(e) {}

    // 3. Fallback: PHP session check
    if (!currentAppUser.name || !currentAppUser.phone) {
        try {
            const r = await fetch('../php/get_session_user.php', { credentials: 'include' });
            const res = await r.json();
            if (res && res.success && res.user) {
                if (!currentAppUser.name && res.user.name) currentAppUser.name = res.user.name;
                if (!currentAppUser.email && res.user.email) currentAppUser.email = res.user.email;
                if (!currentAppUser.phone && res.user.phone) currentAppUser.phone = res.user.phone;
                if (!currentAppUser.id && res.user.id) currentAppUser.id = res.user.id;
            }
        } catch(e) {}
    }

    renderAccountDetails();
}

function renderAccountDetails() {
    const nameEl = document.getElementById("accountName");
    const emailEl = document.getElementById("accountEmail");
    const phoneEl = document.getElementById("accountPhone");
    const badgeEl = document.getElementById("accountStatusBadge");
    const otherForm = document.getElementById("otherPersonForm");

    const nameInput = document.getElementById("otherPersonName");
    const emailInput = document.getElementById("otherPersonEmail");
    const phoneInput = document.getElementById("otherPersonPhone");

    const hasAccount = currentAppUser && (currentAppUser.name || currentAppUser.phone || currentAppUser.email);

    if (hasAccount && (currentAppUser.name || currentAppUser.phone)) {
        if (nameEl) nameEl.textContent = currentAppUser.name || "Customer";
        if (emailEl) emailEl.textContent = currentAppUser.email || "—";
        if (phoneEl) phoneEl.textContent = currentAppUser.phone || "—";
        if (badgeEl) {
            badgeEl.innerHTML = '<span style="background:#ecfdf5;color:#059669;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:700;border:1px solid #a7f3d0;">✓ Logged In</span>';
        }
        // Pre-fill edit inputs
        if (nameInput && !nameInput.value) nameInput.value = currentAppUser.name || "";
        if (emailInput && !emailInput.value) emailInput.value = currentAppUser.email || "";
        if (phoneInput && !phoneInput.value) phoneInput.value = currentAppUser.phone || "";
    } else {
        if (nameEl) nameEl.innerHTML = '<span style="color:#e23744;font-weight:600;">Not Logged In &bull; <a href="../cravingo-login.php" style="color:#e23744;text-decoration:underline;">Click to Login</a></span>';
        if (emailEl) emailEl.innerHTML = '<span style="color:#94a3b8;">Enter details below</span>';
        if (phoneEl) phoneEl.innerHTML = '<span style="color:#94a3b8;">Enter details below</span>';
        if (badgeEl) {
            badgeEl.innerHTML = '<span style="background:#fff1f2;color:#e11d48;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:700;border:1px solid #fecdd3;">Guest</span>';
        }

        // Auto open the details form so the user can easily enter Name and Phone
        if (otherForm && !otherForm.classList.contains("show")) {
            selectBookingPerson('other', true);
        }
    }
}

// Run initial sync as soon as possible
syncAndLoadUser();

/* =========================================================
   OPEN CONFIRM MODAL
========================================================= */

async function openConfirmModal(){

    const date =
        document.getElementById(
            "bookingDate"
        ).value;


    if(!date){

        alert(
            "Please select booking date."
        );

        return;
    }

    updateBookingDetails();
    await syncAndLoadUser();

    document.getElementById(
        "modalTable"
    ).innerText =
        selectedTable;


    document.getElementById(
        "modalTableType"
    ).innerText =
        selectedTableType;


    document.getElementById(
        "modalGuests"
    ).innerText =
        document.getElementById(
            "guests"
        ).value;


    document.getElementById(
        "modalDate"
    ).innerText =
        formatDate(date);


    document.getElementById(
        "modalTime"
    ).innerText =
        document.getElementById(
            "bookingTime"
        ).value;


    document.getElementById(
        "bookingConfirmation"
    ).style.display =
        "block";


    document.getElementById(
        "successBox"
    ).style.display =
        "none";


    document.getElementById(
        "confirmModal"
    ).classList.add(
        "show"
    );

}


/* =========================================================
   COMPLETE BOOKING
========================================================= */

function selectBookingPerson(type, silent = false){

    const meBtn = document.getElementById("bookForMeBtn");
    const otherBtn = document.getElementById("bookForOtherBtn");
    const otherForm = document.getElementById("otherPersonForm");
    const alertBox = document.getElementById("personFormAlert");

    if(type === "other"){

        if(meBtn) meBtn.classList.remove("active");
        if(otherBtn) otherBtn.classList.add("active");
        if(otherForm) otherForm.classList.add("show");

        if(!silent){
            // Ensure inputs have latest user data if available
            const nameInput = document.getElementById("otherPersonName");
            const phoneInput = document.getElementById("otherPersonPhone");
            const emailInput = document.getElementById("otherPersonEmail");
            if(nameInput && !nameInput.value && currentAppUser.name) nameInput.value = currentAppUser.name;
            if(phoneInput && !phoneInput.value && currentAppUser.phone) phoneInput.value = currentAppUser.phone;
            if(emailInput && !emailInput.value && currentAppUser.email) emailInput.value = currentAppUser.email;
        }

    }else{

        // If not logged in and clicking "Book for My Account", warn user
        if(!currentAppUser.name && !currentAppUser.phone){
            alert("No saved account found. Please enter your details below or login first.");
            selectBookingPerson('other', true);
            return;
        }

        if(meBtn) meBtn.classList.add("active");
        if(otherBtn) otherBtn.classList.remove("active");
        if(otherForm) otherForm.classList.remove("show");

        if(alertBox){
            alertBox.classList.remove("show");
            alertBox.innerText = "";
        }
    }
}

function getBookingPerson(){

    const otherSelected =
        document.getElementById("otherPersonForm").classList.contains("show");

    if(!otherSelected){
        const defName = (currentAppUser.name || "").trim();
        const defPhone = (currentAppUser.phone || "").trim();
        const defEmail = (currentAppUser.email || "").trim();

        if(!defName || !defPhone){
            selectBookingPerson('other');
            alert("Please enter your Full Name and Mobile Number to confirm your booking.");
            return null;
        }

        return {
            bookingFor: "self",
            name: defName,
            email: defEmail || "customer@cravingo.com",
            phone: defPhone
        };
    }

    const name =
        document.getElementById("otherPersonName").value.trim();

    const email =
        document.getElementById("otherPersonEmail").value.trim();

    const phone =
        document.getElementById("otherPersonPhone").value.trim();

    const alertBox =
        document.getElementById("personFormAlert");

    function showError(message){
        if(alertBox){
            alertBox.innerText = message;
            alertBox.classList.add("show");
        }
        alert(message);
    }

    if(!name){
        showError("Please enter your full name.");
        return null;
    }

    if(email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        showError("Please enter a valid email address.");
        return null;
    }

    const cleanPhone = phone.replace(/\D/g,"");
    if(cleanPhone.length < 10){
        showError("Please enter a valid 10-digit mobile number.");
        return null;
    }

    if(alertBox) alertBox.classList.remove("show");

    return {
        bookingFor: "other",
        name: name,
        email: email || (currentAppUser.email || "customer@cravingo.com"),
        phone: phone
    };
}

async function completeBooking(){

    const date =
        document.getElementById("bookingDate").value;

    if(!date){
        alert("Please select booking date.");
        return;
    }

    // Firebase check removed — saving directly via Supabase backend
    const person = getBookingPerson();

    if(!person){
        return;
    }

    const bookingId = "TBK" + Date.now().toString().slice(-8);
    const nowIso = new Date().toISOString();

    const chosenRestaurant = document.getElementById("bookingRestaurant") ? document.getElementById("bookingRestaurant").value : "Pizza Palace";
    const specialReq = document.getElementById("bookingSpecialRequests") ? document.getElementById("bookingSpecialRequests").value.trim() : "";

    const booking = {
        bookingId: bookingId,
        booking_id: bookingId,
        restaurant: chosenRestaurant,
        hotel_name: chosenRestaurant,

        userId: currentAppUser.id || <?php echo json_encode($account["id"]); ?> || "",

        accountName: currentAppUser.name || <?php echo json_encode($account["name"]); ?> || person.name,
        accountEmail: currentAppUser.email || <?php echo json_encode($account["email"]); ?> || person.email,
        accountPhone: currentAppUser.phone || <?php echo json_encode($account["phone"]); ?> || person.phone,

        bookingFor: person.bookingFor || "self",

        name: person.name,
        customer_name: person.name,
        email: person.email,
        customer_email: person.email,
        phone: person.phone,
        customer_phone: person.phone,

        tableNumber: selectedTable,
        table_number: selectedTable,
        tableType: selectedTableType,
        table_type: selectedTableType,

        guests: document.getElementById("guests").value,

        bookingDate: date,
        date: date,
        bookingTime: document.getElementById("bookingTime").value,
        time: document.getElementById("bookingTime").value,

        special_requests: specialReq,
        status: "pending",
        created_at: nowIso,
        createdAt: Date.now()
    };

    const confirmButton =
        document.querySelector("#bookingConfirmation .confirm-btn");

    if(confirmButton){
        confirmButton.disabled = true;
        confirmButton.innerText = "Submitting booking request...";
    }

    const status = document.getElementById("bookingStatusMsg") || document.getElementById("firebaseStatus");
    if(status){
        status.innerText = "Submitting table request to restaurant...";
    }

    // 1. SAVE TO SUPABASE VIA BACKEND
    let saveOk = false;
    let serverMsg = "";
    try {
        console.log("⚡ Writing table booking to Supabase:", bookingId);
        const resp = await fetch("../save_table_booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                id: bookingId,
                booking_id: bookingId,
                booking_type: "hotel",
                restaurant_name: chosenRestaurant,
                restaurant: chosenRestaurant,
                name: person.name,
                customer_name: person.name,
                phone: person.phone,
                customer_phone: person.phone,
                email: person.email || "",
                customer_email: person.email || "",
                date: formatDate(date),
                booking_date: formatDate(date),
                time: document.getElementById("bookingTime").value,
                booking_time: document.getElementById("bookingTime").value,
                guests: document.getElementById("guests").value,
                table: selectedTable,
                seats: selectedTableType,
                table_type: selectedTableType,
                special_requests: specialReq,
                status: "pending"
            })
        });
        const result = await resp.json();
        saveOk = result.success;
        serverMsg = result.message || "";
        console.log("✅ Booking saved:", result);

        if (!saveOk) {
            alert(serverMsg || "Could not complete booking. Please choose another slot.");
            if(confirmButton){
                confirmButton.disabled = false;
                confirmButton.innerText = "Confirm Booking";
            }
            if(status){
                status.innerText = serverMsg || "Booking failed.";
            }
            return;
        }
    } catch(sbErr) {
        console.warn("Booking save error:", sbErr);
    }

    // 2. SYNC TO LOCALSTORAGE (For cravingo-account.php & my-bookings.php)
    try {
        const existingTables = JSON.parse(localStorage.getItem("tableBookings") || "[]");
        existingTables.unshift({
            id: bookingId,
            restaurant: chosenRestaurant,
            restaurant_name: chosenRestaurant,
            date: formatDate(date),
            time: document.getElementById("bookingTime").value,
            guests: document.getElementById("guests").value,
            table: selectedTable,
            tableType: selectedTableType,
            name: person.name,
            phone: person.phone,
            status: "pending",
            special_requests: specialReq
        });
        localStorage.setItem("tableBookings", JSON.stringify(existingTables));
    } catch(locErr) {
        console.warn("localStorage tableBookings note:", locErr);
    }

    if(status){
        status.innerText =
            "✅ Booking saved successfully!";
    }

    alert(
        "🎉 Table booking confirmed successfully!\n\n" +
        "Booking ID: " + bookingId + "\n" +
        "Table: Table " + selectedTable + " (" + selectedTableType + ")\n" +
        "Booked For: " + person.name + "\n" +
        "Date: " + formatDate(date) + " at " + document.getElementById("bookingTime").value + "\n\n" +
        "Saved in Cloud Database & Your Account."
    );

    document.getElementById("bookingConfirmation").style.display = "none";
    document.getElementById("successBox").style.display = "block";

    document
        .querySelectorAll(
            ".restaurant-table.selected, .booth-table.selected, .vip-table.selected"
        )
        .forEach(function(table){
            table.classList.remove("selected");
            table.classList.add("booked");
        });

    if(confirmButton){
        confirmButton.disabled = false;
        confirmButton.innerText = "Confirm Booking";
    }
}
function closeConfirmModal(){

    document.getElementById(
        "confirmModal"
    ).classList.remove(
        "show"
    );

}


/* =========================================================
   CLICK OUTSIDE MODAL
========================================================= */

window.addEventListener(
    "click",
    function(event){

        const modal =
            document.getElementById(
                "confirmModal"
            );


        if(
            event.target === modal
        ){

            closeConfirmModal();

        }

    }
);


/* =========================================================
   INITIAL
========================================================= */

try {
    const urlParams = new URLSearchParams(window.location.search);
    const restParam = urlParams.get('restaurant');
    if (restParam && document.getElementById('bookingRestaurant')) {
        const sel = document.getElementById('bookingRestaurant');
        for (let opt of sel.options) {
            if (opt.value.toLowerCase() === restParam.toLowerCase() || opt.value.toLowerCase().includes(restParam.toLowerCase())) {
                opt.selected = true;
                break;
            }
        }
    }
} catch(e) {}

updateBookingDetails();
if (typeof syncAndLoadUser === 'function') {
    syncAndLoadUser();
}

</script>

<!-- ═══════════════ COMMON FOOTER ═══════════════ -->
<style>
.cr-footer{background:#17191F;color:#c9cdd4;font-family:inherit;padding:0;margin-top:60px}
.cr-footer *{box-sizing:border-box}
.cr-footer-cta{background:linear-gradient(90deg,#c0202e,#e23744 60%,#ff5252);padding:28px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px}
.cr-footer-cta-text{font-size:20px;font-weight:800;color:#fff;letter-spacing:-.3px}
.cr-footer-cta-text span{opacity:.88;font-weight:400;font-size:15px;display:block;margin-top:3px}
.cr-footer-cta-btn{background:#fff;color:#e23744;font-size:14px;font-weight:800;padding:12px 28px;border-radius:10px;text-decoration:none;white-space:nowrap;transition:background .2s,color .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(0,0,0,.15)}
.cr-footer-cta-btn:hover{background:#e23744;color:#fff;box-shadow:0 6px 18px rgba(226,55,68,.45)}
.cr-footer-main{max-width:1200px;margin:0 auto;padding:48px 40px 36px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:36px}
.cr-footer-brand-logo{display:flex;align-items:center;gap:10px;margin-bottom:14px;text-decoration:none}
.cr-footer-logo-badge{width:40px;height:40px;background:linear-gradient(135deg,#e23744,#ff5252);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.cr-footer-brand-name{font-size:20px;font-weight:900;color:#fff;letter-spacing:-.4px;display:block;line-height:1}
.cr-footer-brand-tag{font-size:10px;font-weight:700;color:#696969;letter-spacing:2px;text-transform:uppercase;display:block;margin-top:3px}
.cr-footer-brand-desc{font-size:13.5px;line-height:1.7;color:#9299a4;max-width:280px}
.cr-footer-col-title{font-size:12px;font-weight:800;color:#fff;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;position:relative;padding-bottom:10px}
.cr-footer-col-title::after{content:'';position:absolute;left:0;bottom:0;width:28px;height:2px;background:#e23744;border-radius:2px}
.cr-footer-links{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.cr-footer-links a{color:#9299a4;text-decoration:none;font-size:13.5px;font-weight:500;transition:color .2s,padding-left .2s;display:inline-block}
.cr-footer-links a:hover{color:#e23744;padding-left:4px}
.cr-footer-divider{border:none;border-top:1px solid #2a2d36;margin:0 40px}
.cr-footer-bottom{max-width:1200px;margin:0 auto;padding:20px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.cr-footer-copy{font-size:13px;color:#6b7280}
.cr-footer-copy strong{color:#9299a4;font-weight:600}
.cr-footer-tagline{font-size:12px;color:#4b5563;font-weight:500}
@media(max-width:900px){.cr-footer-main{grid-template-columns:1fr 1fr;padding:36px 20px}}
@media(max-width:600px){.cr-footer-main{grid-template-columns:1fr}}
</style>

<footer class="cr-footer">
  <div class="cr-footer-cta">
    <div class="cr-footer-cta-text">
      🍽️ Planning a Special Dinner or Family Gathering?
      <span>Book your favorite table with instant confirmation on Cravingo.</span>
    </div>
    <a href="../cravingo-dining.php" class="cr-footer-cta-btn">Explore Dining Out →</a>
  </div>

  <div class="cr-footer-main">
    <div>
      <a href="../cravingo-index.php" class="cr-footer-brand-logo">
        <div class="cr-footer-logo-badge">🍽️</div>
        <div>
          <span class="cr-footer-brand-name">CRAVINGO</span>
          <span class="cr-footer-brand-tag">Bite Rush</span>
        </div>
      </a>
      <p class="cr-footer-brand-desc">Fast delivery from top restaurants, instant table reservations, and VIP party passes — all in one destination.</p>
    </div>

    <div>
      <div class="cr-footer-col-title">Navigation</div>
      <ul class="cr-footer-links">
        <li><a href="../cravingo-index.php">🏠 Home</a></li>
        <li><a href="../cravingo-dining.php">🍽️ Dining</a></li>
        <li><a href="../bar/index.php">🍸 Nightlife</a></li>
        <li><a href="index.php">🏨 Hotel Booking</a></li>
      </ul>
    </div>

    <div>
      <div class="cr-footer-col-title">Services</div>
      <ul class="cr-footer-links">
        <li><a href="index.php">🪑 Floor Plan</a></li>
        <li><a href="my-bookings.php">📋 My Bookings</a></li>
        <li><a href="../cravingo-account.php">👤 Profile</a></li>
      </ul>
    </div>

    <div>
      <div class="cr-footer-col-title">Account</div>
      <ul class="cr-footer-links">
        <li><a href="../cravingo-account.php">👤 Account Details</a></li>
        <li><a href="../cravingo-cart.php">🛒 Quick Cart</a></li>
        <li><a href="../cravingo-order.php">🍕 Order Online</a></li>
      </ul>
    </div>
  </div>

  <hr class="cr-footer-divider">

  <div class="cr-footer-bottom">
    <p class="cr-footer-copy">© 2026 <strong>Cravingo Bite Rush</strong>. All rights reserved.</p>
    <p class="cr-footer-tagline">Made with ❤️ for food lovers everywhere.</p>
  </div>
</footer>


<script src="../zomato-common.js"></script>



<script>
/* =========================================================
   CRAVINGO NAVIGATION JS
========================================================= */
function openLocationModal(){
    const modal = document.getElementById("locationModal");
    if(modal) modal.classList.add("show");
}
function closeLocationModal(){
    const modal = document.getElementById("locationModal");
    if(modal) modal.classList.remove("show");
}
function updateNavigationLocation(){
    const saved = localStorage.getItem("userLocation") || "Ahmedabad";
    const el = document.getElementById("navLocationText");
    if(el) el.textContent = saved;
}
function updateNavigationCart(){
    let count = 0;
    try{
        const cart = JSON.parse(localStorage.getItem("cravingo_cart") || localStorage.getItem("zomatoCart") || "[]");
        count = Array.isArray(cart) ? cart.reduce((sum,item)=>sum + Number(item.quantity || 1),0) : 0;
    }catch(e){}
    const badge = document.getElementById("cartCount");
    if(badge) badge.textContent = count;
}
document.addEventListener("DOMContentLoaded",function(){
    updateNavigationLocation();
    updateNavigationCart();
});

</script>
</body>

</html>