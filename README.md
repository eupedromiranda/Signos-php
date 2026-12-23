# Descubra seu Signo

Aplicação web desenvolvida para a faculdade que identifica o signo zodiacal a partir da data de nascimento informada pelo usuário e exibe sua descrição, pontos positivos e pontos negativos com visual temático.

## Funcionalidades

- Seleção de data de nascimento em formulário (`input[type="date"]`) enviado via `GET`.
- Leitura de um arquivo XML estruturado com todos os **12 signos** (`Áries` a `Peixes`).
- Validação de intervalos de datas no formato `MM-DD`, incluindo signos que atravessam a virada do ano (como `Capricórnio`, de `12-22` a `01-19`).
- Exibição de nome do signo, descrição, pontos positivos e pontos negativos com cor temática associada a cada signo.
- Fundo animado com elementos zodiacais (`images/zodiaco.gif`) e layout responsivo com Bootstrap.

## Estrutura do XML (`signos.xml`)

Cada signo no arquivo `signos.xml` segue a seguinte estrutura:

```xml
<signo>
    <nome>Nome do Signo</nome>
    <inicio>MM-DD</inicio>
    <fim>MM-DD</fim>
    <descricao>Texto descritivo do signo</descricao>
    <positivos>Características positivas</positivos>
    <negativos>Características negativas</negativos>
</signo>
```

## Tecnologias Utilizadas

- **PHP** (`simplexml_load_file`, formatação de datas e requisição `GET`)
- **XML** (`signos.xml` como base de dados dos 12 signos)
- **HTML5 & CSS3** (animações, efeitos visuais e estilos personalizados)
- **Bootstrap 5.2.0** (via CDN)

## Estrutura do Projeto

```text
Project/
├── assets/
│   └── css/
│       └── style.css
├── images/
│   └── zodiaco.gif
├── layouts/
│   ├── footer.php
│   ├── header.php
│   ├── index.php
│   └── show_zodiac_sign.php
└── signos.xml
```

## Como Executar Localmente

1. Clone o repositório:
   ```bash
   git clone https://github.com/seu-usuario/seu-repositorio.git
   ```
2. Coloque a pasta `Project` em um ambiente com suporte a **PHP** (ex.: `htdocs` no XAMPP, `www` no WAMP/Laragon ou usando `php -S localhost:8000` dentro da pasta `Project`).
3. Acesse `layouts/index.php` no navegador (ex.: `http://localhost:8000/layouts/index.php` ao usar o servidor embutido do PHP).

## Contexto Acadêmico

Projeto desenvolvido para a faculdade com o objetivo de praticar desenvolvimento web com PHP, manipulação de dados em XML e estilização com CSS e Bootstrap.
