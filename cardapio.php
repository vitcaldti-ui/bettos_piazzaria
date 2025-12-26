<?php
// Dados das pizzas (mesmo array do anterior, mas vou adicionar cores)
$pizzas = [
    'tradicionais' => [
        [
            'nome' => 'Mista',
            'ingredientes' => 'Molho de tomate, mussarela, presunto, tomate, milho e orégano',
            'precos' => ['P' => 22, 'M' => 24, 'G' => 26],
            'cor' => '#FF6B6B'
        ],
        [
            'nome' => '2 Queijos',
            'ingredientes' => 'Molho de tomate, mussarela, catupiry e orégano',
            'precos' => ['P' => 22, 'M' => 24, 'G' => 26],
            'cor' => '#4ECDC4'
        ],
        [
            'nome' => 'Milho',
            'ingredientes' => 'Molho de tomate, mussarela, milho e orégano',
            'precos' => ['P' => 21, 'M' => 23, 'G' => 25],
            'cor' => '#FFD166'
        ],
        [
            'nome' => 'Calabresa',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa, cebola e orégano',
            'precos' => ['P' => 22, 'M' => 24, 'G' => 26],
            'cor' => '#EF476F'
        ],
        [
            'nome' => 'Frango',
            'ingredientes' => 'Molho de tomate, mussarela, frango desfiado e orégano',
            'precos' => ['P' => 22, 'M' => 24, 'G' => 26],
            'cor' => '#06D6A0'
        ],
        [
            'nome' => '3 Queijos',
            'ingredientes' => 'Molho de tomate, mussarela, provolone, parmesão e orégano',
            'precos' => ['P' => 23, 'M' => 25, 'G' => 27],
            'cor' => '#118AB2'
        ],
        [
            'nome' => 'Mussarela',
            'ingredientes' => 'Molho de tomate, mussarela e orégano',
            'precos' => ['P' => 20, 'M' => 22, 'G' => 24],
            'cor' => '#FF9E6D'
        ]
    ],
    
    'especiais' => [
        [
            'nome' => 'Portuguesa',
            'ingredientes' => 'Molho de tomate, mussarela, presunto, ovo, cebola, pimentão, azeitona e orégano',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#7209B7'
        ],
        [
            'nome' => 'Bacon',
            'ingredientes' => 'Molho de tomate, mussarela, bacon e orégano',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#F3722C'
        ],
        [
            'nome' => 'Calatupiry',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa e catupiry',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#43AA8B'
        ],
        [
            'nome' => 'Calachedar',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa e cheddar',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#F8961E'
        ],
        [
            'nome' => 'Calabacon',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa e bacon',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#F94144'
        ],
        [
            'nome' => 'Baiana',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa, pimenta calabresa e orégano',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#F9C74F'
        ],
        [
            'nome' => 'Calamista',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa, milho e orégano',
            'precos' => ['P' => 24, 'M' => 26, 'G' => 28],
            'cor' => '#90BE6D'
        ]
    ],
    
    'premium' => [
        [
            'nome' => 'Frango com Catupiry',
            'ingredientes' => 'Molho de tomate, mussarela, frango desfiado e catupiry',
            'precos' => ['P' => 25, 'M' => 27, 'G' => 29],
            'cor' => '#577590'
        ],
        [
            'nome' => 'Caipira',
            'ingredientes' => 'Molho de tomate, mussarela, frango desfiado, milho, catupiry e orégano',
            'precos' => ['P' => 25, 'M' => 27, 'G' => 29],
            'cor' => '#F9844A'
        ],
        [
            'nome' => 'Frango com Cheddar',
            'ingredientes' => 'Molho de tomate, mussarela, frango desfiado e cheddar',
            'precos' => ['P' => 25, 'M' => 27, 'G' => 29],
            'cor' => '#277DA1'
        ],
        [
            'nome' => 'Paulista',
            'ingredientes' => 'Molho de tomate, mussarela, presunto, palmito, ervilha e orégano',
            'precos' => ['P' => 25, 'M' => 27, 'G' => 29],
            'cor' => '#43AA8B'
        ],
        [
            'nome' => 'Chocolate',
            'ingredientes' => 'Chocolate ao leite, morango e granulado',
            'precos' => ['P' => 25, 'M' => 27, 'G' => 29],
            'cor' => '#4D194D'
        ]
    ],
    
    'super-premium' => [
        [
            'nome' => 'Carne de Sol',
            'ingredientes' => 'Molho de tomate, mussarela, carne de sol desfiada, cebola roxa e catupiry',
            'precos' => ['P' => 27, 'M' => 29, 'G' => 31],
            'cor' => '#F3722C'
        ],
        [
            'nome' => 'Peperone',
            'ingredientes' => 'Molho de tomate, mussarela, peperone e orégano',
            'precos' => ['P' => 27, 'M' => 29, 'G' => 31],
            'cor' => '#F94144'
        ],
        [
            'nome' => 'Sertaneja',
            'ingredientes' => 'Molho de tomate, mussarela, carne seca, cebola, catupiry e orégano',
            'precos' => ['P' => 27, 'M' => 29, 'G' => 31],
            'cor' => '#90BE6D'
        ],
        [
            'nome' => '4 Queijos',
            'ingredientes' => 'Molho de tomate, mussarela, provolone, parmesão, gorgonzola e orégano',
            'precos' => ['P' => 27, 'M' => 29, 'G' => 31],
            'cor' => '#577590'
        ],
        [
            'nome' => 'Calasol',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa, carne de sol e catupiry',
            'precos' => ['P' => 27, 'M' => 29, 'G' => 31],
            'cor' => '#F8961E'
        ]
    ],
    
    'exclusivas' => [
        [
            'nome' => 'A Moda dos Brother',
            'ingredientes' => 'Molho de tomate, mussarela, calabresa, bacon, frango, catupiry e cheddar',
            'precos' => ['P' => 30, 'M' => 32, 'G' => 34],
            'cor' => '#7209B7'
        ],
        [
            'nome' => '4 Estações',
            'ingredientes' => 'Molho de tomate, mussarela, presunto, palmito, champignon, bacon e orégano',
            'precos' => ['P' => 30, 'M' => 32, 'G' => 34],
            'cor' => '#F9C74F'
        ]
    ]
];

$bordas = [
    ['nome' => 'Chocolate', 'preco' => 6, 'cor' => '#4D194D', 'icone' => 'fas fa-candy-cane'],
    ['nome' => 'Cheddar', 'preco' => 4, 'cor' => '#F8961E', 'icone' => 'fas fa-cheese'],
    ['nome' => 'Catupiry', 'preco' => 4, 'cor' => '#F9C74F', 'icone' => 'fas fa-cheese']
];

$refrigerantes = [
    ['nome' => 'Refrigerante 2L', 'preco' => 12, 'cor' => '#277DA1', 'icone' => 'fas fa-wine-bottle'],
    ['nome' => 'Refrigerante 1L', 'preco' => 7, 'cor' => '#43AA8B', 'icone' => 'fas fa-wine-bottle']
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Beto's Pizzaria</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Variáveis de cores (mantendo do index.php) */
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
        
        /* Header (igual ao index.php) */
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
        
        /* Hero do cardápio */
        .hero-cardapio {
            background: linear-gradient(135deg, var(--vermelho-pizza) 0%, var(--laranja) 100%);
            padding: 150px 0 80px;
            color: var(--branco);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-cardapio::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
            opacity: 0.3;
        }
        
        .hero-cardapio .container {
            position: relative;
            z-index: 2;
        }
        
        .hero-cardapio h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            animation: fadeInDown 1s ease;
        }
        
        .hero-cardapio p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            color: var(--amarelo-claro);
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        /* Filtros de categoria */
        .categorias-filtro {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 40px 0;
            flex-wrap: wrap;
        }
        
        .categoria-btn {
            background: var(--branco);
            border: 2px solid var(--laranja);
            color: var(--laranja);
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        
        .categoria-btn:hover, .categoria-btn.active {
            background: var(--gradiente-laranja);
            color: var(--branco);
            transform: translateY(-3px);
            box-shadow: var(--sombra);
        }
        
        /* Cardápio Section */
        .cardapio-section {
            padding: 60px 0 100px;
            background-color: var(--creme);
        }
        
        .categoria-titulo {
            font-family: 'Poppins', sans-serif;
            font-size: 36px;
            color: var(--vermelho-pizza);
            margin: 60px 0 40px;
            padding-bottom: 15px;
            border-bottom: 3px solid;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .categoria-titulo i {
            font-size: 32px;
        }
        
        .pizzas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }
        
        .pizza-card {
            background: var(--branco);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--sombra);
            transition: all 0.4s ease;
            position: relative;
        }
        
        .pizza-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: var(--sombra-pesada);
        }
        
        .pizza-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--gradiente-vermelho);
            color: var(--branco);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .pizza-header {
            padding: 25px 25px 15px;
            position: relative;
        }
        
        .pizza-nome {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: var(--preto);
        }
        
        .pizza-ingredientes {
            padding: 0 25px;
            color: var(--cinza);
            min-height: 100px;
            font-size: 15px;
            line-height: 1.7;
        }
        
        .pizza-precos {
            display: flex;
            justify-content: space-between;
            padding: 20px 25px;
            background: rgba(0, 0, 0, 0.03);
            margin: 20px 25px 0;
            border-radius: 15px;
        }
        
        .preco-tamanho {
            text-align: center;
            flex: 1;
        }
        
        .tamanho {
            font-size: 14px;
            color: var(--cinza);
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .preco {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            color: var(--preto);
            font-size: 22px;
        }
        
        .pizza-actions {
            padding: 0 25px 25px;
        }
        
        .btn-add {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px;
            background: var(--gradiente-laranja);
            color: var(--branco);
            border: none;
            border-radius: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.4);
        }
        
        .btn-add:hover {
            background: var(--gradiente-vermelho);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 140, 66, 0.6);
        }
        
        .observacoes {
            margin-top: 15px;
        }
        
        .observacoes label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--preto);
            font-size: 14px;
        }
        
        .observacoes textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            resize: vertical;
            min-height: 80px;
            transition: all 0.3s;
        }
        
        .observacoes textarea:focus {
            outline: none;
            border-color: var(--laranja);
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.2);
        }
        
        /* Extras Section */
        .extras-section {
            margin-top: 80px;
            padding: 50px;
            background: linear-gradient(135deg, var(--amarelo-claro) 0%, var(--laranja-claro) 100%);
            border-radius: 25px;
            box-shadow: var(--sombra);
        }
        
        .extras-title {
            font-family: 'Poppins', sans-serif;
            font-size: 36px;
            text-align: center;
            margin-bottom: 40px;
            color: var(--branco);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .extras-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .extra-card {
            background: var(--branco);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--sombra);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .extra-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--sombra-pesada);
        }
        
        .extra-icon {
            font-size: 50px;
            margin-bottom: 20px;
            display: block;
        }
        
        .extra-nome {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--preto);
        }
        
        .extra-desc {
            color: var(--cinza);
            margin-bottom: 20px;
            font-size: 15px;
        }
        
        .extra-preco {
            font-size: 28px;
            font-weight: 800;
            color: var(--verde);
            margin-bottom: 25px;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-add-extra {
            background: transparent;
            border: 2px solid var(--laranja);
            color: var(--laranja);
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }
        
        .btn-add-extra:hover {
            background: var(--gradiente-laranja);
            color: var(--branco);
        }
        
        /* Info Box */
        .info-box {
            background: var(--gradiente-amarelo);
            border-radius: 20px;
            padding: 30px;
            margin: 40px 0;
            box-shadow: var(--sombra);
            border-left: 8px solid var(--vermelho-pizza);
        }
        
        .info-box h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            color: var(--preto);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-box p {
            color: var(--preto);
            font-size: 16px;
            line-height: 1.7;
        }
        
        /* Resumo do Carrinho */
        .cart-summary {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gradiente-vermelho);
            color: white;
            padding: 20px 30px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 20px;
            z-index: 999;
            box-shadow: var(--sombra-pesada);
            transform: translateY(150%);
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .cart-summary.active {
            transform: translateY(0);
        }
        
        .cart-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .cart-count {
            background: var(--amarelo);
            color: var(--preto);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
        }
        
        .cart-text {
            font-weight: 600;
            font-size: 16px;
        }
        
        .cart-total {
            font-size: 24px;
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-finalizar {
            background: var(--amarelo);
            color: var(--preto);
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-finalizar:hover {
            background: var(--branco);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Footer (igual ao index.php) */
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
            left: 30px;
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
        
        /* Responsividade */
        @media (max-width: 992px) {
            .pizzas-grid {
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            }
            
            .hero-cardapio h1 {
                font-size: 42px;
            }
            
            .categoria-titulo {
                font-size: 30px;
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
            
            .pizzas-grid {
                grid-template-columns: 1fr;
            }
            
            .categorias-filtro {
                gap: 10px;
            }
            
            .categoria-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .extras-grid {
                grid-template-columns: 1fr;
            }
            
            .cart-summary {
                bottom: 20px;
                right: 20px;
                left: 20px;
                flex-direction: column;
                gap: 15px;
                text-align: center;
                border-radius: 20px;
            }
            
            .cart-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .whatsapp-float {
                bottom: 90px;
                left: 20px;
                width: 60px;
                height: 60px;
                font-size: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-cardapio {
                padding: 130px 0 60px;
            }
            
            .hero-cardapio h1 {
                font-size: 36px;
            }
            
            .hero-cardapio p {
                font-size: 18px;
            }
            
            .extras-section {
                padding: 30px 20px;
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
                    <li><a href="cardapio.php" class="active">Cardápio</a></li>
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

    <!-- Hero Cardápio -->
    <section class="hero-cardapio">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown">Nosso Cardápio Completo</h1>
            <p class="animate__animated animate__fadeInUp">Mais de 30 sabores incríveis para você escolher. Todas as pizzas são grandes com 8 pedaços!</p>
            
            <div class="categorias-filtro">
                <button class="categoria-btn active" data-categoria="todos">Todas</button>
                <button class="categoria-btn" data-categoria="tradicionais">Tradicionais</button>
                <button class="categoria-btn" data-categoria="especiais">Especiais</button>
                <button class="categoria-btn" data-categoria="premium">Premium</button>
                <button class="categoria-btn" data-categoria="super-premium">Super Premium</button>
                <button class="categoria-btn" data-categoria="exclusivas">Exclusivas</button>
            </div>
        </div>
    </section>

    <!-- Cardápio -->
    <section class="cardapio-section">
        <div class="container">
            <div class="info-box">
                <h4><i class="fas fa-info-circle"></i> Informações Importantes</h4>
                <p>Todas as nossas pizzas são grandes, com 8 pedaços. Oferecemos opção de meio a meio (dois sabores) por acréscimo de R$ 2,00. Temos também bordas recheadas e opção de turbinar sua pizza por R$ 8,00 adicionais. Entregamos em até 30 minutos!</p>
            </div>
            
            <!-- Tradicionais -->
            <h3 class="categoria-titulo" style="border-color: #FF6B6B;" data-categoria="tradicionais">
                <i class="fas fa-pizza-slice"></i> Pizzas Tradicionais
            </h3>
            <div class="pizzas-grid" id="tradicionais">
                <?php foreach($pizzas['tradicionais'] as $index => $pizza): ?>
                <div class="pizza-card" data-categoria="tradicionais">
                    <div class="pizza-badge">Mais Pedida</div>
                    <div class="pizza-header" style="border-bottom: 3px solid <?php echo $pizza['cor']; ?>;">
                        <h3 class="pizza-nome"><?php echo $pizza['nome']; ?></h3>
                    </div>
                    <div class="pizza-ingredientes">
                        <p><?php echo $pizza['ingredientes']; ?></p>
                    </div>
                    <div class="pizza-precos">
                        <div class="preco-tamanho">
                            <div class="tamanho">Pequena</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['P'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Média</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['M'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Grande</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['G'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                    <div class="pizza-actions">
                        <button class="btn btn-add" data-pizza='<?php echo htmlspecialchars(json_encode($pizza), ENT_QUOTES, 'UTF-8'); ?>'>
                            <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                        </button>
                        <div class="observacoes">
                            <label for="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>">Observações:</label>
                            <textarea id="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>" placeholder="Ex: sem cebola, borda recheada, metade metade..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Especiais -->
            <h3 class="categoria-titulo" style="border-color: #7209B7;" data-categoria="especiais">
                <i class="fas fa-star"></i> Pizzas Especiais
            </h3>
            <div class="pizzas-grid" id="especiais">
                <?php foreach($pizzas['especiais'] as $index => $pizza): ?>
                <div class="pizza-card" data-categoria="especiais">
                    <div class="pizza-badge" style="background: <?php echo $pizza['cor']; ?>;">Especial</div>
                    <div class="pizza-header" style="border-bottom: 3px solid <?php echo $pizza['cor']; ?>;">
                        <h3 class="pizza-nome"><?php echo $pizza['nome']; ?></h3>
                    </div>
                    <div class="pizza-ingredientes">
                        <p><?php echo $pizza['ingredientes']; ?></p>
                    </div>
                    <div class="pizza-precos">
                        <div class="preco-tamanho">
                            <div class="tamanho">Pequena</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['P'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Média</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['M'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Grande</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['G'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                    <div class="pizza-actions">
                        <button class="btn btn-add" data-pizza='<?php echo htmlspecialchars(json_encode($pizza), ENT_QUOTES, 'UTF-8'); ?>'>
                            <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                        </button>
                        <div class="observacoes">
                            <label for="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>">Observações:</label>
                            <textarea id="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>" placeholder="Ex: sem cebola, borda recheada, metade metade..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Premium -->
            <h3 class="categoria-titulo" style="border-color: #577590;" data-categoria="premium">
                <i class="fas fa-crown"></i> Pizzas Premium
            </h3>
            <div class="pizzas-grid" id="premium">
                <?php foreach($pizzas['premium'] as $index => $pizza): ?>
                <div class="pizza-card" data-categoria="premium">
                    <div class="pizza-badge" style="background: <?php echo $pizza['cor']; ?>;">Premium</div>
                    <div class="pizza-header" style="border-bottom: 3px solid <?php echo $pizza['cor']; ?>;">
                        <h3 class="pizza-nome"><?php echo $pizza['nome']; ?></h3>
                    </div>
                    <div class="pizza-ingredientes">
                        <p><?php echo $pizza['ingredientes']; ?></p>
                    </div>
                    <div class="pizza-precos">
                        <div class="preco-tamanho">
                            <div class="tamanho">Pequena</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['P'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Média</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['M'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Grande</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['G'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                    <div class="pizza-actions">
                        <button class="btn btn-add" data-pizza='<?php echo htmlspecialchars(json_encode($pizza), ENT_QUOTES, 'UTF-8'); ?>'>
                            <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                        </button>
                        <div class="observacoes">
                            <label for="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>">Observações:</label>
                            <textarea id="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>" placeholder="Ex: sem cebola, borda recheada, metade metade..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Super Premium -->
            <h3 class="categoria-titulo" style="border-color: #F3722C;" data-categoria="super-premium">
                <i class="fas fa-gem"></i> Pizzas Super Premium
            </h3>
            <div class="pizzas-grid" id="super-premium">
                <?php foreach($pizzas['super-premium'] as $index => $pizza): ?>
                <div class="pizza-card" data-categoria="super-premium">
                    <div class="pizza-badge" style="background: <?php echo $pizza['cor']; ?>;">Super</div>
                    <div class="pizza-header" style="border-bottom: 3px solid <?php echo $pizza['cor']; ?>;">
                        <h3 class="pizza-nome"><?php echo $pizza['nome']; ?></h3>
                    </div>
                    <div class="pizza-ingredientes">
                        <p><?php echo $pizza['ingredientes']; ?></p>
                    </div>
                    <div class="pizza-precos">
                        <div class="preco-tamanho">
                            <div class="tamanho">Pequena</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['P'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Média</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['M'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Grande</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['G'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                    <div class="pizza-actions">
                        <button class="btn btn-add" data-pizza='<?php echo htmlspecialchars(json_encode($pizza), ENT_QUOTES, 'UTF-8'); ?>'>
                            <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                        </button>
                        <div class="observacoes">
                            <label for="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>">Observações:</label>
                            <textarea id="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>" placeholder="Ex: sem cebola, borda recheada, metade metade..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Exclusivas -->
            <h3 class="categoria-titulo" style="border-color: #7209B7;" data-categoria="exclusivas">
                <i class="fas fa-fire"></i> Pizzas Exclusivas
            </h3>
            <div class="pizzas-grid" id="exclusivas">
                <?php foreach($pizzas['exclusivas'] as $index => $pizza): ?>
                <div class="pizza-card" data-categoria="exclusivas">
                    <div class="pizza-badge" style="background: <?php echo $pizza['cor']; ?>;">Exclusiva</div>
                    <div class="pizza-header" style="border-bottom: 3px solid <?php echo $pizza['cor']; ?>;">
                        <h3 class="pizza-nome"><?php echo $pizza['nome']; ?></h3>
                    </div>
                    <div class="pizza-ingredientes">
                        <p><?php echo $pizza['ingredientes']; ?></p>
                    </div>
                    <div class="pizza-precos">
                        <div class="preco-tamanho">
                            <div class="tamanho">Pequena</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['P'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Média</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['M'], 2, ',', '.'); ?></div>
                        </div>
                        <div class="preco-tamanho">
                            <div class="tamanho">Grande</div>
                            <div class="preco">R$ <?php echo number_format($pizza['precos']['G'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                    <div class="pizza-actions">
                        <button class="btn btn-add" data-pizza='<?php echo htmlspecialchars(json_encode($pizza), ENT_QUOTES, 'UTF-8'); ?>'>
                            <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                        </button>
                        <div class="observacoes">
                            <label for="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>">Observações:</label>
                            <textarea id="obs-<?php echo strtolower(str_replace(' ', '-', $pizza['nome'])); ?>" placeholder="Ex: sem cebola, borda recheada, metade metade..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Extras -->
            <div class="extras-section">
                <h3 class="extras-title">Complementos & Bebidas</h3>
                
                <div class="extras-grid">
                    <!-- Bordas Recheadas -->
                    <div class="extra-card">
                        <i class="fas fa-cheese extra-icon" style="color: #F8961E;"></i>
                        <h4 class="extra-nome">Borda Recheada</h4>
                        <p class="extra-desc">Deixe sua pizza ainda mais especial com borda recheada!</p>
                        <?php foreach($bordas as $borda): ?>
                        <div class="extra-item">
                            <p><strong><?php echo $borda['nome']; ?></strong> - R$ <?php echo number_format($borda['preco'], 2, ',', '.'); ?></p>
                        </div>
                        <?php endforeach; ?>
                        <button class="btn-add-extra" data-tipo="borda" data-extras='<?php echo htmlspecialchars(json_encode($bordas), ENT_QUOTES, 'UTF-8'); ?>'>Adicionar Borda</button>
                    </div>
                    
                    <!-- Turbinar Pizza -->
                    <div class="extra-card">
                        <i class="fas fa-bolt extra-icon" style="color: #FFD166;"></i>
                        <h4 class="extra-nome">Turbinar Pizza</h4>
                        <p class="extra-desc">Adicione ingredientes extras à sua pizza por apenas:</p>
                        <div class="extra-preco">R$ 8,00</div>
                        <button class="btn-add-extra" data-tipo="turbinar">Turbinar Pizza</button>
                    </div>
                    
                    <!-- Refrigerantes -->
                    <div class="extra-card">
                        <i class="fas fa-wine-bottle extra-icon" style="color: #277DA1;"></i>
                        <h4 class="extra-nome">Refrigerantes</h4>
                        <p class="extra-desc">Acompanhe sua pizza com uma bebida gelada!</p>
                        <?php foreach($refrigerantes as $refri): ?>
                        <div class="extra-item">
                            <p><strong><?php echo $refri['nome']; ?></strong> - R$ <?php echo number_format($refri['preco'], 2, ',', '.'); ?></p>
                        </div>
                        <?php endforeach; ?>
                        <button class="btn-add-extra" data-tipo="refrigerante" data-extras='<?php echo htmlspecialchars(json_encode($refrigerantes), ENT_QUOTES, 'UTF-8'); ?>'>Adicionar Refri</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Resumo do Carrinho -->
    <div class="cart-summary" id="cartSummary">
        <div class="cart-info">
            <div class="cart-count" id="cartCount">0</div>
            <div class="cart-text">Itens no carrinho</div>
            <div class="cart-total" id="cartTotal">R$ 0,00</div>
        </div>
        <a href="pedido.php" class="btn-finalizar">Finalizar Pedido</a>
    </div>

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
        
        // Filtro de categorias
        const categoriaBtns = document.querySelectorAll('.categoria-btn');
        const pizzaCards = document.querySelectorAll('.pizza-card');
        const categoriaTitulos = document.querySelectorAll('.categoria-titulo');
        
        categoriaBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remover active de todos os botões
                categoriaBtns.forEach(b => b.classList.remove('active'));
                // Adicionar active ao botão clicado
                this.classList.add('active');
                
                const categoria = this.getAttribute('data-categoria');
                
                // Mostrar/ocultar pizzas
                pizzaCards.forEach(card => {
                    if (categoria === 'todos' || card.getAttribute('data-categoria') === categoria) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
                
                // Mostrar/ocultar títulos de categoria
                categoriaTitulos.forEach(titulo => {
                    if (categoria === 'todos' || titulo.getAttribute('data-categoria') === categoria) {
                        titulo.style.display = 'flex';
                    } else {
                        titulo.style.display = 'none';
                    }
                });
                
                // Rolar para a categoria
                if (categoria !== 'todos') {
                    const elemento = document.getElementById(categoria);
                    if (elemento) {
                        window.scrollTo({
                            top: elemento.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                } else {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Carrinho de compras
        let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
        
        // Atualizar resumo do carrinho
        function atualizarResumoCarrinho() {
            const totalItens = carrinho.reduce((total, item) => total + item.quantidade, 0);
            const totalValor = carrinho.reduce((total, item) => total + (item.preco * item.quantidade), 0);
            
            document.getElementById('cartCount').textContent = totalItens;
            document.getElementById('cartTotal').textContent = `R$ ${totalValor.toFixed(2).replace('.', ',')}`;
            
            const cartSummary = document.getElementById('cartSummary');
            if (totalItens > 0) {
                cartSummary.classList.add('active');
            } else {
                cartSummary.classList.remove('active');
            }
            
            // Salvar no localStorage
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
        }
        
        // Adicionar pizza ao carrinho
        document.querySelectorAll('.btn-add').forEach(button => {
            button.addEventListener('click', function() {
                const pizzaData = JSON.parse(this.getAttribute('data-pizza'));
                const pizzaCard = this.closest('.pizza-card');
                const observacao = pizzaCard.querySelector('textarea').value;
                const tamanho = 'G'; // Por padrão, tamanho grande
                
                // Encontrar o preço baseado no tamanho
                const preco = pizzaData.precos[tamanho] || pizzaData.precos['G'];
                
                // Adicionar ao carrinho
                carrinho.push({
                    id: Date.now() + Math.random(),
                    nome: pizzaData.nome,
                    ingredientes: pizzaData.ingredientes,
                    tamanho: tamanho,
                    preco: preco,
                    observacao: observacao,
                    quantidade: 1,
                    tipo: 'pizza'
                });
                
                // Limpar observação
                pizzaCard.querySelector('textarea').value = '';
                
                // Atualizar resumo
                atualizarResumoCarrinho();
                
                // Feedback visual
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Adicionado!';
                this.style.background = '#06D6A0';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                }, 2000);
                
                // Animar o carrinho
                cartSummary.classList.add('pulse');
                setTimeout(() => {
                    cartSummary.classList.remove('pulse');
                }, 500);
            });
        });
        
        // Adicionar extras ao carrinho
        document.querySelectorAll('.btn-add-extra').forEach(button => {
            button.addEventListener('click', function() {
                const tipo = this.getAttribute('data-tipo');
                
                if (tipo === 'borda' || tipo === 'refrigerante') {
                    // Criar modal para selecionar o tipo
                    const extras = JSON.parse(this.getAttribute('data-extras'));
                    let modalHTML = `<div class="modal-extras">
                        <div class="modal-content">
                            <h3>Selecione o ${tipo === 'borda' ? 'Tipo de Borda' : 'Refrigerante'}</h3>`;
                    
                    extras.forEach(extra => {
                        modalHTML += `
                            <div class="extra-option" data-nome="${extra.nome}" data-preco="${extra.preco}">
                                <i class="${extra.icone}" style="color: ${extra.cor};"></i>
                                <div>
                                    <strong>${extra.nome}</strong>
                                    <span>R$ ${extra.preco.toFixed(2).replace('.', ',')}</span>
                                </div>
                                <button class="btn-selecionar-extra">Selecionar</button>
                            </div>
                        `;
                    });
                    
                    modalHTML += `
                            <button class="btn-cancelar">Cancelar</button>
                        </div>
                    </div>`;
                    
                    // Adicionar modal ao body
                    document.body.insertAdjacentHTML('beforeend', modalHTML);
                    
                    // Adicionar estilos para o modal
                    const style = document.createElement('style');
                    style.textContent = `
                        .modal-extras {
                            position: fixed;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            background: rgba(0, 0, 0, 0.7);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            z-index: 2000;
                        }
                        .modal-content {
                            background: white;
                            padding: 30px;
                            border-radius: 20px;
                            max-width: 500px;
                            width: 90%;
                            max-height: 80vh;
                            overflow-y: auto;
                        }
                        .modal-content h3 {
                            font-family: 'Poppins', sans-serif;
                            color: var(--vermelho-pizza);
                            margin-bottom: 20px;
                            text-align: center;
                        }
                        .extra-option {
                            display: flex;
                            align-items: center;
                            gap: 15px;
                            padding: 15px;
                            border: 2px solid #eee;
                            border-radius: 10px;
                            margin-bottom: 15px;
                            transition: all 0.3s;
                        }
                        .extra-option:hover {
                            border-color: var(--laranja);
                        }
                        .extra-option i {
                            font-size: 30px;
                        }
                        .extra-option div {
                            flex: 1;
                        }
                        .extra-option span {
                            display: block;
                            color: var(--verde);
                            font-weight: 700;
                            margin-top: 5px;
                        }
                        .btn-selecionar-extra {
                            background: var(--gradiente-laranja);
                            color: white;
                            border: none;
                            padding: 8px 15px;
                            border-radius: 20px;
                            font-weight: 600;
                            cursor: pointer;
                        }
                        .btn-cancelar {
                            background: #eee;
                            color: #333;
                            border: none;
                            padding: 12px 25px;
                            border-radius: 20px;
                            font-weight: 600;
                            cursor: pointer;
                            width: 100%;
                            margin-top: 10px;
                        }
                    `;
                    document.head.appendChild(style);
                    
                    // Adicionar eventos aos botões do modal
                    document.querySelectorAll('.btn-selecionar-extra').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const extraOption = this.closest('.extra-option');
                            const nome = extraOption.getAttribute('data-nome');
                            const preco = parseFloat(extraOption.getAttribute('data-preco'));
                            
                            // Adicionar ao carrinho
                            carrinho.push({
                                id: Date.now() + Math.random(),
                                nome: nome,
                                preco: preco,
                                quantidade: 1,
                                tipo: tipo
                            });
                            
                            // Atualizar resumo
                            atualizarResumoCarrinho();
                            
                            // Remover modal
                            document.querySelector('.modal-extras').remove();
                            document.head.removeChild(style);
                            
                            // Feedback
                            alert(`${nome} adicionado ao carrinho!`);
                        });
                    });
                    
                    // Botão cancelar
                    document.querySelector('.btn-cancelar').addEventListener('click', function() {
                        document.querySelector('.modal-extras').remove();
                        document.head.removeChild(style);
                    });
                } else if (tipo === 'turbinar') {
                    // Adicionar turbinar pizza
                    carrinho.push({
                        id: Date.now() + Math.random(),
                        nome: 'Turbinar Pizza',
                        preco: 8,
                        quantidade: 1,
                        tipo: 'turbinar'
                    });
                    
                    // Atualizar resumo
                    atualizarResumoCarrinho();
                    
                    // Feedback
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-bolt"></i> Turbinada!';
                    this.style.background = '#FFD166';
                    this.style.color = '#000';
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.background = '';
                        this.style.color = '';
                    }, 2000);
                }
            });
        });
        
        // Inicializar resumo do carrinho
        atualizarResumoCarrinho();
        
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
        
        document.querySelectorAll('.pizza-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>