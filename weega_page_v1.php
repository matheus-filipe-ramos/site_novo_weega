<?php
/*
Template Name: Landing Page Weega
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weega Technologies</title>
    
    <?php wp_head(); ?>

    <style>
        /* Tema OCEANWP para ELEMENTOR/WP */
        html { font-size: 16px !important; }

        :root {
            --cor-fundo: #000000;
            --cor-destaque: #00A3A0; 
            --cor-card-bg: rgba(12, 42, 45, 0.29); 
            --cor-card-borda: rgba(21, 77, 82, 0.29); 
            --texto-claro: #FFFFFF;
            --texto-paragrafo: #A0AAB2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--cor-fundo);
            color: var(--texto-claro);
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 10%;
            position: relative;
            z-index: 10;
        }
        .logo-header { width: 150px; }
        nav ul { display: flex; gap: 40px; list-style: none; }
        nav a {
            color: var(--texto-claro);
            text-decoration: none;
            font-size: 1.25rem; 
            font-weight: 600;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        nav a:hover { color: var(--cor-destaque); }

        /* Seção hero (grid) */
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            padding: 0 0 50px 0;
            width: 100%;
            position: relative;
        }
        
        .hero-central-block {
            display: flex;
            justify-content: center; 
            align-items: center;
            width: 100%; 
            max-width: 1750px; 
            margin: 0 auto; 
            gap: 210px; 
            position: relative;
            z-index: 2;
        }
        
        .hero-content {
            width: 810px; 
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .impact-text {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.25rem; 
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .impact-text img { width: 22px; }
        
        .impact-text span {
            background: linear-gradient(to right, #3fb9bf, #30a3dc);
            -webkit-background-clip: text; 
            background-clip: text; 
            -webkit-text-fill-color: transparent; 
            color: transparent; 
            display: inline-block;
            padding-bottom: 3px; 
        }
        
        /* Título principal */
        .hero-title { 
            display: flex;
            flex-direction: column; 
            margin: 0;
            width: 100%;
        }
        
        .hero-title .line1 {
            font-size: 8.8rem; 
            line-height: 0.95; 
            font-weight: 800; 
            letter-spacing: 0px; 
            color: var(--texto-claro);
        }

        .hero-title .line2 {
            font-size: 8.8rem; 
            line-height: 0.95; 
            font-weight: 800; 
            letter-spacing: -3.5px; 
            color: var(--texto-claro);
        }
        
        /* Subtítulo */
        .hero-title .line3 { 
            font-weight: 600; 
            font-size: 3.45rem; 
            letter-spacing: 4px; 
            display: block;
            margin-top: 10px; 
            padding-bottom: 10px; 
            white-space: nowrap; 
            background: linear-gradient(to right, #30a3dc, #3fb9bf); 
            -webkit-background-clip: text;
            background-clip: text; 
            -webkit-text-fill-color: transparent;
            color: transparent; 
        }
        
        /* Texto lateral (parag.) */
        .hero-paragraph {
            color: var(--texto-paragrafo);
            font-size: 1.25rem; 
            line-height: 1.6;
            font-weight: 300;
            margin-top: 15px;
            text-align: justify; 
            width: 100%;
        }

        /* Grid de 9 botoes do inicio */
        .hero-visuals { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-shrink: 0;
            position: relative; 
        }
        
        .hero-visuals::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px; 
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(48, 163, 220, 0.32) 0%, rgba(0, 0, 0, 0) 70%);
            z-index: -1; 
            pointer-events: none;
        }
        
        .buttons-grid-container {
            background: transparent; 
            padding: 0; 
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .buttons-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px; 
        }
        
        .grid-btn {
            width: 110px; 
            height: 110px;
            cursor: pointer; 
            transition: transform 0.3s ease;
            border-radius: 20px;
            overflow: hidden;
            background-color: var(--cor-card-bg); 
            border: 1px solid var(--cor-card-borda); 
        }
        
        .grid-btn img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            opacity: 0.5; 
        }
        
        .grid-btn:hover { transform: translateY(-5px); }

        /* Sobre a Weega (provavelmente mude para missao, visao e valores) */
        .sobre-weega {
            padding: 100px 10% 100px 10%;
            display: flex;
            align-items: center;
            justify-content: center; 
            gap: 40px; 
            background-color: var(--cor-fundo); 
        }
        
        .ai-image-container {
            width: 45%; 
            display: flex;
            justify-content: flex-end; 
        }
        
        .ai-background {
            width: 100%;
            max-width: 800px; 
            opacity: 1; 
            -webkit-mask-image: radial-gradient(circle at center, rgba(0,0,0,1) 20%, rgba(0,0,0,0) 100%);
            mask-image: radial-gradient(circle at center, rgba(0,0,0,1) 20%, rgba(0,0,0,0) 100%);
        }

        .sobre-content {
            width: 50%; 
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .sobre-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .sobre-header img {
            width: 40px;
            height: 40px;
            border-radius: 25%;
            object-fit: cover;
        }
        .sobre-header h2 { 
            color: var(--cor-destaque); 
            font-weight: 400; 
            font-size: 1.5rem; 
            letter-spacing: 1px; 
            text-transform: uppercase;
        }
        
        .sobre-content p { 
            color: var(--texto-claro); 
            line-height: 1.8; 
            font-size: 1.25rem; 
            margin-bottom: 20px; 
            font-weight: 300; 
            text-align: justify; 
            hyphens: auto; 
            -webkit-hyphens: auto;
        }

        /* Dados da Weega */
        .sobre-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px 20px;
            margin-top: 50px;
            text-align: left;
        }
        .stat-item p { 
            color: var(--cor-destaque); 
            font-size: 1.25rem !important; 
            letter-spacing: 1px; 
            text-transform: uppercase; 
            font-weight: 700 !important;
            margin-bottom: 5px !important;
        }
        .stat-item h3 { 
            font-size: 3.5rem;
            color: var(--texto-claro); 
            font-weight: 700; 
            margin: 0; 
            line-height: 1;
        }

        /* Solucoes */
        .solucoes-section { 
            padding: 120px 10%; 
        }
        
        .section-title { 
            text-align: center; 
            color: var(--cor-destaque); 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            margin-bottom: 80px; 
            font-weight: 400; 
            font-size: 1.5rem;
        }
        
        .solucoes-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 130px 230px; 
        }
        
        .card-solucao {
            display: flex;
            flex-direction: column;
            gap: 15px; 
            align-items: flex-start; 
        }
        
        .card-solucao:nth-child(7) {
            grid-column: 2 / 3;
        }
        
        .icon-card {
            width: 85px; 
            height: 85px;
            background-color: var(--cor-card-bg);
            border: 1px solid var(--cor-card-borda); 
            border-radius: 16px; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            overflow: hidden;
            padding: 0; 
        }
        
        .icon-card img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            opacity: 0.5; 
        }
        
        .card-solucao h4 { 
            font-size: 1.25rem; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            color: var(--texto-claro);
            margin-top: 5px;
            text-align: left; 
        }
        
        .card-solucao p { 
            color: var(--texto-claro); 
            font-size: 1.25rem; 
            line-height: 1.6; 
            font-weight: 300;
            text-align: left; 
        }

        /* Clientes da Weega. Nao sei se vamos deixar */
        .clientes-section { 
            padding: 120px 10%; 
            background-color: var(--cor-fundo); 
            text-align: center; 
        }
        
        .logos-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 50px 70px; 
            max-width: 1600px; 
            margin: 0 auto;
        }
        
        .logos-grid img { 
            width: 160px; 
            height: 80px; 
            object-fit: contain; 
            filter: grayscale(100%); 
            opacity: 0.5; 
            display: block; 
            flex-shrink: 0; 
        }

        /* Contato geral */
        .contacto-section {
            display: flex;
            flex-direction: column;
            padding: 120px 10% 150px 10%; 
            background-color: var(--cor-fundo); 
            position: relative;
        }
        
        .contacto-container {
            display: flex;
            gap: 60px;
            width: 100%;
            max-width: 1350px;
            margin: 0 auto;
        }

        .contacto-info { 
            width: 50%; 
            position: relative;
        }
        
        .contacto-info::before {
            content: '';
            position: absolute;
            top: 40%;
            left: 10%;
            transform: translate(-50%, -50%);
            width: 500px; 
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(48, 163, 220, 0.32) 0%, rgba(0, 0, 0, 0) 70%);
            z-index: 0; 
            pointer-events: none;
        }

        .contacto-info > * {
            position: relative;
            z-index: 1; 
        }

        .contacto-info h2 { 
            font-size: 3.2rem; 
            font-weight: 700; 
            margin-bottom: 25px; 
            line-height: 1.2; 
            color: var(--texto-claro);
            letter-spacing: -1px;
        }
        
        .contacto-info p.desc { 
            color: var(--texto-paragrafo); 
            margin-bottom: 60px; 
            font-size: 1.25rem; 
            line-height: 1.6; 
            max-width: 90%;
        }
        
        .info-item { 
            display: flex; 
            align-items: flex-start; 
            gap: 25px; 
            margin-bottom: 40px; 
        }
        
        .info-item img { 
            width: 35px; 
            object-fit: contain;
            margin-top: 5px; 
        }
        
        .info-item div span { 
            display: block; 
            color: var(--texto-claro); 
            font-size: 1.25rem; 
            text-transform: uppercase; 
            margin-bottom: 5px; 
            font-weight: 700;
        }
        
        .info-item div p {
            color: var(--texto-paragrafo);
            font-size: 1.25rem; 
            line-height: 1.5;
        }

        /* CONTAINER DO CONTACT FORM 7 BLINDADO */
        .contacto-form-container {
            width: 50%;
            background-color: rgba(9, 30, 32, 0.6); 
            border: 1px solid var(--cor-card-borda);
            border-radius: 12px;
            padding: 40px;
            z-index: 1;
        }

        .contacto-form-container p { margin: 0 !important; padding: 0 !important; }
        .contacto-form-container br { display: none !important; }
        .wpcf7 { margin: 0; width: 100%; }
        .wpcf7-form-control-wrap { display: block; width: 100%; }

        /* Imputs do form (Nome, Email, Empresa) */
        .weega-input {
            width: 100% !important;
            background-color: rgba(27, 196, 198, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 8px !important;
            padding: 18px 20px !important;
            color: #FFFFFF !important;
            font-family: inherit !important;
            font-size: 1.25rem !important; 
            font-weight: 600 !important;
            margin-bottom: 20px !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .weega-input:-webkit-autofill,
        .weega-input:-webkit-autofill:hover, 
        .weega-input:-webkit-autofill:focus, 
        .weega-input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px rgba(27, 196, 198, 0.2) inset !important;
            -webkit-text-fill-color: #FFFFFF !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .weega-input::placeholder {
            color: #FFFFFF !important;
            font-weight: 600 !important;
            opacity: 1 !important;
        }

        /* Caixa da Mensagem */
        .weega-textarea-box {
            background-color: rgba(27, 196, 198, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 8px !important;
            padding: 18px 20px !important;
            position: relative !important;
            margin-bottom: 25px !important;
            display: flex !important;
            flex-direction: column !important;
        }
        
        .w-title { 
            display: block !important; 
            color: #FFFFFF !important; 
            font-size: 1.25rem !important; 
            font-weight: 700 !important; 
            margin-bottom: 10px !important; 
        }
        
        .weega-textarea {
            width: 100% !important;
            background: transparent !important;
            border: none !important;
            color: #FFFFFF !important;
            font-family: inherit !important;
            font-size: 1.25rem !important; 
            resize: none !important;
            min-height: 120px !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .weega-textarea:focus {
            outline: none !important;
            background: transparent !important;
        }
        .weega-textarea::placeholder {
            color: #FFFFFF !important;
            opacity: 0.7 !important;
            font-weight: 300 !important;
        }

        /* Botao enviar do form */
        .weega-btn {
            background: linear-gradient(to right, #1bc4c6, #09a7ef) !important;
            color: #FFFFFF !important;
            border: none !important;
            padding: 18px !important;
            border-radius: 8px !important;
            font-weight: 700 !important;
            font-size: 1.25rem !important; 
            cursor: pointer !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 12px !important;
            text-transform: uppercase !important;
            width: 100% !important;
            transition: all 0.2s ease-in-out !important;
            box-shadow: none !important;
            margin-top: 10px !important;
        }
        
        .weega-btn:hover { 
            background: linear-gradient(to right, #15a8aa, #0790ce) !important; 
        }
        
        .weega-btn:active { 
            background: linear-gradient(to right, #108a8c, #0675a8) !important; 
            transform: scale(0.98) !important;
        }
        
        .weega-btn img { 
            width: 22px !important; 
            margin: 0 !important; 
            filter: brightness(0) invert(1) !important; 
        }

        /* Respostas do formulario (CF7) */
        span.wpcf7-not-valid-tip { font-size: 1.25rem !important; color: #ff6b6b !important; margin-top: 5px !important; display: block !important; }
        div.wpcf7-response-output { 
            margin: 15px 0 0 0 !important; 
            border-radius: 8px !important; 
            border-color: var(--cor-destaque) !important; 
            color: var(--texto-claro) !important; 
            font-size: 1.25rem !important; 
            padding: 15px !important; 
            background-color: rgba(0,0,0,0.5) !important; 
        }

        /* FOOTER */
        .main-footer {
            background-color: var(--cor-fundo);
            padding: 0 10% 100px 10%;
        }

        .footer-line {
            width: 100%;
            max-width: 1350px;
            height: 3px;
            background-color: #00b4d8; 
            margin: 0 auto 60px auto;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 50px;
            max-width: 1350px;
            margin: 0 auto;
        }

        .footer-col {
            flex: 1;
        }

        .brand-col {
            max-width: 450px;
        }

        .footer-logo {
            width: 180px;
            margin-bottom: 25px;
        }

        .brand-col p {
            color: var(--texto-claro);
            font-size: 1.25rem; 
            line-height: 1.6;
            font-weight: 300;
        }

        .links-col h4 {
            color: var(--texto-claro);
            font-size: 1.25rem; 
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .links-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .links-col a {
            color: var(--texto-claro);
            text-decoration: none;
            font-size: 1.25rem; 
            font-weight: 300;
            transition: color 0.3s;
        }

        .links-col a:hover {
            color: var(--cor-destaque);
        }

        .social-col {
            display: flex;
            flex-direction: column;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            margin-left: 10px; 
        }

        .social-icons img {
            width: 35px; 
            height: 35px;
            object-fit: contain;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .social-icons img:hover {
            transform: translateY(-3px);
        }

        /* BOTAO WHATSAPP FLUTUANTE */
        .weega-whatsapp-float {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 60px;
            height: 60px;
            background-color: #2cc143;
            color: #FFFFFF;
            border-radius: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            z-index: 1000;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .weega-whatsapp-float:hover {
            transform: scale(1.1);
            background-color: #1a7f29;
        }

        .weega-whatsapp-float svg {
            width: 35px;
            height: 35px;
            fill: #FFFFFF;
        }
    </style>
</head>
<body <?php body_class(); ?>>

    <header>
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Logo Weega.png" alt="Weega Technologies">
        <nav>
            <ul>
                <li><a href="#solucoes">Soluções</a></li>
                <li><a href="#weega-tech">Weega Tech</a></li>
                <li><a href="#contacto">Contato</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-section">
        <div class="hero-central-block">
            <div class="hero-content">
                <div class="impact-text">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Target%20icon.png" alt="Alvo">
                    <span>Ideias viram tecnologia e, tecnologia vira <strong>IMPACTO.</strong></span>
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Target%20icon.png" alt="Alvo">
                </div>
                <h1 class="hero-title">
                    <span class="line1">Transforme</span>
                    <span class="line2">seu negócio</span>
                    <span class="line3">com soluções inteligentes</span>
                </h1>
                <p class="hero-paragraph">
                    Ao investir em tecnologia, sua instituição acompanha a evolução do mercado, constrói um ambiente mais eficiente, seguro e centrado nas pessoas. Soluções inovadoras favorecem uma abordagem mais humanizada, colocando sua empresa no centro das decisões, com experiências personalizadas e maior transparência nas informações.
                </p>
            </div>
            
            <div class="hero-visuals">
                <div class="buttons-grid-container">
                    <div class="buttons-grid">
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/1%20weega.png" alt="Weega"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/2%20FD.png" alt="FD"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/3%20MT.png" alt="MT"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/4%20Dados.png" alt="Dados"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/5%20Grafico.png" alt="Gráfico"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/6%20Seguranca.png" alt="Segurança"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/7%20Novo.png" alt="Novo"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/8%20Cloud.png" alt="Cloud"></div>
                        <div class="grid-btn"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/9%20Phone.png" alt="Phone"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="weega-tech" class="sobre-weega">
        <div class="ai-image-container">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/artificial-intelligence-head_T.png" alt="Inteligência Artificial" class="ai-background">
        </div>

        <div class="sobre-content">
            <div class="sobre-header">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/1%20weega.png" alt="Ícone Weega">
                <h2>Sobre a WEEGA TECHNOLOGIES</h2>
            </div>
            <p>Somos o resultado da união de duas empresas inovadoras — a CONSEILLER IT&Kea e a WEEGA IT&P — que compartilham o mesmo propósito: transformar negócios em histórias de sucesso.</p>
            <p>Estamos em constante evolução, sempre buscando crescer e inovar em todas as frentes em que atuamos. Desenvolvemos soluções criativas e eficientes, combinando conhecimento científico, tecnologias avançadas e práticas consolidadas do mercado.</p>
            <p>Nosso foco é entregar valor real, de forma inteligente e consistente. Contamos com equipes multidisciplinares, experientes e preparadas, que atuam de forma flexível, seja de maneira independente ou integradas aos times dos nossos clientes e parceiros. Tudo isso com um objetivo claro, gerar mais eficiência, productivity e resultados, sempre com compromisso e confiança.</p>
            
            <div class="sobre-stats">
                <div class="stat-item">
                    <p>CLIENTES</p>
                    <h3>34 +</h3>
                </div>
                <div class="stat-item">
                    <p>PROJETOS</p>
                    <h3>804 +</h3>
                </div>
                <div class="stat-item">
                    <p>EXPERIÊNCIA</p>
                    <h3>20 +</h3>
                </div>
                <div class="stat-item">
                    <p>SATISFAÇÃO</p>
                    <h3>97 %</h3>
                </div>
            </div>
        </div>
    </section>

    <section id="solucoes" class="solucoes-section">
        <h2 class="section-title">PRINCIPAIS SOLUÇÕES</h2>
        <div class="solucoes-grid">
            
            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/2%20FD.png" alt="Faturamento Digital"></div>
                <h4>FATURAMENTO DIGITAL</h4>
                <p>O Faturamento Digital da Weega Technologies transforma como sua instituição gerencia receitas, através de consultoria especializada e automação com Yantra BOT — trazendo mais controle, inteligência, resultados consistentes, com garantia de melhorias no ciclo de receita.</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/3%20MT.png" alt="Migração Tasy"></div>
                <h4>MIGRAÇÃO TASY</h4>
                <p>Migrar seu ERP TASY para Html 5 não é apenas uma atualização técnica — é uma decisão estratégica para garantir sustentabilidade e crescimento da sua instituição e, a Weega Technologies está pronta para apoiar desde a negociação até a implantação com suporte continuado</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/4%20Dados.png" alt="BSA"></div>
                <h4>BUSSINESS START ANALYSIS – BSA</h4>
                <p>A Weega Technologies desenvolveu o BSA – Business Starter Analysis, uma solução criada especialmente para o setor de saúde, com conjuntos de dados prontos e focados em transformar informações em decisões estratégicas de forma segura, com respostas rápidas para decisões assertivas.</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/5%20Grafico.png" alt="BDA"></div>
                <h4>BUSSINESS DATA ANALYSIS – BDA</h4>
                <p>Com o BDA – Bussiness Data Analysis da Weega Technologies, sua instituição passa a observar o negócio com mais clareza. A equipe de especialistas dedicada a entender seu negócio, extrai, organiza e analisa dados diretamente dos seus sistemas, para desenvolver soluções sob medida.</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/6%20Seguranca.png" alt="Assessment"></div>
                <h4>ASSESSEMENT DE INFRAESTRUTURA</h4>
                <p>O Assessment de Infraestrutura é uma avaliação do seu ambiente tecnológico, que identifica riscos e oportunidades de melhoria. O diagnóstico completo e a tomada de ações práticas identificadas, pode otimizar recursos, reduzir custos, aumentar a performance e a eficiência da operação.</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/7%20Novo.png" alt="Compliance"></div>
                <h4>GIS | COMPLIANCE</h4>
                <p>A aplicação estratégica da tecnologia na gestão hospitalar proporciona eficiência, agilidade e segurança nos processos, além de contribuir para o controle de custos e a redução de riscos operacionais. Com sólida experiência no setor, a Weega Technologies alia conhecimento especializado a metodologias estruturadas.</p>
            </div>

            <div class="card-solucao">
                <div class="icon-card"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/8%20Cloud.png" alt="Infraestrutura de TI"></div>
                <h4>INFRAESTRUTURA DE TI</h4>
                <p>Investir em infraestrutura de TI exige planejamento, por isso, a equipe especializada da Weega Technologies faz toda a diferença. Com o uso de ferramentas adequadas e bem integradas garante mais eficiência na operação e consegue alcançar os objetivos da sua empresa com segurança e desempenho.</p>
            </div>

        </div>
    </section>

    <section class="clientes-section">
        <h2 class="section-title">CLIENTES</h2>
        <div class="logos-grid">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/balaroti.png" alt="Balaroti">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/Check%20Up%20Hospitais.png" alt="Check Up Hospitais">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/CIONC.png" alt="CIONC">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/doctoralia.png" alt="Doctoralia">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/eco%20cancer.png" alt="Eco Cancer">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/famac.png" alt="Famac">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/fep.png" alt="FEP">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/ICTR.png" alt="ICTR">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/IOC.png" alt="IOC">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/iop.png" alt="IOP">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/magius.png" alt="Magius">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/mater.png" alt="Mater">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/mitra.png" alt="Mitra">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/ONE%20CARE.png" alt="One Care">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/POLIPB.png" alt="Polipb">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/POLIS.png" alt="Polis">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/prime.png" alt="Prime">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/provincia.png" alt="Província">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/rohden.png" alt="Rohden">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/san%20julian.png" alt="San Julian">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/santa%20clara.png" alt="Santa Clara">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/saude%20pinhais.png" alt="Saúde Pinhais">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/SCMPG.png" alt="SCMPG">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/terra%20rica.png" alt="Terra Rica">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/UNIMED%20CURITIBA.png" alt="Unimed Curitiba">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/UNIMED%20PALMAS.png" alt="Unimed Palmas">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/logo%20clientes/UNIMED%20PG.png" alt="Unimed PG">
        </div>
    </section>

    <section id="contacto" class="contacto-section">
        <h2 class="section-title">ENTRE EM CONTATO</h2>
        
        <div class="contacto-container">
            <div class="contacto-info">
                <h2>Vamos conversar e evoluir<br>juntos o seu negócio?</h2>
                <p class="desc">Descubra como nossas soluções podem apoiar sua instituição na<br>conquista dos seus objetivos. Nossa equipe está preparada para<br>transformar suas ideias em resultados concretos.</p>
                
                <div class="info-item">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Telefone.png" alt="Telefone">
                    <div>
                        <span>TELEFONE</span>
                        <p>(41) 3014-6541 | 3319-6797</p>
                    </div>
                </div>
                <div class="info-item">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Email.png" alt="E-mail">
                    <div>
                        <span>E-MAIL</span>
                        <p>contato@weega.com.br</p>
                    </div>
                </div>
                <div class="info-item">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Endereco.png" alt="Endereço">
                    <div>
                        <span>Endereço</span>
                        <p>Rua Visconde de Nacar, 865 – conj. 801<br>Centro – Curitiba – PR – CEP 80410-201</p>
                    </div>
                </div>
            </div>
            
            <div class="contacto-form-container">
                <?php echo do_shortcode('[contact-form-7 id="c69f754" title="Contato novo site"]'); ?>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="footer-line"></div>
        <div class="footer-content">
            <div class="footer-col brand-col">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/Logo%20Weega.png" alt="Weega Technologies" class="footer-logo">
                <p>A Weega Technologies acredita que o ambiente no qual habitamos é fundamental à nossa existências, por isso, estar em harmonia e equilíbrio com o universo que nos cerca, só nos beneficia e nos fortalece.</p>
            </div>
            
            <div class="footer-col links-col">
                <h4>SOLUÇÕES</h4>
                <ul>
                    <li><a href="#">FATURAMENTO DIGITAL</a></li>
                    <li><a href="#">MIGRAÇÃO TASY</a></li>
                    <li><a href="#">BUSSINESS START ANALYSIS - BSA</a></li>
                    <li><a href="#">BUSSINESS DATA ANALYSIS - BDA</a></li>
                    <li><a href="#">ASSESSEMENT DE INFRAESTRUTURA</a></li>
                    <li><a href="#">GIS | COMPLIANCE</a></li>
                    <li><a href="#">INFRAESTRUTURA DE TI</a></li>
                </ul>
            </div>
            
            <div class="footer-col links-col social-col">
                <h4>WEEGA TECHNOLOGIES</h4>
                <ul>
                    <li><a href="#">Sobre a Weega Technologies</a></li>
                    <li><a href="#contacto">Entre em contato</a></li>
                </ul>
                
                <div class="social-icons">
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/instagram.png" alt="Instagram"></a>
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/weega-assets/linkedin.png" alt="LinkedIn"></a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/554130146541?text=Olá!%20Gostaria%20de%20falar%20com%20um%20consultor%20da%20Weega%20Tech." class="weega-whatsapp-float" target="_blank" rel="noopener noreferrer">
        <svg class="whatsapp-icon" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3 18.6-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-5.5-2.8-23.4-8.6-44.6-27.6-16.5-14.7-27.6-32.8-30.8-38.3-3.2-5.5-.3-8.6 2.4-11.3 2.5-2.5 5.5-6.5 8.3-9.8 2.8-3.3 3.7-5.6 5.5-9.3 1.9-3.7.9-6.9-.5-9.8-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 13.2 5.7 23.6 9.2 31.6 11.8 13.3 4.2 25.4 3.6 35 2.2 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
        </svg>
    </a>
    
    <?php wp_footer(); ?>
</body>
</html>