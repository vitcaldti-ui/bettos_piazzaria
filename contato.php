<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Beto's Pizzaria</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Variáveis de cores */
        :root {
            --vermelho-pizza: #FF4B2B;
            --vermelho-escuro: #E63946;
            --laranja: #FF8C42;
            --laranja-claro: #FFB347;
            --amarelo: #FFD166;
            --amarelo-claro: #FFE8A3;
            --verde: #06D6A0;
            --verde-claro: #7AE6C7;
            --azul: #118AB2;
            --azul-claro: #06BEE1;
            --roxo: #7209B7;
            --rosa: #FF416C;
            --creme: #FFF8F0;
            --branco: #FFFFFF;
            --preto: #1A1A1A;
            --cinza: #6C757D;
            --cinza-claro: #F8F9FA;
            --sombra: 0 10px 30px rgba(0, 0, 0, 0.15);
            --sombra-pesada: 0 15px 40px rgba(0, 0, 0, 0.25);
            --gradiente-vermelho: linear-gradient(135deg, #FF4B2B 0%, #FF416C 100%);
            --gradiente-laranja: linear-gradient(135deg, #FF8C42 0%, #FFB347 100%);
            --gradiente-amarelo: linear-gradient(135deg, #FFD166 0%, #FFE8A3 100%);
            --gradiente-verde: linear-gradient(135deg, #06D6A0 0%, #7AE6C7 100%);
            --gradiente-azul: linear-gradient(135deg, #118AB2 0%, #06BEE1 100%);
            --gradiente-roxo: linear-gradient(135deg, #7209B7 0%, #9D4EDD 100%);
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
            background: linear-gradient(135deg, #FFF9F5 0%, #FFF0E5 100%);
            min-height: 100vh;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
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
        
        /* Hero Contato */
        .hero-contato {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1593246049226-ded77bf90326?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            padding: 150px 0 80px;
            color: var(--branco);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-contato::before {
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
        
        .hero-contato .container {
            position: relative;
            z-index: 2;
        }
        
        .hero-contato h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1s ease;
        }
        
        .hero-contato p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            color: var(--amarelo-claro);
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        /* Seção de Contato */
        .contato-section {
            padding: 80px 0 100px;
        }
        
        .contato-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 40px;
        }
        
        @media (max-width: 992px) {
            .contato-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }
        
        /* Cartões de contato */
        .contato-card {
            background: var(--branco);
            border-radius: 25px;
            padding: 40px;
            box-shadow: var(--sombra-pesada);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            height: fit-content;
        }
        
        .contato-card:hover {
            transform: translateY(-10px);
        }
        
        .contato-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: var(--gradiente-laranja);
        }
        
        .contato-card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            color: var(--vermelho-pizza);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .contato-card h2 i {
            background: var(--gradiente-laranja);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Informações de Contato */
        .info-grid {
            display: grid;
            gap: 25px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 25px;
            background: var(--cinza-claro);
            border-radius: 20px;
            transition: all 0.3s;
            border-left: 5px solid transparent;
        }
        
        .info-item:hover {
            background: white;
            transform: translateX(10px);
            box-shadow: var(--sombra);
        }
        
        .info-item:nth-child(1) { border-left-color: var(--vermelho-pizza); }
        .info-item:nth-child(2) { border-left-color: var(--laranja); }
        .info-item:nth-child(3) { border-left-color: var(--amarelo); }
        .info-item:nth-child(4) { border-left-color: var(--verde); }
        .info-item:nth-child(5) { border-left-color: var(--azul); }
        
        .info-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
            color: white;
        }
        
        .info-item:nth-child(1) .info-icon { background: var(--gradiente-vermelho); }
        .info-item:nth-child(2) .info-icon { background: var(--gradiente-laranja); }
        .info-item:nth-child(3) .info-icon { background: var(--gradiente-amarelo); }
        .info-item:nth-child(4) .info-icon { background: var(--gradiente-verde); }
        .info-item:nth-child(5) .info-icon { background: var(--gradiente-azul); }
        
        .info-content h3 {
            font-family: 'Poppins', sans-serif;
            margin-bottom: 8px;
            color: var(--preto);
            font-size: 20px;
        }
        
        .info-content p {
            color: var(--cinza);
            margin-bottom: 5px;
            line-height: 1.5;
        }
        
        .info-content a {
            color: var(--laranja);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .info-content a:hover {
            color: var(--vermelho-pizza);
            transform: translateX(5px);
        }
        
        /* Horário de Funcionamento */
        .horario-lista {
            margin-top: 20px;
        }
        
        .dia-horario {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #E0E0E0;
        }
        
        .dia-horario:last-child {
            border-bottom: none;
        }
        
        .dia {
            font-weight: 600;
            color: var(--preto);
        }
        
        .horario {
            color: var(--vermelho-pizza);
            font-weight: 700;
        }
        
        /* Redes Sociais */
        .redes-sociais {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        
        .rede-social {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            background: var(--cinza-claro);
            border-radius: 15px;
            text-decoration: none;
            color: var(--preto);
            transition: all 0.3s;
            flex: 1;
            min-width: 150px;
            justify-content: center;
        }
        
        .rede-social:hover {
            transform: translateY(-5px);
            box-shadow: var(--sombra);
        }
        
        .rede-social.instagram { border-left: 5px solid #E4405F; }
        .rede-social.facebook { border-left: 5px solid #1877F2; }
        .rede-social.tiktok { border-left: 5px solid #000000; }
        .rede-social.whatsapp { border-left: 5px solid #25D366; }
        
        .rede-social i {
            font-size: 24px;
        }
        
        .rede-social.instagram i { color: #E4405F; }
        .rede-social.facebook i { color: #1877F2; }
        .rede-social.tiktok i { color: #000000; }
        .rede-social.whatsapp i { color: #25D366; }
        
        .rede-social span {
            font-weight: 600;
        }
        
        /* Formulário de Contato */
        .form-group {
            margin-bottom: 30px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--preto);
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-label i {
            color: var(--laranja);
        }
        
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #E0E0E0;
            border-radius: 15px;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            transition: all 0.3s;
            background: var(--cinza-claro);
        }
        
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--laranja);
            box-shadow: 0 0 0 4px rgba(255, 140, 66, 0.2);
            background: var(--branco);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 150px;
        }
        
        .btn-enviar {
            width: 100%;
            padding: 18px;
            background: var(--gradiente-laranja);
            color: white;
            border: none;
            border-radius: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 8px 25px rgba(255, 140, 66, 0.5);
        }
        
        .btn-enviar:hover {
            background: var(--gradiente-vermelho);
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 140, 66, 0.7);
        }
        
        /* Mapa */
        .mapa-container {
            margin-top: 60px;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: var(--sombra-pesada);
            position: relative;
        }
        
        .mapa-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradiente-laranja);
            opacity: 0.1;
            pointer-events: none;
            z-index: 1;
        }
        
        .mapa-header {
            background: var(--gradiente-vermelho);
            color: white;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .mapa-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-mapa {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-mapa:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }
        
        .mapa {
            height: 400px;
            border: none;
            width: 100%;
        }
        
        /* Mensagens de Status */
        .mensagem-status {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: none;
            animation: fadeIn 0.5s ease;
            border-left: 6px solid;
        }
        
        .mensagem-sucesso {
            background: rgba(6, 214, 160, 0.1);
            border-color: var(--verde);
            color: #0A5C48;
        }
        
        .mensagem-erro {
            background: rgba(230, 57, 70, 0.1);
            border-color: var(--vermelho-pizza);
            color: #8B1E2A;
        }
        
        /* Footer */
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
        
        /* Animações */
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
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .hero-contato h1 {
                font-size: 42px;
            }
            
            .contato-card {
                padding: 30px;
            }
            
            .contato-card h2 {
                font-size: 28px;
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
            
            .hero-contato h1 {
                font-size: 36px;
            }
            
            .hero-contato p {
                font-size: 18px;
            }
            
            .info-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .info-icon {
                margin: 0 auto;
            }
            
            .rede-social {
                min-width: 100%;
            }
            
            .mapa {
                height: 300px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-contato {
                padding: 130px 0 60px;
            }
            
            .contato-card {
                padding: 25px 20px;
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
    <a href="https://wa.me/5585999124984?text=Olá! Gostaria de fazer um pedido." class="whatsapp-float" target="_blank">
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
                    <li><a href="index.php">Início</a></li>
                    <li><a href="cardapio.php">Cardápio</a></li>
                    <li><a href="pedido.php">Fazer Pedido</a></li>
                    <li><a href="contato.php" class="active">Contato</a></li>
                </ul>
                
                <div class="mobile-menu" id="mobileMenu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Contato -->
    <section class="hero-contato">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown">Fale Conosco</h1>
            <p class="animate__animated animate__fadeInUp">Estamos aqui para te atender! Entre em contato por qualquer um dos canais abaixo.</p>
        </div>
    </section>

    <!-- Seção de Contato -->
    <section class="contato-section">
        <div class="container">
            <!-- Mensagens de Status -->
            <div id="mensagemSucesso" class="mensagem-status mensagem-sucesso">
                <h3><i class="fas fa-check-circle"></i> Mensagem Enviada com Sucesso!</h3>
                <p>Sua mensagem foi enviada e responderemos em até 24 horas. Obrigado pelo contato!</p>
            </div>
            
            <div id="mensagemErro" class="mensagem-status mensagem-erro">
                <h3><i class="fas fa-exclamation-circle"></i> Ocorreu um Erro</h3>
                <p id="textoErro">Não foi possível enviar sua mensagem. Por favor, tente novamente.</p>
            </div>
            
            <div class="contato-container">
                <!-- Informações de Contato -->
                <div class="contato-card animate__animated animate__fadeInLeft">
                    <h2><i class="fas fa-address-book"></i> Nossos Contatos</h2>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h3>Telefone / WhatsApp</h3>
                                <p><a href="tel:+5511999999999">(11) 99999-9999</a></p>
                                <p>Atendimento por telefone e WhatsApp</p>
                                <a href="https://wa.me/5511999999999" target="_blank" class="btn-whatsapp">
                                    <i class="fab fa-whatsapp"></i> Abrir no WhatsApp
                                </a>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Endereço</h3>
                                <p>Rua das Pizzas, 123 - Centro</p>
                                <p>São Paulo - SP, 01234-567</p>
                                <a href="https://maps.google.com/?q=Rua+das+Pizzas,123,São+Paulo,SP" target="_blank">
                                    <i class="fas fa-map"></i> Ver no Google Maps
                                </a>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h3>Horário de Funcionamento</h3>
                                <div class="horario-lista">
                                    <div class="dia-horario">
                                        <span class="dia">Segunda a Quinta</span>
                                        <span class="horario">18h às 23h</span>
                                    </div>
                                    <div class="dia-horario">
                                        <span class="dia">Sexta e Sábado</span>
                                        <span class="horario">18h às 00h</span>
                                    </div>
                                    <div class="dia-horario">
                                        <span class="dia">Domingo</span>
                                        <span class="horario">18h às 22h</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h3>E-mail</h3>
                                <p><a href="mailto:contato@betospizzaria.com">contato@betospizzaria.com</a></p>
                                <p>Respondemos em até 24 horas</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-hashtag"></i>
                            </div>
                            <div class="info-content">
                                <h3>Redes Sociais</h3>
                                <p>Siga-nos para novidades e promoções</p>
                                <div class="redes-sociais">
                                    <a href="#" class="rede-social instagram" target="_blank">
                                        <i class="fab fa-instagram"></i>
                                        <span>Instagram</span>
                                    </a>
                                    <a href="#" class="rede-social facebook" target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                        <span>Facebook</span>
                                    </a>
                                    <a href="#" class="rede-social tiktok" target="_blank">
                                        <i class="fab fa-tiktok"></i>
                                        <span>TikTok</span>
                                    </a>
                                    <a href="https://wa.me/5511999999999" class="rede-social whatsapp" target="_blank">
                                        <i class="fab fa-whatsapp"></i>
                                        <span>WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Formulário de Contato -->
                <div class="contato-card animate__animated animate__fadeInRight">
                    <h2><i class="fas fa-envelope"></i> Envie uma Mensagem</h2>
                    
                    <form id="formContato">
                        <div class="form-group">
                            <label class="form-label" for="nome">
                                <i class="fas fa-user"></i> Nome completo *
                            </label>
                            <input type="text" id="nome" name="nome" class="form-input" required placeholder="Digite seu nome">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="fas fa-envelope"></i> E-mail *
                            </label>
                            <input type="email" id="email" name="email" class="form-input" required placeholder="seu@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="assunto">
                                <i class="fas fa-tag"></i> Assunto *
                            </label>
                            <select id="assunto" name="assunto" class="form-select" required>
                                <option value="">Selecione um assunto</option>
                                <option value="duvida">Dúvida sobre pedidos</option>
                                <option value="sugestao">Sugestão ou elogio</option>
                                <option value="reclamacao">Reclamação</option>
                                <option value="parceria">Parceria ou evento</option>
                                <option value="trabalhe">Trabalhe conosco</option>
                                <option value="outro">Outro assunto</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="mensagem">
                                <i class="fas fa-comment"></i> Mensagem *
                            </label>
                            <textarea id="mensagem" name="mensagem" class="form-textarea" required placeholder="Digite sua mensagem aqui..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn-enviar">
                            <i class="fas fa-paper-plane"></i> Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Mapa -->
            <div class="mapa-container animate__animated animate__fadeInUp">
                <div class="mapa-header">
                    <h3><i class="fas fa-map-marked-alt"></i> Nossa Localização</h3>
                    <a href="https://maps.google.com/?q=Rua+das+Pizzas,123,São+Paulo,SP" class="btn-mapa" target="_blank">
                        <i class="fas fa-directions"></i> Como Chegar
                    </a>
                </div>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3657.196830833479!2d-46.6542499246833!3d-23.56140257879893!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce59c8da0aa315%3A0xd59f9431f2c9776a!2sAv.%20Paulista%2C%20S%C3%A3o%20Paulo%20-%20SP!5e0!3m2!1spt-BR!2sbr!4v1689266136620!5m2!1spt-BR!2sbr" 
                    class="mapa" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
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
                        <li><a href="#"><i class="far fa-clock"></i> Segunda a Quinta: 18h às 23h</a></li>
                        <li><a href="#"><i class="far fa-clock"></i> Sexta e Sábado: 18h às 00h</a></li>
                        <li><a href="#"><i class="far fa-clock"></i> Domingo: 18h às 22h</a></li>
                        <li><a href="#"><i class="fas fa-biking"></i> Delivery até 30 min antes do fechamento</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Links Rápidos</h3>
                    <ul>
                        <li><a href="index.php"><i class="fas fa-home"></i> Início</a></li>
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
        
        // Formulário de contato
        const formContato = document.getElementById('formContato');
        const mensagemSucesso = document.getElementById('mensagemSucesso');
        const mensagemErro = document.getElementById('mensagemErro');
        const textoErro = document.getElementById('textoErro');
        
        formContato.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validar formulário
            const nome = document.getElementById('nome').value.trim();
            const email = document.getElementById('email').value.trim();
            const assunto = document.getElementById('assunto').value;
            const mensagem = document.getElementById('mensagem').value.trim();
            
            if (!nome || !email || !assunto || !mensagem) {
                mostrarErro('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                mostrarErro('Por favor, insira um endereço de email válido.');
                return;
            }
            
            // Simular envio (em produção, enviaria para o backend)
            mostrarSucesso();
            
            // Limpar formulário
            formContato.reset();
            
            // Focar no primeiro campo
            document.getElementById('nome').focus();
        });
        
        // Funções de mensagem
        function mostrarSucesso() {
            mensagemErro.style.display = 'none';
            mensagemSucesso.style.display = 'block';
            
            // Rolar para a mensagem
            mensagemSucesso.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Esconder após 8 segundos
            setTimeout(() => {
                mensagemSucesso.style.display = 'none';
            }, 8000);
        }
        
        function mostrarErro(texto) {
            mensagemSucesso.style.display = 'none';
            textoErro.textContent = texto;
            mensagemErro.style.display = 'block';
            
            // Rolar para a mensagem
            mensagemErro.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Esconder após 5 segundos
            setTimeout(() => {
                mensagemErro.style.display = 'none';
            }, 5000);
        }
        
        // Animações ao scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });
        
        document.querySelectorAll('.contato-card, .mapa-container').forEach(element => {
            observer.observe(element);
        });
        
        // Efeito de hover nas informações de contato
        const infoItems = document.querySelectorAll('.info-item');
        infoItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.info-icon');
                icon.style.transform = 'scale(1.1) rotate(10deg)';
            });
            
            item.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.info-icon');
                icon.style.transform = '';
            });
        });
        
        // Efeito de digitação no título (opcional)
        const heroTitle = document.querySelector('.hero-contato h1');
        const originalText = heroTitle.textContent;
        heroTitle.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < originalText.length) {
                heroTitle.textContent += originalText.charAt(i);
                i++;
                setTimeout(typeWriter, 50);
            }
        };
        
        // Iniciar animação após 1 segundo
        setTimeout(typeWriter, 1000);
    </script>
</body>
</html>