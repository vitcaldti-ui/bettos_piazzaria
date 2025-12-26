<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fazer Pedido - Beto's Pizzaria</title>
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
            --roxo: #7209B7;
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
            background: linear-gradient(135deg, var(--creme) 0%, #FFE8D6 100%);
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
        
        /* Hero Pedido */
        .hero-pedido {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            padding: 150px 0 80px;
            color: var(--branco);
            text-align: center;
            position: relative;
        }
        
        .hero-pedido::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradiente-laranja);
            opacity: 0.3;
            z-index: 1;
        }
        
        .hero-pedido .container {
            position: relative;
            z-index: 2;
        }
        
        .hero-pedido h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1s ease;
        }
        
        .hero-pedido p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            color: var(--amarelo-claro);
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        /* Sistema de Pedidos */
        .pedido-section {
            padding: 60px 0 100px;
        }
        
        .pedido-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }
        
        @media (max-width: 992px) {
            .pedido-container {
                grid-template-columns: 1fr;
            }
        }
        
        /* Cartões de formulário e resumo */
        .pedido-card {
            background: var(--branco);
            border-radius: 25px;
            padding: 40px;
            box-shadow: var(--sombra-pesada);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .pedido-card:hover {
            transform: translateY(-10px);
        }
        
        .pedido-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: var(--gradiente-laranja);
        }
        
        .pedido-card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            color: var(--vermelho-pizza);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .pedido-card h2 i {
            background: var(--gradiente-laranja);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Formulário */
        .form-group {
            margin-bottom: 30px;
            position: relative;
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
            min-height: 120px;
        }
        
        /* Opções de seleção */
        .opcoes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        
        .opcao-card {
            border: 3px solid #E0E0E0;
            border-radius: 15px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: var(--branco);
            position: relative;
            overflow: hidden;
        }
        
        .opcao-card:hover {
            border-color: var(--laranja);
            transform: translateY(-5px);
        }
        
        .opcao-card.selecionada {
            border-color: var(--verde);
            background: rgba(6, 214, 160, 0.1);
        }
        
        .opcao-card.selecionada::after {
            content: '✓';
            position: absolute;
            top: 10px;
            right: 10px;
            width: 25px;
            height: 25px;
            background: var(--verde);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .opcao-icon {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--laranja);
        }
        
        .opcao-texto {
            font-weight: 600;
            color: var(--preto);
        }
        
        .opcao-descricao {
            font-size: 12px;
            color: var(--cinza);
            margin-top: 5px;
        }
        
        /* Itens do Carrinho */
        .itens-carrinho {
            margin: 30px 0;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }
        
        .itens-carrinho::-webkit-scrollbar {
            width: 8px;
        }
        
        .itens-carrinho::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .itens-carrinho::-webkit-scrollbar-thumb {
            background: var(--laranja);
            border-radius: 10px;
        }
        
        .item-carrinho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: var(--cinza-claro);
            border-radius: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
            border-left: 5px solid var(--laranja);
        }
        
        .item-carrinho:hover {
            background: #F0F0F0;
            transform: translateX(5px);
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-info h4 {
            margin: 0 0 5px 0;
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            color: var(--preto);
        }
        
        .item-detalhes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 5px;
        }
        
        .item-detalhe {
            font-size: 13px;
            color: var(--cinza);
            background: rgba(0, 0, 0, 0.05);
            padding: 3px 8px;
            border-radius: 10px;
        }
        
        .item-obs {
            font-size: 13px;
            color: var(--vermelho-pizza);
            font-style: italic;
            margin-top: 5px;
        }
        
        .item-acoes {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .item-quantidade {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--branco);
            padding: 5px 15px;
            border-radius: 30px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-quantidade {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--laranja);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .btn-quantidade:hover {
            background: var(--vermelho-pizza);
            transform: scale(1.1);
        }
        
        .quantidade-numero {
            font-weight: 700;
            font-size: 18px;
            min-width: 20px;
            text-align: center;
        }
        
        .item-preco {
            font-weight: 700;
            font-size: 20px;
            color: var(--verde);
            min-width: 90px;
            text-align: right;
        }
        
        .btn-remover {
            background: transparent;
            border: none;
            color: var(--vermelho-pizza);
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            padding: 8px 15px;
            border-radius: 20px;
        }
        
        .btn-remover:hover {
            background: rgba(230, 57, 70, 0.1);
            transform: translateY(-2px);
        }
        
        /* Carrinho Vazio */
        .carrinho-vazio {
            text-align: center;
            padding: 50px 20px;
            background: linear-gradient(135deg, var(--cinza-claro) 0%, #FFFFFF 100%);
            border-radius: 20px;
            border: 3px dashed var(--laranja);
        }
        
        .carrinho-vazio i {
            font-size: 70px;
            margin-bottom: 20px;
            color: var(--laranja);
            opacity: 0.5;
        }
        
        .carrinho-vazio h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            color: var(--preto);
            margin-bottom: 10px;
        }
        
        .carrinho-vazio p {
            color: var(--cinza);
            margin-bottom: 25px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-voltar-cardapio {
            display: inline-block;
            padding: 12px 30px;
            background: var(--gradiente-laranja);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.4);
        }
        
        .btn-voltar-cardapio:hover {
            background: var(--gradiente-vermelho);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 140, 66, 0.6);
        }
        
        /* Resumo Total */
        .resumo-total {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 3px solid var(--cinza-claro);
        }
        
        .linha-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 18px;
            padding: 10px 0;
        }
        
        .linha-total:not(:last-child) {
            border-bottom: 1px dashed #E0E0E0;
        }
        
        .total-geral {
            font-weight: 800;
            font-size: 28px;
            color: var(--verde);
            font-family: 'Poppins', sans-serif;
            padding-top: 15px;
            margin-top: 15px;
            border-top: 3px solid var(--cinza-claro);
        }
        
        /* Botão Finalizar */
        .btn-finalizar-pedido {
            width: 100%;
            padding: 20px;
            background: var(--gradiente-laranja);
            color: white;
            border: none;
            border-radius: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 8px 25px rgba(255, 140, 66, 0.5);
        }
        
        .btn-finalizar-pedido:hover {
            background: var(--gradiente-vermelho);
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 140, 66, 0.7);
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
        
        .mensagem-info {
            background: rgba(255, 209, 102, 0.1);
            border-color: var(--amarelo);
            color: #856404;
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
            .hero-pedido h1 {
                font-size: 42px;
            }
            
            .pedido-card {
                padding: 30px;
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
            
            .hero-pedido h1 {
                font-size: 36px;
            }
            
            .hero-pedido p {
                font-size: 18px;
            }
            
            .opcoes-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .item-carrinho {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .item-acoes {
                width: 100%;
                justify-content: space-between;
            }
        }
        
        @media (max-width: 576px) {
            .hero-pedido {
                padding: 130px 0 60px;
            }
            
            .pedido-card {
                padding: 25px 20px;
            }
            
            .pedido-card h2 {
                font-size: 26px;
            }
            
            .opcoes-grid {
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
                    <li><a href="index.php">Início</a></li>
                    <li><a href="cardapio.php">Cardápio</a></li>
                    <li><a href="pedido.php" class="active">Fazer Pedido</a></li>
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

    <!-- Hero Pedido -->
    <section class="hero-pedido">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown">Finalize Seu Pedido</h1>
            <p class="animate__animated animate__fadeInUp">Preencha os dados abaixo e receba sua pizza quentinha em até 30 minutos!</p>
        </div>
    </section>

    <!-- Sistema de Pedidos -->
    <section class="pedido-section">
        <div class="container">
            <!-- Mensagens de Status -->
            <div id="mensagemSucesso" class="mensagem-status mensagem-sucesso">
                <h3><i class="fas fa-check-circle"></i> Pedido Enviado com Sucesso!</h3>
                <p>Seu pedido foi registrado e em breve entraremos em contato para confirmar. Obrigado por escolher a Beto's Pizzaria!</p>
            </div>
            
            <div id="mensagemErro" class="mensagem-status mensagem-erro">
                <h3><i class="fas fa-exclamation-circle"></i> Ocorreu um Erro</h3>
                <p id="textoErro">Não foi possível enviar seu pedido. Por favor, tente novamente ou entre em contato diretamente pelo WhatsApp.</p>
            </div>
            
            <div id="mensagemInfo" class="mensagem-status mensagem-info">
                <h3><i class="fas fa-shopping-cart"></i> Seu Carrinho está Vazio</h3>
                <p>Adicione alguns itens do cardápio antes de finalizar seu pedido.</p>
            </div>
            
            <div class="pedido-container">
                <!-- Formulário de Dados -->
                <div class="pedido-card animate__animated animate__fadeInLeft">
                    <h2><i class="fas fa-user"></i> Seus Dados</h2>
                    
                    <form id="formPedido">
                        <div class="form-group">
                            <label class="form-label" for="nome">
                                <i class="fas fa-user-circle"></i> Nome completo *
                            </label>
                            <input type="text" id="nome" name="nome" class="form-input" required placeholder="Digite seu nome completo">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="telefone">
                                <i class="fas fa-phone"></i> Telefone (WhatsApp) *
                            </label>
                            <input type="tel" id="telefone" name="telefone" class="form-input" required placeholder="(11) 99999-9999">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="endereco">
                                <i class="fas fa-map-marker-alt"></i> Endereço de entrega *
                            </label>
                            <textarea id="endereco" name="endereco" class="form-textarea" required placeholder="Rua, número, bairro, complemento..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-shipping-fast"></i> Tipo de pedido *
                            </label>
                            <div class="opcoes-grid">
                                <div class="opcao-card" data-tipo="entrega">
                                    <div class="opcao-icon">
                                        <i class="fas fa-motorcycle"></i>
                                    </div>
                                    <div class="opcao-texto">Entrega</div>
                                    <div class="opcao-descricao">Entregamos na sua casa</div>
                                </div>
                                <div class="opcao-card" data-tipo="retirada">
                                    <div class="opcao-icon">
                                        <i class="fas fa-store"></i>
                                    </div>
                                    <div class="opcao-texto">Retirada</div>
                                    <div class="opcao-descricao">Retire no local</div>
                                </div>
                            </div>
                            <input type="hidden" id="tipo_pedido" name="tipo_pedido" value="entrega">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-credit-card"></i> Forma de pagamento *
                            </label>
                            <div class="opcoes-grid">
                                <div class="opcao-card" data-pagamento="dinheiro">
                                    <div class="opcao-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="opcao-texto">Dinheiro</div>
                                    <div class="opcao-descricao">Pagamento na entrega</div>
                                </div>
                                <div class="opcao-card" data-pagamento="cartao">
                                    <div class="opcao-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="opcao-texto">Cartão</div>
                                    <div class="opcao-descricao">Crédito/débito</div>
                                </div>
                                <div class="opcao-card" data-pagamento="pix">
                                    <div class="opcao-icon">
                                        <i class="fas fa-qrcode"></i>
                                    </div>
                                    <div class="opcao-texto">PIX</div>
                                    <div class="opcao-descricao">Pagamento instantâneo</div>
                                </div>
                            </div>
                            <input type="hidden" id="pagamento" name="pagamento" value="dinheiro">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="observacoes">
                                <i class="fas fa-sticky-note"></i> Observações do pedido
                            </label>
                            <textarea id="observacoes" name="observacoes" class="form-textarea" placeholder="Ex: troco para R$ 50,00, sem cebola na pizza, sem azeitona, entrega no portão..."></textarea>
                        </div>
                        
                        <input type="hidden" id="detalhesPedido" name="detalhesPedido">
                        <input type="hidden" id="totalPedido" name="totalPedido">
                    </form>
                </div>
                
                <!-- Resumo do Pedido -->
                <div class="pedido-card animate__animated animate__fadeInRight">
                    <h2><i class="fas fa-receipt"></i> Resumo do Pedido</h2>
                    
                    <div class="itens-carrinho" id="itensCarrinho">
                        <!-- Itens serão carregados via JavaScript -->
                    </div>
                    
                    <div id="carrinhoVazio" class="carrinho-vazio">
                        <i class="fas fa-shopping-basket"></i>
                        <h4>Seu carrinho está vazio</h4>
                        <p>Adicione deliciosas pizzas do nosso cardápio para finalizar seu pedido.</p>
                        <a href="cardapio.php" class="btn-voltar-cardapio">
                            <i class="fas fa-pizza-slice"></i> Ver Cardápio Completo
                        </a>
                    </div>
                    
                    <div class="resumo-total" id="resumoTotal" style="display: none;">
                        <div class="linha-total">
                            <span>Subtotal</span>
                            <span id="subtotal">R$ 0,00</span>
                        </div>
                        <div class="linha-total">
                            <span>Taxa de entrega</span>
                            <span id="taxaEntrega">R$ 0,00</span>
                        </div>
                        <div class="linha-total total-geral">
                            <span>Total do Pedido</span>
                            <span id="totalFinal">R$ 0,00</span>
                        </div>
                    </div>
                    
                    <button type="button" id="btnFinalizar" class="btn-finalizar-pedido">
                        <i class="fas fa-paper-plane"></i> Finalizar Pedido
                    </button>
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

    <!-- Modal de Confirmação -->
    <div id="modalConfirmacao" class="modal-confirmacao">
        <div class="modal-conteudo">
            <div class="modal-cabecalho">
                <h2><i class="fas fa-check-circle"></i> Confirmar Pedido</h2>
                <button class="btn-fechar-modal">&times;</button>
            </div>
            <div class="modal-corpo">
                <div class="confirmacao-resumo">
                    <div class="confirmacao-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <h4>Cliente</h4>
                            <p id="confirmacaoNome"></p>
                        </div>
                    </div>
                    <div class="confirmacao-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telefone</h4>
                            <p id="confirmacaoTelefone"></p>
                        </div>
                    </div>
                    <div class="confirmacao-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Endereço</h4>
                            <p id="confirmacaoEndereco"></p>
                        </div>
                    </div>
                    <div class="confirmacao-item">
                        <i class="fas fa-shipping-fast"></i>
                        <div>
                            <h4>Tipo de Pedido</h4>
                            <p id="confirmacaoTipo"></p>
                        </div>
                    </div>
                    <div class="confirmacao-item">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <h4>Pagamento</h4>
                            <p id="confirmacaoPagamento"></p>
                        </div>
                    </div>
                    <div class="confirmacao-item">
                        <i class="fas fa-sticky-note"></i>
                        <div>
                            <h4>Observações</h4>
                            <p id="confirmacaoObs"></p>
                        </div>
                    </div>
                </div>
                
                <div class="confirmacao-total">
                    <h3>Total do Pedido</h3>
                    <div class="total-grande" id="confirmacaoTotal"></div>
                </div>
                
                <div class="modal-acoes">
                    <button class="btn-cancelar">Cancelar</button>
                    <button class="btn-confirmar">
                        <i class="fab fa-whatsapp"></i> Confirmar via WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>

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
        
        // Carregar carrinho do localStorage
        let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
        
        // Elementos da interface
        const itensCarrinho = document.getElementById('itensCarrinho');
        const carrinhoVazio = document.getElementById('carrinhoVazio');
        const resumoTotal = document.getElementById('resumoTotal');
        const mensagemInfo = document.getElementById('mensagemInfo');
        const btnFinalizar = document.getElementById('btnFinalizar');
        
        // Formatação de telefone
        const telefoneInput = document.getElementById('telefone');
        telefoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 10) {
                value = value.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
            } else if (value.length > 0) {
                value = value.replace(/^(\d*)/, '($1');
            }
            
            e.target.value = value;
        });
        
        // Opções de tipo de pedido
        const opcoesTipo = document.querySelectorAll('.opcao-card[data-tipo]');
        opcoesTipo.forEach(opcao => {
            opcao.addEventListener('click', function() {
                // Remover seleção de todas
                opcoesTipo.forEach(o => o.classList.remove('selecionada'));
                // Selecionar esta
                this.classList.add('selecionada');
                // Atualizar valor do campo oculto
                document.getElementById('tipo_pedido').value = this.getAttribute('data-tipo');
                // Atualizar resumo
                atualizarCarrinho();
            });
        });
        
        // Selecionar primeira opção por padrão
        if (opcoesTipo.length > 0) {
            opcoesTipo[0].classList.add('selecionada');
        }
        
        // Opções de pagamento
        const opcoesPagamento = document.querySelectorAll('.opcao-card[data-pagamento]');
        opcoesPagamento.forEach(opcao => {
            opcao.addEventListener('click', function() {
                // Remover seleção de todas
                opcoesPagamento.forEach(o => o.classList.remove('selecionada'));
                // Selecionar esta
                this.classList.add('selecionada');
                // Atualizar valor do campo oculto
                document.getElementById('pagamento').value = this.getAttribute('data-pagamento');
            });
        });
        
        // Selecionar primeira opção por padrão
        if (opcoesPagamento.length > 0) {
            opcoesPagamento[0].classList.add('selecionada');
        }
        
        // Atualizar exibição do carrinho
        function atualizarCarrinho() {
            // Limpar lista
            itensCarrinho.innerHTML = '';
            
            if (carrinho.length === 0) {
                carrinhoVazio.style.display = 'block';
                resumoTotal.style.display = 'none';
                btnFinalizar.style.display = 'none';
                mensagemInfo.style.display = 'block';
                return;
            }
            
            carrinhoVazio.style.display = 'none';
            resumoTotal.style.display = 'block';
            btnFinalizar.style.display = 'flex';
            mensagemInfo.style.display = 'none';
            
            // Calcular subtotal
            let subtotal = 0;
            
            // Adicionar cada item
            carrinho.forEach((item, index) => {
                const itemTotal = item.preco * item.quantidade;
                subtotal += itemTotal;
                
                const itemElement = document.createElement('div');
                itemElement.className = 'item-carrinho';
                itemElement.innerHTML = `
                    <div class="item-info">
                        <h4>${item.nome}</h4>
                        <div class="item-detalhes">
                            ${item.tamanho ? `<span class="item-detalhe">Tamanho: ${item.tamanho}</span>` : ''}
                            ${item.tipo === 'pizza' ? '<span class="item-detalhe">🍕 Pizza</span>' : ''}
                            ${item.tipo === 'borda' ? '<span class="item-detalhe">🧀 Borda</span>' : ''}
                            ${item.tipo === 'turbinar' ? '<span class="item-detalhe">⚡ Turbinada</span>' : ''}
                            ${item.tipo === 'refrigerante' ? '<span class="item-detalhe">🥤 Bebida</span>' : ''}
                        </div>
                        ${item.observacao ? `<div class="item-obs"><strong>Obs:</strong> ${item.observacao}</div>` : ''}
                    </div>
                    <div class="item-acoes">
                        <div class="item-quantidade">
                            <button class="btn-quantidade" onclick="alterarQuantidade(${index}, -1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantidade-numero">${item.quantidade}</span>
                            <button class="btn-quantidade" onclick="alterarQuantidade(${index}, 1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="item-preco">R$ ${itemTotal.toFixed(2).replace('.', ',')}</div>
                        <button class="btn-remover" onclick="removerItem(${index})">
                            <i class="fas fa-trash"></i> Remover
                        </button>
                    </div>
                `;
                
                itensCarrinho.appendChild(itemElement);
            });
            
            // Calcular taxa de entrega
            const tipoPedido = document.getElementById('tipo_pedido').value;
            const taxaEntrega = tipoPedido === 'entrega' ? 5 : 0;
            
            // Calcular total
            const total = subtotal + taxaEntrega;
            
            // Atualizar valores
            document.getElementById('subtotal').textContent = `R$ ${subtotal.toFixed(2).replace('.', ',')}`;
            document.getElementById('taxaEntrega').textContent = `R$ ${taxaEntrega.toFixed(2).replace('.', ',')}`;
            document.getElementById('totalFinal').textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
            
            // Atualizar campos ocultos do formulário
            document.getElementById('detalhesPedido').value = JSON.stringify(carrinho);
            document.getElementById('totalPedido').value = total;
            
            // Salvar no localStorage
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
        }
        
        // Funções globais para o carrinho
        window.alterarQuantidade = function(index, delta) {
            carrinho[index].quantidade += delta;
            
            if (carrinho[index].quantidade <= 0) {
                carrinho.splice(index, 1);
            }
            
            atualizarCarrinho();
            
            // Efeito visual
            const item = document.querySelectorAll('.item-carrinho')[index];
            if (item) {
                item.style.transform = 'translateX(10px)';
                setTimeout(() => {
                    item.style.transform = '';
                }, 300);
            }
        };
        
        window.removerItem = function(index) {
            // Efeito de remoção
            const item = document.querySelectorAll('.item-carrinho')[index];
            if (item) {
                item.style.transform = 'translateX(100px)';
                item.style.opacity = '0';
                
                setTimeout(() => {
                    carrinho.splice(index, 1);
                    atualizarCarrinho();
                }, 300);
            }
        };
        
        // Inicializar carrinho
        atualizarCarrinho();
        
        // Modal de confirmação
        const modal = document.getElementById('modalConfirmacao');
        const btnFecharModal = document.querySelector('.btn-fechar-modal');
        const btnCancelarModal = document.querySelector('.btn-cancelar');
        const btnConfirmarModal = document.querySelector('.btn-confirmar');
        
        // Estilos do modal
        const modalStyle = document.createElement('style');
        modalStyle.textContent = `
            .modal-confirmacao {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 2000;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                backdrop-filter: blur(5px);
            }
            
            .modal-confirmacao.ativo {
                opacity: 1;
                visibility: visible;
            }
            
            .modal-conteudo {
                background: white;
                border-radius: 25px;
                width: 90%;
                max-width: 600px;
                max-height: 90vh;
                overflow-y: auto;
                transform: translateY(-30px);
                transition: transform 0.3s ease;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }
            
            .modal-confirmacao.ativo .modal-conteudo {
                transform: translateY(0);
            }
            
            .modal-cabecalho {
                background: linear-gradient(135deg, var(--vermelho-pizza), var(--laranja));
                color: white;
                padding: 25px 30px;
                border-radius: 25px 25px 0 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .modal-cabecalho h2 {
                margin: 0;
                font-family: 'Poppins', sans-serif;
                font-size: 28px;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .btn-fechar-modal {
                background: rgba(255, 255, 255, 0.2);
                border: none;
                color: white;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                font-size: 24px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s;
            }
            
            .btn-fechar-modal:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: rotate(90deg);
            }
            
            .modal-corpo {
                padding: 30px;
            }
            
            .confirmacao-resumo {
                display: grid;
                gap: 20px;
                margin-bottom: 30px;
            }
            
            .confirmacao-item {
                display: flex;
                align-items: flex-start;
                gap: 20px;
                padding: 20px;
                background: var(--cinza-claro);
                border-radius: 15px;
                border-left: 5px solid var(--laranja);
            }
            
            .confirmacao-item i {
                font-size: 24px;
                color: var(--laranja);
                margin-top: 3px;
            }
            
            .confirmacao-item h4 {
                margin: 0 0 5px 0;
                font-family: 'Poppins', sans-serif;
                color: var(--preto);
            }
            
            .confirmacao-item p {
                margin: 0;
                color: var(--cinza);
                line-height: 1.5;
            }
            
            .confirmacao-total {
                background: linear-gradient(135deg, #06D6A0, #7AE6C7);
                padding: 25px;
                border-radius: 20px;
                text-align: center;
                margin-bottom: 30px;
            }
            
            .confirmacao-total h3 {
                margin: 0 0 15px 0;
                color: white;
                font-family: 'Poppins', sans-serif;
                font-size: 22px;
            }
            
            .total-grande {
                font-size: 48px;
                font-weight: 800;
                color: white;
                font-family: 'Poppins', sans-serif;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            }
            
            .modal-acoes {
                display: flex;
                gap: 20px;
            }
            
            .modal-acoes button {
                flex: 1;
                padding: 18px;
                border: none;
                border-radius: 15px;
                font-family: 'Poppins', sans-serif;
                font-weight: 700;
                font-size: 16px;
                cursor: pointer;
                transition: all 0.3s;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            }
            
            .btn-cancelar {
                background: #f8f9fa;
                color: var(--cinza);
                border: 2px solid #dee2e6;
            }
            
            .btn-cancelar:hover {
                background: #e9ecef;
                transform: translateY(-3px);
            }
            
            .btn-confirmar {
                background: linear-gradient(135deg, #25D366, #128C7E);
                color: white;
                box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            }
            
            .btn-confirmar:hover {
                background: linear-gradient(135deg, #128C7E, #25D366);
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(37, 211, 102, 0.6);
            }
            
            @media (max-width: 576px) {
                .modal-acoes {
                    flex-direction: column;
                }
                
                .confirmacao-item {
                    flex-direction: column;
                    gap: 10px;
                }
                
                .total-grande {
                    font-size: 36px;
                }
            }
        `;
        document.head.appendChild(modalStyle);
        
        // Funções do modal
        function abrirModal() {
            // Preencher dados do modal
            document.getElementById('confirmacaoNome').textContent = document.getElementById('nome').value;
            document.getElementById('confirmacaoTelefone').textContent = document.getElementById('telefone').value;
            document.getElementById('confirmacaoEndereco').textContent = document.getElementById('endereco').value;
            
            const tipoPedido = document.getElementById('tipo_pedido').value;
            document.getElementById('confirmacaoTipo').textContent = tipoPedido === 'entrega' ? 'Entrega' : 'Retirada no Local';
            
            const pagamento = document.getElementById('pagamento').value;
            let pagamentoTexto = '';
            switch(pagamento) {
                case 'dinheiro': pagamentoTexto = 'Dinheiro'; break;
                case 'cartao': pagamentoTexto = 'Cartão (Crédito/Débito)'; break;
                case 'pix': pagamentoTexto = 'PIX'; break;
                default: pagamentoTexto = pagamento;
            }
            document.getElementById('confirmacaoPagamento').textContent = pagamentoTexto;
            
            const observacoes = document.getElementById('observacoes').value;
            document.getElementById('confirmacaoObs').textContent = observacoes || 'Nenhuma';
            
            document.getElementById('confirmacaoTotal').textContent = document.getElementById('totalFinal').textContent;
            
            // Abrir modal
            modal.classList.add('ativo');
            document.body.style.overflow = 'hidden';
        }
        
        function fecharModal() {
            modal.classList.remove('ativo');
            document.body.style.overflow = 'auto';
        }
        
        // Eventos do modal
        btnFecharModal.addEventListener('click', fecharModal);
        btnCancelarModal.addEventListener('click', fecharModal);
        
        // Fechar modal ao clicar fora
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                fecharModal();
            }
        });
        
        // Finalizar pedido
        btnFinalizar.addEventListener('click', function() {
            // Validar formulário
            const nome = document.getElementById('nome').value.trim();
            const telefone = document.getElementById('telefone').value.trim();
            const endereco = document.getElementById('endereco').value.trim();
            
            if (!nome || !telefone || !endereco) {
                mostrarErro('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            if (carrinho.length === 0) {
                mostrarErro('Seu carrinho está vazio. Adicione itens antes de finalizar o pedido.');
                return;
            }
            
            // Abrir modal de confirmação
            abrirModal();
        });
        
        // Confirmar pedido via WhatsApp
        btnConfirmarModal.addEventListener('click', function() {
            // Preparar dados
            const nome = document.getElementById('nome').value;
            const telefone = document.getElementById('telefone').value.replace(/\D/g, '');
            const endereco = document.getElementById('endereco').value;
            const tipoPedido = document.getElementById('tipo_pedido').value;
            const pagamento = document.getElementById('pagamento').value;
            const observacoes = document.getElementById('observacoes').value;
            const total = document.getElementById('totalPedido').value;
            const itens = JSON.parse(document.getElementById('detalhesPedido').value);
            
            // Formatar mensagem para WhatsApp
            let mensagem = `*🏪 NOVO PEDIDO - BETO'S PIZZARIA*%0A%0A`;
            mensagem += `*👤 CLIENTE:* ${nome}%0A`;
            mensagem += `*📞 TELEFONE:* ${telefone}%0A`;
            mensagem += `*📍 ENDEREÇO:* ${endereco}%0A`;
            mensagem += `*🚚 TIPO:* ${tipoPedido === 'entrega' ? 'Entrega' : 'Retirada'}%0A`;
            mensagem += `*💳 PAGAMENTO:* ${pagamento === 'dinheiro' ? 'Dinheiro' : pagamento === 'cartao' ? 'Cartão' : 'PIX'}%0A`;
            mensagem += `*📝 OBSERVAÇÕES:* ${observacoes || 'Nenhuma'}%0A%0A`;
            
            mensagem += `*🛒 ITENS DO PEDIDO:*%0A`;
            mensagem += `═════════════════════%0A`;
            
            itens.forEach((item, index) => {
                const itemTotal = item.preco * item.quantidade;
                mensagem += `*${item.quantidade}x ${item.nome}*%0A`;
                if (item.tamanho) {
                    mensagem += `  Tamanho: ${item.tamanho}%0A`;
                }
                if (item.observacao) {
                    mensagem += `  Obs: ${item.observacao}%0A`;
                }
                mensagem += `  R$ ${itemTotal.toFixed(2).replace('.', ',')}%0A`;
                
                if (index < itens.length - 1) {
                    mensagem += `%0A`;
                }
            });
            
            mensagem += `═════════════════════%0A`;
            mensagem += `*Subtotal:* R$ ${(parseFloat(total) - (tipoPedido === 'entrega' ? 5 : 0)).toFixed(2).replace('.', ',')}%0A`;
            mensagem += `*Taxa de entrega:* R$ ${tipoPedido === 'entrega' ? '5,00' : '0,00'}%0A`;
            mensagem += `*💰 TOTAL: R$ ${parseFloat(total).toFixed(2).replace('.', ',')}*%0A%0A`;
            
            mensagem += `*📅 Data/Hora:* ${new Date().toLocaleString('pt-BR')}%0A`;
            mensagem += `*🆔 Pedido via Site*`;
            
            // Número do WhatsApp (substituir pelo número real)
            const numeroWhatsApp = '5511999999999';
            
            // Abrir WhatsApp
            window.open(`https://wa.me/${numeroWhatsApp}?text=${mensagem}`, '_blank');
            
            // Mostrar mensagem de sucesso
            fecharModal();
            mostrarSucesso();
            
            // Limpar carrinho e formulário
            setTimeout(() => {
                carrinho = [];
                localStorage.removeItem('carrinho');
                document.getElementById('formPedido').reset();
                
                // Resetar seleções visuais
                opcoesTipo.forEach((o, i) => {
                    o.classList.remove('selecionada');
                    if (i === 0) o.classList.add('selecionada');
                });
                
                opcoesPagamento.forEach((o, i) => {
                    o.classList.remove('selecionada');
                    if (i === 0) o.classList.add('selecionada');
                });
                
                atualizarCarrinho();
            }, 1000);
        });
        
        // Funções de mensagem
        function mostrarSucesso() {
            const mensagem = document.getElementById('mensagemSucesso');
            const mensagemErro = document.getElementById('mensagemErro');
            
            mensagemErro.style.display = 'none';
            mensagem.style.display = 'block';
            
            // Rolar para a mensagem
            mensagem.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Esconder após 8 segundos
            setTimeout(() => {
                mensagem.style.display = 'none';
            }, 8000);
        }
        
        function mostrarErro(texto) {
            const mensagem = document.getElementById('mensagemErro');
            const mensagemSucesso = document.getElementById('mensagemSucesso');
            const textoErro = document.getElementById('textoErro');
            
            mensagemSucesso.style.display = 'none';
            textoErro.textContent = texto;
            mensagem.style.display = 'block';
            
            // Rolar para a mensagem
            mensagem.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Esconder após 5 segundos
            setTimeout(() => {
                mensagem.style.display = 'none';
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
        
        document.querySelectorAll('.pedido-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>