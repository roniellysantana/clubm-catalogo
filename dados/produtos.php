<?php

declare(strict_types=1);

/*
 * Dados demonstrativos do primeiro incremento.
 * Substituir pelas informações e fotografias fornecidas pela ClubM Fashion Store.
 */
return [
    1 => [
        'id' => 1,
        'nome' => 'Vestido Midi',
        'preco' => 149.90,
        'imagem' => 'assets/img/vestido-midi.svg',
        'alt' => 'Ilustração demonstrativa de um vestido midi em tom rosé',
        'resumo' => 'Vestido de comprimento midi, com cintura marcada e caimento leve.',
        'descricao' => 'Peça piloto para demonstrar a consulta de informações de um produto no catálogo virtual.',
        'modelagem' => 'Modelagem levemente acinturada. Em caso de dúvida entre dois tamanhos, consulte as medidas da peça.',
        'tamanhos' => ['P', 'M', 'G'],
        'medidas' => [
            ['tamanho' => 'P', 'busto' => '88 cm', 'cintura' => '72 cm', 'quadril' => '96 cm'],
            ['tamanho' => 'M', 'busto' => '94 cm', 'cintura' => '78 cm', 'quadril' => '102 cm'],
            ['tamanho' => 'G', 'busto' => '100 cm', 'cintura' => '84 cm', 'quadril' => '108 cm'],
        ],
    ],
    2 => [
        'id' => 2,
        'nome' => 'Conjunto Feminino',
        'preco' => 189.90,
        'imagem' => 'assets/img/conjunto-feminino.svg',
        'alt' => 'Ilustração demonstrativa de um conjunto feminino em tom verde',
        'resumo' => 'Conjunto de duas peças com visual contemporâneo e confortável.',
        'descricao' => 'Produto demonstrativo usado para validar a organização visual e a navegação do catálogo.',
        'modelagem' => 'Parte superior de corte reto e parte inferior com cintura média. Confira as medidas antes da compra.',
        'tamanhos' => ['P', 'M', 'G', 'GG'],
        'medidas' => [
            ['tamanho' => 'P', 'busto' => '90 cm', 'cintura' => '70 cm', 'quadril' => '94 cm'],
            ['tamanho' => 'M', 'busto' => '96 cm', 'cintura' => '76 cm', 'quadril' => '100 cm'],
            ['tamanho' => 'G', 'busto' => '102 cm', 'cintura' => '82 cm', 'quadril' => '106 cm'],
            ['tamanho' => 'GG', 'busto' => '108 cm', 'cintura' => '88 cm', 'quadril' => '112 cm'],
        ],
    ],
    3 => [
        'id' => 3,
        'nome' => 'Blusa Canelada',
        'preco' => 79.90,
        'imagem' => 'assets/img/blusa-canelada.svg',
        'alt' => 'Ilustração demonstrativa de uma blusa canelada em tom bege',
        'resumo' => 'Blusa versátil, de toque macio e modelagem ajustada ao corpo.',
        'descricao' => 'Peça piloto destinada à demonstração da página de detalhes e do contato pelo WhatsApp.',
        'modelagem' => 'Modelagem ajustada com elasticidade moderada. Para um caimento mais solto, considere um tamanho maior.',
        'tamanhos' => ['P', 'M', 'G'],
        'medidas' => [
            ['tamanho' => 'P', 'busto' => '82–88 cm', 'cintura' => '66–72 cm', 'quadril' => '—'],
            ['tamanho' => 'M', 'busto' => '88–94 cm', 'cintura' => '72–78 cm', 'quadril' => '—'],
            ['tamanho' => 'G', 'busto' => '94–100 cm', 'cintura' => '78–84 cm', 'quadril' => '—'],
        ],
    ],
];
