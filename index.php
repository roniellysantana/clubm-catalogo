<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
$produtos = require __DIR__ . '/dados/produtos.php';
require __DIR__ . '/includes/funcoes.php';

$tituloPagina = 'Catálogo piloto';
require __DIR__ . '/includes/cabecalho.php';
?>
<main id="conteudo">
    <section class="apresentacao">
        <div class="container apresentacao-grade">
            <div>
                <span class="etiqueta">Primeira versão funcional</span>
                <h1>Encontre uma peça que combine com você.</h1>
                <p>
                    Consulte modelos, tamanhos e medidas antes de falar com a loja.
                    Esta versão piloto utiliza três peças demonstrativas.
                </p>
                <a class="botao botao-primario" href="#catalogo">Explorar peças</a>
            </div>
            <div class="painel-destaque" aria-label="Recursos disponíveis nesta versão">
                <p class="painel-titulo">Nesta versão</p>
                <ul>
                    <li>Catálogo responsivo</li>
                    <li>Detalhes e medidas</li>
                    <li>Contato pelo WhatsApp</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="secao-catalogo" id="catalogo" aria-labelledby="titulo-catalogo">
        <div class="container">
            <div class="cabecalho-secao">
                <div>
                    <span class="etiqueta">Seleção piloto</span>
                    <h2 id="titulo-catalogo">Peças em destaque</h2>
                </div>
                <p><?= count($produtos) ?> peças demonstrativas</p>
            </div>

            <div class="grade-produtos">
                <?php foreach ($produtos as $produto): ?>
                    <article class="cartao-produto">
                        <a class="imagem-produto" href="produto.php?id=<?= (int) $produto['id'] ?>">
                            <img
                                src="<?= escapar($produto['imagem']) ?>"
                                alt="<?= escapar($produto['alt']) ?>"
                                width="800"
                                height="1000"
                            >
                        </a>
                        <div class="conteudo-cartao">
                            <div class="linha-produto">
                                <h3><?= escapar($produto['nome']) ?></h3>
                                <strong><?= escapar(formatarPreco((float) $produto['preco'])) ?></strong>
                            </div>
                            <p><?= escapar($produto['resumo']) ?></p>
                            <p class="tamanhos">
                                <span>Tamanhos:</span> <?= escapar(implode(', ', $produto['tamanhos'])) ?>
                            </p>
                            <a class="botao botao-secundario" href="produto.php?id=<?= (int) $produto['id'] ?>">
                                Ver detalhes
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <p class="aviso-demonstracao">
                Fotos, preços e medidas são demonstrativos e deverão ser substituídos pelos dados validados com a loja.
            </p>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
