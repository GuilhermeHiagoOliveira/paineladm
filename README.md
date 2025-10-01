# Painel Administrativo Laravel + Filament

Sistema completo de painel administrativo desenvolvido com Laravel, Filament, Alpine.js e TailwindCSS, utilizando Docker Sail para ambiente de desenvolvimento.

## Setup Rápido

```bash
# Clone o repositório
git clone <url-do-repositorio>
cd paineladm

# Copie o arquivo de ambiente
cp .env.example .env

# Instale dependências e inicie containers
composer install
./vendor/bin/sail up -d

# Configure a aplicação
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build

# Crie um usuário admin
./vendor/bin/sail artisan make:filament-user
```


**Acesso:** http://localhost/admin

## Características

- **Responsivo e Moderno**
- **Fuso horário configurado para São Paulo**
- **Formatação monetária brasileira**

## Tecnologias Utilizadas

- **Laravel 11.x** - Framework PHP
- **Filament v3** - Painel administrativo moderno
- **Alpine.js** - Framework JavaScript reativo
- **TailwindCSS** - Framework CSS utilitário
- **Docker + Sail** - Ambiente de desenvolvimento containerizado
- **MySQL** - Banco de dados
- **Redis** - Cache e sessões
- **Mailpit** - Servidor de email para desenvolvimento

## Funcionalidades

### Dashboard
- Métricas em tempo real
- Estatísticas de usuários
- Resumo de contas a pagar
- Indicadores financeiros

### Gestão de Usuários
- CRUD completo de usuários
- Validação de email
- Controle de acesso
- Filtros avançados

### Contas a Pagar
- Gestão completa de contas
- Status de pagamento (Pendente, Pago, Vencido)
- Categorização de despesas
- Filtros por status e categoria
- Ações em lote
- Relatórios financeiros

## Instalação

### Pré-requisitos
- Docker
- Docker Compose
- Git

### Passos para instalação

1. **Inicie o ambiente Docker**
```bash
./vendor/bin/sail up -d
```

2. **Execute as migrações**
```bash
./vendor/bin/sail artisan migrate
```

3. **Execute os seeders (opcional - para dados de exemplo)**
```bash
./vendor/bin/sail artisan db:seed
```

4. **Compile os assets**
```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

5. **Crie um usuário administrativo**
```bash
./vendor/bin/sail artisan make:filament-user
```

## Acesso ao Sistema

### URLs Principais
- **Aplicação**: http://localhost
- **Painel Admin**: http://localhost/admin
- **Mailpit**: http://localhost:8025 (para visualizar emails)

### Credenciais Padrão
- **Email**: admin@email.com
- **Senha**: password (definida durante a criação do usuário)

## Comandos Úteis

### Docker Sail
```bash
# Iniciar containers
./vendor/bin/sail up -d

# Parar containers
./vendor/bin/sail down

# Executar comandos Artisan
./vendor/bin/sail artisan [comando]

# Executar comandos NPM
./vendor/bin/sail npm [comando]
```

## Personalização

### Adicionando Novos Recursos
1. Crie o modelo e migration:
```bash
./vendor/bin/sail artisan make:model NovoModel -m
```

2. Crie o resource do Filament:
```bash
./vendor/bin/sail artisan make:filament-resource NovoModel --generate
```

3. Execute as migrações:
```bash
./vendor/bin/sail artisan migrate
```

## Dados de Exemplo

O sistema inclui seeders que criam:
- 5 usuários de exemplo
- 50+ contas a pagar distribuídas entre os usuários
- Dados nas categorias: alimentação, transporte, saúde, educação, lazer, casa, trabalho
- Mix de contas pagas, pendentes e vencidas

---

**Desenvolvido com Laravel + Filament**

