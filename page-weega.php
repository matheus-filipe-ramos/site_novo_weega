<?php
/**
 * Template Name: Página Weega Technologies
 * Description: Template personalizado da landing page Weega Technologies.
 */
?>
<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Weega Technologies</title>


<style>

/* BLINDAGEM GERAL */

html { font-size: 16px !important; }



:root {

--cor-fundo: #000000;

--cor-destaque: #00A3A0;

--cor-card-bg: rgba(12, 42, 45, 0.29);

--cor-card-borda: rgba(21, 77, 82, 0.29);

--texto-claro: #FFFFFF;

--texto-paragrafo: #A0AAB2;

--container-width: 1450px;

--container-padding: 40px;

--floating-btn-size: 50px;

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



/* CONTAINER PADRÃO */

.weega-container {

width: 100%;

max-width: var(--container-width);

margin: 0 auto;

padding: 0 var(--container-padding);

}



/* HEADER */

header {

padding: 30px 0;

position: relative;

z-index: 10;

}



.header-container {

display: flex;

justify-content: space-between;

align-items: center;

}

.logo-header { width: 150px; }

nav ul { display: flex; gap: 40px; list-style: none; }

nav a {

color: var(--texto-claro);

text-decoration: none;

font-size: 1rem;

font-weight: 600;

text-transform: uppercase;

transition: color 0.3s;

}

nav a:hover { color: var(--cor-destaque); }



/* HERO SECTION */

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

justify-content: space-between;

align-items: center;

width: 100%;

max-width: var(--container-width);

margin: 0 auto;

gap: 120px;

position: relative;

z-index: 2;

}


.hero-content {

width: 100%;

max-width: 860px;

flex: 1 1 auto;

display: flex;

flex-direction: column;

align-items: flex-start;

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


/* TÍTULO PRINCIPAL */

.hero-title {

display: flex;

flex-direction: column;

margin: 0;

width: 100%;

}


.hero-title .line1 {

font-size: 9.3rem;

line-height: 0.95;

font-weight: 800;

letter-spacing: 0px;

color: var(--texto-claro);

}



.hero-title .line2 {

font-size: 9.1rem;

line-height: 0.95;

font-weight: 800;

letter-spacing: -3.5px;

color: var(--texto-claro);

}


/* SUBTÍTULO */

.hero-title .line3 {

font-weight: 600;

font-size: 3.45rem;

letter-spacing: 5px;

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


/* PARÁGRAFO */

.hero-paragraph {

color: var(--texto-paragrafo);

font-size: 1rem;

line-height: 1.6;

font-weight: 300;

margin-top: 15px;

text-align: justify;

width: 96%;

}



/* GRID BOTOES HERO */

.hero-visuals {

display: flex;

justify-content: center;

align-items: center;

flex-shrink: 0;

margin-left: auto;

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



/* SOBRE A WEEGA */

.sobre-weega {

padding: 100px 0 100px 0;

background-color: var(--cor-fundo);

}



.sobre-weega-inner {

display: flex;

align-items: flex-start;

justify-content: center;

gap: 40px;

}


.ai-image-container {

width: 55%;

display: flex;

justify-content: flex-end;

align-items: flex-start;

position: relative;

}


.ai-background {
    width: 120%;              /* aumenta o tamanho base */
    max-width: 900px;         /* limite para não explodir em telas grandes */
    opacity: 1;

    transform: scale(1.3);    /* zoom real */
    transform-origin: center top; /* importante para não “descer” */

    -webkit-mask-image: radial-gradient(
        circle at center,
        rgba(0,0,0,1) 20%,
        rgba(0,0,0,0) 100%
    );
    mask-image: radial-gradient(
        circle at center,
        rgba(0,0,0,1) 20%,
        rgba(0,0,0,0) 100%
    );
}



.sobre-content {

width: 45%;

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

font-size: 1rem;

margin-bottom: 20px;

font-weight: 300;

text-align: justify;

hyphens: none;

-webkit-hyphens: none;

-ms-hyphens: none;

word-break: normal;

overflow-wrap: normal;

}



.sobre-content strong {

font-weight: 700;

}



/* ESTATISTICAS */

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



/* SOLUÇÕES */

.solucoes-section {

padding: 120px 0;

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

gap: 130px 150px; /* Reduzi um pouco o gap para os 8 cards fluírem bem */

}


.card-solucao {

display: flex;

flex-direction: column;

gap: 15px;

align-items: flex-start;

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

font-size: 1rem;

line-height: 1.6;

font-weight: 300;

text-align: left;

}



/* CLIENTES */

.clientes-section {

padding: 120px 0;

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



/* CONTATO GERAL */

.contacto-section {

display: flex;

flex-direction: column;

padding: 120px 0 150px 0;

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

font-size: 1rem;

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

font-size: 1rem;

text-transform: uppercase;

margin-bottom: 5px;

font-weight: 700;

}


.info-item div p {

color: var(--texto-paragrafo);

font-size: 1rem;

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



/* INPUTS (Nome, Email, Empresa) */

.weega-input {

width: 100% !important;

background-color: rgba(27, 196, 198, 0.2) !important;

border: 1px solid rgba(255, 255, 255, 0.05) !important;

border-radius: 8px !important;

padding: 18px 20px !important;

color: #FFFFFF !important;

font-family: inherit !important;

font-size: 1rem !important;

font-weight: 600 !important;

margin-bottom: 20px !important;

box-shadow: none !important;

outline: none !important;

}



.weega-input::placeholder {

color: #FFFFFF !important;

font-weight: 600 !important;

opacity: 1 !important;

}



/* TEXTAREA (Caixa da Mensagem) */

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

font-size: 1rem !important;

font-weight: 700 !important;

margin-bottom: 10px !important;

}


.weega-textarea {

width: 100% !important;

background: transparent !important;

border: none !important;

color: #FFFFFF !important;

font-family: inherit !important;

font-size: 1rem !important;

resize: none !important;

min-height: 120px !important;

padding: 0 !important;

margin: 0 !important;

box-shadow: none !important;

outline: none !important;

}

.char-counter {
    text-align: right;
    font-size: 0.85rem;
    color: #A0AAB2;
    margin-top: 5px;
}

.weega-textarea:focus {

outline: none !important;

}

.weega-textarea::placeholder {

color: #FFFFFF !important;

opacity: 0.7 !important;

font-weight: 300 !important;

}



/* BOTÃO ENVIAR */

.weega-btn {

background: linear-gradient(to right, #1bc4c6, #09a7ef) !important;

color: #FFFFFF !important;

border: none !important;

padding: 18px !important;

border-radius: 8px !important;

font-weight: 700 !important;

font-size: 1rem !important;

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


.weega-btn img {

width: 22px !important;

margin: 0 !important;

filter: brightness(0) invert(1) !important;

}



/* FOOTER */

.main-footer {

background-color: var(--cor-fundo);

padding: 0 0 100px 0;

}



.footer-line {

width: 100%;

height: 3px;

background-color: #00b4d8;

margin: 0 0 60px 0;

}



.footer-content {

display: flex;

justify-content: space-between;

align-items: flex-start;

gap: 180px;

width: 100%;

}



.footer-col {

min-width: 0;

text-align: left;

}



.footer-content .footer-col:nth-child(1) {

width: 360px;

flex: 0 0 360px;

}



.footer-content .footer-col:nth-child(2) {

width: 310px;

flex: 0 0 310px;

}



.footer-content .footer-col:nth-child(3) {

width: 310px;

flex: 0 0 310px;

}



.brand-col {

max-width: none;

}



.footer-logo {

width: 180px;

margin-bottom: 25px;

}



.brand-col p {

color: var(--texto-claro);

font-size: 1rem;

line-height: 1.6;

font-weight: 300;

}



.links-col h4 {

color: var(--texto-claro);

font-size: 1rem;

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

font-size: 1rem;

font-weight: 300;

transition: color 0.3s;

}



.links-col a:hover {

color: var(--cor-destaque);

}



.social-col {

display: flex;

flex-direction: column;

align-items: flex-start;

text-align: left;

}



.social-icons {

display: flex;

gap: 15px;

margin-top: 40px;

margin-left: 10px;

justify-content: flex-start;

}



.social-icons img {

width: 35px;

height: 35px;

object-fit: contain;

cursor: pointer;

transition: transform 0.3s;

}



/* BOTAO WHATSAPP FLUTUANTE */

.weega-whatsapp-float {

position: fixed;

bottom: 90px;

right: calc((100vw - var(--container-width)) / 2 - 70px);;

width: var(--floating-btn-size);

height: var(--floating-btn-size);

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

transition: 0.2s ease;

background-color: #1a7f29;

}



.weega-whatsapp-float svg {

width: 22px;

height: 22px;

fill: #FFFFFF;

}

.weega-whatsapp-float img,
#backToTop svg {
    width: 22px;
    height: 22px;
}


/* AJUSTE FINAL DO RODAPÉ - DISTRIBUIÇÃO IGUAL AO TEMPLATE */
.main-footer > .weega-container {

max-width: 1450px;

padding-left: 80px;

padding-right: 80px;

}

.main-footer .footer-content {

display: flex !important;

justify-content: space-between !important;

align-items: flex-start !important;

width: 100% !important;

gap: 180px !important;

}

.main-footer .footer-content .footer-col:nth-child(1) {

width: 360px !important;

flex: 0 0 360px !important;

}

.main-footer .footer-content .footer-col:nth-child(2) {

width: 310px !important;

flex: 0 0 310px !important;

}

.main-footer .footer-content .footer-col:nth-child(3) {

width: 310px !important;

flex: 0 0 310px !important;

}

.main-footer .footer-col,
.main-footer .links-col,
.main-footer .social-col {

text-align: left !important;

align-items: flex-start !important;

}

.main-footer .links-col ul {

align-items: flex-start !important;

text-align: left !important;

}

.main-footer .social-icons {

justify-content: flex-start !important;

}




/* AJUSTE FINAL DO HERO - TEXTOS ALINHADOS AO CONTAINER */
.hero-title,
.hero-title * {

text-align: left;

align-items: flex-start;

}



.hero-title .line1,
.hero-title .line2,
.hero-title .line3,
.hero-paragraph,
.impact-text {

margin-left: 0;

text-align: left;

}



.hero-title {

align-items: flex-start;

}



.hero-paragraph {

max-width: 100%;

}

#backToTop {
    position: fixed;
    bottom: 30px;
    right: calc((100vw - var(--container-width)) / 2 - 70px);

    width: var(--floating-btn-size);
    height: var(--floating-btn-size);

    background: linear-gradient(135deg, #00A3A0, #007bff);
    color: white;

    border: none;
    border-radius: 50%;

    font-size: 18px;
    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);

    transition: all 0.3s ease;
    z-index: 999;
}

#backToTop.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

#backToTop:hover {
    transform: scale(1.1);
}


/* AJUSTE FINO DO HERO - LARGURA CONTROLADA */
.hero-content {

max-width: 860px !important;

padding-left: 0 !important;

}


@media (max-width: 900px) {


.hero-content {

max-width: 100% !important;

}


:root { --container-padding: 24px; }

.header-container,
.hero-central-block,
.sobre-weega-inner,
.contacto-container {
flex-direction: column;
align-items: flex-start;
gap: 50px;
}

nav ul {
gap: 20px;
flex-wrap: wrap;
}

.hero-content,
.sobre-content,
.ai-image-container,
.contacto-info,
.contacto-form-container {
width: 100%;
}

.hero-title .line1,
.hero-title .line2 {
font-size: 4rem;
}

.hero-title .line3 {
font-size: 1.8rem;
white-space: normal;
}

.solucoes-grid {
grid-template-columns: 1fr;
gap: 60px;
}

.footer-content {
display: flex !important;
flex-direction: column !important;
row-gap: 50px;
}

.main-footer > .weega-container {
padding-left: 24px;
padding-right: 24px;
}

.main-footer .footer-content .footer-col:nth-child(1),
.main-footer .footer-content .footer-col:nth-child(2),
.main-footer .footer-content .footer-col:nth-child(3) {
width: 100% !important;
flex: 0 0 auto !important;
}

}

</style>

<?php wp_head(); ?>

</head>

<body>



<header>

<div class="weega-container header-container">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Logo%20Weega.png' ); ?>" alt="Weega Technologies">

<nav>

<ul>

<li><a href="#solucoes">Soluções</a></li>

<li><a href="#weega-tech">Weega Tech</a></li>

<li><a href="#contacto">Contato</a></li>

</ul>

</nav>

</div>

</header>



<section class="hero-section">

<div class="weega-container hero-central-block">

<div class="hero-content">

<div class="impact-text">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Target%20icon.png' ); ?>" alt="Alvo">

<span>Ideias viram tecnologia e, tecnologia vira <strong>IMPACTO.</strong></span>

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Target%20icon.png' ); ?>" alt="Alvo">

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

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/1%20weega.png' ); ?>" alt="Weega"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/2%20FD.png' ); ?>" alt="FD"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/3%20MT.png' ); ?>" alt="MT"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/4%20Dados.png' ); ?>" alt="Dados"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/5%20Grafico.png' ); ?>" alt="Gráfico"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/6%20Novo.png' ); ?>" alt="Novo"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/7%20Diagnostico.png' ); ?>" alt="Diagnóstico"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/8%20Projetos.png' ); ?>" alt="Projetos"></div>

<div class="grid-btn"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/9%20Seguranca.png' ); ?>" alt="Segurança"></div>

</div>

</div>

</div>

</div>

</section>



<section id="weega-tech" class="sobre-weega">

<div class="weega-container sobre-weega-inner">

<div class="ai-image-container">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/artificial-intelligence-head_T.png' ); ?>" alt="Inteligência Artificial" class="ai-background">

</div>



<div class="sobre-content">

<div class="sobre-header">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/1%20weega.png' ); ?>" alt="Ícone Weega">

<h2>Sobre a WEEGA TECHNOLOGIES</h2>

</div>

<p>A Weega Technologies é o resultado da união de duas organizações inovadoras com um propósito comum: transformar negócios em histórias de sucesso. Evoluímos continuamente, guiados pela inovação, crescimento e geração de impacto positivo em todas as frentes em que atuamos.</p>

<p>Nossa atuação é sustentada por um time de especialistas altamente qualificados, que une conhecimento técnico, visão estratégica, capacidade de adaptação e experiência de mercado para enfrentar cenários complexos e entregar soluções relevantes.</p>

<p>Desenvolvemos soluções criativas e eficazes ao unir tecnologia, conhecimento e boas práticas de mercado. Atuamos de forma flexível, integrados ou não aos times dos nossos clientes, oferecendo serviços completos de TI. Assim, garantimos uma infraestrutura segura e eficiente, permitindo que o cliente foque no crescimento do seu negócio.</p>


<p><strong>Missão</strong></p>

<p>Prestar suporte técnico, estratégico e operacional, aos negócios dos nossos clientes, aplicando recursos de TI, para seu desenvolvimento e prosperidade; desenvolver a tecnologia de informação e comunicação relacionadas às nossas áreas de atuação; estimular o desenvolvimento humano e técnico dos nossos profissionais; compartilhar a prosperidade das Empresas com toda equipe e ambiente habitado.</p>


<p><strong>Valores</strong></p>

<p>Comprometimento; Confiança; Conhecimento; Inovatividade; Determinação; Respeito às relações humanas e corporativas.</p>


<p>Mais do que entregar soluções, a Weega Technologies constrói parcerias sólidas baseadas em confiança, competência e desempenho duradouro.</p>


<div class="sobre-stats">

<div class="stat-item">

<p>CLIENTES</p>

<h3>131 +</h3>

</div>

<div class="stat-item">

<p>PROJETOS</p>

<h3>812 +</h3>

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

</div>

</section>



<section id="solucoes" class="solucoes-section">

<div class="weega-container">

<h2 class="section-title">PRINCIPAIS SOLUÇÕES</h2>

<div class="solucoes-grid">


<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/2%20FD.png' ); ?>" alt="Faturamento Digital"></div>

<h4>FATURAMENTO DIGITAL</h4>

<p>O Faturamento Digital | YANTRA BOT da Weega Technologies redefine a gestão de receitas combinando consultoria especializada e automação inteligente. Proporciona maior controle e eficiência sobre os recebíveis, fortalecendo a previsibilidade e a consistência dos resultados, com foco contínuo na evolução do ciclo de receita.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/3%20MT.png' ); ?>" alt="Migração Tasy"></div>

<h4>MIGRAÇÃO TASY</h4>

<p>Migrar o ERP TASY para HTML5 vai além de uma atualização técnica — é uma decisão estratégica. Garante mais sustentabilidade, evolução e preparo para o crescimento da sua instituição. A Weega Technologies oferece expertise em todas as etapas do processo, da negociação à implantação, com suporte contínuo e especializado.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/4%20Dados.png' ); ?>" alt="BSA"></div>

<h4>BUSSINESS START ANALYSIS – BSA</h4>

<p>A Weega Technologies desenvolveu o BSA – Business Starter Analysis, uma solução idealizada especialmente para o setor de saúde. Conta com conjuntos de dados estruturados e prontos para uso. Transforma informações em decisões estratégicas com segurança e agilidade. Garante respostas rápidas para uma gestão mais assertiva.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/5%20Grafico.png' ); ?>" alt="BDA"></div>

<h4>BUSSINESS DATA ANALYSIS – BDA</h4>

<p>Com o BDA – Business Data Analysis, sua instituição ganha mais clareza e precisão na visão do negócio. Especialistas analisam em profundidade sua operação para entender necessidades e oportunidades. A solução permite decisões mais seguras e personalizadas, baseada na análise de dados de diversas fontes do seu negócio.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/6%20Novo.png' ); ?>" alt="Gestão Inteligente"></div>

<h4>GESTÃO INTELIGENTE DE SAÚDE</h4>

<p>A Gestão Inteligente de Saúde proporciona serviços integrados, com foco na humanização, qualidade e segurança do paciente. Com consultoria especializada impulsiona a eficiência, reduz custos e minimiza riscos. A Weega Technologies atua na análise e otimização de processos — do atendimento ao faturamento — tornando as operações mais ágeis, seguras e eficazes em hospitais e clínicas.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/7%20Diagnostico.png' ); ?>" alt="Diagnóstico"></div>

<h4>DIAGNÓSTICO ESTRATÉGICO DE TI</h4>

<p>A equipe de Infraestrutura de TI da Weega adota uma abordagem técnica e atenta para compreender se a base tecnológica da sua instituição atende às demandas atuais e está preparada para o futuro. Com metodologias, ferramentas automatizadas e ampla experiência, analisa o ambiente de infraestrutura e segurança, para identificar riscos, gargalos e propor recomendações estratégicas.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/8%20Projetos.png' ); ?>" alt="Projetos de TI"></div>

<h4>PROJETOS DE TI</h4>

<p>A Weega Technologies desenvolve projetos de diversos níveis de complexidade e em uma abordagem holística, alinhados às necessidades dos clientes. Com uma equipe experiente e especializada, transforma diagnósticos em melhorias reais, que resulta em mais estabilidade, performance e segurança para o ambiente de TI, a fim de impulsionar iniciativas que aceleram a evolução e a inovação.</p>

</div>



<div class="card-solucao">

<div class="icon-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/9%20Seguranca.png' ); ?>" alt="Segurança"></div>

<h4>SUSTENTAÇÃO DE TI</h4>

<p>A Weega oferece serviços especializados para a sustentação de TI, com gestão, otimização e suporte de ambientes críticos. Atua lado a lado com sua instituição para manter operações mais eficientes, seguras e estáveis. Garantindo disponibilidade e alta performance no dia a dia. Com monitoramento proativo e resposta ágil a incidentes, reduz riscos e impactos.</p>

</div>



</div>

</div>

</section>



<!---<section class="clientes-section">

<div class="weega-container">

<h2 class="section-title">CLIENTES</h2>

<div class="logos-grid">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/balaroti.png' ); ?>" alt="Balaroti">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/Check%20Up%20Hospitais.png' ); ?>" alt="Check Up Hospitais">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/CIONC.png' ); ?>" alt="CIONC">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/doctoralia.png' ); ?>" alt="Doctoralia">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/eco%20cancer.png' ); ?>" alt="Eco Cancer">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/famac.png' ); ?>" alt="Famac">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/fep.png' ); ?>" alt="FEP">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/ICTR.png' ); ?>" alt="ICTR">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/IOC.png' ); ?>" alt="IOC">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/iop.png' ); ?>" alt="IOP">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/magius.png' ); ?>" alt="Magius">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/mater.png' ); ?>" alt="Mater">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/mitra.png' ); ?>" alt="Mitra">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/ONE%20CARE.png' ); ?>" alt="One Care">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/POLIPB.png' ); ?>" alt="Polipb">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/POLIS.png' ); ?>" alt="Polis">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/prime.png' ); ?>" alt="Prime">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/provincia.png' ); ?>" alt="Província">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/rohden.png' ); ?>" alt="Rohden">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/san%20julian.png' ); ?>" alt="San Julian">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/santa%20clara.png' ); ?>" alt="Santa Clara">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/saude%20pinhais.png' ); ?>" alt="Saúde Pinhais">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/SCMPG.png' ); ?>" alt="SCMPG">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/terra%20rica.png' ); ?>" alt="Terra Rica">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/UNIMED%20CURITIBA.png' ); ?>" alt="Unimed Curitiba">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/UNIMED%20PALMAS.png' ); ?>" alt="Unimed Palmas">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/logo%20clientes/UNIMED%20PG.png' ); ?>" alt="Unimed PG">

</div>

</div>

</section>--->



<section id="contacto" class="contacto-section">

<div class="weega-container">

<h2 class="section-title">ENTRE EM CONTATO</h2>


<div class="contacto-container">

<div class="contacto-info">

<h2>Vamos conversar e evoluir<br>juntos o seu negócio?</h2>

<p class="desc">Descubra como nossas soluções podem apoiar sua instituição na<br>conquista dos seus objetivos. Nossa equipe está preparada para<br>transformar suas ideias em resultados concretos.</p>


<div class="info-item">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Telefone.png' ); ?>" alt="Telefone">

<div>

<span>TELEFONE</span>

<p>(41) 3014-6541 | 3319-6797</p>

</div>

</div>

<div class="info-item">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Email.png' ); ?>" alt="E-mail">

<div>

<span>E-MAIL</span>

<p>contato@weega.com.br</p>

</div>

</div>

<div class="info-item">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Endereco.png' ); ?>" alt="Endereço">

<div>

<span>Endereço</span>

<p>Rua Visconde de Nacar, 865 – conj. 801<br>Centro – Curitiba – PR – CEP 80410-201</p>

</div>

</div>

</div>


<div class="contacto-form-container">

<?php
echo do_shortcode('[contact-form-7 id="c69f754" title="Contato novo site"]');
?>

</div>

</div>

</div>

</section>



<footer class="main-footer">

<div class="weega-container">

<div class="footer-line"></div>

<div class="footer-content">

<div class="footer-col brand-col">

<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/Logo%20Weega.png' ); ?>" alt="Weega Technologies" class="footer-logo">

<p>A Weega Technologies acredita que o ambiente no qual habitamos é fundamental à nossa existências, por isso, estar em harmonia e equilíbrio com o universo que nos cerca, só nos beneficia e nos fortalece.</p>

</div>


<div class="footer-col links-col">

<h4>SOLUÇÕES</h4>

<ul>

<li><a href="#solucoes">FATURAMENTO DIGITAL</a></li>

<li><a href="#solucoes">MIGRAÇÃO TASY</a></li>

<li><a href="#solucoes">BUSSINESS START ANALYSIS - BSA</a></li>

<li><a href="#solucoes">BUSSINESS DATA ANALYSIS - BDA</a></li>

<li><a href="#solucoes">ASSESSEMENT DE INFRAESTRUTURA</a></li>

<li><a href="#solucoes">GIS | COMPLIANCE</a></li>

<li><a href="#solucoes">INFRAESTRUTURA DE TI</a></li>

</ul>

</div>


<div class="footer-col links-col social-col">

<h4>WEEGA TECHNOLOGIES</h4>

<ul>

<li><a href="#weega-tech">Sobre a Weega Technologies</a></li>

<li><a href="#contacto">Entre em contato</a></li>

</ul>


<div class="social-icons">

<a href="https://www.instagram.com/weega_technologies/" target="_blank"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/instagram.png' ); ?>" alt="Instagram"></a>

<a href="https://www.linkedin.com/company/weegatechonologies/" target="_blank"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/weega-assets/linkedin.png' ); ?>" alt="LinkedIn"></a>

</div>

</div>

</div>

</div>

</footer>



<a href="https://wa.me/554130146541?text=Olá!%20Gostaria%20de%20falar%20com%20um%20consultor%20da%20Weega%20Tech." class="weega-whatsapp-float" target="_blank" rel="noopener noreferrer">

<svg class="whatsapp-icon" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">

<path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3 18.6-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-5.5-2.8-23.4-8.6-44.6-27.6-16.5-14.7-27.6-32.8-30.8-38.3-3.2-5.5-.3-8.6 2.4-11.3 2.5-2.5 5.5-6.5 8.3-9.8 2.8-3.3 3.7-5.6 5.5-9.3 1.9-3.7.9-6.9-.5-9.8-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 13.2 5.7 23.6 9.2 31.6 11.8 13.3 4.2 25.4 3.6 35 2.2 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>

</svg>

</a>

<button id="backToTop" aria-label="Voltar ao topo">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
    <path d="M12 19V5" stroke="white" stroke-width="2" stroke-linecap="round"/>
    <path d="M5 12L12 5L19 12" stroke="white" stroke-width="2" stroke-linecap="round"/>
  </svg>
</button>

<script>
const btn = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
  if (window.scrollY > 300) {
    btn.classList.add("show");
  } else {
    btn.classList.remove("show");
  }
});

btn.addEventListener("click", () => {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
});

document.addEventListener("input", function (e) {
  if (e.target && e.target.id === "mensagem") {
    const contador = document.getElementById("contador");
    if (contador) {
      contador.textContent = e.target.value.length;
    }
  }
});
</script>
<?php wp_footer(); ?>
</body>

</html>