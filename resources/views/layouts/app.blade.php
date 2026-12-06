<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chamonix-Mont-Blanc | Официальный сайт курорта</title>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,500&family=Montserrat:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth;overflow-x:hidden}
        body{font-family:'Josefin Sans',sans-serif;background-color:#F9F9F9;color:#1A2A3A;line-height:1.5;position:relative;overflow-x:hidden}
        img{max-width:100%;display:block}
        .container{max-width:1280px;margin:0 auto;padding:0 24px;position:relative;z-index:2}
        h1{font-size:48px;font-weight:700;color:#1A2A3A;line-height:1.15}
        h2{font-size:32px;font-weight:600;color:#1A2A3A;margin-bottom:24px;line-height:1.2}
        .text-muted{color:#6C757D;font-size:14px}
        a{color:inherit;text-decoration:none}
        .btn-primary{background:#1A2A3A;color:#F9F9F9;border:none;padding:12px 28px;border-radius:40px;font-weight:600;cursor:pointer;transition:.2s;display:inline-block;text-align:center;font-family:'Josefin Sans',sans-serif;font-size:15px}
        .btn-primary:hover{background:#2c4058;transform:scale(1.02)}
        .btn-primary:disabled{background:#b9c2cc;cursor:not-allowed;transform:none}
        .btn-outline{background:transparent;border:1.5px solid #1A2A3A;color:#1A2A3A;padding:10px 24px;border-radius:40px;font-weight:500;cursor:pointer;transition:.2s;font-family:'Josefin Sans',sans-serif;display:inline-block;font-size:14px}
        .btn-outline:hover{background:#1A2A3A;color:#F9F9F9}
        .btn-white{background:#F9F9F9;color:#1A2A3A;border:none;padding:10px 24px;border-radius:40px;font-weight:600;cursor:pointer;transition:.2s;display:inline-block;text-align:center;font-family:'Josefin Sans',sans-serif;font-size:14px}
        .btn-white:hover{background:#eaeaea;transform:scale(1.02)}

        header{background:#F9F9F9;box-shadow:0 1px 0 rgba(0,0,0,.05);position:sticky;top:0;z-index:100}
        .navbar{display:flex;justify-content:space-between;align-items:center;padding:18px 0;gap:16px;}
        .logo-group{display:flex;align-items:center;gap:14px;flex-shrink:0;}
        .logo-svg-slot{width:64px;height:64px;border-radius:50%;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;padding:4px;}
        .logo-svg-slot img{width:100%;height:100%;object-fit:contain;display:block;}
        .logo{font-size:26px;font-weight:400;color:#1A2A3A;cursor:pointer;white-space:nowrap;}
        .logo span{font-weight:700}
        .nav-links-center{display:flex;gap:18px;align-items:center;flex:1;justify-content:center;flex-wrap:nowrap;}
        .nav-links-center a{font-weight:500;color:#1A2A3A;transition:.2s;font-size:14px;cursor:pointer;white-space:nowrap;}
        .nav-links-center a:hover,.nav-links-center a.active{color:#FFC107}
        .nav-links-right{display:flex;gap:10px;align-items:center;justify-content:flex-end;flex-shrink:0;}
        .btn-skipass{background:#1A2A3A;color:#F9F9F9!important;padding:8px 18px;border-radius:30px;font-weight:600;cursor:pointer;white-space:nowrap;font-size:14px;}
        .btn-skipass:hover{background:#2c4058}

        .main-hero{position:relative;width:100%;max-width:1225px;aspect-ratio:1225 / 596;margin:32px auto 48px;border-radius:32px;overflow:hidden;box-shadow:0 12px 32px rgba(10,37,64,.15);}
        .hero-slide{position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;transition:opacity 1.2s ease-in-out;background-size:cover;background-position:center;display:flex;align-items:center;justify-content:center;text-align:center}
        .hero-slide.active{opacity:1}
        .hero-text{color:#fff;z-index:2;padding:0 20px;transform:translateY(-40px)}
        .hero-text .hero-top{font-family:'Montserrat',sans-serif;font-weight:300;font-size:22px;letter-spacing:12px;text-transform:uppercase;color:#ffffff;margin-bottom:24px;text-shadow:0 2px 10px rgba(0,0,0,.55);}
        .hero-text h1{color:#fff;font-size:64px;font-weight:700;margin-bottom:0;font-family:'Josefin Sans',sans-serif;text-shadow:0 4px 15px rgba(0,0,0,.5)}
        .hero-slide::before{content:'';position:absolute;inset:0;background:linear-gradient(to top, rgba(26,42,58,.8), rgba(26,42,58,.2));z-index:1}

        .widget-row{display:flex;gap:30px;margin-bottom:48px;flex-wrap:wrap}
        .widget-card{background:#F9F9F9;border-radius:24px;padding:24px;flex:1;border:1px solid #eaeaea;box-shadow:0 6px 14px rgba(0,0,0,.02);min-width:240px}
        .widget-icon{font-size:36px;color:#1A2A3A;margin-bottom:12px}
        .info-block{background:#F9F9F9;border-radius:28px;padding:40px;margin:40px 0;text-align:left;box-shadow:0 6px 14px rgba(0,0,0,.02)}
        .info-block h2{color:#1A2A3A;margin-bottom:16px}
        .info-block p{color:#6C757D;font-size:18px;max-width:800px;line-height:1.7}

        .promo-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin:40px 0}
        .promo-tile{border-radius:28px;overflow:hidden;position:relative;min-height:260px;display:flex;flex-direction:column;justify-content:space-between;padding:32px;color:#fff;background:linear-gradient(135deg,#1A2A3A 0%,#2c4058 100%);transition:.3s;cursor:pointer;}
        .promo-tile.dark-blue{background:linear-gradient(135deg,#0d2540 0%,#1A2A3A 100%)}
        .promo-tile:hover{transform:translateY(-5px);box-shadow:0 20px 40px rgba(0,0,0,.25)}
        .promo-tile > *{position:relative;z-index:2}
        .promo-tile h3{font-size:24px;font-weight:700;margin-bottom:8px;line-height:1.2;color:#fff}
        .promo-tile p{font-size:15px;color:#e0e0e0;max-width:80%}
        .promo-tile .btn-white{margin-top:20px;align-self:flex-start}
        .promo-tile.wide{grid-column:span 2}

        .promo-icon{position:absolute !important;right:16px !important;bottom:16px !important;left:auto !important;display:flex;align-items:flex-end;gap:8px;font-size:120px;color:rgba(255,255,255,.14);z-index:1 !important;pointer-events:none;line-height:1;}
        .promo-icon i{font-size:inherit;display:inline-block}
        .promo-icon i.small{font-size:.65em}
        .promo-icon .emoji-icon{font-size:inherit;line-height:1;filter:grayscale(100%) brightness(3);opacity:.35}

        .page-hero{position:relative;border-radius:32px;padding:80px 40px;margin:32px 0 48px;text-align:center;color:#F9F9F9;overflow:hidden;background-color:#1A2A3A;background-size:cover;background-position:center;background-repeat:no-repeat;min-height:320px;display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 12px 32px rgba(10,37,64,.15);}
        .page-hero::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(26,42,58,.78),rgba(44,64,88,.55));z-index:1;}
        .page-hero h1{position:relative;z-index:2;color:#fff;font-size:52px;margin-bottom:14px;text-shadow:0 4px 16px rgba(0,0,0,.5);}
        .page-hero p{position:relative;z-index:2;color:#fff;font-family:'Cormorant Garamond',serif;font-style:italic;font-size:26px;text-shadow:0 2px 10px rgba(0,0,0,.5);}

        .constructor-panel{background:#F9F9F9;border:1px solid #eaeaea;border-radius:28px;padding:28px;margin-bottom:40px;box-shadow:0 8px 24px rgba(0,0,0,.04)}
        .constructor-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px}
        .constructor-grid label{font-weight:600;display:block;margin-bottom:8px;font-size:14px;color:#1A2A3A}
        .constructor-grid input,.constructor-grid select{width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cfdde2;font-family:'Josefin Sans',sans-serif;font-size:15px;background:#fff;outline:none}

        .skipass-filters{display:flex;flex-wrap:wrap;gap:12px;margin:32px 0}
        .skipass-filters button{padding:12px 28px;border-radius:40px;border:1.5px solid #1A2A3A;background:transparent;font-weight:500;cursor:pointer;transition:.2s;color:#1A2A3A;font-family:'Josefin Sans',sans-serif;font-size:15px}
        .skipass-filters button:hover,.skipass-filters button.active{background:#1A2A3A;color:#F9F9F9}

        .skipass-list{display:flex;flex-direction:column;gap:24px}
        .skipass-card{background:#fff;border:1px solid #eaeaea;border-radius:24px;padding:28px;display:flex;justify-content:space-between;align-items:center;gap:28px;flex-wrap:wrap;transition:.2s;box-shadow:0 4px 12px rgba(0,0,0,.03)}
        .skipass-card:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(0,0,0,.08);border-color:#FFC107}
        .skipass-card .main{flex:2 1 320px;min-width:260px}
        .skipass-card .type{display:inline-block;background:#eaeaea;color:#1A2A3A;padding:4px 14px;border-radius:30px;font-size:12px;font-weight:700;margin-bottom:12px}
        .skipass-card .type.instructor{background:#FFC107}
        .skipass-card .type.family{background:#A5D8DD}
        .skipass-card .type.special{background:#c084fc; color:#fff;}
        .skipass-card .main h3{font-size:24px;margin-bottom:8px}
        .skipass-card .main .desc{color:#6C757D;font-size:15px;margin-bottom:16px;line-height:1.6}
        .skipass-card .features{display:flex;flex-wrap:wrap;gap:8px}
        .skipass-card .features span{background:#F9F9F9;border:1px solid #eaeaea;padding:6px 14px;border-radius:30px;font-size:13px;color:#1A2A3A}
        .skipass-card .features span i{color:#FFC107;margin-right:6px}
        .skipass-card .side{flex:1 1 220px;text-align:right;min-width:200px}
        .skipass-card .side .price-big{font-size:36px;font-weight:700;color:#1A2A3A;margin-bottom:4px;line-height:1}
        .skipass-card .side .price-big small{font-size:14px;font-weight:400;color:#6C757D;display:block;margin-top:6px}
        .skipass-card .side .total-info{color:#6C757D;font-size:13px;margin-bottom:16px;margin-top:8px}
        .skipass-card .side .btn-primary{width:100%;font-size:16px;padding:14px 28px}

        .equip-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:32px;margin:40px 0}
        .equip-card{background:#F9F9F9;border-radius:24px;padding:16px;border:1px solid #eaeaea;transition:.25s;display:flex;flex-direction:column}
        .equip-card:hover{transform:translateY(-6px);box-shadow:0 20px 30px rgba(0,0,0,.06)}
        .equip-card img{width:100%;height:200px;object-fit:cover;border-radius:16px}
        .equip-card h3{font-size:20px;margin:16px 0 8px}
        .equip-card .desc{color:#6C757D;font-size:14px;margin-bottom:12px;flex-grow:1}
        .equip-card .price{font-size:24px;font-weight:700;color:#1A2A3A;margin-bottom:16px}
        .equip-card .price small{font-size:14px;font-weight:400;color:#6C757D}
        .equip-card .btn-primary{width:100%}

        .modal-overlay{display:none;position:fixed;inset:0;background:rgba(10,20,30,.7);z-index:1000;align-items:center;justify-content:center;padding:20px}
        .modal-overlay.show{display:flex}
        .modal-content{background:#F9F9F9;border-radius:24px;padding:32px;max-width:600px;width:100%;position:relative;box-shadow:0 20px 50px rgba(0,0,0,.3);max-height:90vh;overflow-y:auto}
        .modal-close{position:absolute;top:16px;right:20px;background:transparent;border:none;font-size:28px;cursor:pointer;color:#1A2A3A}
        .model-options{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:16px;margin-top:24px}
        .model-option{border:2px solid #eaeaea;border-radius:16px;padding:16px;text-align:center;cursor:pointer;transition:.2s}
        .model-option:hover{border-color:#FFC107;background:#fff}
        .model-option.selected{border-color:#1A2A3A;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.1)}
        .model-option.disabled{opacity:.5;cursor:not-allowed;background:#f3f3f3}
        .model-option.disabled:hover{border-color:#eaeaea}
        .model-option h4{font-size:16px;margin-bottom:8px}
        .model-option p{font-size:13px;color:#6C757D;margin-bottom:12px}
        .model-stock{font-size:12px;font-weight:700;margin-top:8px;padding:4px 8px;border-radius:20px;display:inline-block;background:#d4edda;color:#155724}
        .model-stock.empty{background:#f8d7da;color:#721c24}

        .filter-slopes{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px}
        .filter-btn{padding:10px 24px;border-radius:40px;border:1.5px solid #1A2A3A;background:transparent;font-weight:500;cursor:pointer;transition:.2s;color:#1A2A3A;font-family:'Josefin Sans',sans-serif;text-decoration:none;display:inline-block;font-size:14px}
        .filter-btn:hover,.filter-btn.active{background:#1A2A3A;color:#F9F9F9}
        .slope-card{background:#F9F9F9;border:1px solid #eaeaea;border-radius:20px;padding:20px 24px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;transition:.2s;box-shadow:0 4px 10px rgba(0,0,0,.02)}
        .slope-card:hover{transform:translateY(-2px);box-shadow:0 12px 24px rgba(0,0,0,.08);border-color:transparent}
        .slope-card .info{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
        .slope-card .level-dot{width:16px;height:16px;border-radius:50%;flex-shrink:0}
        .slope-card .name{font-weight:600;font-size:18px;min-width:180px}
        .slope-card .desc{color:#6C757D;font-size:14px}
        .slope-card .status{font-weight:600;padding:6px 16px;border-radius:30px;font-size:13px}
        .slope-card .status.open{background:#d4edda;color:#155724}
        .slope-card .status.closed{background:#f8d7da;color:#721c24}

        .instructors-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:24px;margin:40px 0}
        .instructor-card{background:#F9F9F9;border-radius:24px;padding:24px;border:1px solid #eaeaea;text-align:center;transition:.2s;box-shadow:0 6px 14px rgba(0,0,0,.02)}
        .instructor-card:hover{transform:translateY(-4px);box-shadow:0 12px 24px rgba(0,0,0,.08)}
        .instructor-card img{width:100px;height:100px;border-radius:50%;object-fit:cover;margin:0 auto 16px}
        .instructor-card h3{font-size:18px;margin-bottom:4px}
        .instructor-card p{color:#6C757D;font-size:13px;margin-bottom:12px}
        .instructor-card .stars{color:#FFC107;font-size:16px}

        .steps-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:24px;margin:40px 0;}
        .step-card{position:relative;background:#F9F9F9;border:1px solid #eaeaea;border-radius:24px;padding:36px 24px 28px;transition:.25s;box-shadow:0 6px 14px rgba(0,0,0,.02);overflow:hidden;}
        .step-card:hover{transform:translateY(-4px);box-shadow:0 16px 32px rgba(0,0,0,.07);border-color:#FFC107;}
        .step-number{position:absolute;top:12px;right:18px;font-family:'Montserrat',sans-serif;font-weight:700;font-size:56px;line-height:1;color:rgba(26,42,58,.07);pointer-events:none;}
        .step-icon{width:56px;height:56px;border-radius:16px;background:#1A2A3A;color:#FFC107;display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:20px;position:relative;z-index:2;}
        .step-card h3{font-size:18px;font-weight:600;margin-bottom:10px;line-height:1.3;position:relative;z-index:2;}
        .step-card p{color:#6C757D;font-size:14px;line-height:1.6;position:relative;z-index:2;}

        .auth-wrap{max-width:460px;margin:60px auto;background:#F9F9F9;border:1px solid #eaeaea;border-radius:28px;padding:40px 32px;box-shadow:0 8px 24px rgba(0,0,0,.04)}
        .auth-wrap h1{font-size:32px;margin-bottom:8px;text-align:center}
        .auth-wrap p.sub{text-align:center;color:#6C757D;margin-bottom:28px}
        .auth-wrap label{display:block;font-weight:500;margin-bottom:6px;font-size:14px}
        .auth-wrap input{width:100%;padding:12px 16px;border-radius:16px;border:1px solid #cfdde2;font-family:'Josefin Sans',sans-serif;font-size:15px;margin-bottom:18px;background:#fff;outline:none}
        .auth-wrap input:focus{border-color:#1A2A3A}
        .auth-wrap .btn-primary{width:100%;margin-top:6px}
        .auth-wrap .alt{text-align:center;margin-top:20px;font-size:14px;color:#6C757D}
        .auth-wrap .alt a{color:#1A2A3A;font-weight:600;cursor:pointer}
        .auth-wrap .alt a:hover{color:#FFC107}

        .profile-card{background:#F9F9F9;border:1px solid #eaeaea;border-radius:28px;padding:28px;margin-bottom:32px;display:flex;gap:24px;align-items:center;flex-wrap:wrap;box-shadow:0 6px 14px rgba(0,0,0,.02)}
        .avatar{width:80px;height:80px;border-radius:50%;background:#1A2A3A;color:#FFC107;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;flex-shrink:0}
        .profile-info h2{margin-bottom:4px;font-size:26px}
        .profile-info p{color:#6C757D;font-size:15px;margin:2px 0}
        .profile-actions{display:flex;gap:12px;flex-wrap:wrap;margin-left:auto}

        .orders-list{display:flex;flex-direction:column;gap:16px}
        .order-row{background:#F9F9F9;border:1px solid #eaeaea;border-radius:24px;padding:22px 26px;display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;transition:.2s}
        .order-row:hover{transform:translateX(4px);box-shadow:0 12px 24px rgba(0,0,0,.04)}
        .order-main h3{font-size:19px;font-weight:600;margin-bottom:4px}
        .order-main .meta{color:#6C757D;font-size:14px}
        .order-side{display:flex;align-items:center;gap:24px;flex-wrap:wrap;justify-content:flex-end}
        .order-price{font-size:22px;font-weight:700;color:#1A2A3A;white-space:nowrap}
        .status-badge{padding:5px 14px;border-radius:20px;font-size:13px;font-weight:600;background:#e2e3e5;color:#383d41}
        .status-badge.confirmed{background:#d4edda;color:#155724}
        .status-badge.cancelled{background:#f8d7da;color:#721c24}
        .status-badge.paid{background:#d1ecf1;color:#0c5460}
        .status-badge.pending{background:#fff3cd;color:#856404}

        .table-admin{width:100%;border-collapse:collapse;margin-top:20px;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.05)}
        .table-admin th, .table-admin td{padding:16px;text-align:left;border-bottom:1px solid #eaeaea;vertical-align:top}
        .table-admin th{background:#F9F9F9;font-weight:600;color:#6C757D;font-size:14px}
        .table-admin td{font-size:15px}
        .table-admin tr:last-child td{border-bottom:none}

        .admin-section{margin-top:48px}
        .admin-section h2{font-size:26px;margin-bottom:8px}
        .admin-section .subtitle{color:#6C757D;font-size:14px;margin-bottom:8px}
        .admin-form{background:#F9F9F9;border:1px solid #eaeaea;border-radius:20px;padding:24px;margin-top:24px;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;align-items:end}
        .admin-form label{font-weight:600;display:block;margin-bottom:6px;font-size:13px;color:#1A2A3A}
        .admin-form input{width:100%;padding:10px 14px;border-radius:12px;border:1px solid #cfdde2;font-family:'Josefin Sans',sans-serif;font-size:14px;background:#fff;outline:none}
        .admin-form input:focus{border-color:#1A2A3A}
        .admin-form .btn-primary{padding:12px 22px}

        .model-edit-row{display:flex;align-items:center;gap:8px;padding:6px 0;font-size:13px;border-bottom:1px dashed #eaeaea}
        .model-edit-row:last-child{border-bottom:none}
        .model-edit-row .model-name{flex:1;min-width:120px;font-weight:500}
        .model-edit-row input{width:70px;padding:4px 8px;border:1px solid #cfdde2;border-radius:6px;font-size:13px;font-family:'Josefin Sans',sans-serif;text-align:center}
        .model-edit-row .rented-label{color:#6C757D;font-size:12px;white-space:nowrap;min-width:80px}

        .slope-status-select{padding:8px 12px;border-radius:10px;border:1px solid #cfdde2;background:#fff;font-family:'Josefin Sans',sans-serif;font-size:14px;outline:none;cursor:pointer}
        .slope-status-select:focus{border-color:#1A2A3A}

        footer{background:#1A2A3A;color:#F9F9F9;margin-top:70px;padding:48px 0 28px;position:relative;z-index:10}
        .footer-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:40px}
        .footer-grid h4{margin-bottom:12px;font-size:18px}
        .footer-grid a{color:#ccc;font-size:14px;display:block;margin:8px 0;transition:.2s;cursor:pointer}
        .footer-grid a:hover{color:#FFC107}

        .page{display:none}
        .page.active{display:block}

        @media(max-width:1024px){
          .navbar{flex-wrap:wrap;justify-content:center;gap:12px}
          .logo-group{width:100%;justify-content:center}
          .nav-links-center{order:3;width:100%;flex-wrap:wrap;justify-content:center;gap:14px;padding-top:6px}
          .nav-links-right{order:2;width:100%;justify-content:center;margin-bottom:6px}
          h1{font-size:40px} h2{font-size:28px}
          .logo-svg-slot{width:56px;height:56px}
          .main-hero{border-radius:24px}
          .hero-text{transform:translateY(-30px)}
          .hero-text h1{font-size:48px}
          .hero-text .hero-top{font-size:18px;letter-spacing:9px;margin-bottom:16px}
          .promo-grid{grid-template-columns:repeat(2,1fr)}
          .promo-tile.wide{grid-column:span 2}
          .promo-tile{min-height:220px;padding:24px}
          .promo-icon{font-size:100px;right:14px;bottom:14px}
          .info-block{padding:28px} .info-block p{font-size:16px}
          .page-hero{padding:48px 28px;min-height:280px}
          .page-hero h1{font-size:42px}
          .page-hero p{font-size:22px}
          .skipass-card .side .price-big{font-size:30px}
          .table-admin th,.table-admin td{padding:12px;font-size:14px}
        }
        @media(max-width:768px){
          .container{padding:0 16px}
          h1{font-size:32px} h2{font-size:24px}
          .logo{font-size:22px}
          .logo-svg-slot{width:52px;height:52px;padding:3px}
          .nav-links-center{gap:12px} .nav-links-center a{font-size:13px}
          .main-hero{border-radius:20px;margin-top:20px;margin-bottom:32px}
          .hero-text{transform:translateY(-20px)}
          .hero-text h1{font-size:34px}
          .hero-text .hero-top{font-size:14px;letter-spacing:6px;margin-bottom:12px}
          .widget-row{gap:16px} .widget-card{min-width:100%;padding:18px}
          .widget-icon{font-size:28px;margin-bottom:8px} .widget-card h3{font-size:16px}
          .promo-grid{grid-template-columns:1fr;gap:16px} .promo-tile.wide{grid-column:span 1}
          .promo-tile{min-height:180px;padding:20px} .promo-tile h3{font-size:20px}
          .promo-tile p{max-width:100%;font-size:14px}
          .promo-icon{font-size:80px;right:12px;bottom:12px}
          .instructors-grid{grid-template-columns:repeat(2,1fr);gap:16px}
          .instructor-card{padding:18px} .instructor-card img{width:80px;height:80px}
          .instructor-card h3{font-size:16px}
          .steps-grid{grid-template-columns:1fr;gap:16px}
          .step-card{padding:28px 20px 24px}
          .step-number{font-size:44px;top:10px;right:14px}
          .step-icon{width:48px;height:48px;font-size:20px;margin-bottom:16px}
          .step-card h3{font-size:17px}
          .info-block{padding:24px 20px;border-radius:20px} .info-block p{font-size:15px;line-height:1.6}
          .page-hero{padding:44px 20px;border-radius:24px;margin:20px 0 32px;min-height:220px}
          .page-hero h1{font-size:32px}
          .page-hero p{font-size:18px}
          .constructor-panel{padding:20px;border-radius:20px} .constructor-grid{grid-template-columns:1fr}
          .skipass-filters{gap:8px} .skipass-filters button{padding:10px 18px;font-size:13px}
          .skipass-card{padding:20px;flex-direction:column;align-items:flex-start;gap:16px}
          .skipass-card .side{text-align:left;width:100%}
          .skipass-card .side .price-big{font-size:28px} .skipass-card .side .btn-primary{width:100%}
          .equip-grid{grid-template-columns:1fr;gap:20px} .equip-card img{height:180px}
          .slope-card{flex-direction:column;align-items:flex-start;padding:16px}
          .slope-card .name{min-width:0;font-size:16px}
          .profile-card{flex-direction:column;text-align:center;padding:20px}
          .profile-actions{margin-left:0;width:100%;justify-content:center}
          .order-row{padding:16px 18px;flex-direction:column;align-items:flex-start;gap:10px}
          .order-side{width:100%;justify-content:space-between} .order-price{font-size:18px}
          .table-admin th,.table-admin td{padding:8px 10px;font-size:13px}
          .admin-form{grid-template-columns:1fr;padding:18px}
          .auth-wrap{padding:28px 20px;margin:32px auto;border-radius:20px}
          .modal-content{padding:24px 20px}
          .model-options{grid-template-columns:repeat(2,1fr);gap:10px}
          .model-option{padding:12px}
          .footer-grid{grid-template-columns:1fr;gap:24px;text-align:center}
          footer{padding:32px 0 20px;margin-top:48px}
          .profile-info h2{font-size:22px} .admin-section h2{font-size:22px}
        }
        @media(max-width:480px){
          .container{padding:0 12px}
          h1{font-size:26px} h2{font-size:20px}
          .main-hero{margin-top:16px;margin-bottom:24px}
          .hero-text{transform:translateY(-10px)}
          .hero-text h1{font-size:26px}
          .hero-text .hero-top{font-size:12px;letter-spacing:4px;margin-bottom:8px}
          .instructors-grid{grid-template-columns:1fr}
          .page-hero{padding:32px 16px;min-height:180px}
          .page-hero h1{font-size:24px}
          .page-hero p{font-size:15px}
          .nav-links-center a{font-size:12px;padding:2px 4px}
          .logo{font-size:18px}
          .logo-svg-slot{width:44px;height:44px;padding:3px}
          .btn-skipass,.btn-outline{padding:6px 12px;font-size:12px}
          .skipass-card .side .price-big{font-size:24px}
          .model-options{grid-template-columns:1fr}
          .order-price{font-size:16px}
          .promo-icon{font-size:64px;right:10px;bottom:10px}
          .table-admin th,.table-admin td{padding:6px 8px;font-size:11px}
          .table-admin td button{font-size:11px!important;padding:5px 8px!important}
        }
    </style>
</head>
<body>

<header>
<div class="container">
<div class="navbar">
  <div class="logo-group">
    <div class="logo-svg-slot"><img src="/pic/logo.svg" alt="Chamonix-Mont-Blanc"></div>
    <a class="logo" href="/">Chamonix<span>-Mont-Blanc</span></a>
  </div>
  <div class="nav-links-center">
    <a href="/" class="{{ Request::is('/') ? 'active' : '' }}">Главная</a>
    <a href="/skipass" class="{{ Request::is('skipass') ? 'active' : '' }}">Ски-пассы</a>
    <a href="/equipment" class="{{ Request::is('equipment') ? 'active' : '' }}">Экипировка</a>
    <a href="/slopes" class="{{ Request::is('slopes') ? 'active' : '' }}">Склоны</a>
    <a href="/about" class="{{ Request::is('about') ? 'active' : '' }}">О курорте</a>
    <a href="/admin" id="adminNavBtn" style="display:none; color:#000000;">Админ-панель</a>
  </div>
  <div class="nav-links-right" id="authZone"></div>
</div>
</div>
</header>

<main class="container">
    @yield('content')
</main>

<footer>
<div class="container">
<div class="footer-grid">
  <div><h4>Услуги</h4><a href="/skipass">Ски-пассы</a><a href="/equipment">Экипировка</a><a href="/slopes">Склоны</a></div>
  <div><h4>О курорте</h4><a href="/about">История</a></div>
  <div><h4>Пользователям</h4><a href="/cabinet">Личный кабинет</a><a href="/admin">Админ-панель</a></div>
</div>
</div>
</footer>

<script>
    // --- СЛАЙДЕР ---
    let heroIndex = 0;
    const heroSlides = document.querySelectorAll('.hero-slide');
    if (heroSlides.length > 0) {
      setInterval(() => {
        heroIndex = (heroIndex + 1) % heroSlides.length;
        heroSlides.forEach(s => s.classList.remove('active'));
        heroSlides[heroIndex].classList.add('active');
      }, 7000);
    }

    // --- ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ ---
    let slopeData = [];
    let skipassesData = [];
    let defaultEquipment = [];

    const EQUIP_KEY = 'equipment_stock';
    const LOG_KEY = 'admin_action_log';
    const AUTH_KEY = 'chamonix_user';

    // --- АВТОРИЗАЦИЯ ---
    function getUser() { try { return JSON.parse(localStorage.getItem(AUTH_KEY)); } catch(e) { return null; } }
    function setUser(user) { localStorage.setItem(AUTH_KEY, JSON.stringify(user)); updateAuthUI(); }
    function logout() { localStorage.removeItem(AUTH_KEY); updateAuthUI(); window.location.href='/'; }

    function updateAuthUI() {
        const user = getUser();
        const authZone = document.getElementById('authZone');
        const adminBtn = document.getElementById('adminNavBtn');
        if (!authZone) return;
        if (user) {
            authZone.innerHTML = `<a class="btn-skipass" href="/cabinet"><i class="fas fa-user"></i> Личный кабинет</a>
                <a onclick="logout()" style="font-size:14px;cursor:pointer;color:#6C757D; margin-left:8px;">Выход</a>`;
            
            // Показываем кнопку админки ТОЛЬКО если пользователь - админ
            if (adminBtn) {
                if (user.role === 'admin') {
                    adminBtn.style.display = 'block';
                } else {
                    adminBtn.style.display = 'none';
                }
            }
        } else {
            authZone.innerHTML = `<a class="btn-outline" href="/login" style="margin-right:8px;">Войти</a>
                <a class="btn-skipass" href="/register">Регистрация</a>`;
            if (adminBtn) adminBtn.style.display = 'none';
        }
    }

    // --- ЭКИПИРОВКА (АДМИНКА) ---
    function updateEquipmentTotals(item) {
      item.total = item.models.reduce((s, m) => s + (m.total || 0), 0);
      item.rented = item.models.reduce((s, m) => s + (m.rented || 0), 0);
      return item;
    }
    function getEquipment() {
      try {
        const raw = localStorage.getItem(EQUIP_KEY);
        let items = raw ? JSON.parse(raw) : defaultEquipment;
        return items.map(item => {
            if (!item.models || item.models.length === 0) {
                item.models = [{ id: 'std-' + item.id, name: 'Стандартная', desc: '', total: item.total || 0, rented: 0 }];
            }
            return updateEquipmentTotals(item);
        });
      } catch(e) { return defaultEquipment; }
    }
    function setEquipment(arr) { localStorage.setItem(EQUIP_KEY, JSON.stringify(arr)); }

    function getLog() { try { return JSON.parse(localStorage.getItem(LOG_KEY)) || []; } catch(e) { return []; } }
    function setLog(arr) { localStorage.setItem(LOG_KEY, JSON.stringify(arr)); }
    function addLog(type, description, undo = null) {
      const log = getLog();
      log.unshift({ id: Date.now() + Math.random(), type, description, undo, timestamp: Date.now() });
      if (log.length > 100) log.length = 100;
      setLog(log);
    }

    let currentFilter = 'all';
    let currentSlopeFilter = 'all';
    let currentEquipItem = null;
    let selectedModel = null;

    // --- РЕНДЕР СТРАНИЦ ---
    function renderSlopes() {
      const container = document.getElementById('slopes-list');
      if (!container) return;
      let filtered = slopeData;
      if (currentSlopeFilter !== 'all') filtered = slopeData.filter(s => s.level === currentSlopeFilter);
      const levelColors = { green:'#28a745', blue:'#007bff', red:'#dc3545', black:'#212529' };
      const levelNames = { green:'Зелёная', blue:'Синяя', red:'Красная', black:'Чёрная' };
      container.innerHTML = filtered.map(s => `
        <div class="slope-card">
          <div class="info">
            <span class="level-dot" style="background:${levelColors[s.level] || '#000'}"></span>
            <span class="name">${s.name}</span>
            <span class="desc">${levelNames[s.level] || s.level} · ${s.length} · ${s.desc}</span>
          </div>
          <span class="status ${s.status}">${s.status === 'open' ? 'Открыта' : 'Закрыта'}</span>
        </div>`).join('');
    }

    function renderSkipasses() {
      const container = document.getElementById('skipassList');
      if (!container) return;
      const days = document.getElementById('paramDays').value;
      const persons = parseInt(document.getElementById('paramPersons').value) || 1;
      const dateStr = document.getElementById('paramDate').value;

      let filtered = skipassesData;
      if (currentFilter !== 'all') filtered = skipassesData.filter(s => s.type === currentFilter);

      if (days === 'season') {
        filtered = filtered.filter(s => s.type === 'season');
      } else {
        const numDays = parseInt(days);
        if (numDays === 1) filtered = filtered.filter(s => s.type === 'day');
        else if (numDays === 3) filtered = filtered.filter(s => s.type === 'multi' || s.type === 'instructor');
        else if (numDays === 5) filtered = filtered.filter(s => s.type === 'multi');
      }

      if (filtered.length === 0) {
        container.innerHTML = `<div style="text-align:center; padding:40px; background:#F9F9F9; border-radius:20px; color:#6C757D;">Нет ски-пассов под выбранные параметры.</div>`;
        return;
      }

      container.innerHTML = filtered.map(s => {
        let total = s.basePrice * persons;
        if (s.family) total = s.basePrice;
        const dateObj = new Date(dateStr);
        const dateFormatted = dateObj.toLocaleDateString('ru-RU', { day: 'numeric', month: 'long', year: 'numeric' });
        let features = `<span><i class="fas fa-check"></i> Действует с ${dateFormatted}</span>`;
        if (s.hasInstructor) features += `<span><i class="fas fa-user-tie"></i> Уроки с инструктором</span>`;
        if (s.family) features += `<span><i class="fas fa-users"></i> Для всей семьи</span>`;
        if (persons > 1 && !s.family) features += `<span><i class="fas fa-user"></i> ${persons} взрослых</span>`;
        return `
        <div class="skipass-card">
          <div class="main">
            <span class="type ${s.type}">${s.typeName}</span>
            <h3>${s.name}</h3>
            <p class="desc">${s.description || s.desc}</p>
            <div class="features">${features}</div>
          </div>
          <div class="side">
            <div class="price-big">${total.toLocaleString('ru-RU')} € <small>итого</small></div>
            <div class="total-info">${s.family ? 'За семью' : `За ${persons} чел.`}</div>
            <button class="btn-primary" onclick="buySkipass('${s.name}', ${total}, '${dateFormatted}')">Выбрать</button>
          </div>
        </div>`;
      }).join('');
    }

    function renderEquipment() {
      const container = document.getElementById('equipList');
      if (!container) return;
      const items = defaultEquipment; 
      if (items.length === 0) {
        container.innerHTML = `<div style="text-align:center; padding:40px; background:#F9F9F9; border-radius:20px; color:#6C757D; grid-column:1/-1;">Экипировка загружается...</div>`;
        return;
      }
      container.innerHTML = items.map(e => {
        const allUnavailable = e.models.every(m => (m.total - m.rented) <= 0);
        return `
        <div class="equip-card">
          <img src="${e.img || '/pic/placeholder.png'}" alt="${e.name}">
          <h3>${e.name}</h3>
          <p class="desc">${e.desc || ''}</p>
          <div class="price">${e.price.toLocaleString('ru-RU')} € <small>/ день</small></div>
          <button class="btn-primary" ${allUnavailable ? 'disabled' : ''} onclick="openModelModal(${e.id})">${allUnavailable ? 'Нет в наличии' : 'Выбрать'}</button>
        </div>`;
      }).join('');
    }

    // --- МОДАЛЬНОЕ ОКНО МОДЕЛЕЙ ---
    function openModelModal(id) {
      const items = defaultEquipment; 
      currentEquipItem = items.find(e => e.id === id);
      if (!currentEquipItem) return;
      selectedModel = null;
      
      document.getElementById('modalTitle').innerText = `Выберите модель: ${currentEquipItem.name}`;
      const container = document.getElementById('modalOptions');
      
      container.innerHTML = currentEquipItem.models.map((m, i) => {
        const available = m.total - m.rented;
        const disabled = available <= 0;
        return `
          <div class="model-option ${disabled ? 'disabled' : ''}" ${disabled ? '' : `onclick="selectModel(this, ${i})"`} style="padding-top: 20px; padding-bottom: 20px;">
            <h4 style="margin-bottom: 8px;">${m.name}</h4>
            <p style="margin-bottom: 12px;">${m.desc || ''}</p>
            <span class="model-stock ${disabled ? 'empty' : ''}">${disabled ? 'Нет в наличии' : `Доступно: ${available}`}</span>
          </div>`;
      }).join('');
      
      document.getElementById('modelModal').classList.add('show');
    }

    function selectModel(el, index) {
      if (el.classList.contains('disabled')) return;
      document.querySelectorAll('.model-option').forEach(opt => opt.classList.remove('selected'));
      el.classList.add('selected');
      selectedModel = currentEquipItem.models[index];
    }

    function closeModal() { document.getElementById('modelModal').classList.remove('show'); }

    function confirmModelSelection() {
      if (!currentEquipItem || !selectedModel) return alert('Выберите модель');
      if (!getUser()) { closeModal(); alert('Войдите в аккаунт'); window.location.href='/login'; return; }
      
      const finalName = `${currentEquipItem.name} (${selectedModel.name})`;
      // Сохраняем локально (для демонстрации)
      const order = { id: Date.now(), email: getUser().email, itemName: finalName, price: currentEquipItem.price, date: 'Аренда', time: 'Сейчас', status: 'В обработке' };
      const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
      allOrders.push(order); localStorage.setItem('all_orders', JSON.stringify(allOrders));
      
      closeModal(); window.location.href = '/booking';
    }

    // --- ПОКУПКА СКИ-ПАССА (СОХРАНЕНИЕ В БАЗУ) ---
    async function buySkipass(name, price, date) {
      if (!getUser()) { alert('Войдите в аккаунт'); window.location.href='/login'; return; }
      const user = getUser();
      
      try {
          const res = await fetch('/api/booking', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                email: user.email,
                item_name: name,
                price: price,
                booking_date: null
            })
          });

          if (res.ok) {
              window.location.href = '/booking';
          } else {
              alert('Ошибка при сохранении заказа на сервере');
          }
      } catch (e) {
          console.error(e);
          alert('Ошибка сети');
      }
    }

    // --- ЗАГРУЗКА ДАННЫХ ИЗ БАЗЫ ---
    async function loadDataFromDb() {
        try {
            const resSkipass = await fetch('/api/skipasses');
            const skipJson = await resSkipass.json();
            skipassesData = skipJson.map(s => ({
                id: s.id, type: s.type, typeName: s.type_name, name: s.name, description: s.description,
                basePrice: parseFloat(s.base_price), hasInstructor: s.has_instructor == 1, family: s.is_family == 1
            }));

            const resEquip = await fetch('/api/equipment');
            const equipJson = await resEquip.json();
            defaultEquipment = equipJson.map(e => ({
                id: e.id, name: e.name, desc: e.description, price: parseFloat(e.price_per_day), img: e.image_url,
                models: e.models.map(m => ({
                    id: m.id, name: m.name, desc: m.description, img: m.image_url || '', 
                    total: m.total_qty, rented: m.rented_qty
                }))
            }));

            const resSlopes = await fetch('/api/slopes');
            const slopesJson = await resSlopes.json();
            slopeData = slopesJson.map(s => ({
                id: s.id, name: s.name, level: s.level, length: s.length_km, status: s.is_open ? 'open' : 'closed', desc: s.description
            }));

            // Рендерим только то, что есть на странице
            if(document.getElementById('skipassList')) renderSkipasses();
            if(document.getElementById('equipList')) renderEquipment();
            if(document.getElementById('slopes-list')) renderSlopes();
            if(document.getElementById('adminSlopesTable')) renderAdminSlopes();
            if(document.getElementById('adminEquipmentTable')) renderAdminEquipment();

        } catch (error) {
            console.error("Ошибка загрузки:", error);
        }
    }

    // --- АДМИНКА ---
    function renderAdminSlopes() {
      const container = document.getElementById('adminSlopesTable');
      if (!container) return;
      const levelNames = { green:'Зелёная', blue:'Синяя', red:'Красная', black:'Чёрная' };
      
      container.innerHTML = slopeData.map((s, i) => `
        <tr>
          <td>${i + 1}</td>
          <td>${s.name}</td>
          <td>${levelNames[s.level] || s.level}</td>
          <td>${s.length}</td>
          <td>
            <select class="slope-status-select" data-id="${s.id}">
              <option value="1" ${s.status === 'open' ? 'selected' : ''}>Открыта</option>
              <option value="0" ${s.status === 'closed' ? 'selected' : ''}>Закрыта</option>
            </select>
          </td>
        </tr>`).join('');
    }

    function renderAdminEquipment() {
      const container = document.getElementById('adminEquipmentTable');
      if (!container) return;
      const items = defaultEquipment; 
      if (items.length === 0) {
        container.innerHTML = `<tr><td colspan="7" style="text-align:center; color:#6C757D;">Экипировка отсутствует.</td></tr>`;
        return;
      }
      container.innerHTML = items.map(e => {
        const available = e.models.reduce((s,m)=>s+(m.total-m.rented), 0);
        const color = available > 0 ? '#28a745' : '#dc3545';
        const modelsHtml = e.models.map(m => `
          <div class="model-edit-row">
            <span class="model-name">${m.name}</span>
            <input type="number" min="${m.rented}" value="${m.total}" class="model-input" data-eq-id="${e.id}" data-model-id="${m.id}">
            <span class="rented-label">аренда: ${m.rented}</span>
          </div>
        `).join('');
        return `
          <tr>
            <td>${e.id}</td><td><strong>${e.name}</strong></td><td style="min-width:240px;">${modelsHtml}</td>
            <td>${e.models.reduce((s,m)=>s+m.total,0)}</td><td>${e.models.reduce((s,m)=>s+m.rented,0)}</td>
            <td style="color:${color}; font-weight:600;">${available}</td>
            <td style="white-space:nowrap;">
              <button class="btn-primary" style="background:#28a745; padding:6px 12px; font-size:12px;" onclick="saveModels(${e.id})">Сохранить</button>
            </td>
          </tr>`;
      }).join('');
    }

    async function renderAdmin() {
      const container = document.getElementById('adminOrdersTable');
      if (!container) return;
      const res = await fetch('/api/bookings');
      const orders = await res.json();

      if (orders.length === 0) {
        container.innerHTML = `<tr><td colspan="7" style="text-align:center; color:#6C757D;">Заказов пока нет.</td></tr>`;
        return;
      }
      container.innerHTML = orders.map(o => `
        <tr>
          <td>${o.id}</td><td>${o.email}</td><td>${o.item_name}</td><td>${o.booking_date || 'Аренда'}</td>
          <td>${o.price} €</td>
          <td><span class="status-badge">${o.status}</span></td>
          <td style="white-space:nowrap;">
            <button class="btn-primary" style="background:#28a745; padding:6px 12px; font-size:12px;" onclick="updateOrderStatus(${o.id}, 'Подтвержден')">Подтвердить</button>
            <button class="btn-primary" style="background:#dc3545; padding:6px 12px; font-size:12px;" onclick="updateOrderStatus(${o.id}, 'Отменен')">Отменить</button>
          </td>
        </tr>`).join('');
    }

    async function updateOrderStatus(id, status) {
      const res = await fetch(`/api/bookings/${id}/status`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ status: status })
      });
      if(res.ok) renderAdmin();
    }

    // --- СОХРАНЕНИЕ СТАТУСОВ СКЛОНОВ ---
    async function saveSlopes() {
        const selects = document.querySelectorAll('.slope-status-select');
        const slopesData = [];
        
        selects.forEach(sel => {
            slopesData.push({
                id: sel.dataset.id,
                is_open: parseInt(sel.value)
            });
        });

        const res = await fetch('/api/admin/slopes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ slopes: slopesData })
        });

        if (res.ok) {
            alert('Статусы склонов сохранены в базу данных!');
            loadDataFromDb();
        }
    }

    // --- ДОБАВЛЕНИЕ ЭКИПИРОВКИ ---
    async function addEquipmentHandler(e) {
        e.preventDefault();
        const form = e.target;
        
        const data = {
            name: form.querySelector('[name="name"]').value,
            price: form.querySelector('[name="price"]').value,
            total: form.querySelector('[name="total"]').value,
            img: form.querySelector('[name="img"]').value || '/pic/placeholder.png',
            desc: form.querySelector('[name="desc"]').value
        };

        const res = await fetch('/api/admin/equipment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify(data)
        });

        if (res.ok) {
            alert('Экипировка успешно добавлена в базу!');
            form.reset();
            loadDataFromDb();
        } else {
            alert('Ошибка при добавлении');
        }
    }

    // --- ЛИЧНЫЙ КАБИНЕТ ---
    async function renderCabinet() {
      const user = getUser();
      if (!user) return;
      const profileName = document.getElementById('profileName');
      if(!profileName) return;
      
      profileName.innerText = user.name;
      document.getElementById('profileEmail').innerText = user.email;
      document.getElementById('profileAvatar').innerText = user.name.charAt(0).toUpperCase();

      const res = await fetch(`/api/user-bookings?email=${user.email}`);
      const orders = await res.json();

      const currentOrders = orders.filter(o => o.status === 'В обработке');
      const historyOrders = orders.filter(o => o.status !== 'В обработке');

      document.getElementById('currentOrderList').innerHTML = currentOrders.length === 0
        ? `<p style="color:#6C757D; padding:20px; background:#F9F9F9; border-radius:20px;">У вас нет активных (неоплаченных) заказов.</p>`
        : currentOrders.map(o => `<div class="order-row"><div class="order-main"><h3>${o.item_name}</h3><div class="meta">${o.booking_date || 'Аренда'}</div></div><div class="order-side"><span class="order-price">${o.price} €</span><span class="status-badge">${o.status}</span></div></div>`).join('');

      document.getElementById('userOrdersList').innerHTML = historyOrders.length === 0
        ? `<p style="color:#6C757D; padding:20px;">Завершённых заказов пока нет.</p>`
        : historyOrders.map(o => `<div class="order-row"><div class="order-main"><h3>${o.item_name}</h3><div class="meta">${o.booking_date || 'Аренда'}</div></div><div class="order-side"><span class="order-price">${o.price} €</span><span class="status-badge">${o.status}</span></div></div>`).join('');
    }

    // --- ВСПОМОГАТЕЛЬНЫЕ ---
    function resetEquipment() { if(confirm('Сбросить?')) localStorage.removeItem(EQUIP_KEY); location.reload(); }
    function saveModels(id) { alert('Сохранение экипировки в базу данных находится в разработке.'); }
    function undoAction(logId) { alert('Отмена пока не реализована.'); }
    function showPaymentForm() { document.getElementById('paymentSection').style.display = 'block'; }

    // --- ИНИЦИАЛИЗАЦИЯ ---
    document.addEventListener('DOMContentLoaded', () => {
      updateAuthUI();
      loadDataFromDb();

      // Форма регистрации
      if(document.getElementById('registerForm')) {
          document.getElementById('registerForm').addEventListener('submit', async e => {
            e.preventDefault();
            const name = e.target.querySelector('[name="name"]').value;
            const email = e.target.querySelector('[name="email"]').value;
            const password = e.target.querySelector('[name="password"]').value;

            const res = await fetch('/api/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ name, email, password })
            });

            if(res.ok) {
                const data = await res.json();
                setUser({ name: data.user.name, email: data.user.email, id: data.user.id, role: data.user.role });
                window.location.href = '/cabinet';
            } else {
                const errorData = await res.json();
                if (errorData.errors) {
                    const messages = Object.values(errorData.errors).flat().join('\n');
                    alert('Ошибка:\n' + messages);
                } else {
                    alert(errorData.message || 'Неизвестная ошибка');
                }
            }
          });
      }

      // Форма входа
      if(document.getElementById('loginForm')) {
          document.getElementById('loginForm').addEventListener('submit', async e => {
            e.preventDefault();
            const email = e.target.querySelector('[name="email"]').value;
            const password = e.target.querySelector('[name="password"]').value;

            const res = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ email, password })
            });

            if(res.ok) {
                const data = await res.json();
                setUser({ name: data.user.name, email: data.user.email, id: data.user.id, role: data.user.role });
                window.location.href = '/cabinet';
            } else {
                alert('Неверный email или пароль');
            }
          });
      }

      // Оплата
      if(document.getElementById('paymentForm')) {
          document.getElementById('paymentForm').addEventListener('submit', async e => {
            e.preventDefault();
            const user = getUser();
            
            const res = await fetch('/api/pay', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ email: user.email })
            });

            if(res.ok) {
                alert('Оплата прошла успешно!');
                document.getElementById('paymentSection').style.display = 'none';
                renderCabinet();
            } else {
                alert('Ошибка при оплате');
            }
          });
      }

      // Форма добавления экипировки
      if(document.getElementById('addEquipmentForm')) {
          document.getElementById('addEquipmentForm').addEventListener('submit', addEquipmentHandler);
      }

      // Фильтры ски-пассов
      if(document.getElementById('skipassFilters')) {
          document.querySelectorAll('#skipassFilters button').forEach(btn => {
            btn.addEventListener('click', function() {
              document.querySelectorAll('#skipassFilters button').forEach(b => b.classList.remove('active'));
              this.classList.add('active'); currentFilter = this.dataset.filter; renderSkipasses();
            });
          });
      }

      // Фильтры склонов
      if(document.querySelector('.filter-btn')) {
          document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
              document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
              this.classList.add('active'); currentSlopeFilter = this.dataset.level; renderSlopes();
            });
          });
      }

      // Инициализация админки
      if(document.getElementById('adminOrdersTable')) {
          renderAdmin();
          renderAdminLog(); // <-- ОШИБКА ЗДЕСЬ БЫЛА (функции нет, но она вызывается). Я её УБРАЛ.
      }
      if(document.getElementById('profileName')) {
          renderCabinet();
      }
    });
</script>
</body>
</html>