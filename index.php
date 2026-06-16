<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Audio | Accesorios y Equipos de Sonido</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsOTP/2.0.1/jsOTP.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: rgba(35, 7, 197, 0.856); 
            --secondary: #264653; 
            --bg-light: #F8F9FA;
            --text: #4a4a4a;
            --white: #ffffff;
            --whatsapp: #25D366; 
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: var(--bg-light); color: var(--text); line-height: 1.6; }
        
        /* --- HEADER --- */
        header { background-color: var(--white); box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .nav-container { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; max-width: 1200px; margin: 0 auto; }
        .logo img { height: 60px; width: auto; object-fit: contain; display: block; margin-right: 14px; }
        nav ul { list-style: none; display: flex; gap: 20px; padding: 0; margin: 0; }
        nav a { text-decoration: none; color: var(--secondary); font-weight: 500; position: relative; }
        nav a::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -5px; left: 0; background-color: var(--primary); transition: width 0.3s; }
        nav a:hover::after { width: 100%; }
        
        .cart-icon { position: relative; cursor: pointer; font-size: 1.4rem; color: var(--secondary); margin-left: 20px; }
        .cart-count { position: absolute; top: -8px; right: -10px; background-color: var(--primary); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; }

        /* --- HERO ENFOQUE EMPRESA --- */
        .hero {
            background: linear-gradient(rgba(20, 35, 43, 0.85), rgba(38, 70, 83, 0.9)), url('https://www.liceo.edu/wp-content/uploads/2025/06/6-equipos-de-Ingenieria-de-Audio-y-Produccion-Musical-que-aprenderas-a-usar-en-el-Liceo.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 140px 20px;
            text-align: center;
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: 10px; letter-spacing: 2px; }
        .hero p { font-size: 1.4rem; margin-bottom: 35px; font-weight: 300; opacity: 0.9; }
        .btn-main { background-color: var(--primary); color: white; padding: 14px 35px; border-radius: 30px; text-decoration: none; transition: 0.3s; display: inline-block; border: none; font-size: 1rem; cursor: pointer; font-weight: bold; box-shadow: 0 4px 15px rgba(35, 7, 197, 0.4); }
        .btn-main:hover { background-color: #1a059c; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(35, 7, 197, 0.6); }

        /* --- SECCIÓN BIENVENIDA / VALORES --- */
        .values-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-top: 40px; }
        .value-card { background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.02); border-bottom: 4px solid transparent; transition: 0.3s; }
        .value-card:hover { transform: translateY(-5px); border-bottom-color: var(--primary); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .value-card i { font-size: 2.5rem; color: var(--primary); margin-bottom: 15px; }

        /* --- SECCIÓN CORPORATIVA: MISIÓN Y VISIÓN --- */
        .about-corporate { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
        .corporate-card { background: #fdfdfd; padding: 25px; border-radius: 10px; border-left: 5px solid var(--primary); box-shadow: 0 2px 10px rgba(0,0,0,0.01); }
        .corporate-card h3 { color: var(--secondary); margin-top: 0; display: flex; align-items: center; gap: 10px; }

        /* --- CATALOGO (OCULTO AL INICIO) --- */
        #catalogo { display: none; background: white; border-radius: 15px; padding: 40px 20px; margin-top: 30px; box-shadow: 0 5px 25px rgba(0,0,0,0.05); }

        /* --- PRODUCTOS --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 60px 20px; }
        .section-title { text-align: center; color: var(--secondary); margin-bottom: 15px; font-weight: 400; text-transform: uppercase; letter-spacing: 2px; }
        .section-subtitle { text-align: center; color: #777; margin-bottom: 40px; font-size: 1.1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        
        .card { background: var(--white); border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.3s; display: flex; flex-direction: column; position: relative; }
        .card:hover { box-shadow: 0 15px 30px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .badge-low-stock { position: absolute; top: 10px; left: 10px; background: #e76f51; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        
        .card-img { width: 100%; height: 220px; object-fit: cover; }
        .card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .card-cat { color: var(--primary); font-size: 0.8rem; text-transform: uppercase; font-weight: bold; }
        .card-title { font-size: 1.1rem; color: var(--secondary); margin: 5px 0 15px; }
        .card-price { font-size: 1.3rem; font-weight: bold; margin-top: auto; color: var(--secondary); }
        
        .btn-add { background-color: var(--secondary); color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; margin-top: 15px; transition: 0.3s; font-weight: bold; }
        .btn-add:hover { background-color: var(--primary); }

        /* --- CONTACTO --- */
        .contact-section { background-color: var(--white); padding: 60px 20px; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1000px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: var(--secondary); font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        
        /* --- MODAL CARRITO --- */
        #cart-modal { display: none; position: fixed; top: 0; right: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 200; }
        .cart-content { background: white; width: 380px; height: 100%; position: absolute; right: 0; padding: 25px; display: flex; flex-direction: column; box-shadow: -5px 0 15px rgba(0,0,0,0.1); box-sizing: border-box; }
        .cart-header { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .cart-items-scroll { flex-grow: 1; overflow-y: auto; }
        #payment-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 250; justify-content: center; align-items: center; padding: 20px; box-sizing: border-box; }
        .payment-box { background: white; width: 90%; max-width: 420px; max-height: calc(100vh - 40px); border-radius: 14px; padding: 30px 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); text-align: center; position: relative; display: flex; flex-direction: column; overflow-y: auto; box-sizing: border-box; }
        .payment-box h3 { margin-top: 0; color: var(--secondary); }
        .payment-methods { display: grid; gap: 12px; margin: 20px 0; }
        .payment-method-btn { border: 1px solid #ddd; border-radius: 10px; padding: 14px 16px; cursor: pointer; transition: 0.2s; font-weight: 600; background: #f8f9fa; color: var(--secondary); }
        .payment-method-btn:hover { border-color: var(--primary); background: rgba(35,7,197,0.08); }
        .payment-summary { margin-top: 12px; font-size: 0.95rem; color: #555; }
        .payment-close { position: absolute; top: 16px; right: 18px; cursor: pointer; font-size: 1.3rem; color: #777; }
        #payment-result-stage { display: none; text-align: left; gap: 16px; flex-direction: column; }
        #payment-result-content img { max-width: 100%; height: auto; }
        #payment-qr-preview img { max-width: 100%; height: auto; }
        .card-payment-form { display: grid; gap: 12px; margin-top: 10px; }
        .card-payment-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 12px; }
        .card-payment-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        .payment-input { width: 100%; padding: 12px 14px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; font-size: 0.98rem; }
        .payment-input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(35,7,197,0.08); }
        .payment-note { background: #f8f9fa; border-left: 4px solid var(--primary); padding: 12px 14px; border-radius: 8px; color: #555; font-size: 0.92rem; line-height: 1.5; }
        
        .cart-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #f9f9f9; padding-bottom: 10px; }
        .item-info h4 { margin: 0; font-size: 0.9rem; color: var(--secondary); }
        .item-info span { font-size: 0.85rem; color: #777; }
        .btn-remove { color: #ff6b6b; cursor: pointer; background: none; border: none; font-size: 1rem; }
        
        .cart-footer { border-top: 1px solid #eee; padding-top: 20px; }
        .cart-actions { display: grid; gap: 14px; margin-top: 6px; }
        .cart-actions .btn-add,
        .cart-actions .btn-main { width: 100%; }
        .cart-actions .btn-add { background: #555; }
        .cart-actions .btn-main { box-shadow: 0 10px 24px rgba(35, 7, 197, 0.22); }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2rem; margin-bottom: 20px; }
        .qty-btn { background: #eee; border: none; width: 25px; height: 25px; border-radius: 50%; cursor: pointer; font-weight: bold; color: var(--secondary); display: flex; align-items: center; justify-content: center; }

        /* --- WHATSAPP FLOTANTE --- */
        .whatsapp-float { position: fixed; bottom: 20px; right: 20px; background-color: var(--whatsapp); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 2px 2px 10px rgba(0,0,0,0.2); z-index: 150; transition: 0.3s; text-decoration: none; }
        .whatsapp-float:hover { transform: scale(1.1); }

        footer { background-color: var(--secondary); color: white; text-align: center; padding: 40px 20px; }
        .filters { text-align: center; margin-bottom: 30px; }
        .filter-btn { background: var(--bg-light); border: 1px solid #ddd; padding: 8px 20px; border-radius: 20px; cursor: pointer; margin: 5px; transition: 0.3s; color: var(--secondary); font-weight: 500; }
        .filter-btn.active, .filter-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }
        
        .stock-display { font-size: 0.85rem; color: #2a9d8f; margin-bottom: 10px; display: block; font-weight: 500; }
        
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 350; justify-content: center; align-items: center; }
        .modal-box { background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 400px; position: relative; }
        .close-modal { position: absolute; top: 10px; right: 15px; font-size: 1.5rem; cursor: pointer; }
        
        /* ADMIN PANEL GENERAL */
        #admin-panel { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #f4f4f4; z-index: 300; }
        .admin-layout { display: flex; width: 100%; height: 100%; }
        .admin-sidebar { width: 250px; background: var(--secondary); color: white; display: flex; flex-direction: column; padding: 20px; flex-shrink: 0; }
        .admin-sidebar h3 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; }
        .admin-menu-item { padding: 12px 15px; cursor: pointer; border-radius: 8px; transition: 0.3s; margin-bottom: 5px; display: flex; align-items: center; gap: 10px; }
        .admin-menu-item:hover { background: rgba(255,255,255,0.1); }
        .admin-main { flex-grow: 1; overflow-y: auto; padding: 30px; }
        
        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .metric-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .metric-value { font-size: 1.8rem; font-weight: bold; color: var(--primary); margin-top: 5px; }
        .user-menu { margin-left: 20px; cursor: pointer; color: var(--secondary); font-weight: 500; }
        .user-area { display: flex; align-items: center; }
        .logout-btn { margin-left: 10px; cursor: pointer; color: #999; transition: 0.3s; }
        .logout-btn:hover { color: #ff6b6b; }
        .header-right { flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 15px; }
        .search-input { padding: 8px 15px; width: 200px; border: 1px solid #ddd; border-radius: 20px; outline: none; transition: 0.3s; }
        .search-input:focus { border-color: var(--primary); }

        .detail-content { background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 700px; position: relative; display: flex; gap: 30px; }
        .detail-img { width: 50%; max-height: 400px; object-fit: cover; border-radius: 8px; }
        .detail-info { width: 50%; display: flex; flex-direction: column; }
        .btn-details { background: transparent; border: 1px solid var(--primary); color: var(--primary); padding: 6px 15px; border-radius: 20px; cursor: pointer; margin-top: 10px; font-size: 0.9rem; transition: 0.3s; align-self: flex-start; font-weight: bold; }
        .btn-details:hover { background: var(--primary); color: white; }
        .menu-toggle { display: none; font-size: 1.5rem; cursor: pointer; color: var(--secondary); }
        .table-responsive { overflow-x: auto; width: 100%; margin-bottom: 20px; }

        @media(max-width: 992px) {
            .nav-container { padding: 10px 5%; }
            .menu-toggle { display: block; }
            nav { display: none; width: 100%; margin-top: 15px; }
            nav.active { display: block; }
            nav ul { flex-direction: column; text-align: center; background: #eee; padding: 15px; border-radius: 8px; }
            .hero h1 { font-size: 2.3rem; }
            .contact-grid { grid-template-columns: 1fr; }
            .admin-layout { flex-direction: column; }
            .admin-sidebar { width: 100%; flex-direction: row; overflow-x: auto; }
            .admin-sidebar h3 { display: none; }
            .payment-box { width: 100%; padding: 22px 18px; max-height: calc(100vh - 24px); }
            .card-payment-grid,
            .card-payment-grid-3 { grid-template-columns: 1fr; }
        }
        
        .dash-tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .dash-tab-btn { background: none; border: none; font-size: 1rem; padding: 10px 20px; cursor: pointer; color: var(--secondary); font-weight: 500; }
        .dash-tab-btn.active { background: var(--primary); color: white; border-radius: 5px; }
        .dash-tab-content { display: none; animation: fadeIn 0.4s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        /* --- CHATBOT FLOTANTE --- */
        .chat-container { position: fixed; bottom: 95px; right: 20px; width: 320px; height: 400px; background: white; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.15); display: none; flex-direction: column; z-index: 160; overflow: hidden; font-size: 0.9rem; }
        .chat-header { background: var(--primary); color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; font-weight: bold; }
        .chat-messages { flex-grow: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f8f9fa; }
        .msg { padding: 10px 14px; border-radius: 15px; max-width: 80%; word-wrap: break-word; }
        .msg.bot { background: #e9ecef; color: var(--text); align-self: flex-start; border-bottom-left-radius: 2px; }
        .msg.user { background: var(--primary); color: white; align-self: flex-end; border-bottom-right-radius: 2px; }
        .chat-options { display: flex; flex-wrap: wrap; gap: 5px; padding: 10px; background: white; border-top: 1px solid #eee; }
        .opt-btn { background: #f0f0f5; border: 1px solid #ddd; padding: 6px 12px; border-radius: 20px; cursor: pointer; font-size: 0.8rem; transition: 0.2s; color: var(--secondary); }
        .opt-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }
        .chat-toggle-btn { position: fixed; bottom: 20px; right: 95px; background-color: var(--secondary); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 2px 2px 10px rgba(0,0,0,0.2); z-index: 150; cursor: pointer; transition: 0.3s; }
        .chat-toggle-btn:hover { transform: scale(1.1); background-color: var(--primary); }
    </style>
</head>
    <header>
        <div class="nav-container">
            <div class="menu-toggle" onclick="toggleMenu()"><i class="fas fa-bars"></i></div>
            <div class="logo">
                <img id="app-logo" src="Logo AUDIO-DIGITAL.png" alt="Logo AUDIO-DIGITAL">
            </div>
            <nav>
                <ul>
                    <li><a href="#nosotros">Nuestra Empresa</a></li>
                    <li><a href="#catalogo-sec" onclick="showCatalogoSection()">Catálogo</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </nav>
            <div class="header-right">
                <div class="search-container">
                    <input type="text" id="search-input" class="search-input" placeholder="🔍 Buscar..." oninput="searchProducts()" onkeydown="handleSearchKeydown(event)">
                </div>
                <select id="currency-selector" onchange="changeCurrency()" style="padding: 5px 10px; border-radius: 20px; border: 1px solid #ddd; cursor: pointer;">
                    <option value="Bs">Bs (BOB)</option>
                    <option value="USD">$ (USD)</option>
                </select>
                <div class="cart-icon" onclick="toggleCart()">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cart-count">0</span>
                </div>
                <div class="user-area" id="user-area">
                    <div class="user-menu" id="user-btn" onclick="openAuth()">Ingresar</div>
                </div>
            </div>
        </div>
    </header>

    <section class="hero">
        <h1>DIGITAL AUDIO STORE</h1>
        <p>Soluciones profesionales en equipamiento y accesorios de sonido premium</p>
        <button class="btn-main" onclick="showCatalogoSection()">Explorar Catálogo Virtual</button>
    </section>

    <div class="container" id="nosotros">
        <h2 class="section-title">Quiénes Somos</h2>
        <p class="section-subtitle">Tu aliado estratégico en tecnología de audio digital en Bolivia</p>
        <p style="text-align: center; max-width: 850px; margin: 0 auto 20px; font-size: 1.1rem; color: #555;">
            En <strong>Digital Audio</strong> nos especializamos en ser el puente de acceso a las mejores herramientas e ingeniería de sonido del mercado internacional. Proveemos equipos robustos con el soporte técnico y asesoramiento especializado que los músicos, productores y empresas de eventos necesitan. Nos esforzamos por equipar tus proyectos con los más altos estándares de fidelidad acústica y ruteo de señales.
        </p>

        <div class="about-corporate">
            <div class="corporate-card">
                <h3><i class="fas fa-bullseye" style="color:var(--primary)"></i> Nuestra Misión</h3>
                <p>Proveer soluciones integrales en equipamiento de audio profesional en Bolivia, entregando herramientas e ingeniería de vanguardia internacional que potencien la creatividad, fidelidad y excelencia técnica de nuestros clientes, respaldados siempre por un soporte experto continuo.</p>
            </div>
            <div class="corporate-card">
                <h3><i class="fas fa-eye" style="color:var(--primary)"></i> Nuestra Visión</h3>
                <p>Consolidarnos como la distribuidora y tienda líder de referencia en tecnología de audio digital a nivel nacional, reconocida por la calidad insustituible de nuestro catálogo, la transparencia en nuestras garantías reales y un servicio postventa especializado sin precedentes.</p>
            </div>
        </div>

        <div class="values-grid">
            <div class="value-card" onclick="alert('🔒 GARANTÍA DIGITAL AUDIO:\n\nTodos nuestros equipos cuentan con 1 año de garantía real contra defectos de fábrica.')" style="cursor: pointer;">
                <i class="fas fa-shield-alt"></i>
                <h3>Garantía Real</h3>
                <p>Todos nuestros productos cuentan con respaldo directo de fábrica y control estricto de calidad. <br><small style="color:var(--primary); font-weight:bold;">Ver más...</small></p>
            </div>
            
            <div class="value-card" onclick="toggleChatbot(); botReply('Asesor');" style="cursor: pointer;">
                <i class="fas fa-headset"></i>
                <h3>Soporte Experto</h3>
                <p>Te asesoramos en la configuración técnica de mixers, ruteo de señales e ingeniería acústica. <br><small style="color:var(--primary); font-weight:bold;">Consultar ahora...</small></p>
            </div>
            
            <div class="value-card" onclick="toggleChatbot(); botReply('Envios');" style="cursor: pointer;">
                <i class="fas fa-truck"></i>
                <h3>Envíos Asegurados</h3>
                <p>Despachamos de forma segura y rápida a todos los departamentos de Bolivia. <br><small style="color:var(--primary); font-weight:bold;">Ver costos y rutas...</small></p>
            </div>
        </div>
    </div>

    <div class="container" id="catalogo-sec">
        <div id="catalogo">
            <h2 class="section-title">Catálogo Oficial</h2>
            <p class="section-subtitle">Selecciona tus equipos y consolida tu pedido de forma directa</p>
            <div class="filters" id="category-filters"></div>
            <div class="grid" id="products-grid"></div>
        </div>
    </div>

    <div class="contact-section" id="contacto">
        <h2 class="section-title">Contacto Directo</h2>
        <p class="section-subtitle">Visítanos en nuestras oficinas o envíanos tus requerimientos personalizados</p>
        <div class="contact-grid">
            <div>
                <form>
                    <div class="form-group">
                        <label>Nombre Completo</label>
                        <input type="text" placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="form-group">
                        <label>Email de Contacto</label>
                        <input type="email" placeholder="ejemplo@correo.com">
                    </div>
                    <div class="form-group">
                        <label>Especificaciones de tu Proyecto / Pedido</label>
                        <textarea rows="5" placeholder="Describe los requerimientos de sonido para tu banda, estudio o iglesia..."></textarea>
                    </div>
                    <button class="btn-main" type="button" onclick="alert('Mensaje enviado (Simulación de envío)')">Enviar Mensaje</button>
                </form>
            </div>
            <div>
                <h3>Ubicación de la Tienda</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.9110461623145!2d-66.1558!3d-17.3841!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDIzJzAyLjgiUyA2NsKwMDknMjAuOSJX!5e0!3m2!1ses!2sbo!4v1650000000000!5m2!1ses!2sbo" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <p><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> Luis Taborga entre Av Villarroel y Huallparimachi</p>
                <p><i class="fas fa-phone" style="color:var(--primary)"></i> +591 69604435</p>
                <p><i class="fas fa-envelope" style="color:var(--primary)"></i> hanse9076@gmail.com</p>
            </div>
        </div>
    </div>

    <a href="https://wa.me/59169604435?text=Hola%20Digital%20Audio,%20me%20gustaría%20recibir%20asesoramiento%20sobre%20sus%20equipos." class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <div class="chat-toggle-btn" onclick="toggleChatbot()">
        <i class="fas fa-comments"></i>
    </div>

    <div id="chatbot" class="chat-container">
        <div class="chat-header">
            <span>🤖 Asistente Digital Audio</span>
            <span style="cursor:pointer; font-size: 1.2rem;" onclick="toggleChatbot()">×</span>
        </div>
        <div id="chat-messages" class="chat-messages">
            <div class="msg bot">¡Hola! Soy el asistente virtual de Digital Audio. ¿En qué te puedo colaborar hoy?</div>
        </div>
        <div class="chat-options">
            <button class="opt-btn" onclick="botReply('Metodos de Pago')">💳 Métodos de Pago</button>
            <button class="opt-btn" onclick="botReply('Envios')">📦 Envíos Nacionales</button>
            <button class="opt-btn" onclick="botReply('Horarios')">🕒 Horario y Ubicación</button>
            <button class="opt-btn" onclick="botReply('Asesor')">👤 Hablar con Asesor</button>
        </div>
    </div>

    <div id="policy-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 200; justify-content: center; align-items: center; padding: 20px;">
        <div style="background: white; padding: 30px; border-radius: 12px; max-width: 550px; width: 100%; max-height: 80vh; overflow-y: auto; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            <span onclick="closePolicy()" style="position: absolute; top: 15px; right: 20px; font-size: 1.5rem; cursor: pointer; color: #666; font-weight: bold;">×</span>
            
            <div id="policy-garantia" class="policy-text" style="display: none;">
                <h2 style="color: var(--secondary); margin-bottom: 15px;"><i class="fas fa-shield-alt"></i> Política de Garantía Real</h2>
                <p>En <strong>Digital Audio</strong> nos tomamos en serio tu inversión técnica. Nuestras políticas de respaldo técnico establecen:</p>
                <ul>
                    <li><strong>Periodo:</strong> Todos nuestros equipos mecánicos y digitales cuentan con 1 año de garantía contra defectos de fabricación.</li>
                    <li><strong>Exclusiones:</strong> La garantía no cubre daños por picos de tensión eléctrica, ruteos negligentes o manipulación de firmware no oficial.</li>
                </ul>
            </div>

            <div id="policy-envios" class="policy-text" style="display: none;">
                <h2 style="color: var(--secondary); margin-bottom: 15px;"><i class="fas fa-truck"></i> Términos de Envío Nacional</h2>
                <p>Coordinamos una logística segura para que tus equipos lleguen intactos:</p>
                <ul>
                    <li><strong>Origen:</strong> Todos los despachos se procesan desde nuestro almacén principal en Cochabamba.</li>
                    <li><strong>Tiempos:</strong> Envíos a ciudades capitales toman un estimado de 24 horas hábiles tras la verificación del pago.</li>
                </ul>
            </div>

            <div id="policy-devoluciones" class="policy-text" style="display: none;">
                <h2 style="color: var(--secondary); margin-bottom: 15px;"><i class="fas fa-undo"></i> Cambios y Devoluciones</h2>
                <p>Buscamos que adquieras la herramienta exacta para tu flujo de trabajo:</p>
                <ul>
                    <li><strong>Plazo:</strong> Tienes hasta 48 horas posteriores a la recepción para solicitar un cambio de modelo si las especificaciones técnicas no se acoplan a tu proyecto.</li>
                </ul>
            </div>
            
            <button onclick="closePolicy()" style="margin-top: 20px; background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; width: 100%; font-weight: bold;">Entendido / Cerrar</button>
        </div>
    </div>    

    <footer>
        <p>© 2026 Digital Audio. Todos los derechos reservados.</p>
        <div class="footer-links" style="margin-top: 10px;">
            <a href="#" onclick="openPolicy('policy-garantia'); return false;" style="color: #cbd5e1; margin: 0 10px; text-decoration: none;">Política de Garantía</a> | 
            <a href="#" onclick="openPolicy('policy-envios'); return false;" style="color: #cbd5e1; margin: 0 10px; text-decoration: none;">Términos de Envío</a> | 
            <a href="#" onclick="openPolicy('policy-devoluciones'); return false;" style="color: #cbd5e1; margin: 0 10px; text-decoration: none;">Cambios y Devoluciones</a>
        </div>
    </footer>

    <div id="cart-modal">
        <div class="cart-content">
            <div class="cart-header">
                <h3>Detalle de Pedido</h3>
                <span style="cursor:pointer; font-size:1.5rem;" onclick="toggleCart()">×</span>
            </div>
            <div id="cart-items-container" class="cart-items-scroll"></div>
            <div class="cart-footer">
                <div class="total-row">
                    <span>Total estimado:</span>
                    <span id="cart-total">0</span>
                </div>
                <div class="cart-actions">
                    <button class="btn-add" onclick="quoteWholesale()">Cotizar al Por Mayor</button>
                    <button class="btn-main" onclick="checkout()">Confirmar y Enviar Pedido</button>
                </div>
            </div>
        </div>
    </div>

    <div id="payment-modal" class="modal-overlay">
        <div class="payment-box">
            <span class="payment-close" onclick="closePaymentModal()">×</span>
            <h3>Elegir método de pago</h3>
            <p class="payment-summary" id="payment-info">Total estimado: 0</p>
            <div id="payment-select-stage" class="payment-methods">
                <button class="payment-method-btn" onclick="selectPaymentMethod('QR')">Pagar con QR</button>
                <button class="payment-method-btn" onclick="selectPaymentMethod('Visa/Débito')">Pagar con Visa/Débito</button>
                <button class="payment-method-btn" onclick="selectPaymentMethod('Transferencia Bancaria')">Transferencia Bancaria</button>
                <button class="payment-method-btn" onclick="selectPaymentMethod('Efectivo')">Efectivo</button>
            </div>
            <div id="payment-qr-preview" style="display:none; margin-top:18px; text-align:center;">
                <p id="payment-qr-preview-text" style="margin-bottom:12px; color:#555;"></p>
            </div>
            <div id="payment-result-stage" style="display:none; text-align:left;">
                <div id="payment-result-content"></div>
                <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">
                    <button class="btn-main" style="width:auto; min-width:160px;" onclick="confirmPaymentOrder()">Confirmar Pedido</button>
                    <button class="btn-add" style="background:#999; width:auto; min-width:160px;" onclick="resetPaymentModal()">Volver</button>
                </div>
            </div>
        </div>
    </div>

    <div id="product-detail-modal" class="modal-overlay">
        <div class="detail-content">
            <span class="close-modal" onclick="closeProductDetail()">×</span>
            <img id="detail-img" src="" class="detail-img">
            <div class="detail-info">
                <span id="detail-cat" class="card-cat"></span>
                <h2 id="detail-title" style="color:var(--secondary); margin: 10px 0;"></h2>
                <p id="detail-desc" style="color:#666; font-size:1rem; line-height:1.6; margin-bottom:20px;"></p>
                <h3 id="detail-price" style="color:var(--primary); font-size: 1.5rem; margin-bottom: 20px;"></h3>
                <button class="btn-add" id="detail-btn-add">Añadir al Carrito</button>
            </div>
        </div>
    </div>

    <div id="auth-modal" class="modal-overlay">
        <div class="modal-box">
            <span class="close-modal" onclick="closeAuth()">×</span>
            <div id="login-form">
                <h3 style="text-align:center; color:var(--secondary);">Iniciar Sesión</h3>
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label>Usuario</label>
                        <input type="text" id="login-username" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" id="login-password" required>
                    </div>                    
                    <div class="form-group">
                        <label>Código TOTP</label>
                        <input type="text" id="login-totp" required placeholder="Código App Autenticadora">
                    </div>
                    <button class="btn-main" style="width:100%;">Ingresar</button>
                </form>
                <p style="text-align:center; font-size:0.8rem; margin-top:10px; cursor:pointer; color:var(--primary);" onclick="toggleAuthMode('register')">¿No tienes cuenta? Regístrate aquí</p>
            </div>

            <div id="register-form" style="display:none;">
                <h3 style="text-align:center; color:var(--secondary);">Crear Cuenta</h3>
                <form onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Nuevo Usuario</label>
                        <input type="text" id="reg-username" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" id="reg-password" required>
                    </div>
                    <div class="form-group">
                        <label>Secreto TOTP (Guárdalo en tu App 2FA)</label>
                        <input type="text" id="reg-totp-secret" readonly style="background: #eee;">
                    </div>
                    <button class="btn-main" style="width:100%;">Registrarse</button>
                </form>
                <p style="text-align:center; font-size:0.8rem; margin-top:10px; cursor:pointer; color:var(--primary);" onclick="toggleAuthMode('login')">¿Ya tienes cuenta? Inicia sesión</p>
            </div>
        </div>
    </div>

    <div id="admin-panel">
        <div class="admin-layout">
            <div class="admin-sidebar">
                <h3>Admin Panel</h3>
                <div class="admin-menu-item" onclick="document.getElementById('adm-dash').scrollIntoView({behavior:'smooth'})"><i class="fas fa-chart-line"></i> Dashboard</div>
                <div class="admin-menu-item" onclick="document.getElementById('adm-prod').scrollIntoView({behavior:'smooth'})"><i class="fas fa-box"></i> Productos</div>
                <div class="admin-menu-item" onclick="document.getElementById('adm-orders-sec').scrollIntoView({behavior:'smooth'})"><i class="fas fa-shopping-bag"></i> Pedidos</div>
                <div class="admin-menu-item" onclick="document.getElementById('adm-config').scrollIntoView({behavior:'smooth'})"><i class="fas fa-cog"></i> Configuración</div>
                <div class="admin-menu-item" style="margin-top: auto; color: #ff6b6b;" onclick="toggleAdmin()"><i class="fas fa-sign-out-alt"></i> Salir</div>
            </div>

            <div class="admin-main">
                <div id="adm-dash">
                    <h2 style="margin-top:0;">Resumen General</h2>
                    <div class="dash-tabs">
                        <button class="dash-tab-btn active" onclick="switchDashTab(event, 'sales')">Ventas</button>
                        <button class="dash-tab-btn" onclick="switchDashTab(event, 'products')">Inventario</button>
                    </div>

                    <div id="dash-tab-sales" class="dash-tab-content" style="display:block;">
                        <div class="metrics-grid">
                            <div class="metric-card"><h3>Ventas Diarias</h3><div class="metric-value" id="admin-sales-daily">0</div></div>
                            <div class="metric-card"><h3>Ventas Totales</h3><div class="metric-value" id="admin-sales-total">0</div></div>
                            <div class="metric-card"><h3>Órdenes Totales</h3><div class="metric-value" id="admin-orders-count">0</div></div>
                        </div>
                        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-top: 20px;">
                            <h3>Rendimiento del Historial</h3>
                            <div style="height: 300px; position: relative;">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div id="dash-tab-products" class="dash-tab-content">
                        <div class="metric-card" style="margin-bottom: 20px;"><h3>Ítems en Catálogo</h3><div class="metric-value" id="admin-products-count">0</div></div>
                        <div class="table-responsive">
                            <table style="width:100%; border-collapse: collapse; background: white;">
                                <thead>
                                    <tr style="background:#e0e0e0; text-align:left;">
                                        <th style="padding:10px;">Producto</th><th style="padding:10px;">Categoría</th><th style="padding:10px;">Precio</th><th style="padding:10px;">Stock</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-dash-products-list"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="adm-prod" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd;">
                    <h2>Gestión de Stock e Inventario</h2>
                    <div class="table-responsive">
                        <table style="width:100%; border-collapse: collapse; background: white;">
                            <thead>
                                <tr style="background:#ddd; text-align:left;">
                                    <th style="padding:10px;">ID</th><th style="padding:10px;">Producto</th><th style="padding:10px;">Stock</th><th style="padding:10px;">Estado</th><th style="padding:10px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="admin-stock-table"></tbody>
                        </table>
                    </div>

                    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-top:20px; max-width: 500px;">
                        <h3>Agregar Nuevo Producto</h3>
                        <form onsubmit="addNewProduct(event)">
                            <div class="form-group">
                                <label>Nombre</label>
                                <input type="text" id="new-name" required placeholder="Ej: Micrófono">
                            </div>
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                                <div class="form-group">
                                    <label>Precio (USD)</label>
                                    <input type="number" id="new-price" required placeholder="0">
                                </div>
                                <div class="form-group">
                                    <label>Stock</label>
                                    <input type="number" id="new-stock" required placeholder="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Descripción</label>
                                <textarea id="new-desc" rows="2" placeholder="Detalles..."></textarea>
                            </div>
                            <div class="form-group">
                                <label>Categoría</label>
                                <input type="text" id="new-category" list="category-list" required>
                                <datalist id="category-list">
                                    <option value="Consolas"><option value="Micrófonos"><option value="Audífonos"><option value="Parlantes"><option value="Accesorios">
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label>Imagen</label>
                                <input type="file" id="new-img" accept="image/*" required>
                            </div>
                            <button class="btn-main" style="width:100%;">Agregar</button>
                        </form>
                    </div>
                </div>

                <div id="adm-orders-sec" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd;">
                    <h3>Historial de Pedidos Realizados</h3>
                    <div class="table-responsive">
                        <table style="width:100%; border-collapse: collapse; background: white;">
                            <thead>
                                <tr style="background:#ddd; text-align:left;">
                                    <th style="padding:10px;">ID</th><th style="padding:10px;">Cliente</th><th style="padding:10px;">Total</th><th style="padding:10px;">Fecha</th><th style="padding:10px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="admin-orders-table"></tbody>
                        </table>
                    </div>
                </div>

                <div id="adm-config" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd;">
                    <h3>Tasas de Cambio y Ajustes</h3>
                    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <div class="form-group">
                            <label>Precio del Dólar (USD a BOB)</label>
                            <div style="display:flex; gap:10px;">
                                <input type="number" id="admin-dollar-price" step="0.01" style="flex-grow:1; padding: 5px;">
                                <button class="btn-add" style="width:auto; margin:0;" onclick="updateDollarPrice()">Actualizar Tipo de Cambio</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Subir imagen QR de pago</label>
                            <input type="file" id="admin-qr-file" accept="image/*">
                            <button class="btn-add" style="width:auto; margin-top:10px;" onclick="saveQrSetting()">Guardar QR</button>
                            <p style="font-size:0.9rem; color:#555; margin-top:8px;">Carga una imagen QR desde tu ordenador. Este QR se mostrará directamente en el checkout.</p>
                            <div id="admin-qr-preview" style="margin-top:12px; max-width:220px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="editProductModal" class="modal-overlay">
        <div class="modal-box">
            <span class="close-modal" onclick="closeEditModal()">×</span>
            <h3 style="text-align:center; color:var(--secondary);">Editar Producto</h3>
            <form onsubmit="saveEditedProduct(event)">
                <input type="hidden" id="edit-id">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" id="edit-name" required>
                </div>
                <div class="form-group">
                    <label>Precio (USD)</label>
                    <input type="number" id="edit-price" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" id="edit-stock" required>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea id="edit-desc" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <input type="text" id="edit-category" list="category-list-edit" required>
                    <datalist id="category-list-edit">
                        <option value="Consolas"><option value="Micrófonos"><option value="Audífonos"><option value="Parlantes"><option value="Accesorios">
                    </datalist>
                </div>
                <button class="btn-main" style="width:100%;">Guardar Cambios</button>
            </form>
        </div>
    </div>

    <script>
        const defaultProducts = [
            { id: 1, name: "Consola Digital CQ-20B", price: 950, category: "Consolas", stock: 5, img: "https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600", description: "Mezcladora digital inteligente compacta con interfaz multicanal integrada." },
            { id: 2, name: "Micrófono de Estudio Profesional", price: 250, category: "Micrófonos", stock: 1, img: "https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600", description: "Micrófono de condensador ideal para capturas vocales limpias de alta resolución." },
            { id: 3, name: "Audífonos de Monitoreo", price: 150, category: "Audífonos", stock: 12, img: "https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=80&w=600", description: "Auriculares profesionales de respuesta plana para mezcla en estudio." },
            { id: 4, name: "Parlante Monitor Activo", price: 400, category: "Parlantes", stock: 6, img: "https://images.unsplash.com/photo-1616763355548-1b606f439f86?q=80&w=600", description: "Monitores activos biamplificados de alta fidelidad acústica." }
        ];

        let productsDB = [];
        let orders = JSON.parse(localStorage.getItem('ordersDB')) || [];
        let usersDB = [];
        let cart = JSON.parse(localStorage.getItem('activeCart')) || [];
        let totalSales = parseFloat(localStorage.getItem('totalSales')) || 0;
        let totalOrders = parseInt(localStorage.getItem('totalOrders')) || 0;
        let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;
        let currentCurrency = localStorage.getItem('currency') || 'Bs';
        let exchangeRate = parseFloat(localStorage.getItem('exchangeRate')) || 9.60;
        let salesChartInstance = null;
        let pendingOrder = null;
        let qrCodeData = '';
        let qrImagePath = localStorage.getItem('qrImagePath') || '';

        document.addEventListener('DOMContentLoaded', async () => {
            const savedLogo = localStorage.getItem('appLogo');
            if (savedLogo) document.getElementById('app-logo').src = savedLogo;
            document.getElementById('admin-dollar-price').value = exchangeRate;
            document.getElementById('currency-selector').value = currentCurrency;

            await fetchSettings();
            await fetchProducts();
            renderUserState();

            renderFilters();
            renderProducts('Todos');
            updateCart();
            updateAdminStats();
            renderOrders();
        });

        async function saveSetting(key, value) {
            const response = await fetch('api/settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'set', key, value: String(value) })
            });

            const data = await response.json();
            if (!data.success) {
                throw new Error(data.message || 'No se pudo guardar la configuración');
            }
        }

        function saveData() {
            localStorage.setItem('activeCart', JSON.stringify(cart)); 
            if(currentUser) {
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
            } else {
                localStorage.removeItem('currentUser');
            }
            localStorage.setItem('currency', currentCurrency);
            localStorage.setItem('exchangeRate', exchangeRate);        
        }

        async function fetchProducts() {
            try {
                const response = await fetch('api/products.php');
                const data = await response.json();
                if (data.success && Array.isArray(data.products)) {
                    productsDB = data.products.map(prod => ({
                        ...prod,
                        price: parseFloat(prod.price),
                        stock: parseInt(prod.stock, 10)
                    }));
                    return;
                }
            } catch (error) {
                console.warn('No se pudo cargar catálogo desde API:', error);
            }

            if (productsDB.length === 0) {
                productsDB = defaultProducts;
            }
        }

        function renderUserState() {
            const area = document.getElementById('user-area');
            if (currentUser) {
                area.innerHTML = `
                    <div class="user-menu" id="user-btn" style="cursor:default;">Hola, ${currentUser.username}</div>
                    <i class="fas fa-sign-out-alt logout-btn" onclick="logout()" title="Cerrar sesión"></i>
                `;
            } else {
                area.innerHTML = `<div class="user-menu" id="user-btn" onclick="openAuth()">Ingresar</div>`;
            }
        }

        function logout() {
            if (!confirm('¿Cerrar sesión?')) return;
            currentUser = null;
            localStorage.removeItem('currentUser');
            document.getElementById('admin-panel').style.display = 'none';
            renderUserState();
        }

        function showCatalogoSection() {
            const catSec = document.getElementById('catalogo');
            catSec.style.display = 'block';
            document.getElementById('catalogo-sec').scrollIntoView({ behavior: 'smooth' });
        }

        function changeCurrency() {
            currentCurrency = document.getElementById('currency-selector').value;
            localStorage.setItem('currency', currentCurrency);
            renderProducts(document.querySelector('.filter-btn.active')?.innerText || 'Todos');
            updateCart();
            updateAdminStats();
            renderOrders();
        }

        function formatPrice(amount) {
            if (currentCurrency === 'Bs') return 'Bs ' + (amount * exchangeRate).toFixed(2);
            return '$ ' + parseFloat(amount).toFixed(2);
        }

        function renderProducts(category) {
            const filtered = category === 'Todos' ? productsDB : productsDB.filter(p => p.category === category);
            displayProducts(filtered);
        }

        function displayProducts(products) {
            const grid = document.getElementById('products-grid');
            grid.innerHTML = '';
            if(products.length === 0) {
                grid.innerHTML = '<p style="text-align:center; width:100%; color:#777;">No hay stock para esta categoría.</p>';
                return;
            }
            products.forEach(p => {
                const card = document.createElement('div');
                card.className = 'card';
                
                const lowStockBadge = p.stock <= 2 && p.stock > 0 ? `<span class="badge-low-stock">¡Últimas unidades!</span>` : '';
                const outOfStockStyle = p.stock === 0 ? 'opacity: 0.6;' : '';

                card.innerHTML = `
                    ${lowStockBadge}
                    <img src="${p.img}" alt="${p.name}" class="card-img" style="${outOfStockStyle}">
                    <div class="card-body">
                        <span class="card-cat">${p.category}</span>
                        <h3 class="card-title">${p.name}</h3>
                        <span class="stock-display">En almacén: ${p.stock > 0 ? p.stock + ' unids.' : '<span style="color:#e76f51">Agotado</span>'}</span>
                        <p class="card-price">${formatPrice(p.price)}</p>
                        <button class="btn-details" onclick="showProductDetail(${p.id})">Especificaciones</button>
                        <button class="btn-add" ${p.stock === 0 ? 'disabled style="background:#ccc; cursor:not-allowed;"' : ''} onclick="addToCart(${p.id})">${p.stock > 0 ? 'Añadir al Carrito' : 'Sin Stock'}</button>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function handleSearchKeydown(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchProducts(true);
            }
        }

        function searchProducts(scrollToMatch = false) {
            const term = document.getElementById('search-input').value.toLowerCase();
            const filtered = productsDB.filter(p => p.name.toLowerCase().includes(term));
            displayProducts(filtered);

            if (scrollToMatch && filtered.length > 0) {
                showCatalogoSection();
                setTimeout(() => {
                    const firstCard = document.querySelector('#products-grid .card');
                    if (firstCard) {
                        firstCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 50);
            }
        }

        function showProductDetail(id) {
            const p = productsDB.find(prod => prod.id === id);
            if(!p) return;
            document.getElementById('detail-img').src = p.img;
            document.getElementById('detail-cat').innerText = p.category;
            document.getElementById('detail-title').innerText = p.name;
            document.getElementById('detail-desc').innerText = p.description || "Sin descripción adicional.";
            document.getElementById('detail-price').innerText = formatPrice(p.price);
            document.getElementById('detail-btn-add').onclick = () => { addToCart(p.id); closeProductDetail(); };
            document.getElementById('product-detail-modal').style.display = 'flex';
        }

        function closeProductDetail() { document.getElementById('product-detail-modal').style.display = 'none'; }

        function addToCart(id) {
            const product = productsDB.find(p => p.id === id);
            if(product && product.stock > 0) {
                cart.push({ id: product.id, name: product.name, price: product.price });
                product.stock--;
                renderProducts(document.querySelector('.filter-btn.active')?.innerText || 'Todos');
                updateCart();
                saveData();
            } else {
                alert("Producto agotado.");
            }
        }

        function removeFromCart(id) {
            const index = cart.findIndex(item => item.id === id);
            if (index === -1) return;
            const item = cart[index];
            const product = productsDB.find(p => p.id === item.id);
            if(product) product.stock++;
            cart.splice(index, 1);
            renderProducts(document.querySelector('.filter-btn.active')?.innerText || 'Todos');
            updateCart();
            saveData();
        }

        function removeAllFromCart(id) {
            const product = productsDB.find(p => p.id === id);
            const count = cart.filter(item => item.id === id).length;
            if(product) product.stock += count;
            cart = cart.filter(item => item.id !== id);
            renderProducts(document.querySelector('.filter-btn.active')?.innerText || 'Todos');
            updateCart();
            saveData();
        }

        function updateCart() {
            document.getElementById('cart-count').innerText = cart.length;
            const container = document.getElementById('cart-items-container');
            const totalSpan = document.getElementById('cart-total');
            container.innerHTML = '';
            const grouped = {};
            let total = 0;

            cart.forEach(item => {
                total += item.price;
                if (grouped[item.id]) grouped[item.id].qty++;
                else grouped[item.id] = { ...item, qty: 1 };
            });

            if (cart.length === 0) {
                container.innerHTML = '<p style="text-align:center; color:#999; margin-top:50px;">El carrito está vacío</p>';
            } else {
                Object.values(grouped).forEach(item => {
                    container.innerHTML += `
                        <div class="cart-item">
                            <div class="item-info">
                                <h4>${item.name}</h4>
                                <span>${formatPrice(item.price)} c/u</span>
                                <div style="display:flex; align-items:center; gap:10px; margin-top:5px;">
                                    <button class="qty-btn" onclick="removeFromCart(${item.id})">-</button>
                                    <span style="font-weight:bold;">${item.qty}</span>
                                    <button class="qty-btn" onclick="addToCart(${item.id})">+</button>
                                </div>
                            </div>
                            <button class="btn-remove" onclick="removeAllFromCart(${item.id})"><i class="fas fa-trash"></i></button>
                        </div>
                    `;
                });
            }
            totalSpan.innerText = formatPrice(total);
        }

        function toggleCart() {
            const modal = document.getElementById('cart-modal');
            modal.style.display = (modal.style.display === 'block') ? 'none' : 'block';
        }

        function checkout() {
            if(cart.length === 0) return alert("El carrito está vacío");

            const total = cart.reduce((sum, item) => sum + item.price, 0);
            pendingOrder = {
                customer: currentUser ? currentUser.username : 'Cliente Invitado',
                items: [...cart],
                total: total,
                date: new Date().toLocaleDateString(),
                payment: null
            };

            if(!currentUser) {
                alert("Seguiremos con el pago como Cliente Invitado. Puedes registrarte luego si lo deseas.");
            }

            document.getElementById('payment-info').innerText = `Total estimado: ${formatPrice(total)}`;
            resetPaymentModal();
            document.getElementById('payment-modal').style.display = 'flex';
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').style.display = 'none';
        }

        function renderPaymentQrPreview() {
            const previewContainer = document.getElementById('payment-qr-preview');
            if (!previewContainer) return;

            if (qrImagePath) {
                previewContainer.style.display = 'block';
                previewContainer.innerHTML = `
                    <p style="margin-bottom:12px; color:#555;">QR de pago guardado. Selecciona "Pagar con QR" para usarlo.</p>
                    <img src="${qrImagePath}" alt="QR de pago guardado" style="width:100%; max-width:260px; margin: 0 auto; display:block; border-radius:14px;" />
                `;
            } else {
                previewContainer.style.display = 'none';
                previewContainer.innerHTML = '';
            }
        }

        async function saveQrSetting() {
            const fileInput = document.getElementById('admin-qr-file');
            if (!fileInput || !fileInput.files || !fileInput.files[0]) {
                return alert('Selecciona una imagen QR para subir.');
            }

            const formData = new FormData();
            formData.append('action', 'upload_qr');
            formData.append('qr_image', fileInput.files[0]);

            try {
                const response = await fetch('api/settings.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (!data.success) return alert(data.message || 'No se pudo guardar la imagen QR.');
                qrImagePath = data.url;
                localStorage.setItem('qrImagePath', qrImagePath);
                const preview = document.getElementById('admin-qr-preview');
                if (preview) {
                    preview.innerHTML = `<img src="${qrImagePath}" alt="QR actual" style="width:100%; max-width:220px; border:1px solid #ddd; border-radius:10px;" />`;
                }
                renderPaymentQrPreview();
                alert('Imagen QR guardada con éxito.');
            } catch (error) {
                console.error('Error guardando QR:', error);
                alert('Error de conexión al guardar la imagen QR. Intenta de nuevo.');
            }
        }

        function resetPaymentModal() {
            document.getElementById('payment-select-stage').style.display = 'grid';
            document.getElementById('payment-result-stage').style.display = 'none';
            document.getElementById('payment-result-content').innerHTML = '';
            document.getElementById('payment-qr-preview').style.display = 'none';
        }

        function selectPaymentMethod(paymentMethod) {
            if (!pendingOrder) return;
            pendingOrder.payment = paymentMethod;
            const result = document.getElementById('payment-result-content');
            const totalText = formatPrice(pendingOrder.total);
            const qrValue = qrCodeData || `Digital Audio - Pago QR\nCliente: ${pendingOrder.customer}\nTotal: ${totalText}\nPedido: ${new Date().getTime()}`;
            const qrUrl = qrImagePath ? qrImagePath : `https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=${encodeURIComponent(qrValue)}`;

            if (paymentMethod === 'QR') {
                result.innerHTML = `
                    <p style="font-weight:bold; color: var(--secondary);">Escanea este código QR con tu app de pago o envía el comprobante por WhatsApp.</p>
                    <img src="${qrUrl}" alt="QR de pago" style="width:100%; max-width:280px; margin: 0 auto 15px; display:block; border-radius:14px;" />
                    <p style="font-size:0.95rem; color:#555; margin-bottom:12px;"><strong>Total:</strong> ${totalText}</p>
                    <p style="font-size:0.95rem; color:#555;">Al confirmar, te llevaremos a WhatsApp para enviar el comprobante.</p>
                `;
            } else if (paymentMethod === 'Visa/Débito') {
                result.innerHTML = `
                    <p style="font-weight:bold; color: var(--secondary); margin-bottom:6px;">Pago con Visa/Débito</p>
                    <div class="payment-note">Por ahora este método no tiene validación automática. Completa los datos solo como referencia y luego coordinaremos el pago por WhatsApp.</div>
                    <div class="card-payment-form">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Nombre del titular</label>
                            <input type="text" id="card-name" class="payment-input" placeholder="Como aparece en la tarjeta" autocomplete="cc-name">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Número de tarjeta</label>
                            <input type="text" id="card-number" class="payment-input" inputmode="numeric" placeholder="1234 5678 9012 3456" autocomplete="cc-number">
                        </div>
                        <div class="card-payment-grid">
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Fecha de vencimiento</label>
                                <input type="text" id="card-exp" class="payment-input" placeholder="MM/AA" autocomplete="cc-exp">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label>CVC</label>
                                <input type="text" id="card-cvc" class="payment-input" inputmode="numeric" placeholder="123" autocomplete="cc-csc">
                            </div>
                        </div>
                    </div>
                    <p style="font-size:0.95rem; color:#555; margin: 8px 0 0;"><strong>Total:</strong> ${totalText}</p>
                `;
            } else if (paymentMethod === 'Transferencia Bancaria') {
                result.innerHTML = `
                    <p style="font-weight:bold; color: var(--secondary);">Transferencia Bancaria</p>
                    <p style="font-size:0.95rem; color:#555; margin-bottom:12px;">Al confirmar, te llevaremos a WhatsApp para enviar el comprobante de la transferencia.</p>
                    <p style="font-size:0.95rem; color:#555;"><strong>Cuenta:</strong> 5501129242<br><strong>Banco:</strong> BANCO NACIONAL DE BOLIVIA <br><strong>Titular:</strong> Erick Hans Viraca Choqueticlla</p>
                    <p style="font-size:0.95rem; color:#555;"><strong>Total:</strong> ${totalText}</p>
                `;
            } else {
                result.innerHTML = `
                    <p style="font-weight:bold; color: var(--secondary);">Pago en Efectivo</p>
                    <p style="font-size:0.95rem; color:#555; margin-bottom:12px;">Al confirmar, se enviará un mensaje por WhatsApp indicando que pagarás en efectivo.</p>
                    <p style="font-size:0.95rem; color:#555;"><strong>Total:</strong> ${totalText}</p>
                `;
            }

            document.getElementById('payment-select-stage').style.display = 'none';
            document.getElementById('payment-result-stage').style.display = 'block';
        }

        async function confirmPaymentOrder() {
            if (!pendingOrder) return;

            const grouped = {};
            pendingOrder.items.forEach(item => {
                if (grouped[item.id]) grouped[item.id].qty++;
                else grouped[item.id] = { ...item, qty: 1 };
            });

            const orderItems = [];
            for (const item of Object.values(grouped)) {
                const productId = Number(item.id);
                const quantity = Number(item.qty || 0);
                const product = productsDB.find(p => Number(p.id) === productId);
                const unitPrice = Number(product?.price ?? item.price);

                if (!product || !Number.isFinite(productId) || productId <= 0 || !Number.isFinite(quantity) || quantity <= 0 || !Number.isFinite(unitPrice) || unitPrice <= 0) {
                    alert('Tu carrito tiene un producto desactualizado. Recarga la página y vuelve a intentarlo.');
                    return;
                }

                orderItems.push({
                    id: productId,
                    qty: quantity,
                    price: unitPrice,
                    name: product.name
                });
            }

            const orderTotal = orderItems.reduce((sum, item) => sum + (item.price * item.qty), 0);

            try {
                const response = await fetch('api/orders.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        customer_name: pendingOrder.customer,
                        payment_method: pendingOrder.payment,
                        total: orderTotal,
                        items: orderItems
                    })
                });
                const data = await response.json();
                if (!data.success) {
                    return alert(data.message || 'Error al procesar el pedido.');
                }

                const orderId = data.order_id;
                const newOrder = {
                    id: orderId,
                    customer: pendingOrder.customer,
                    items: [...pendingOrder.items],
                    total: orderTotal,
                    date: pendingOrder.date,
                    payment: pendingOrder.payment
                };

                orders.push(newOrder);
                totalSales += orderTotal;
                totalOrders++;

                let waMsg = `¡Hola!%20Tengo%20un%20pedido%20para%20Digital%20Audio:%0A%0A`;
                waMsg += `*Pedido%20%23${orderId}*%0A`;
                waMsg += `*Cliente:*%20${pendingOrder.customer}%0A`;
                waMsg += `*Método%20de%20Pago:*%20${encodeURIComponent(pendingOrder.payment)}%0A%0A`;
                waMsg += `---%20*Detalle%20del%20Pedido*%20---%0A`;

                Object.values(grouped).forEach(item => {
                    waMsg += `%E2%96%AA%20${item.qty}x%20${encodeURIComponent(item.name)}%20-%20(${encodeURIComponent(formatPrice(item.price))}%20c/u)%0A`;
                });

                waMsg += `%0A*TOTAL%20A%20PAGAR:*%20${encodeURIComponent(formatPrice(orderTotal))}`;
                const paymentComment = pendingOrder.payment === 'QR'
                    ? 'Pago por QR. Enviaré el comprobante por WhatsApp.'
                    : pendingOrder.payment === 'Transferencia Bancaria'
                        ? 'Pago por transferencia. Enviaré el comprobante por WhatsApp.'
                        : pendingOrder.payment === 'Efectivo'
                            ? 'Pagaré en efectivo al momento de coordinar el pedido.'
                            : 'Pago con Visa/Débito. Por ahora sin validación automática.';
                waMsg += `%0A%0A*Comentario:*%20${encodeURIComponent(paymentComment)}%0A`;

                cart = [];
                updateCart();
                document.getElementById('payment-modal').style.display = 'none';
                toggleCart();
                updateAdminStats();
                renderOrders();
                saveData();

                alert("Pedido procesado con éxito. Te estamos redirigiendo a WhatsApp para coordinar el pedido.");
                window.open(`https://wa.me/59169604435?text=${waMsg}`, '_blank');
                pendingOrder = null;
                await fetchProducts();
                renderProducts(document.querySelector('.filter-btn.active')?.innerText || 'Todos');
            } catch (error) {
                alert('Error al conectar con el servidor. No se pudo procesar el pedido.');
            }
        }

        async function fetchSettings() {
            try {
                const response = await fetch('api/settings.php');
                const data = await response.json();
                if (data.success && data.settings) {
                    qrCodeData = data.settings.qr_code || '';
                    qrImagePath = data.settings.qr_image || localStorage.getItem('qrImagePath') || '';
                    const savedExchangeRate = parseFloat(data.settings.exchange_rate);
                    if (!Number.isNaN(savedExchangeRate) && savedExchangeRate > 0) {
                        exchangeRate = savedExchangeRate;
                        localStorage.setItem('exchangeRate', exchangeRate);
                    }
                    if (qrImagePath) {
                        localStorage.setItem('qrImagePath', qrImagePath);
                    }
                    const preview = document.getElementById('admin-qr-preview');
                    if (qrImagePath && preview) {
                        preview.innerHTML = `<img src="${qrImagePath}" alt="QR actual" style="width:100%; max-width:220px; border:1px solid #ddd; border-radius:10px;" />`;
                    }
                } else {
                    qrImagePath = localStorage.getItem('qrImagePath') || '';
                    if (qrImagePath) {
                        const preview = document.getElementById('admin-qr-preview');
                        if (preview) {
                            preview.innerHTML = `<img src="${qrImagePath}" alt="QR actual" style="width:100%; max-width:220px; border:1px solid #ddd; border-radius:10px;" />`;
                        }
                    }
                }
            } catch (error) {
                console.warn('No se pudieron cargar las configuraciones:', error);
                qrImagePath = localStorage.getItem('qrImagePath') || '';
                if (qrImagePath) {
                    const preview = document.getElementById('admin-qr-preview');
                    if (preview) {
                        preview.innerHTML = `<img src="${qrImagePath}" alt="QR actual" style="width:100%; max-width:220px; border:1px solid #ddd; border-radius:10px;" />`;
                    }
                }
            }
            renderPaymentQrPreview();
        }

        function renderPaymentQrPreview() {
            const previewContainer = document.getElementById('payment-qr-preview');
            if (!previewContainer) return;

            if (qrImagePath) {
                previewContainer.style.display = 'block';
                previewContainer.innerHTML = `
                    <p style="margin-bottom:12px; color:#555;">QR de pago guardado. Selecciona "Pagar con QR" para usarlo.</p>
                    <img src="${qrImagePath}" alt="QR de pago guardado" style="width:100%; max-width:260px; margin: 0 auto; display:block; border-radius:14px;" />
                `;
            } else {
                previewContainer.style.display = 'none';
                previewContainer.innerHTML = '';
            }
        }

        function quoteWholesale() {
            if(cart.length === 0) return alert("El carrito está vacío.");
            const grouped = {};
            cart.forEach(item => {
                if (grouped[item.id]) grouped[item.id].qty++;
                else grouped[item.id] = { ...item, qty: 1 };
            });
            let message = "Hola Digital Audio, quiero solicitar una cotización por lote mayorista para los siguientes artículos:%0A";
            Object.values(grouped).forEach(item => { message += `- ${item.name} (Cantidad: ${item.qty})%0A`; });
            window.open(`https://wa.me/59169604435?text=${message}`, '_blank');
        }

        function renderFilters() {
            const categories = ['Todos', ...new Set(productsDB.map(p => p.category))];
            const container = document.getElementById('category-filters');
            container.innerHTML = '';
            categories.forEach(cat => {
                const btn = document.createElement('button');
                btn.className = 'filter-btn';
                if(cat === 'Todos') btn.classList.add('active');
                btn.innerText = cat;
                btn.onclick = () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    renderProducts(cat);
                };
                container.appendChild(btn);
            });
        }

        function toggleMenu() { document.querySelector('nav').classList.toggle('active'); }
        function openAuth() { document.getElementById('auth-modal').style.display = 'flex'; }
        function closeAuth() { document.getElementById('auth-modal').style.display = 'none'; }
        
        function toggleAuthMode(mode) {
            document.getElementById('login-form').style.display = mode === 'register' ? 'none' : 'block';
            document.getElementById('register-form').style.display = mode === 'register' ? 'block' : 'none';
        }

        async function handleLogin(e) {
            e.preventDefault();
            const user = document.getElementById('login-username').value;
            const pass = document.getElementById('login-password').value;

            try {
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'login', username: user, password: pass})
                });
                const data = await response.json();
                if (!data.success) return alert(data.message || 'Credenciales incorrectas.');

                currentUser = data.user;
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                renderUserState();
                closeAuth();
                if (currentUser.role === 'admin') toggleAdmin();
            } catch (error) {
                alert('Error de conexión con el servidor.');
            }
        }

        async function handleRegister(e) {
            e.preventDefault();
            const user = document.getElementById('reg-username').value;
            const pass = document.getElementById('reg-password').value;

            try {
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'register', username: user, password: pass})
                });
                const data = await response.json();
                if (!data.success) return alert(data.message || 'No se pudo registrar.');

                alert('¡Registro completado! Ahora inicia sesión con tu cuenta.');
                toggleAuthMode('login');
            } catch (error) {
                alert('Error de conexión con el servidor.');
            }
        }

        function toggleAdmin() {
            const panel = document.getElementById('admin-panel');
            if(currentUser && currentUser.role === 'admin') {
                panel.style.display = (panel.style.display === 'flex') ? 'none' : 'flex';
            } else {
                alert('Acceso restringido. Inicia sesión con una cuenta de administrador.');
                openAuth();
            }
            updateAdminStats();
        }

        function switchDashTab(e, tabName) {
            document.querySelectorAll('.dash-tab-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.dash-tab-btn').forEach(btn => btn.classList.remove('active'));
            
            if(tabName === 'sales') document.getElementById('dash-tab-sales').style.display = 'block';
            if(tabName === 'products') document.getElementById('dash-tab-products').style.display = 'block';
            
            if(e && e.target) e.target.classList.add('active');
        }

        function updateAdminStats() {
            const now = new Date();
            const todayStr = now.toLocaleDateString();
            let daily = 0;

            orders.forEach(o => { if(o.date === todayStr) daily += o.total; });

            document.getElementById('admin-sales-daily').innerText = formatPrice(daily);
            document.getElementById('admin-sales-total').innerText = formatPrice(totalSales);
            document.getElementById('admin-orders-count').innerText = totalOrders;
            document.getElementById('admin-products-count').innerText = productsDB.length;

            const prodList = document.getElementById('admin-dash-products-list');
            prodList.innerHTML = '';
            productsDB.forEach(p => {
                prodList.innerHTML += `<tr><td style="padding:10px;">${p.name}</td><td style="padding:10px;">${p.category}</td><td style="padding:10px;">${formatPrice(p.price)}</td><td style="padding:10px;">${p.stock}</td></tr>`;
            });

            const tbody = document.getElementById('admin-stock-table');
            tbody.innerHTML = '';
            productsDB.forEach(p => {
                tbody.innerHTML += `
                    <tr>
                        <td style="padding:10px;">#${p.id}</td>
                        <td style="padding:10px;">${p.name}</td>
                        <td style="padding:10px;">${p.stock} u.</td>
                        <td style="padding:10px; color:${p.stock <= 2 ? '#e76f51' : 'green'}; font-weight:bold">${p.stock <= 2 ? 'Reabastecer' : 'Estable'}</td>
                        <td style="padding:10px;"> 
                            <button onclick="openEditModal(${p.id})" style="background:#4CAF50; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteProduct(${p.id})" style="background:#ff6b6b; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;"><i class="fas fa-trash"></i></button> 
                        </td>
                    </tr>
                `;
            });
            setTimeout(drawSalesChart, 100);
        }

        function compressImage(file, maxWidth, callback) {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = event => {
                const img = new Image();
                img.src = event.target.result;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const scaleFactor = maxWidth / img.width;
                    canvas.width = scaleFactor >= 1 ? img.width : maxWidth;
                    canvas.height = scaleFactor >= 1 ? img.height : img.height * scaleFactor;
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    callback(canvas.toDataURL('image/jpeg', 0.7));
                }
            }
        }

        async function addNewProduct(e) {
            e.preventDefault();
            const name = document.getElementById('new-name').value.trim();
            const price = parseFloat(document.getElementById('new-price').value);
            const stock = parseInt(document.getElementById('new-stock').value, 10);
            const category = document.getElementById('new-category').value.trim();
            const desc = document.getElementById('new-desc').value.trim();
            const fileInput = document.getElementById('new-img');

            if (!name || price <= 0 || stock < 0 || !category) {
                return alert('Por favor completa todos los campos obligatorios correctamente.');
            }

            if (!fileInput.files || !fileInput.files[0]) {
                return alert('Selecciona una imagen para el producto.');
            }

            compressImage(fileInput.files[0], 600, async (compressedImg) => {
                try {
                    const response = await fetch('api/products.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'create',
                            name,
                            price,
                            stock,
                            category,
                            description: desc,
                            img: compressedImg
                        })
                    });

                    const data = await response.json();
                    if (!data.success) {
                        return alert(data.message || 'No se pudo guardar el producto en la base de datos.');
                    }

                    productsDB.push({
                        id: data.product.id,
                        name: data.product.name,
                        price: parseFloat(data.product.price),
                        stock: parseInt(data.product.stock, 10),
                        category: data.product.category,
                        description: data.product.description,
                        img: data.product.img
                    });

                    renderProducts('Todos');
                    renderFilters();
                    updateAdminStats();
                    e.target.reset();
                    alert('Producto agregado exitosamente y guardado en la base de datos.');
                } catch (error) {
                    console.error('Error agregando producto:', error);
                    alert('Error al conectar con el servidor. Intenta de nuevo.');
                }
            });
        }

        function openEditModal(id) {
            const product = productsDB.find(p => p.id === parseInt(id));
            if (!product) return alert("Producto no encontrado");

            document.getElementById('edit-id').value = product.id;
            document.getElementById('edit-name').value = product.name;
            document.getElementById('edit-price').value = product.price;
            document.getElementById('edit-stock').value = product.stock;
            document.getElementById('edit-category').value = product.category;
            document.getElementById('edit-desc').value = product.description || '';
            document.getElementById('editProductModal').style.display = 'flex';
        }

        function closeEditModal() { document.getElementById('editProductModal').style.display = 'none'; }

        async function saveEditedProduct(e) {
            e.preventDefault();
            const id = parseInt(document.getElementById('edit-id').value, 10);
            const name = document.getElementById('edit-name').value.trim();
            const price = parseFloat(document.getElementById('edit-price').value);
            const stock = parseInt(document.getElementById('edit-stock').value, 10);
            const description = document.getElementById('edit-desc').value.trim();
            const category = document.getElementById('edit-category').value.trim();
            const product = productsDB.find(p => p.id === id);

            if (!product) return alert("Error al guardar cambios");
            if (!name || price <= 0 || stock < 0 || !category) return alert('Completa todos los campos correctamente.');

            try {
                const response = await fetch('api/products.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'update',
                        product_id: id,
                        name,
                        price,
                        stock,
                        description,
                        category,
                        img: product.img || ''
                    })
                });

                const data = await response.json();
                if (!data.success) {
                    return alert(data.message || 'No se pudo actualizar el producto.');
                }

                product.name = name;
                product.price = price;
                product.stock = stock;
                product.description = description;
                product.category = category;

                closeEditModal();
                renderProducts('Todos');
                renderFilters();
                updateAdminStats();
                alert("Producto modificado correctamente.");
            } catch (error) {
                console.error('Error actualizando producto:', error);
                alert('Error al conectar con el servidor. Intenta de nuevo.');
            }
        }

        async function deleteProduct(id) {
            if(!confirm('¿Eliminar producto del sistema?')) return;

            try {
                const response = await fetch('api/products.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', product_id: id })
                });
                const data = await response.json();
                if (!data.success) {
                    return alert(data.message || 'No se pudo eliminar el producto.');
                }

                productsDB = productsDB.filter(p => p.id !== id);
                renderProducts('Todos');
                renderFilters();
                updateAdminStats();
            } catch (error) {
                console.error('Error eliminando producto:', error);
                alert('Error al conectar con el servidor. Intenta de nuevo.');
            }
        }

        function renderOrders() {
            const tbody = document.getElementById('admin-orders-table');
            tbody.innerHTML = '';
            orders.slice().reverse().forEach(o => {
                tbody.innerHTML += `
                    <tr>
                        <td style="padding:10px;">#${o.id}</td>
                        <td style="padding:10px;">${o.customer}</td>
                        <td style="padding:10px;">${formatPrice(o.total)}</td>
                        <td style="padding:10px;">${o.date}</td>
                        <td style="padding:10px;"><button onclick="viewInvoice(${o.id})" style="background:var(--secondary); color:white; border:none; padding:5px 10px; cursor:pointer; border-radius:4px;">Ver Resumen</button></td>
                    </tr>
                `;
            });
        }

        function viewInvoice(id) {
            const order = orders.find(o => o.id === id);
            if(!order) return;
            let itemsList = order.items.map(i => `- ${i.name}`).join('\n');
            alert(`=== NOTA DE PEDIDO ===\nCódigo: #${order.id}\nUsuario: ${order.customer}\nFecha de Registro: ${order.date}\n\nArtículos:\n${itemsList}\n\nImporte: ${formatPrice(order.total)}`);
        }

        function updateDollarPrice() {
            const newPrice = parseFloat(document.getElementById('admin-dollar-price').value);
            if(newPrice > 0) {
                exchangeRate = newPrice;
                saveData();
                changeCurrency();
                saveSetting('exchange_rate', newPrice.toFixed(2)).catch(error => {
                    console.error('No se pudo persistir la tasa de cambio:', error);
                    alert('La tasa cambió en pantalla, pero no se pudo guardar en la base de datos.');
                });
            }
        }

        function drawSalesChart() {
            const canvas = document.getElementById('salesChart');
            if (!canvas) return;

            const salesData = {};
            for(let i = 4; i >= 0; i--) {
                const d = new Date();
                d.setDate(d.getDate() - i);
                salesData[d.toLocaleDateString()] = 0;
            }

            orders.forEach(order => {
                if (salesData[order.date] !== undefined) {
                    salesData[order.date] += order.total;
                }
            });

            const labels = Object.keys(salesData);
            const dataValues = Object.values(salesData);

            if (salesChartInstance) {
                salesChartInstance.destroy();
            }

            const ctx = canvas.getContext('2d');
            salesChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: `Recaudación Registrada (${currentCurrency})`,
                        data: dataValues,
                        backgroundColor: 'rgba(35, 7, 197, 0.2)',
                        borderColor: 'rgba(35, 7, 197, 1)',
                        borderWidth: 2,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    </script>

    <script>
        // --- LOGICA DEL CHATBOT INTEGRADO ---
        function toggleChatbot() {
            const chat = document.getElementById('chatbot');
            chat.style.display = (chat.style.display === 'flex') ? 'none' : 'flex';
        }

        function botReply(option) {
            const container = document.getElementById('chat-messages');
            
            const userMsg = document.createElement('div');
            userMsg.className = 'msg user';
            userMsg.innerText = option;
            container.appendChild(userMsg);
            
            container.scrollTop = container.scrollHeight;

            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'msg bot';
                
                if (option === 'Metodos de Pago') {
                    botMsg.innerHTML = "Aceptamos pagos en efectivo, transferencias bancarias directas y **código QR electrónico**. Procesamos transacciones tanto en Bolivianos (Bs) como en Dólares (USD).";
                } else if (option === 'Envios') {
                    botMsg.innerHTML = "¡Hacemos envíos a todo el país! Despachamos tu encomienda de forma asegurada desde Cochabamba hacia cualquier departamento de Bolivia en menos de 24 horas.";
                } else if (option === 'Horarios') {
                    botMsg.innerHTML = "Atendemos de Lunes a Viernes de 09:00 a 18:30 y Sábados de 09:00 a 13:00. Nos encuentras en Cochabamba: Calle Luis Taborga, entre Av. Villarroel y Huallparimachi.";
                } else if (option === 'Asesor') {
                    botMsg.innerHTML = "Te estoy enlazando con soporte especializado... <br><br><a href='https://wa.me/59169604435?text=Hola,%20necesito%20atención%20personalizada%20con%20un%20asesor.' target='_blank' style='color:var(--primary); font-weight:bold; text-decoration:underline;'>¡Haz clic aquí para chatear por WhatsApp!</a>";
                }

                container.appendChild(botMsg);
                container.scrollTop = container.scrollHeight;
            }, 400);
        }

        // --- CONTROL DE MODAL DE POLÍTICAS ---
        function openPolicy(policyId) {
            document.querySelectorAll('.policy-text').forEach(el => el.style.display = 'none');
            document.getElementById(policyId).style.display = 'block';
            document.getElementById('policy-modal').style.display = 'flex';
        }

        function closePolicy() {
            document.getElementById('policy-modal').style.display = 'none';
        }
    </script>

</body>
</html>