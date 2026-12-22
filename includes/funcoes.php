<?php

declare(strict_types=1);

function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatarPreco(float $preco): string
{
    return 'R$ ' . number_format($preco, 2, ',', '.');
}

function buscarProduto(array $produtos, int $id): ?array
{
    return $produtos[$id] ?? null;
}

function criarLinkWhatsApp(array $config, string $produto): string
{
    $mensagem = sprintf(
        'Olá! Gostaria de saber mais sobre a peça "%s" exibida no catálogo virtual da ClubM.',
        $produto
    );

    $numero = preg_replace('/\D+/', '', (string) ($config['whatsapp'] ?? ''));
    $base = $numero !== ''
        ? 'https://wa.me/' . $numero
        : 'https://api.whatsapp.com/send';

    return $base . '?text=' . rawurlencode($mensagem);
}
