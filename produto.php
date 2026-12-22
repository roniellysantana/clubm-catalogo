<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
$produtos = require __DIR__ . '/dados/produtos.php';
require __DIR__ . '/includes/funcoes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produto = is_int($id) ? buscarProduto($produtos, $id) : null;

if ($produto === null) {
    http_response_code(404);
    $tituloPagina = 'Peça não encontrada';
    require __DIR__ . '/includes/cabecalho.php';
    ?>
    <main id="conteudo" class="pagina-erro">
        <div class="container caixa-erro">
            <span class="etiqueta">Erro 404</span>
            <h1>Peça não encontrada</h1>
            <p>O item solicitado não existe ou ainda não está disponível neste catálogo.</p>
            <a class="botao botao-primario" href="index.php#catalogo">Voltar ao catálogo</a>
        </div>
    </main>
    <?php
    require __DIR__ . '/includes/rodape.php';
    exit;
}

$tituloPagina = $produto['nome'];
$linkWhatsApp = criarLinkWhatsApp($config, $produto['nome']);
require __DIR__ . '/includes/cabecalho.php';
?>
<main id="conteudo" class="pagina-produto">
    <div class="container">
        <a class="voltar" href="index.php#catalogo">← Voltar ao catálogo</a>

        <section class="detalhe-produto" aria-labelledby="nome-produto">
            <div class="detalhe-imagem">
                <img
                    src="<?= escapar($produto['imagem']) ?>"
                    alt="<?= escapar($produto['alt']) ?>"
                    width="800"
                    height="1000"
                >
            </div>

            <div class="detalhe-conteudo">
                <span class="etiqueta">Peça piloto</span>
                <h1 id="nome-produto"><?= escapar($produto['nome']) ?></h1>
                <p class="preco-produto"><?= escapar(formatarPreco((float) $produto['preco'])) ?></p>
                <p class="descricao-produto"><?= escapar($produto['descricao']) ?></p>

                <div class="bloco-informacao">
                    <h2>Tamanhos disponíveis</h2>
                    <div class="lista-tamanhos" aria-label="Tamanhos disponíveis">
                        <?php foreach ($produto['tamanhos'] as $tamanho): ?>
                            <span><?= escapar($tamanho) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bloco-informacao">
                    <h2>Sobre a modelagem</h2>
                    <p><?= escapar($produto['modelagem']) ?></p>
                </div>

                <a
                    class="botao botao-whatsapp"
                    href="<?= escapar($linkWhatsApp) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Consultar pelo WhatsApp
                </a>
                <?php if (($config['whatsapp'] ?? '') === ''): ?>
                    <p class="nota-configuracao">
                        Demonstração: o número oficial da loja ainda será inserido.
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <section class="secao-medidas" aria-labelledby="titulo-medidas">
            <div class="cabecalho-medidas">
                <div>
                    <span class="etiqueta">Referência</span>
                    <h2 id="titulo-medidas">Tabela de medidas da peça</h2>
                </div>
                <p>Valores provisórios para validação do layout.</p>
            </div>

            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Tamanho</th>
                            <th scope="col">Busto</th>
                            <th scope="col">Cintura</th>
                            <th scope="col">Quadril</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produto['medidas'] as $medida): ?>
                            <tr>
                                <th scope="row"><?= escapar($medida['tamanho']) ?></th>
                                <td><?= escapar($medida['busto']) ?></td>
                                <td><?= escapar($medida['cintura']) ?></td>
                                <td><?= escapar($medida['quadril']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
