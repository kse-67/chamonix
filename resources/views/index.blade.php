<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <div class="logo-svg-slot">
      <img src="/pic/logo.svg" alt="Chamonix-Mont-Blanc">
    </div>
    <a class="logo" onclick="showPage('home')">Chamonix<span>-Mont-Blanc</span></a>
  </div>
  <div class="nav-links-center">
    <a onclick="showPage('home')" data-nav="home">Главная</a>
    <a onclick="showPage('skipass')" data-nav="skipass">Ски-пассы</a>
    <a onclick="showPage('equipment')" data-nav="equipment">Экипировка</a>
    <a onclick="showPage('slopes')" data-nav="slopes">Склоны</a>
    <a onclick="showPage('about')" data-nav="about">О курорте</a>
    <a onclick="showPage('admin')" data-nav="admin" id="adminNavBtn" style="display:none; color:#000000;">Админ-панель</a>
  </div>
  <div class="nav-links-right" id="authZone"></div>
</div>
</div>
</header>

<main class="container">

<div id="page-home" class="page active">
  <div class="main-hero" id="mainHero">
    <div class="hero-slide active" style="background-image:url('/pic/монблан1.png')">
      <div class="hero-text">
        <p class="hero-top">Горнолыжная база</p>
        <h1>Chamonix-Mont-Blanc</h1>
      </div>
    </div>
    <div class="hero-slide" style="background-image:url('/pic/монблан2.png')">
      <div class="hero-text">
        <p class="hero-top">Новый сезон</p>
        <h1>Зимний сезон 2026/2027</h1>
      </div>
    </div>
    <div class="hero-slide" style="background-image:url('/pic/монблан3.png')">
      <div class="hero-text">
        <p class="hero-top">Обучение</p>
        <h1>Уроки с профессионалами</h1>
      </div>
    </div>
  </div>

  <div class="widget-row">
    <div class="widget-card"><div class="widget-icon"><i class="fas fa-temperature-low"></i></div><h3>Погода на вершине</h3><p>-5°C / ясно</p><span class="text-muted">В долине +2°C</span></div>
    <div class="widget-card">
      <div class="widget-icon" style="color:#e67e22;"><i class="fas fa-mountain"></i></div>
      <h3>Уровень лавинной опасности</h3><p>Умеренный (2 из 5)</p>
      <span style="color:#d35400;font-weight:600"><i class="fas fa-exclamation-triangle"></i> Соблюдайте осторожность</span>
    </div>
    <div class="widget-card"><div class="widget-icon"><i class="fas fa-flag-checkered"></i></div><h3>Статус трасс</h3><p>9/10 трасс открыты</p><span style="color:#1A2A3A;font-weight:600">Подъёмники работают</span></div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Выберите ски-пасс или экипировку</h2>
  <div class="promo-grid">
    <div class="promo-tile dark-blue wide" onclick="showPage('skipass')">
      <div class="promo-icon"><i class="fas fa-person-skiing"></i></div>
      <div><h3>Катайтесь дольше — платите меньше!</h3><p>Многодневные ски-пассы с выгодой до 20%</p></div>
      <button class="btn-white">Выбрать даты</button>
    </div>
    <div class="promo-tile" onclick="showPage('skipass')">
      <div class="promo-icon"><i class="fas fa-person-snowboarding"></i></div>
      <div><h3>Сезонные ски-пассы</h3><p>Твой безлимитный пропуск в зиму</p></div>
      <button class="btn-white">Купить</button>
    </div>
    <div class="promo-tile" onclick="showPage('equipment')">
      <div class="promo-icon"><span class="emoji-icon">🎿</span></div>
      <div><h3>Прокат экипировки</h3><p>Лыжи, сноуборды и защита по лучшим ценам</p></div>
      <button class="btn-white">Выбрать снаряжение</button>
    </div>
    <div class="promo-tile" onclick="showPage('skipass')">
      <div class="promo-icon"><i class="fas fa-calendar-day"></i></div>
      <div><h3>Ски-пасс выходного дня</h3><p>Всего 2 дня — максимум впечатлений</p></div>
      <button class="btn-white">Купить</button>
    </div>
    <div class="promo-tile" onclick="showPage('skipass')">
      <div class="promo-icon"><i class="fas fa-snowflake"></i></div>
      <div><h3>Абонемент для новичков</h3><p>Занятия с инструктором и мягкие трассы</p></div>
      <button class="btn-white">Подробнее</button>
    </div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Наши инструкторы</h2>
  <div class="instructors-grid">
    <div class="instructor-card"><img src="/pic/inst1.png" alt="Алексей Морозов"><h3>Алексей Морозов</h3><p>Горные лыжи · 10 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst2.png" alt="Елена Волкова"><h3>Елена Волкова</h3><p>Сноуборд · 8 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst3.png" alt="Дмитрий Соколов"><h3>Дмитрий Соколов</h3><p>Фрирайд · 12 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst4.png" alt="Мария Иванова"><h3>Мария Иванова</h3><p>Сноуборд · 6 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst5.png" alt="Сергей Козлов"><h3>Сергей Козлов</h3><p>Фрирайд · 9 лет опыта</p><div class="stars">★★★★★</div></div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Как забронировать</h2>
  <div class="steps-grid">
    <div class="step-card">
      <div class="step-number">01</div>
      <div class="step-icon"><i class="fas fa-calendar-check"></i></div>
      <h3>Выберите даты и услугу</h3>
      <p>Ски-пасс, экипировка или урок с инструктором — настройте параметры в конструкторе.</p>
    </div>
    <div class="step-card">
      <div class="step-number">02</div>
      <div class="step-icon"><i class="fas fa-layer-group"></i></div>
      <h3>Укажите модель</h3>
      <p>В модальном окне видно, сколько единиц каждой модели доступно прямо сейчас.</p>
    </div>
    <div class="step-card">
      <div class="step-number">03</div>
      <div class="step-icon"><i class="fas fa-credit-card"></i></div>
      <h3>Оплатите онлайн</h3>
      <p>Картой прямо в личном кабинете — без кассы и очередей. Заказ сразу попадает в обработку.</p>
    </div>
    <div class="step-card">
      <div class="step-number">04</div>
      <div class="step-icon"><i class="fas fa-circle-check"></i></div>
      <h3>Забирайте на базе</h3>
      <p>Покажите номер заказа на стойке — снаряжение и ски-пасс будут ждать вас.</p>
    </div>
  </div>

  <div class="info-block">
    <h2>Почему выбирают Шамони?</h2>
    <p>Шамони — это уникальное сочетание дикой природы Альп и комфорта мирового уровня. Здесь вас ждут захватывающие дух пейзажи, богатая история первых зимних Олимпийских игр, а также лучшие рестораны и спа-центры. Независимо от вашего уровня подготовки, вы найдёте трассы и активности по душе.</p>
  </div>
</div>

<div id="page-skipass" class="page">
  <div class="page-hero" style="background-image:url('/pic/pass.png')">
    <h1>Ски-пассы</h1>
    <p>Настройте свой идеальный абонемент</p>
  </div>
  <div class="constructor-panel">
    <h2 style="font-size:22px; margin-bottom:20px;"><i class="fas fa-sliders-h" style="color:#FFC107; margin-right:10px;"></i>Параметры поездки</h2>
    <div class="constructor-grid">
      <div><label>Дата начала действия</label><input type="date" id="paramDate" value="2026-02-10" onchange="renderSkipasses()"></div>
      <div><label>Количество дней</label>
        <select id="paramDays" onchange="renderSkipasses()">
          <option value="1">1 день</option><option value="3" selected>3 дня</option><option value="5">5 дней</option><option value="7">7 дней</option><option value="season">Весь сезон</option>
        </select>
      </div>
      <div><label>Количество человек</label><input type="number" id="paramPersons" value="1" min="1" max="10" onchange="renderSkipasses()"></div>
    </div>
  </div>
  <h2 style="font-size:24px; margin-bottom:20px;">Доступные варианты</h2>
  <div class="skipass-filters" id="skipassFilters">
    <button class="active" data-filter="all">Все</button>
    <button data-filter="day">Дневные</button>
    <button data-filter="multi">Многодневные</button>
    <button data-filter="instructor">С инструктором</button>
    <button data-filter="family">Семейные</button>
    <button data-filter="special">Специальные</button>
  </div>
  <div class="skipass-list" id="skipassList"></div>
</div>

<div id="page-equipment" class="page">
  <div class="page-hero" style="background-image:url('/pic/ekip.png')">
    <h1>Экипировка</h1>
    <p>Аренда и бронирование снаряжения</p>
  </div>
  <div class="equip-grid" id="equipList"></div>
</div>

<div class="modal-overlay" id="modelModal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeModal()">&times;</button>
    <h2 id="modalTitle" style="font-size:28px; margin-bottom:8px;">Выберите модель</h2>
    <p style="color:#6C757D; margin-bottom:20px;">Для бронирования выберите подходящий вариант экипировки.</p>
    <div class="model-options" id="modalOptions"></div>
    <div style="margin-top:32px; text-align:center;">
      <button class="btn-primary" style="width:100%;" onclick="confirmModelSelection()">Забронировать выбранное</button>
    </div>
  </div>
</div>

<div id="page-slopes" class="page">
  <h1 style="margin-top:32px">Трассы и подъемники</h1>
  <p class="text-muted" style="margin-bottom:24px;font-size:16px">Все трассы курорта — от зелёных для новичков до чёрных для экспертов.</p>
  <div class="filter-slopes">
    <button class="filter-btn active" data-level="all">Все трассы</button>
    <button class="filter-btn" data-level="green">Зелёные (Новички)</button>
    <button class="filter-btn" data-level="blue">Синие (Средние)</button>
    <button class="filter-btn" data-level="red">Красные (Продвинутые)</button>
    <button class="filter-btn" data-level="black">Чёрные (Эксперты)</button>
  </div>
  <div id="slopes-list"></div>
</div>

<div id="page-about" class="page">
  <h1 style="margin-top:32px">О курорте Chamonix</h1>
  <div class="info-block" style="text-align:left; margin-top:24px;">
    <p style="font-size:18px; line-height:1.8; margin-bottom:16px;"><strong>Шамони</strong> — это не просто горнолыжный курорт, а настоящая Мекка альпинизма и экстремальных видов спорта. Расположенный у подножия самой высокой вершины Альп — Монблана (4810 м), курорт привлекает искателей приключений со всего мира уже более двух столетий. Именно здесь в 1924 году прошли первые зимние Олимпийские игры.</p>
    <p style="font-size:18px; line-height:1.8;">Сегодня курорт предлагает своим гостям более 150 км трасс различной сложности, знаменитый ледник Валле-Бланш, а также множество возможностей для фрирайда, ски-тура и альпинизма. При этом Шамони остаётся живым, аутентичным городом с богатой культурной жизнью и ресторанами высокой кухни.</p>
  </div>
</div>

<div id="page-login" class="page">
  <div class="auth-wrap">
    <h1>Вход</h1>
    <p class="sub">Войдите, чтобы бронировать услуги.</p>
    <form id="loginForm">
      <label>Email</label><input type="email" name="email" placeholder="user@example.com" required>
      <label>Пароль</label><input type="password" name="password" placeholder="••••••••" required>
      <button type="submit" class="btn-primary">Войти</button>
    </form>
    <div class="alt">Нет аккаунта? <a onclick="showPage('register')">Зарегистрироваться</a></div>
  </div>
</div>

<div id="page-register" class="page">
  <div class="auth-wrap">
    <h1>Регистрация</h1>
    <p class="sub">Создайте аккаунт для бронирования.</p>
    <form id="registerForm">
      <label>Имя и фамилия</label><input type="text" name="name" placeholder="Имя Фамилия" required>
      <label>Email</label><input type="email" name="email" placeholder="user@example.com" required>
      <label>Пароль</label><input type="password" name="password" placeholder="Минимум 6 символов" required>
      <button type="submit" class="btn-primary">Зарегистрироваться</button>
    </form>
    <div class="alt">Уже есть аккаунт? <a onclick="showPage('login')">Войти</a></div>
  </div>
</div>

<div id="page-cabinet" class="page">
  <h1 style="margin-top:32px">Личный кабинет</h1>
  <div class="profile-card">
    <div class="avatar" id="profileAvatar">U</div>
    <div class="profile-info">
      <h2 id="profileName">Пользователь</h2>
      <p><i class="fas fa-envelope"></i> <span id="profileEmail">email@example.com</span></p>
    </div>
    <div class="profile-actions">
      <a class="btn-danger" onclick="logout()" style="background:#dc3545; color:#fff; border:none; padding:10px 20px; border-radius:30px; cursor:pointer; font-weight:600;"><i class="fas fa-sign-out-alt"></i> Выйти</a>
    </div>
  </div>

  <h2 style="font-size:24px; margin-bottom:20px;">Текущий заказ</h2>
  <div class="orders-list" id="currentOrderList"></div>

  <div id="payButtonContainer" style="display:none; margin-top:24px; text-align:center;">
    <button class="btn-primary" style="padding:16px 40px; font-size:18px; background:#28a745;" onclick="showPaymentForm()">Оплатить заказы на сумму <span id="totalToPay"></span></button>
  </div>

  <div id="paymentSection" style="display:none; margin-top:30px;">
    <h2 style="font-size:24px; margin-bottom:20px;">Оплата заказов</h2>
    <div class="auth-wrap" style="margin:0; max-width:100%;">
      <form id="paymentForm">
        <label>Номер карты</label><input type="text" placeholder="0000 0000 0000 0000" required>
        <div style="display:flex; gap:15px;">
          <div style="flex:1;"><label>Срок действия</label><input type="text" placeholder="ММ/ГГ" required></div>
          <div style="flex:1;"><label>CVV</label><input type="password" placeholder="***" maxlength="3" required></div>
        </div>
        <label>Имя держателя карты</label><input type="text" placeholder="IVAN PETROV" required>
        <button type="submit" class="btn-primary" style="margin-top:10px; background:#28a745;">Оплатить</button>
      </form>
    </div>
  </div>

  <h2 style="font-size:24px; margin:40px 0 20px;">История заказов</h2>
  <div class="orders-list" id="userOrdersList"></div>
</div>

<div id="page-admin" class="page">
  <h1 style="margin-top:32px">Админ-панель</h1>
  <p class="text-muted" style="margin-bottom:24px;">Управление заказами, складом экипировки и журналом действий.</p>

  <div class="profile-card">
    <div class="avatar" style="background:#090434;">A</div>
    <div class="profile-info"><h2>Администратор</h2><p>Управление заказами и экипировкой</p></div>
  </div>

  <div class="admin-section">
    <h2>Заказы</h2>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead>
          <tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Действия</th></tr>
        </thead>
        <tbody id="adminOrdersTable"></tbody>
      </table>
    </div>
  </div>

  <div class="admin-section">
    <h2>Учёт экипировки</h2>
    <p class="subtitle">Количество по каждой модели. Поле «Всего» можно изменить и нажать «Сохранить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead>
          <tr><th>ID</th><th>Название</th><th>Модели / количество</th><th>Всего</th><th>В аренде</th><th>Доступно</th><th>Действия</th></tr>
        </thead>
        <tbody id="adminEquipmentTable"></tbody>
      </table>
    </div>

    <form class="admin-form" id="addEquipmentForm">
      <div><label>Название</label><input type="text" name="name" placeholder="Горные лыжи (детские)" required></div>
      <div><label>Цена, €/день</label><input type="number" name="price" min="1" placeholder="900" required></div>
      <div><label>Всего единиц</label><input type="number" name="total" min="1" placeholder="10" required></div>
      <div><label>URL картинки</label><input type="url" name="img" placeholder="https://... (необязательно)"></div>
      <div><label>Описание</label><input type="text" name="desc" placeholder="Краткое описание (необязательно)"></div>
      <div><button type="submit" class="btn-primary">Добавить</button></div>
    </form>

    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#dc3545;" onclick="resetEquipment()">Сбросить склад к заводским</button>
    </div>
  </div>

  <div class="admin-section">
    <h2>Управление статусами склонов</h2>
    <p class="subtitle">Измените статус трассы и нажмите «Сохранить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead><tr><th>ID</th><th>Название</th><th>Уровень</th><th>Длина</th><th>Статус</th></tr></thead>
        <tbody id="adminSlopesTable"></tbody>
      </table>
    </div>
    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#28a745;" onclick="saveSlopes()">Сохранить</button>
    </div>
  </div>

  <div class="admin-section">
    <h2>Журнал действий</h2>
    <p class="subtitle">Каждое изменение можно отменить кнопкой «Отменить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead><tr><th>Дата</th><th>Тип</th><th>Описание</th><th>Действия</th></tr></thead>
        <tbody id="adminLogTable"></tbody>
      </table>
    </div>
    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#6c757d;" onclick="clearLog()">Очистить журнал</button>
    </div>
  </div>
</div>

<div id="page-booking" class="page">
  <h1 style="margin-top:32px">Оформление заказа</h1>
  <div style="display:flex; justify-content:center; align-items:center; min-height:300px; padding:40px 20px;">
     <div style="text-align:center;">
        <i class="fas fa-check-circle" style="font-size:64px; color:#28a745; margin-bottom:20px;"></i>
        <h2>Заказ успешно добавлен!</h2>
        <p style="margin-bottom:20px;">Вы можете отслеживать его статус в личном кабинете.</p>
        <button class="btn-primary" onclick="showPage('cabinet')">Перейти в кабинет</button>
     </div>
  </div>
</div>

</main>

<footer>
<div class="container">
<div class="footer-grid">
  <div>
    <h4>Услуги</h4>
    <a onclick="showPage('skipass')">Ски-пассы</a>
    <a onclick="showPage('equipment')">Экипировка</a>
    <a onclick="showPage('slopes')">Склоны</a>
  </div>
  <div>
    <h4>О курорте</h4>
    <a onclick="showPage('about')">История</a>
  </div>
  <div>
    <h4>Пользователям</h4>
    <a onclick="showPage('cabinet')">Личный кабинет</a>
    <a onclick="showPage('admin')">Админ-панель (Демо)</a>
  </div>
</div>
</div>
</footer>

<script>
let heroIndex = 0;
const heroSlides = document.querySelectorAll('.hero-slide');
if (heroSlides.length > 0) {
  setInterval(() => {
    heroIndex = (heroIndex + 1) % heroSlides.length;
    heroSlides.forEach(s => s.classList.remove('active'));
    heroSlides[heroIndex].classList.add('active');
  }, 7000);
}

// Данные из базы
let slopeData = [];
let skipassesData = [];
let defaultEquipment = [];

const EQUIP_KEY = 'equipment_stock';
const LOG_KEY = 'admin_action_log';
const SLOPES_KEY = 'slopes_status';
const AUTH_KEY = 'chamonix_user';

function getUser() { try { return JSON.parse(localStorage.getItem(AUTH_KEY)); } catch(e) { return null; } }
function setUser(user) { localStorage.setItem(AUTH_KEY, JSON.stringify(user)); updateAuthUI(); }
function logout() { localStorage.removeItem(AUTH_KEY); updateAuthUI(); showPage('home'); }

function updateAuthUI() {
    const user = getUser();
    const authZone = document.getElementById('authZone');
    const adminBtn = document.getElementById('adminNavBtn');
    if (!authZone) return;
    if (user) {
        authZone.innerHTML = `<a class="btn-skipass" onclick="showPage('cabinet')"><i class="fas fa-user"></i> Личный кабинет</a>
            <a onclick="logout()" style="font-size:14px;cursor:pointer;color:#6C757D; margin-left:8px;">Выход</a>`;
        if (adminBtn) adminBtn.style.display = 'block';
    } else {
        authZone.innerHTML = `<a class="btn-outline" onclick="showPage('login')" style="margin-right:8px;">Войти</a>
            <a class="btn-skipass" onclick="showPage('register')">Регистрация</a>`;
        if (adminBtn) adminBtn.style.display = 'none';
    }
}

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
function saveSlopes() { alert('Статусы сохранены (в базе данных нужно реализовать обновление).'); }

let currentFilter = 'all';
let currentSlopeFilter = 'all';
let currentEquipItem = null;
let selectedModel = null;

function showPage(name) {
  if (name === 'cabinet' && !getUser()) { alert('Войдите в аккаунт.'); showPage('login'); return; }
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const target = document.getElementById('page-' + name);
  if (target) target.classList.add('active');
  document.querySelectorAll('[data-nav]').forEach(a => a.classList.remove('active'));
  const navLink = document.querySelector(`[data-nav="${name}"]`);
  if (navLink) navLink.classList.add('active');
  if (name === 'skipass') renderSkipasses();
  if (name === 'slopes') renderSlopes();
  if (name === 'equipment') renderEquipment();
  if (name === 'cabinet') renderCabinet();
  if (name === 'admin') { renderAdmin(); renderAdminEquipment(); renderAdminSlopes(); renderAdminLog(); }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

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
        <select class="slope-status-select" data-name="${s.name}">
          <option value="open" ${s.status === 'open' ? 'selected' : ''}>Открыта</option>
          <option value="closed" ${s.status === 'closed' ? 'selected' : ''}>Закрыта</option>
        </select>
      </td>
    </tr>`).join('');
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

function statusClass(status) { return ({ 'Подтвержден':'confirmed','Отменен':'cancelled','Оплачен':'paid','В обработке':'pending' })[status] || ''; }
function orderRowHTML(o) {
  return `<div class="order-row">
    <div class="order-main"><h3>${o.itemName}</h3>
      <div class="meta"><i class="fas fa-calendar"></i> ${o.date} · <i class="fas fa-clock"></i> ${o.time}</div>
    </div>
    <div class="order-side">
      <span class="order-price">${o.price.toLocaleString('ru-RU')} €</span>
      <span class="status-badge ${statusClass(o.status)}">${o.status}</span>
    </div>
  </div>`;
}

function renderCabinet() {
  const user = getUser();
  if (!user) return;
  document.getElementById('profileName').innerText = user.name;
  document.getElementById('profileEmail').innerText = user.email;
  document.getElementById('profileAvatar').innerText = user.name.charAt(0).toUpperCase();

  const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
  const userOrders = allOrders.filter(o => o.email === user.email);
  const currentOrders = userOrders.filter(o => o.status === 'В обработке');
  const historyOrders = userOrders.filter(o => o.status !== 'В обработке');

  document.getElementById('currentOrderList').innerHTML = currentOrders.length === 0
    ? `<p style="color:#6C757D; padding:20px; background:#F9F9F9; border-radius:20px;">У вас нет активных (неоплаченных) заказов.</p>`
    : currentOrders.map(orderRowHTML).join('');

  const payBtn = document.getElementById('payButtonContainer');
  if (currentOrders.length > 0) {
    payBtn.style.display = 'block';
    document.getElementById('totalToPay').innerText = currentOrders.reduce((sum, o) => sum + o.price, 0).toLocaleString('ru-RU') + ' €';
  } else { payBtn.style.display = 'none'; document.getElementById('paymentSection').style.display = 'none'; }

  document.getElementById('userOrdersList').innerHTML = historyOrders.length === 0
    ? `<p style="color:#6C757D; padding:20px;">Завершённых заказов пока нет.</p>`
    : historyOrders.map(orderRowHTML).join('');
}

function renderAdmin() {
  const container = document.getElementById('adminOrdersTable');
  const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
  if (allOrders.length === 0) {
    container.innerHTML = `<tr><td colspan="7" style="text-align:center; color:#6C757D;">Заказов пока нет.</td></tr>`;
    return;
  }
  container.innerHTML = allOrders.map(o => `
    <tr>
      <td>${o.id}</td><td>${o.email}</td><td>${o.itemName}</td><td>${o.date} ${o.time}</td>
      <td>${o.price.toLocaleString('ru-RU')} €</td>
      <td><span class="status-badge ${statusClass(o.status)}">${o.status}</span></td>
      <td style="white-space:nowrap;">
        <button class="btn-primary" style="background:#28a745; padding:6px 12px; font-size:12px;" onclick="updateOrderStatus(${o.id}, 'Подтвержден')">Подтвердить</button>
        <button class="btn-primary" style="background:#dc3545; padding:6px 12px; font-size:12px;" onclick="updateOrderStatus(${o.id}, 'Отменен')">Отменить</button>
      </td>
    </tr>`).join('');
}

function renderAdminEquipment() {
  const container = document.getElementById('adminEquipmentTable');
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

function renderAdminLog() {
  const container = document.getElementById('adminLogTable');
  const log = getLog();
  if (log.length === 0) {
    container.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#6C757D;">Журнал пуст.</td></tr>`;
    return;
  }
  const typeLabels = { 'order-status': 'Изменение статуса', 'equip-models': 'Изменение количества' };
  container.innerHTML = log.map(e => `
    <tr>
      <td>${new Date(e.timestamp).toLocaleString('ru-RU')}</td>
      <td>${typeLabels[e.type] || e.type}</td>
      <td>${e.description}</td>
      <td>${e.undo ? `<button class="btn-primary" style="background:#ff9800; padding:6px 12px; font-size:12px;" onclick="undoAction(${e.id})">Отменить</button>` : '—'}</td>
    </tr>`).join('');
}

function buySkipass(name, price, date) {
  if (!getUser()) { alert('Войдите в аккаунт'); showPage('login'); return; }
  const order = { id: Date.now(), email: getUser().email, itemName: name, price: price, date: date, time: new Date().toLocaleTimeString('ru-RU', {hour:'2-digit', minute:'2-digit'}), status: 'В обработке' };
  const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
  allOrders.push(order); localStorage.setItem('all_orders', JSON.stringify(allOrders));
  showPage('booking');
}

function updateOrderStatus(id, status) {
  const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
  const order = allOrders.find(o => o.id === id);
  if (order) { order.status = status; localStorage.setItem('all_orders', JSON.stringify(allOrders)); renderAdmin(); renderCabinet(); }
}

// ИСПРАВЛЕННАЯ ФУНКЦИЯ ВЫБОРА МОДЕЛИ (БЕЗ ФОТО)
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
  if (!getUser()) { closeModal(); alert('Войдите в аккаунт'); showPage('login'); return; }
  const finalName = `${currentEquipItem.name} (${selectedModel.name})`;
  const order = { id: Date.now(), email: getUser().email, itemName: finalName, price: currentEquipItem.price, date: 'Аренда', time: 'Сейчас', status: 'В обработке' };
  const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
  allOrders.push(order); localStorage.setItem('all_orders', JSON.stringify(allOrders));
  closeModal(); showPage('booking');
}

function resetEquipment() { if(confirm('Сбросить?')) localStorage.removeItem(EQUIP_KEY); location.reload(); }
function saveModels(id) { alert('В этой версии сохранение идет в localStorage (для курсовой нужно переделать на POST запрос к API)'); }
function undoAction(logId) { alert('Отмена пока не реализована в этой версии'); }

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
            name: s.name, level: s.level, length: s.length_km, status: s.is_open ? 'open' : 'closed', desc: s.description
        }));

        renderSkipasses();
        renderEquipment();
        renderSlopes();
    } catch (error) {
        console.error("Ошибка загрузки:", error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
  updateAuthUI();
  loadDataFromDb();

  document.getElementById('registerForm').addEventListener('submit', e => {
    e.preventDefault();
    const name = e.target.querySelector('[name="name"]').value;
    const email = e.target.querySelector('[name="email"]').value;
    setUser({ name, email }); showPage('cabinet');
  });

  document.getElementById('loginForm').addEventListener('submit', e => {
    e.preventDefault();
    const email = e.target.querySelector('[name="email"]').value;
    setUser({ name: email.split('@')[0], email }); showPage('cabinet');
  });

  document.getElementById('paymentForm').addEventListener('submit', e => {
    e.preventDefault();
    const user = getUser();
    const allOrders = JSON.parse(localStorage.getItem('all_orders')) || [];
    allOrders.forEach(o => { if (o.email === user.email && o.status === 'В обработке') o.status = 'Оплачен'; });
    localStorage.setItem('all_orders', JSON.stringify(allOrders));
    alert('Оплата прошла успешно!');
    document.getElementById('paymentSection').style.display = 'none';
    renderCabinet();
  });

  document.querySelectorAll('#skipassFilters button').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('#skipassFilters button').forEach(b => b.classList.remove('active'));
      this.classList.add('active'); currentFilter = this.dataset.filter; renderSkipasses();
    });
  });

  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active'); currentSlopeFilter = this.dataset.level; renderSlopes();
    });
  });
});
</script>
</body>
</html>