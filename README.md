# PC Game Store

Uma aplicação web de uma loja de informática, desenvolvida com PHP, HTML, CSS, JavaScript e MySQL. O projeto possui um catálogo de produtos, pesquisa, carrinho no navegador, cadastro e autenticação de clientes, painel e formulário de pagamento.

## Requisitos

- XAMPP com Apache, PHP e MySQL.
- Navegador com suporte a JavaScript.
- Git, para clonar o repositório, ou um programa para extrair arquivos ZIP.

## Instalação local

1. Instale o [XAMPP](https://www.apachefriends.org/) com Apache, PHP e MySQL.
2. Baixe o projeto para a pasta `C:\xampp\htdocs\PC_Game_Store`.

   Para clonar com Git, abra o PowerShell e execute:

   ```powershell
   Set-Location C:\xampp\htdocs
   git clone https://github.com/Murcielago33/PC_Game_Store.git
   ```

   Se baixar o projeto como ZIP, extraia o conteúdo para `C:\xampp\htdocs\PC_Game_Store`. Evite criar uma pasta duplicada, como `PC_Game_Store\PC_Game_Store`.
3. Abra o **XAMPP Control Panel** e clique em **Start** para Apache e MySQL. Aguarde os dois serviços indicarem que estão ativos.
4. Configure o banco pelo phpMyAdmin:
   1. Abra [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
   2. Acesse o phpmyadimin no navegador e clique em **Importar**, escolha o arquivo `database/instruction.sql` dentro da pasta do projeto e clique em Confimar.
   3. Se a importação informar que o banco `db_pcstore` não existe ou não foi selecionado, crie esse banco, selecione-o e repita a importação.
5. Copie `.env.example` para `.env` e ajuste `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD` conforme as credenciais do MySQL. O arquivo `.env` não deve ser compartilhado.
6. Acesse o site pelo navegador em [http://localhost/PC_Game_Store/](http://localhost/PC_Game_Store/). Também é possível abrir diretamente [http://localhost/PC_Game_Store/index.php](http://localhost/PC_Game_Store/index.php).

> Não abra `index.php` diretamente pelo Explorador de Arquivos. O Apache precisa estar ativo para executar o PHP.

### Solução de problemas de acesso

- **`ERR_CONNECTION_REFUSED`:** confirme que o Apache está ativo no XAMPP e tente novamente.
- **Página não encontrada:** confira se a pasta do projeto está diretamente em `C:\xampp\htdocs\PC_Game_Store`.
- **Erro de conexão com o banco:** confirme que o MySQL está ativo, que o banco `db_pcstore` foi importado e que as variáveis de banco em `.env` estão corretas.
- **Apache usa outra porta:** se estiver configurado, por exemplo, na porta `8080`, acesse `http://localhost:8080/PC_Game_Store/`.

## Funcionalidades

- Catálogo com busca por texto e detalhes de produto.
- Carrinho com inclusão, remoção e cálculo do total; os itens ficam no armazenamento local do navegador.
- Cadastro e login com senha armazenada em hash e validação CSRF nos formulários.
- Alternância entre temas claro e escuro e carrossel na página inicial.
- Formulário de pagamento com campos que variam conforme o método escolhido e validação no navegador.

## Estrutura do projeto

```text
PC_Game_Store/
├── public/                    # Páginas e recursos acessíveis pelo navegador
│   ├── index.php
│   ├── produtos.php
│   ├── detalhes_produto.php
│   ├── sobre.php
│   ├── contatos.php
│   ├── cadastro.php
│   ├── login.php
│   ├── dashboard.php          # Entrada pública do painel
│   ├── pagamento.php
│   ├── css/styles.css          # Estilos da interface
│   ├── js/site.js              # Interações do site
│   └── img/                    # Imagens da loja e dos produtos
├── src/
│   ├── config/
│   │   └── conexao.php        # Conexão PDO com MySQL
│   ├── includes/
│   │   ├── auth.php           # Sessão, CSRF e funções de autenticação
│   │   ├── header.php         # Cabeçalho e navegação compartilhados
│   │   └── footer.php         # Rodapé compartilhado
│   └── views/
│       └── dashboard.php      # Tela interna do painel
├── database/
│   └── instruction.sql        # Estrutura do banco de dados
├── .env.example               # Modelo de configuração local
├── .htaccess                  # Bloqueio de src/ e database/ e roteamento
└── docs/                      # Documentação complementar
```

## Documentação

- [Visão geral e arquitetura](./docs/visao-geral.md)
- [Manual de uso](./docs/manual-do-usuario.md)
- [Modelo de dados](./docs/modelo-de-dados.md)

## Segurança e operação

As senhas de conta são protegidas com `password_hash` e verificadas com `password_verify`. O token CSRF protege as operações de cadastro e login. O carrinho não contém dados de pagamento.

O formulário de pagamento valida os campos no navegador e não grava dados de cartão ou Pix. A aplicação não possui integração com provedor de pagamentos; antes de aceitar pagamentos reais, conecte um provedor compatível e não encaminhe dados financeiros a endpoints não preparados para isso. Configure credenciais e HTTPS antes de disponibilizar o site publicamente.
