<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beto's Pizzaria - A melhor pizza da cidade!</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Cores vibrantes para a pizzaria */
        :root {
            --vermelho-pizza: #FF4B2B;
            --vermelho-escuro: #E63946;
            --laranja: #FF8C42;
            --laranja-claro: #FFB347;
            --amarelo: #FFD166;
            --amarelo-claro: #FFE8A3;
            --verde: #06D6A0;
            --verde-claro: #7AE6C7;
            --marrom: #8B4513;
            --marrom-claro: #A0522D;
            --creme: #FFF8F0;
            --branco: #FFFFFF;
            --preto: #1A1A1A;
            --cinza: #6C757D;
            --sombra: 0 10px 30px rgba(0, 0, 0, 0.15);
            --sombra-pesada: 0 15px 40px rgba(0, 0, 0, 0.25);
            --gradiente-vermelho: linear-gradient(135deg, #FF4B2B 0%, #FF416C 100%);
            --gradiente-laranja: linear-gradient(135deg, #FF8C42 0%, #FFB347 100%);
            --gradiente-amarelo: linear-gradient(135deg, #FFD166 0%, #FFE8A3 100%);
            --gradiente-verde: linear-gradient(135deg, #06D6A0 0%, #7AE6C7 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            line-height: 1.6;
            color: var(--preto);
            background-color: var(--creme);
            overflow-x: hidden;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header com gradiente */
        .header {
            background: var(--gradiente-vermelho);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: var(--sombra);
            transition: all 0.3s ease;
        }
        
        .header.scrolled {
            padding: 10px 0;
            background: rgba(255, 75, 43, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .logo h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--branco);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin: 0;
        }
        
        .logo h1 span {
            color: var(--amarelo);
        }
        
        .slogan {
            font-size: 14px;
            color: var(--amarelo-claro);
            font-style: italic;
            margin-top: 2px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        /* Menu de navegação - CORREÇÃO AQUI */
        .nav ul {
            display: flex;
            list-style: none;
        }
        
        .nav ul li {
            margin-left: 25px;
            position: relative;
        }
        
        .nav ul li a {
            text-decoration: none;
            color: var(--branco);
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            padding: 8px 12px;
            border-radius: 20px;
            display: block;
        }
        
        .nav ul li a:hover, .nav ul li a.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .nav ul li a.active {
            background-color: var(--amarelo);
            color: var(--preto);
        }
        
        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
            width: 30px;
            height: 24px;
            justify-content: space-between;
        }
        
        .mobile-menu span {
            width: 100%;
            height: 3px;
            background-color: var(--branco);
            border-radius: 2px;
            transition: all 0.3s;
        }
        
        /* Hero Section - BANNER PRINCIPAL */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 180px 0 100px;
            color: var(--branco);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradiente-vermelho);
            opacity: 0.3;
            z-index: 1;
        }
        
        .hero .container {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 60px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1s ease;
        }
        
        .hero-title span {
            color: var(--amarelo);
            display: block;
            font-size: 70px;
            margin-top: 5px;
        }
        
        .hero-text {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 40px;
            color: var(--amarelo-claro);
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        /* Botões */
        .btn {
            display: inline-block;
            padding: 16px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--sombra);
            animation: fadeInUp 1s ease 0.6s both;
        }
        
        .btn-primary {
            background: var(--gradiente-laranja);
            color: var(--branco);
        }
        
        .btn-primary:hover {
            background: var(--gradiente-vermelho);
            transform: translateY(-5px) scale(1.05);
            box-shadow: var(--sombra-pesada);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--branco);
            border: 3px solid var(--amarelo);
            margin-left: 15px;
        }
        
        .btn-secondary:hover {
            background: var(--amarelo);
            color: var(--preto);
            transform: translateY(-5px) scale(1.05);
        }
        
        /* Contador de entregas */
        .contador {
            background: var(--gradiente-vermelho);
            padding: 20px 0;
            color: var(--branco);
            text-align: center;
            margin-top: 30px;
            animation: fadeInUp 1s ease 0.9s both;
        }
        
        .contador-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        
        .contador-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .contador-numero {
            font-size: 40px;
            font-weight: 800;
            color: var(--amarelo);
            font-family: 'Poppins', sans-serif;
        }
        
        .contador-texto {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Diferenciais com cards coloridos */
        .features {
            padding: 100px 0;
            background-color: var(--creme);
        }
        
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 42px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 60px;
            color: var(--vermelho-pizza);
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 6px;
            background: var(--gradiente-laranja);
            border-radius: 3px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .feature {
            background: var(--branco);
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: var(--sombra);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .feature::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradiente-vermelho);
            z-index: 2;
        }
        
        .feature:hover {
            transform: translateY(-15px);
            box-shadow: var(--sombra-pesada);
        }
        
        .feature i {
            font-size: 60px;
            margin-bottom: 25px;
            display: block;
            background: var(--gradiente-vermelho);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            transition: all 0.3s;
        }
        
        .feature:hover i {
            transform: scale(1.2) rotate(5deg);
        }
        
        .feature h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            margin-bottom: 15px;
            color: var(--vermelho-pizza);
        }
        
        .feature p {
            color: var(--cinza);
        }
        
        /* Promoções com estilo de flyer */
        .promo {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--amarelo-claro) 0%, var(--laranja-claro) 100%);
            position: relative;
            overflow: hidden;
        }
        
        .promo::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background-color: var(--vermelho-pizza);
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .promo::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 400px;
            height: 400px;
            background-color: var(--verde);
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .promo .section-title {
            color: var(--branco);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .promo .section-title::after {
            background: var(--branco);
        }
        
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 1;
        }
        
        .promo-card {
            background: var(--branco);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--sombra-pesada);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            border: 5px solid transparent;
        }
        
        .promo-card:hover {
            transform: translateY(-10px) scale(1.03);
            border-color: var(--vermelho-pizza);
        }
        
        .promo-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed var(--laranja);
        }
        
        .promo-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            color: var(--vermelho-pizza);
            margin-right: 10px;
        }
        
        .promo-badge {
            background: var(--gradiente-vermelho);
            color: var(--branco);
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(255, 75, 43, 0.4);
        }
        
        .promo-card p {
            color: var(--cinza);
            margin-bottom: 25px;
            line-height: 1.8;
        }
        
        .promo-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .old-price {
            text-decoration: line-through;
            color: var(--cinza);
            font-size: 20px;
        }
        
        .new-price {
            font-size: 36px;
            font-weight: 800;
            color: var(--verde);
            font-family: 'Poppins', sans-serif;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        /* Sabores em Destaque */
        .sabores {
            padding: 100px 0;
            background-color: var(--branco);
        }
        
        .sabores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }
        
        .sabor-card {
            background: var(--creme);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--sombra);
            transition: all 0.3s ease;
        }
        
        .sabor-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--sombra-pesada);
        }
        
        .sabor-imagem {
            height: 180px;
            background-size: cover;
            background-position: center;
        }
        
        .sabor-info {
            padding: 20px;
            text-align: center;
        }
        
        .sabor-info h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            color: var(--vermelho-pizza);
            margin-bottom: 10px;
        }
        
        .sabor-info p {
            color: var(--cinza);
            font-size: 14px;
        }
        
        /* Footer colorido */
        .footer {
            background: var(--gradiente-vermelho);
            color: var(--branco);
            padding: 70px 0 20px;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradiente-amarelo);
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }
        
        .footer-col h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            margin-bottom: 25px;
            color: var(--amarelo);
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--amarelo);
        }
        
        .footer-col p {
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 12px;
        }
        
        .footer-col ul li a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer-col ul li a:hover {
            color: var(--amarelo);
            transform: translateX(5px);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--branco);
            font-size: 20px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--amarelo);
            color: var(--preto);
            transform: translateY(-5px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 15px;
        }
        
        /* Botão flutuante do WhatsApp */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.5);
            z-index: 1000;
            transition: all 0.3s;
            animation: pulse 2s infinite;
        }
        
        .whatsapp-float:hover {
            background: linear-gradient(135deg, #128C7E, #25D366);
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 15px 30px rgba(37, 211, 102, 0.7);
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 48px;
            }
            
            .hero-title span {
                font-size: 56px;
            }
            
            .btn {
                padding: 14px 30px;
                font-size: 16px;
            }
            
            .section-title {
                font-size: 36px;
            }
        }
        
        @media (max-width: 768px) {
            .nav ul {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--gradiente-vermelho);
                flex-direction: column;
                box-shadow: var(--sombra);
                padding: 20px 0;
                border-top: 2px solid var(--amarelo);
            }
            
            .nav ul.active {
                display: flex;
            }
            
            .nav ul li {
                margin: 0;
                text-align: center;
            }
            
            .nav ul li a {
                padding: 15px 20px;
            }
            
            .mobile-menu {
                display: flex;
            }
            
            .mobile-menu.active span:nth-child(1) {
                transform: rotate(45deg) translate(6px, 6px);
            }
            
            .mobile-menu.active span:nth-child(2) {
                opacity: 0;
            }
            
            .mobile-menu.active span:nth-child(3) {
                transform: rotate(-45deg) translate(8px, -8px);
            }
            
            .hero-title {
                font-size: 36px;
            }
            
            .hero-title span {
                font-size: 42px;
            }
            
            .hero-text {
                font-size: 18px;
            }
            
            .btn-secondary {
                margin-left: 0;
                margin-top: 15px;
            }
            
            .contador-content {
                gap: 20px;
            }
            
            .contador-numero {
                font-size: 32px;
            }
        }
        
        @media (max-width: 576px) {
            .hero {
                padding: 150px 0 80px;
                background-attachment: scroll;
            }
            
            .hero-title {
                font-size: 32px;
            }
            
            .hero-title span {
                font-size: 38px;
            }
            
            .promo-grid {
                grid-template-columns: 1fr;
            }
            
            .whatsapp-float {
                width: 60px;
                height: 60px;
                font-size: 30px;
                bottom: 20px;
                right: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Botão flutuante do WhatsApp -->
    <a href="https://wa.me/5511999999999?text=Olá! Gostaria de fazer um pedido." class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <div class="logo">
                <h1><span>🍕 Beto's</span> Pizzaria</h1>
                <p class="slogan">Sabor que conquista desde 2010!</p>
            </div>
            
            <nav class="nav">
                <ul>
                    <!-- CORREÇÃO: Se este arquivo já é a página inicial, use # para o link atual -->
                    <li><a href="#" class="active">Início</a></li>
                    <li><a href="cardapio.php">Cardápio</a></li>
                    <li><a href="pedido.php">Fazer Pedido</a></li>
                    <li><a href="contato.php">Contato</a></li>
                </ul>
                
                <div class="mobile-menu" id="mobileMenu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 class="hero-title animate__animated animate__fadeInDown">
                A Melhor Pizza<br>
                <span>Da Cidade!</span>
            </h1>
            <p class="hero-text animate__animated animate__fadeInUp">
                Feita com ingredientes frescos e selecionados, nossa pizza é preparada com paixão 
                e tradição italiana para proporcionar uma experiência única de sabor para você e sua família.
            </p>
            <div class="hero-buttons">
                <a href="cardapio.php" class="btn btn-primary">Ver Cardápio Completo</a>
                <a href="pedido.php" class="btn btn-secondary">Fazer Pedido Agora</a>
            </div>
            
            <div class="contador animate__animated animate__fadeInUp">
                <div class="contador-content">
                    <div class="contador-item">
                        <div class="contador-numero">10+</div>
                        <div class="contador-texto">Anos de Experiência</div>
                    </div>
                    <div class="contador-item">
                        <div class="contador-numero">30+</div>
                        <div class="contador-texto">Sabores de Pizza</div>
                    </div>
                    <div class="contador-item">
                        <div class="contador-numero">30min</div>
                        <div class="contador-texto">Entrega Rápida</div>
                    </div>
                    <div class="contador-item">
                        <div class="contador-numero">5000+</div>
                        <div class="contador-texto">Clientes Satisfeitos</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Diferenciais -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Por Que Escolher a Beto's?</h2>
            <div class="features-grid">
                <div class="feature animate__animated">
                    <i class="fas fa-shipping-fast"></i>
                    <h3>Entrega Super Rápida</h3>
                    <p>Entregamos sua pizza quentinha em até 30 minutos na região central.</p>
                </div>
                <div class="feature animate__animated">
                    <i class="fas fa-seedling"></i>
                    <h3>Ingredientes Frescos</h3>
                    <p>Utilizamos apenas ingredientes selecionados, frescos e de altíssima qualidade.</p>
                </div>
                <div class="feature animate__animated">
                    <i class="fas fa-home"></i>
                    <h3>Ambiente Familiar</h3>
                    <p>Atendimento acolhedor e familiar para todos os momentos especiais.</p>
                </div>
                <div class="feature animate__animated">
                    <i class="fas fa-pizza-slice"></i>
                    <h3>Mais de 30 Sabores</h3>
                    <p>Do clássico ao mais criativo, temos opções para todos os gostos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Promoções -->
    <section class="promo">
        <div class="container">
            <h2 class="section-title">🔥 Promoções Imperdíveis 🔥</h2>
            <div class="promo-grid">
                <div class="promo-card">
                    <div class="promo-header">
                        <h3>Pizza Grande + Refri 2L</h3>
                        <span class="promo-badge">-15%</span>
                    </div>
                    <p>Aproveite uma pizza grande de 8 pedaços + refrigerante 2L com desconto especial. Escolha entre Coca-Cola, Guaraná ou Fanta.</p>
                    <div class="promo-price">
                        <span class="old-price">R$ 39,00</span>
                        <span class="new-price">R$ 33,00</span>
                    </div>
                </div>
                <div class="promo-card">
                    <div class="promo-header">
                        <h3>2 Pizzas Grandes</h3>
                        <span class="promo-badge">-20%</span>
                    </div>
                    <p>Leve 2 pizzas grandes e pague menos. Pode ser sabores diferentes. Perfeito para reuniões em família!</p>
                    <div class="promo-price">
                        <span class="old-price">R$ 58,00</span>
                        <span class="new-price">R$ 46,40</span>
                    </div>
                </div>
                <div class="promo-card">
                    <div class="promo-header">
                        <h3>Borda Recheada Grátis</h3>
                        <span class="promo-badge">Presente</span>
                    </div>
                    <p>Todas as pizzas grandes na compra acima de R$ 80,00 ganham borda recheada grátis! Escolha entre Catupiry, Cheddar ou Chocolate.</p>
                    <div class="promo-price">
                        <span class="old-price">R$ 4-6</span>
                        <span class="new-price">GRÁTIS</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sabores em Destaque -->
    <section class="sabores">
        <div class="container">
            <h2 class="section-title">🍕 Sabores Mais Pedidos</h2>
            <div class="sabores-grid">
                <div class="sabor-card">
                    <div class="sabor-imagem" style="background-image: url('https://images.unsplash.com/photo-1595708684082-a173bb3a06c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                    <div class="sabor-info">
                        <h4>Calabresa</h4>
                        <p>Calabresa especial, mussarela, cebola e orégano</p>
                    </div>
                </div>
                <div class="sabor-card">
                    <div class="sabor-imagem" style="background-image: url('https://images.unsplash.com/photo-1593246049226-ded77bf90326?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                    <div class="sabor-info">
                        <h4>Frango com Catupiry</h4>
                        <p>Frango desfiado, catupiry cremoso e mussarela</p>
                    </div>
                </div>
                <div class="sabor-card">
                    <div class="sabor-imagem" style="background-image: url('https://images.unsplash.com/photo-1574071318508-1cdbab80d002?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                    <div class="sabor-info">
                        <h4>Portuguesa</h4>
                        <p>Presunto, ovos, cebola, azeitona, mussarela e orégano</p>
                    </div>
                </div>
                <div class="sabor-card">
                    <div class="sabor-imagem" style="background-image: url('https://images.unsplash.com/photo-1595854341625-f33ee10dbf94?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                    <div class="sabor-info">
                        <h4>4 Queijos</h4>
                        <p>Mussarela, provolone, parmesão e gorgonzola</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Beto's Pizzaria</h3>
                    <p>Há mais de 10 anos servindo as melhores pizzas da cidade com amor e dedicação. Tradição e qualidade que você confia!</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Horário de Funcionamento</h3>
                    <ul>
                        <li><i class="far fa-clock"></i> Segunda a Quinta: 18h às 23h</li>
                        <li><i class="far fa-clock"></i> Sexta e Sábado: 18h às 00h</li>
                        <li><i class="far fa-clock"></i> Domingo: 18h às 22h</li>
                        <li><i class="fas fa-biking"></i> Delivery até 30 min antes do fechamento</li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Links Rápidos</h3>
                    <!-- CORREÇÃO: Links relativos -->
                    <ul>
                        <li><a href="#"><i class="fas fa-home"></i> Início</a></li>
                        <li><a href="cardapio.php"><i class="fas fa-pizza-slice"></i> Cardápio</a></li>
                        <li><a href="pedido.php"><i class="fas fa-shopping-cart"></i> Fazer Pedido</a></li>
                        <li><a href="contato.php"><i class="fas fa-phone"></i> Contato</a></li>
                        <li><a href="#"><i class="fas fa-question-circle"></i> FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contato</h3>
                    <ul>
                        <li><a href="tel:+5511999999999"><i class="fas fa-phone"></i> (11) 99999-9999</a></li>
                        <li><a href="https://maps.google.com/?q=Rua+das+Pizzas,123,São+Paulo,SP" target="_blank"><i class="fas fa-map-marker-alt"></i> Rua das Pizzas, 123 - Centro</a></li>
                        <li><a href="mailto:contato@betospizzaria.com"><i class="fas fa-envelope"></i> contato@betospizzaria.com</a></li>
                        <li><a href="https://wa.me/5511999999999" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp: (11) 99999-9999</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Beto's Pizzaria. Todos os direitos reservados. | Desenvolvido com ❤️ para amantes de pizza!</p>
            </div>
        </div>
    </footer>

    <script>
        // Menu mobile
        const mobileMenu = document.getElementById('mobileMenu');
        const navMenu = document.querySelector('.nav ul');
        
        mobileMenu.addEventListener('click', function() {
            this.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Animações ao scroll
        const animateElements = document.querySelectorAll('.feature');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });
        
        animateElements.forEach(el => {
            observer.observe(el);
        });
        
        // Contador animado
        function animateCounter(element, target, duration) {
            let start = 0;
            const increment = target / (duration / 16); // 60fps
            
            const updateCounter = () => {
                start += increment;
                if (start < target) {
                    element.textContent = Math.floor(start) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target + '+';
                }
            };
            
            updateCounter();
        }
        
        // Iniciar contadores quando visíveis
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = document.querySelectorAll('.contador-numero');
                    counters.forEach(counter => {
                        const target = parseInt(counter.textContent);
                        animateCounter(counter, target, 2000);
                    });
                    counterObserver.unobserve(entry.target);
                }
            });
        });
        
        const contadorSection = document.querySelector('.contador');
        if (contadorSection) {
            counterObserver.observe(contadorSection);
        }
        
        // CORREÇÃO: Prevenir comportamento padrão do link Início
        document.querySelector('a[href="#"]').addEventListener('click', function(e) {
            e.preventDefault();
            // Rolar para o topo da página
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>