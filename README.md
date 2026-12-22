# Catálogo Virtual ClubM — Primeiro Incremento

Primeira versão funcional do projeto acadêmico **Catálogo virtual interativo para a ClubM Fashion Store**, desenvolvido pela equipe **Moda em Vista**.

## O que funciona

- exibição responsiva de três peças piloto;
- consulta de nome, preço e tamanhos disponíveis;
- página individual com descrição, modelagem e tabela de medidas;
- tratamento de endereço de produto inexistente;
- botão para contato/compartilhamento pelo WhatsApp;
- navegação por teclado e estrutura básica de acessibilidade.

A logo **ClubM By Murialle** está em `assets/img/logo-clubm.webp`. O cabeçalho compartilhado usa essa imagem na página inicial e nos detalhes das peças.

As ilustrações das roupas, os preços e as medidas são demonstrativos. Antes da publicação, substitua esses dados pelos materiais validados com a ClubM Fashion Store.

## Tecnologias

- PHP 8 ou superior;
- HTML5;
- CSS3.

Não há dependências externas, JavaScript ou banco de dados neste primeiro incremento.

## Como executar

1. Abra o terminal na pasta do projeto.
2. Inicie o servidor embutido do PHP.

   ```bash
   php -S localhost:8000
   ```

   No PowerShell do Windows, se o comando `php` não for reconhecido e o XAMPP estiver em `C:\xampp`, use o caminho completo do executável.

   ```powershell
   & "C:\xampp\php\php.exe" -S localhost:8000
   ```

3. Mantenha o terminal aberto e acesse `http://localhost:8000` no navegador. Para encerrar o servidor, pressione **Ctrl+C** no terminal.

Também é possível copiar a pasta para o diretório público de um ambiente como XAMPP ou WAMP e acessar o projeto pelo servidor Apache.

## Configurar o WhatsApp

Abra `config.php` e preencha o campo `whatsapp` com DDI, DDD e número, usando apenas algarismos. Enquanto o campo permanecer vazio, o botão abre o compartilhamento genérico do WhatsApp com uma mensagem pronta.

## Organização

```text
clubm-catalogo/
├── assets/
│   ├── css/estilos.css
│   └── img/
├── dados/produtos.php
├── includes/
│   ├── cabecalho.php
│   ├── funcoes.php
│   └── rodape.php
├── config.php
├── index.php
├── produto.php
└── README.md
```

## Próximos passos

- validar o incremento com a sócia administradora da ClubM;
- substituir os dados demonstrativos por fotos, medidas, preços e descrições reais;
- cadastrar o número oficial do WhatsApp;
- implementar o manequim ilustrativo com silhuetas predefinidas;
- posteriormente migrar o cadastro de peças para um banco de dados.
