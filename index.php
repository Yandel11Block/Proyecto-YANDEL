<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AutoLavado YAN - Tu Auto Merece lo Mejor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap');

    /* ANIMACIONES */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes float { 
      0%,100%{transform:translateY(0) rotate(0deg);} 
      50%{transform:translateY(-25px) rotate(5deg);} 
    }
    @keyframes shine { 
      0%{background-position:-200% center;} 
      100%{background-position:200% center;} 
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    @keyframes glow {
      0%, 100% { box-shadow: 0 0 20px rgba(0,212,255,0.4); }
      50% { box-shadow: 0 0 40px rgba(0,212,255,0.8), 0 0 60px rgba(0,212,255,0.6); }
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    * { 
      margin:0; 
      padding:0; 
      box-sizing:border-box; 
      scroll-behavior: smooth; 
    }

    body {
      font-family: 'Poppins', sans-serif;
      overflow-x:hidden;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* NAVBAR MEJORADO */
    .navbar {
      background: rgba(26, 35, 126, 0.98) !important;
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 40px rgba(0,0,0,0.4);
      transition: all 0.3s ease;
      padding: 15px 0;
    }

    .navbar.scrolled {
      background: rgba(26, 35, 126, 1) !important;
      padding: 8px 0;
    }

    .navbar-brand {
      font-weight: 900;
      font-size: 1.6rem;
      background: linear-gradient(45deg, #fff, #00d4ff, #fff);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-size: 200% auto;
      animation: shine 3s infinite;
    }

    .nav-link {
      position: relative;
      font-weight: 600;
      transition: all 0.3s ease;
      padding: 8px 16px !important;
      margin: 0 5px;
      color: rgba(255,255,255,0.9) !important;
    }
    .nav-link:hover { 
      color:#00d4ff !important; 
      transform:translateY(-3px); 
    }
    .nav-link::after {
      content:""; 
      position:absolute; 
      bottom:0; 
      left:50%;
      width:0; 
      height:3px; 
      background: linear-gradient(90deg, #00d4ff, #0099ff);
      transform:translateX(-50%);
      transition:width 0.3s ease;
      border-radius: 2px;
    }
    .nav-link:hover::after { width:80%; }

    .btn-login {
      background: linear-gradient(135deg, #f093fb, #f5576c);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }
    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(245,87,108,0.5);
      color: white;
    }

    /* HERO ÉPICO */
    .hero {
      position:relative; 
      min-height:100vh; 
      display:flex; 
      align-items:center; 
      justify-content:center;
      background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
      overflow:hidden; 
      text-align:center; 
      padding:0 1rem;
    }
    .hero::before {
      content:""; 
      position:absolute; 
      inset:0;
      background:url("imagenes/NEW2.jpg") center/cover no-repeat;
      opacity:0.25; 
      z-index:1;
      animation: pulse 8s infinite;
    }
    .hero::after {
      content:""; 
      position:absolute; 
      inset:0;
      background: radial-gradient(circle at 50% 50%, transparent 0%, rgba(0,0,0,0.7) 100%);
      z-index:2;
    }
    .hero-content {
      position:relative; 
      z-index:3; 
      color:white;
      animation:fadeInUp 1.2s ease;
      max-width: 1000px;
    }
    .hero h1 {
      font-size: clamp(3rem, 8vw, 5.5rem);
      font-weight:900;
      background:linear-gradient(45deg,#fff,#00d4ff,#fff);
      background-clip:text;
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-size:200% auto;
      animation:shine 3s infinite;
      margin-bottom: 1.5rem;
      line-height: 1.2;
      text-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .hero .subtitle {
      font-size: clamp(1.3rem, 3vw, 2rem);
      font-weight: 700;
      color:#fff; 
      margin:1.5rem 0;
      letter-spacing: 2px;
      text-shadow: 0 3px 10px rgba(0,0,0,0.5);
    }
    .hero .description {
      font-size: 1.2rem;
      color: rgba(255,255,255,0.95);
      margin-bottom: 3rem;
      line-height: 1.9;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }
    .btn-hero {
      background:linear-gradient(45deg,#00d4ff,#0099ff);
      border:none; 
      padding:20px 55px; 
      font-weight:800; 
      color:white;
      border-radius:50px; 
      box-shadow:0 15px 40px rgba(0,212,255,0.5);
      transition:all 0.4s ease;
      font-size: 1.2rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: relative;
      overflow: hidden;
      text-decoration: none;
      display: inline-block;
    }
    .btn-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.3);
      transition: left 0.5s ease;
    }
    .btn-hero:hover::before {
      left: 100%;
    }
    .btn-hero:hover { 
      transform:scale(1.1) translateY(-5px); 
      box-shadow:0 20px 60px rgba(0,212,255,0.7);
      animation: glow 1.5s infinite;
      color: white;
    }

    /* BADGES DE CONFIANZA */
    .trust-badges {
      position: relative;
      z-index: 3;
      margin-top: 3.5rem;
      display: flex;
      justify-content: center;
      gap: 2.5rem;
      flex-wrap: wrap;
    }
    .trust-badge {
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(15px);
      padding: 18px 35px;
      border-radius: 50px;
      border: 2px solid rgba(255,255,255,0.3);
      color: white;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 12px;
      transition: all 0.4s ease;
      font-size: 1.05rem;
    }
    .trust-badge:hover {
      background: rgba(255,255,255,0.3);
      transform: translateY(-8px);
      border-color: #00d4ff;
    }
    .trust-badge i {
      font-size: 1.8rem;
      color: #00d4ff;
    }

    /* SERVICIOS PREMIUM */
    section { position:relative; z-index:1; }
    h2 {
      font-weight:900; 
      font-size:clamp(2.5rem, 6vw, 3.8rem);
      background:linear-gradient(45deg,#667eea,#764ba2);
      background-clip:text;
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      text-align:center; 
      margin-bottom:1.5rem;
    }
    .section-subtitle {
      text-align: center;
      color: #666;
      font-size: 1.3rem;
      margin-bottom: 4rem;
      max-width: 750px;
      margin-left: auto;
      margin-right: auto;
      font-weight: 500;
    }
    .service-card {
      border:none; 
      border-radius:25px; 
      overflow:hidden;
      box-shadow:0 15px 50px rgba(0,0,0,0.15);
      transition:all 0.5s ease;
      position: relative;
      height: 100%;
      background: white;
    }
    .service-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(0,212,255,0.1), transparent);
      transform: rotate(45deg);
      transition: all 0.6s ease;
    }
    .service-card:hover::before {
      left: 100%;
    }
    .service-card:hover {
      transform:translateY(-20px) scale(1.03);
      box-shadow:0 30px 70px rgba(102,126,234,0.5);
    }
    .service-card img { 
      height:300px; 
      object-fit:cover; 
      width:100%; 
      transition:0.6s; 
    }
    .service-card:hover img { 
      transform:scale(1.2); 
      filter: brightness(1.15);
    }
    .card-body {
      padding: 2.5rem;
    }
    .card-title { 
      font-weight:800; 
      font-size:1.7rem; 
      color:#667eea; 
      margin-bottom: 1.2rem;
    }
    .card-text {
      color: #666;
      font-size: 1.05rem;
      line-height: 1.7;
      margin-bottom: 2rem;
    }
    .features-list {
      list-style: none;
      padding: 0;
      margin: 1.5rem 0;
      text-align: left;
    }
    .features-list li {
      padding: 10px 0;
      color: #555;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 1rem;
    }
    .features-list li i {
      color: #00d4ff;
      font-size: 1.2rem;
    }
    .price-tag { 
      font-size:2.3rem; 
      font-weight:900; 
      background:linear-gradient(45deg,#667eea,#764ba2);
      background-clip:text;
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      margin: 2rem 0 1.5rem;
    }
    .popular-badge {
      position: absolute;
      top: 25px;
      right: 25px;
      background: linear-gradient(135deg, #f093fb, #f5576c);
      color: white;
      padding: 10px 25px;
      border-radius: 30px;
      font-weight: 800;
      font-size: 1rem;
      z-index: 10;
      box-shadow: 0 8px 20px rgba(245,87,108,0.5);
      animation: pulse 2s infinite;
    }

    /* FORMULARIO DE RESERVA */
    .form-section {
      background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
      padding: 6rem 0;
    }
    .form-container {
      background: white;
      border-radius: 35px;
      padding: 3.5rem;
      box-shadow: 0 25px 70px rgba(0,0,0,0.2);
      max-width: 950px;
      margin: 0 auto;
    }
    .form-header {
      text-align: center;
      margin-bottom: 3rem;
    }
    .form-header i {
      font-size: 4rem;
      background: linear-gradient(135deg, #667eea, #764ba2);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 1rem;
    }
    .form-control, .form-select {
      border-radius:15px; 
      border:2px solid #e0e0e0; 
      padding:16px 22px; 
      transition:all 0.3s ease;
      font-size: 1.05rem;
    }
    .form-control:focus, .form-select:focus {
      border-color:#667eea; 
      box-shadow:0 0 25px rgba(102,126,234,0.4);
      transform: translateY(-2px);
    }
    .form-label {
      font-weight: 700;
      color: #333;
      margin-bottom: 0.7rem;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.05rem;
    }
    .form-label i {
      color: #667eea;
      font-size: 1.2rem;
    }
    .btn-submit {
      background:linear-gradient(45deg,#00d4ff,#0099ff);
      border:none; 
      padding:18px 60px; 
      border-radius:35px;
      box-shadow:0 15px 40px rgba(0,212,255,0.4);
      transition:all 0.4s ease;
      font-weight: 800;
      font-size: 1.2rem;
      color: white;
      text-transform: uppercase;
      letter-spacing: 2px;
      width: 100%;
    }
    .btn-submit:hover { 
      transform:translateY(-5px); 
      box-shadow:0 20px 50px rgba(0,212,255,0.6);
      background:linear-gradient(45deg,#0099ff,#00d4ff);
    }

    /* PERFIL MEJORADO */
    .profile-section {
      padding: 6rem 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      position: relative;
      z-index: 1;
    }
    .profile-card {
      border-radius:30px;
      background: rgba(255,255,255,0.98);
      backdrop-filter: blur(10px);
      color:#333; 
      border:none;
      box-shadow:0 25px 70px rgba(0,0,0,0.3);
      padding: 3.5rem;
      transition: all 0.4s ease;
      max-width: 500px;
      margin: 0 auto;
      position: relative;
      z-index: 10;
    }
    .profile-card:hover {
      transform: translateY(-15px);
      box-shadow:0 30px 80px rgba(0,0,0,0.4);
    }
    .profile-icon {
      font-size: 6rem;
      margin-bottom: 2rem;
      background: linear-gradient(135deg, #667eea, #764ba2);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: float 3s infinite;
    }
    .profile-card h5 {
      font-size: 1.8rem;
      font-weight: 800;
      color: #667eea;
      margin-bottom: 1.5rem;
    }
    .profile-info {
      background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
      padding: 1.5rem;
      border-radius: 20px;
      margin: 1.5rem 0;
    }
    .profile-info p {
      margin: 0.8rem 0;
      font-size: 1.1rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .btn-profile {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      padding: 14px 35px;
      border-radius: 25px;
      color: white;
      font-weight: 700;
      transition: all 0.3s ease;
      font-size: 1.05rem;
    }
    .btn-profile:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(102,126,234,0.5);
    }

    /* FOOTER PREMIUM */
    footer {
      background:linear-gradient(135deg,#1a237e 0%,#283593 100%);
      color:white; 
      font-size:1rem;
      padding: 4rem 0 2rem;
    }
    footer h6 {
      font-weight: 800;
      font-size: 1.3rem;
      margin-bottom: 1.8rem;
      color: #00d4ff;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    footer a { 
      color:rgba(255,255,255,0.85); 
      text-decoration:none; 
      transition:all 0.3s ease; 
      display: inline-block;
      font-size: 1rem;
    }
    footer a:hover { 
      color:#00d4ff; 
      transform: translateX(8px);
    }
    footer p {
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 1rem;
    }
    footer i {
      color: #00d4ff;
      font-size: 1.2rem;
    }
    .footer-bottom {
      border-top: 2px solid rgba(255,255,255,0.1);
      margin-top: 3rem;
      padding-top: 2rem;
      text-align: center;
      font-size: 1rem;
    }

    /* WHATSAPP FLOTANTE */
    .whatsapp-float {
      position:fixed; 
      bottom:35px; 
      right:35px; 
      z-index:1000;
      background:#25D366; 
      width:75px; 
      height:75px;
      border-radius:50%; 
      display:flex; 
      align-items:center; 
      justify-content:center;
      box-shadow:0 12px 35px rgba(37,211,102,0.6);
      animation:float 3s infinite;
      cursor: pointer;
      transition: all 0.4s ease;
    }
    .whatsapp-float:hover {
      transform: scale(1.15);
      box-shadow:0 18px 45px rgba(37,211,102,0.8);
      background: #128C7E;
    }
    .whatsapp-float i { 
      color:white; 
      font-size:2.8rem; 
    }

    /* RESPONSIVE */
    @media (max-width:768px) {
      .hero h1 { font-size:2.5rem; }
      .hero .subtitle { font-size:1.3rem; }
      .btn-hero { padding:16px 40px; font-size: 1.05rem; }
      .service-card img { height:240px; }
      .trust-badges { gap: 1.2rem; }
      .trust-badge { padding: 12px 22px; font-size: 0.95rem; }
      .form-container { padding: 2.5rem 2rem; }
      h2 { font-size: 2.2rem; }
      .profile-card { padding: 2.5rem; }
    }

    @media (max-width:576px) {
      .navbar-brand { font-size:1.4rem; }
      .hero { padding:130px 1rem; min-height:90vh; }
      footer .row > div { margin-bottom:2.5rem; }
      .whatsapp-float { width: 65px; height: 65px; bottom: 25px; right: 25px; }
      .whatsapp-float i { font-size: 2.3rem; }
      .trust-badge { font-size: 0.85rem; padding: 10px 18px; }
    }

    /* ANIMACIONES DE SCROLL */
    .reveal {
      opacity: 0;
      transform: translateY(60px);
      transition: all 0.9s ease;
    }
    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="bi bi-droplet-fill me-2"></i>AutoLavado YAN</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#reservas">Reservar</a></li>
          <li class="nav-item"><a class="nav-link" href="#perfil">Perfil</a></li>
          <li class="nav-item"><a class="nav-link" href="admin_reservas.php">Reservas Admin</a></li>
          <li class="nav-item"><a href="login.php" class="btn-login ms-lg-3 mt-2 mt-lg-0">Iniciar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-content">
      <h1><i class="bi bi-star-fill"></i> AutoLavado YAN</h1>
      <p class="subtitle">✨ LA EXCELENCIA EN CUIDADO AUTOMOTRIZ ✨</p>
      <p class="description">
        Transformamos tu vehículo con tecnología de punta y productos premium.<br>
        <strong>Más de 5 años</strong> cuidando lo que más amas con <strong>resultados garantizados</strong>.
      </p>
      <a href="#reservas" class="btn-hero">
        <i class="bi bi-calendar-check-fill me-2"></i>
        ¡RESERVA AHORA!
      </a>
      
      <div class="trust-badges">
        <div class="trust-badge">
          <i class="bi bi-shield-fill-check"></i>
          <span>100% Garantizado</span>
        </div>
        <div class="trust-badge">
          <i class="bi bi-star-fill"></i>
          <span>+1000 Clientes Felices</span>
        </div>
        <div class="trust-badge">
          <i class="bi bi-lightning-charge-fill"></i>
          <span>Servicio Express</span>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section id="servicios" class="py-5 bg-light">
    <div class="container">
      <h2 class="reveal">Nuestros Servicios Premium</h2>
      <p class="section-subtitle reveal">Paquetes diseñados para cada necesidad y presupuesto</p>
      <div class="row g-4">
        <!-- BÁSICO -->
        <div class="col-md-4 col-sm-6 reveal">
          <div class="card service-card h-100">
            <img src="imagenes/CARRO1.png" alt="Lavado básico">
            <div class="card-body text-center">
              <h5 class="card-title"><i class="bi bi-droplet-fill"></i> Lavado Básico</h5>
              <p class="card-text">Perfecto para el mantenimiento regular de tu vehículo</p>
              <ul class="features-list">
                <li><i class="bi bi-check-circle-fill"></i> Lavado exterior completo</li>
                <li><i class="bi bi-check-circle-fill"></i> Aspirado interior</li>
                <li><i class="bi bi-check-circle-fill"></i> Limpieza de vidrios</li>
                <li><i class="bi bi-check-circle-fill"></i> Neumáticos brillantes</li>
              </ul>
              <p class="price-tag">$150 MXN</p>
              <a href="#reservas" class="btn btn-primary w-100">Seleccionar</a>
            </div>
          </div>
        </div>

        <!-- PREMIUM -->
        <div class="col-md-4 col-sm-6 reveal">
          <div class="card service-card h-100">
            <span class="popular-badge"><i class="bi bi-star-fill"></i> MÁS POPULAR</span>
            <img src="imagenes/INTERIO2.png" alt="Lavado premium">
            <div class="card-body text-center">
              <h5 class="card-title"><i class="bi bi-gem"></i> Lavado Premium</h5>
              <p class="card-text">El servicio más completo para tu auto</p>
              <ul class="features-list">
                <li><i class="bi bi-check-circle-fill"></i> Todo del paquete básico</li>
                <li><i class="bi bi-check-circle-fill"></i> Encerado profesional</li>
                <li><i class="bi bi-check-circle-fill"></i> Aromatizante premium</li>
                <li><i class="bi bi-check-circle-fill"></i> Limpieza de tapicería</li>
                <li><i class="bi bi-check-circle-fill"></i> Protección UV</li>
              </ul>
              <p class="price-tag">$250 MXN</p>
              <a href="#reservas" class="btn btn-primary w-100">Seleccionar</a>
            </div>
          </div>
        </div>

        <!-- DETAILING -->
        <div class="col-md-4 col-sm-6 mx-auto reveal">
          <div class="card service-card h-100">
            <img src="imagenes/CARRO3.png" alt="Detailing profesional">
            <div class="card-body text-center">
              <h5 class="card-title"><i class="bi bi-award-fill"></i> Detailing Pro</h5>
              <p class="card-text">Restauración completa como nuevo</p>
              <ul class="features-list">
                <li><i class="bi bi-check-circle-fill"></i> Todo del paquete premium</li>
                <li><i class="bi bi-check-circle-fill"></i> Pulido de pintura</li>
                <li><i class="bi bi-check-circle-fill"></i> Descontaminación profunda</li>
                <li><i class="bi bi-check-circle-fill"></i> Motor lavado</li>
                <li><i class="bi bi-check-circle-fill"></i> Sellador cerámico</li>
                <li><i class="bi bi-check-circle-fill"></i> Garantía 30 días</li>
              </ul>
              <p class="price-tag">$500 MXN</p>
              <a href="#reservas" class="btn btn-primary w-100">Seleccionar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FORMULARIO DE RESERVA -->
  <section id="reservas" class="form-section">
    <div class="container">
      <div class="form-container reveal">
        <div class="form-header">
          <i class="bi bi-calendar-check-fill"></i>
          <h2>Reserva Tu Cita Ahora</h2>
          <p class="section-subtitle">Completa el formulario y asegura tu espacio</p>
        </div>
        <form class="row g-4" method="POST" action="procesar_reserva.php">
          <div class="col-md-6">
            <label for="nombre" class="form-label">
              <i class="bi bi-person-fill"></i>
              Nombre completo
            </label>
            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej: Juan Pérez García" required>
          </div>
          <div class="col-md-6">
            <label for="telefono" class="form-label">
              <i class="bi bi-telephone-fill"></i>
              Teléfono
            </label>
            <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="55 0000 0000" required>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">
              <i class="bi bi-envelope-fill"></i>
              Correo electrónico
            </label>
            <input type="email" id="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
          </div>
          <div class="col-md-6">
            <label for="servicio" class="form-label">
              <i class="bi bi-star-fill"></i>
              Servicio
            </label>
            <select id="servicio" name="servicio" class="form-select" required>
              <option value="">Selecciona un servicio</option>
              <option value="Lavado Básico">💧 Lavado Básico - $150</option>
              <option value="Lavado Premium">⭐ Lavado Premium - $250</option>
              <option value="Detailing">💎 Detailing Pro - $500</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="fecha" class="form-label">
              <i class="bi bi-calendar-fill"></i>
              Fecha
            </label>
            <input type="date" id="fecha" name="fecha" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label for="hora" class="form-label">
              <i class="bi bi-clock-fill"></i>
              Hora
            </label>
            <input type="time" id="hora" name="hora" class="form-control" required>
          </div>
          <div class="col-12">
            <label for="comentarios" class="form-label">
              <i class="bi bi-chat-left-text-fill"></i>
              Comentarios adicionales (Opcional)
            </label>
            <textarea id="comentarios" name="comentarios" class="form-control" rows="3" placeholder="Instrucciones especiales o solicitudes..."></textarea>
          </div>
          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn-submit">
              <i class="bi bi-check-circle-fill me-2"></i>
              Confirmar Reserva
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- PERFIL -->
  <section id="perfil" class="profile-section">
    <div class="container">
      <h2 class="text-white mb-5" style="text-align: center;">Mi Perfil</h2>
      <div class="profile-card">
        <div class="text-center">
          <i class="bi bi-person-circle profile-icon"></i>
          <h5>YANDEL FLORES</h5>
        </div>
        <div class="profile-info">
          <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong> yandel@autolavado.com</p>
          <p><i class="bi bi-telephone-fill"></i> <strong>Teléfono:</strong> +52 56 3098 4593</p>
          <p><i class="bi bi-car-front-fill"></i> <strong>Autos registrados:</strong> 0</p>
          <p><i class="bi bi-calendar-check-fill"></i> <strong>Reservas activas:</strong> 0</p>
        </div>
        <div class="d-grid gap-3 mt-4">
          <a href="perfil.php" class="btn-profile">
            <i class="bi bi-person-circle me-2"></i>
            Ver Perfil Completo
          </a>
          <a href="editar_perfil.php" class="btn-profile" style="background: linear-gradient(135deg, #00d4ff, #0099ff);">
            <i class="bi bi-pencil-square me-2"></i>
            Editar Perfil
          </a>
          <a href="mis_reservas.php" class="btn-profile" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="bi bi-list-check me-2"></i>
            Mis Reservas
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="row text-center text-md-start">
        <div class="col-md-3 mb-4">
          <h6><i class="bi bi-droplet-half me-2"></i>AutoLavado YAN</h6>
          <p>Tu vehículo en las mejores manos. Lavado y detallado profesional con más de 5 años de experiencia.</p>
          <div class="mt-3">
            <a href="#" class="me-3"><i class="bi bi-facebook" style="font-size:1.8rem;"></i></a>
            <a href="#" class="me-3"><i class="bi bi-instagram" style="font-size:1.8rem;"></i></a>
            <a href="#"><i class="bi bi-tiktok" style="font-size:1.8rem;"></i></a>
          </div>
        </div>
        <div class="col-md-3 mb-4">
          <h6>Enlaces Rápidos</h6>
          <p><a href="#"><i class="bi bi-chevron-right"></i> Inicio</a></p>
          <p><a href="#servicios"><i class="bi bi-chevron-right"></i> Servicios</a></p>
          <p><a href="#reservas"><i class="bi bi-chevron-right"></i> Reservar</a></p>
          <p><a href="#perfil"><i class="bi bi-chevron-right"></i> Perfil</a></p>
          <p><a href="admin.php"><i class="bi bi-chevron-right"></i> Admin</a></p>
          <p><a href="admin_reservas.php"><i class="bi bi-chevron-right"></i> Gestión Reservas</a></p>
        </div>
        <div class="col-md-3 mb-4">
          <h6>Contacto</h6>
          <p><i class="bi bi-geo-alt-fill"></i> Av. Principal #123<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cuautitlán Izcalli, MX</p>
          <p><i class="bi bi-telephone-fill"></i> +52 56 3098 4593</p>
          <p><i class="bi bi-envelope-fill"></i> contacto@autolavadoyan.com</p>
          <p><i class="bi bi-whatsapp"></i> WhatsApp: 56 3098 4593</p>
        </div>
        <div class="col-md-3 mb-4">
          <h6>Horarios</h6>
          <p><i class="bi bi-clock-fill"></i> Lunes - Viernes<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;8:00 AM - 7:00 PM</p>
          <p><i class="bi bi-clock-fill"></i> Sábados<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;9:00 AM - 6:00 PM</p>
          <p><i class="bi bi-clock-fill"></i> Domingos<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;10:00 AM - 3:00 PM</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2025 AutoLavado YAN — Todos los derechos reservados | Diseñado con <i class="bi bi-heart-fill" style="color:#f5576c;"></i></p>
      </div>
    </div>
  </footer>

  <!-- WhatsApp Flotante -->
  <a href="https://wa.me/5215630984593?text=Hola,%20quiero%20información%20sobre%20sus%20servicios" target="_blank" class="whatsapp-float" title="Chatea con nosotros">
    <i class="bi bi-whatsapp"></i>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Animación al hacer scroll
    window.addEventListener('scroll', reveal);
    
    function reveal() {
      const reveals = document.querySelectorAll('.reveal');
      
      reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < windowHeight - elementVisible) {
          element.classList.add('active');
        }
      });
    }
    
    reveal();

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Validar fecha mínima (hoy)
    const fechaInput = document.getElementById('fecha');
    const hoy = new Date().toISOString().split('T')[0];
    fechaInput.setAttribute('min', hoy);

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>