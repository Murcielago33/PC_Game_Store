# Visão geral do sistema

## Apresentação

A PC Game Store é uma aplicação web de comércio de produtos de informática. O sistema oferece navegação pelo catálogo, busca, carrinho local, cadastro e autenticação de clientes e uma interface para revisão do método de pagamento.

## Objetivos e público

O projeto organiza em um só local produtos destinados a estudantes, profissionais, gamers e pessoas interessadas em informática. A interface foi estruturada para permitir que os visitantes pesquisem os pordutos, possam criar uma conta e adicionar itens ao carrinho

## Tecnologias

- PHP 
- MySQL
- PDO 
- HTML, CSS responsivo e JavaScript

## Componentes e responsabilidades

| Componente | Responsabilidade |
| --- | --- |
| `public/index.php` | Apresentação, carrossel e produtos em destaque. |
| `public/produtos.php` | Catálogo, busca e ações para adicionar itens ao carrinho. |
| `public/detalhes_produto.php` | Informações detalhadas do produto em destaque. |
| `src/views/dashboard.php` | Tela do painel com carrinho e atalhos da conta. |
| `public/pagamento.php` | Seleção do método e campos correspondentes. |
| `public/cadastro.php` e `public/login.php` | Criação de conta e autenticação. |
| `src/includes/auth.php` | Sessão, proteção CSRF e escape de conteúdo HTML. |
| `src/includes/header.php` e `src/includes/footer.php` | Cabeçalho, navegação e rodapé compartilhados pelas páginas. |
| `src/config/conexao.php` | Conexão PDO reutilizável com o MySQL e credenciais via ambiente. |
| `public/js/site.js` | Tema, carrinho, carrossel, checkout e pesquisa. |
| `public/css/styles.css` | Identidade visual, componentes e adaptação a telas menores. |

## Fluxos principais

### Consulta e seleção de produtos

1. O visitante navega do início para o catálogo.
2. A busca filtra os cartões pelo texto digitado.
3. A ação de adicionar atualiza o carrinho salvo no armazenamento local do navegador.
4. O painel permite remover itens e consultar o total.

### Conta de cliente

1. O cadastro valida nome, e-mail e tamanho mínimo da senha.
2. O servidor grava a senha em formato de hash.
3. O login consulta o usuário e verifica a senha.
4. Tokens CSRF são conferidos antes de processar os formulários.

### Checkout

O visitante escolhe débito, crédito ou Pix. A interface exibe os campos aplicáveis e valida o preenchimento no navegador. Os dados financeiros não são guardados no carrinho nem no banco. A conclusão de pagamentos reais requer integração com um provedor de pagamentos.

## Execução local

Consulte [README.md](../README.md) para os requisitos, configuração do `.env`, instalação do banco e inicialização pelo XAMPP. O `.htaccess` impede acesso HTTP direto a `src/` e `database/`.
