<?php

declare(strict_types=1);

$tituloPagina = $tituloPagina ?? 'Catálogo virtual';
$nomeLoja = $config['nome_loja'] ?? 'ClubM Fashion Store';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo virtual demonstrativo da ClubM Fashion Store.">
    <title><?= escapar($tituloPagina) ?> | <?= escapar($nomeLoja) ?></title>
    <link rel="icon" type="image/webp" href="assets/img/logo-clubm.webp">
    <link rel="stylesheet" href="assets/css/estilos.css?v=2">
</head>
<body>
    <a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
    <header class="cabecalho-site">
        <div class="container barra-navegacao">
            <span class="segmento">Moda feminina</span>
            <a class="marca" href="index.php" aria-label="ClubM By Murialle — página inicial">
                <img src="assets/img/logo-clubm.webp" width="225" height="225" alt="ClubM By Murialle">
            </a>
            <nav aria-label="Navegação principal">
                <a href="index.php#catalogo">
                    Ver catálogo
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none"
                         stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 4v16m-6-6 6 6 6-6"/>
                    </svg>
                </a>
            </nav>
        </div>
    </header>
