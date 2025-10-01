#!/bin/bash

echo "🚀 Iniciando setup automático do Painel Administrativo..."
echo ""

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Função para print colorido
print_step() {
    echo -e "${BLUE}📋 $1${NC}"
}

print_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Verificar se o Docker está instalado
if ! command -v docker &> /dev/null; then
    print_error "Docker não está instalado. Por favor, instale o Docker primeiro."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    print_error "Docker Compose não está instalado. Por favor, instale o Docker Compose primeiro."
    exit 1
fi

print_success "Docker e Docker Compose encontrados!"

# Verificar se as portas estão livres
check_port() {
    if lsof -Pi :$1 -sTCP:LISTEN -t >/dev/null ; then
        print_warning "Porta $1 está em uso. O setup pode falhar."
        return 1
    else
        return 0
    fi
}

print_step "Verificando portas necessárias..."
check_port 80
check_port 3306
check_port 6379
check_port 8025

# Copiar arquivo de ambiente
print_step "Configurando arquivo de ambiente..."
if [ ! -f .env ]; then
    cp .env.example .env
    print_success "Arquivo .env criado!"
else
    print_warning "Arquivo .env já existe, pulando..."
fi

# Instalar dependências PHP
print_step "Instalando dependências PHP..."
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
    print_success "Dependências PHP instaladas!"
else
    print_warning "Composer não encontrado localmente. Será instalado via Docker..."
fi

# Tornar o sail executável
chmod +x vendor/bin/sail 2>/dev/null || echo "Sail será configurado após o Docker..."

print_step "Iniciando containers Docker..."
echo "Isso pode levar alguns minutos na primeira execução..."

# Subir containers
if [ -f vendor/bin/sail ]; then
    ./vendor/bin/sail up -d
else
    docker-compose up -d
fi

if [ $? -eq 0 ]; then
    print_success "Containers iniciados com sucesso!"
else
    print_error "Falha ao iniciar containers. Verifique os logs."
    exit 1
fi

# Aguardar um pouco para os containers subirem
print_step "Aguardando containers ficarem prontos..."
sleep 10

# Instalar dependências via Sail
print_step "Configurando aplicação via Sail..."

if [ ! -f vendor/bin/sail ]; then
    print_step "Instalando dependências PHP via Docker..."
    docker-compose exec laravel.test composer install --no-dev --optimize-autoloader
fi

# Gerar chave da aplicação
print_step "Gerando chave da aplicação..."
./vendor/bin/sail artisan key:generate --force

# Executar migrações e seed
print_step "Configurando banco de dados..."
./vendor/bin/sail artisan migrate --force --seed

if [ $? -eq 0 ]; then
    print_success "Banco de dados configurado!"
else
    print_error "Falha ao configurar banco de dados"
    exit 1
fi

# Instalar dependências Node.js
print_step "Instalando dependências do frontend..."
./vendor/bin/sail npm install

# Compilar assets
print_step "Compilando assets do frontend..."
./vendor/bin/sail npm run build

# Criar usuário admin
print_step "Criando usuário administrativo..."
echo ""
echo "📝 Por favor, digite as informações para o usuário administrador:"
./vendor/bin/sail artisan make:filament-user

# Cache e otimizações
print_step "Otimizando aplicação..."
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
./vendor/bin/sail artisan view:cache

print_success "Setup concluído com sucesso!"
echo ""
echo "🎉 Painel Administrativo está pronto para uso!"
echo ""
echo "📋 Informações de acesso:"
echo "• Painel Admin: http://localhost/admin"
echo "• Aplicação: http://localhost"
echo "• Emails (Mailpit): http://localhost:8025"
echo ""
echo "🔧 Comandos úteis:"
echo "• Parar containers: ./vendor/bin/sail down"
echo "• Ver logs: ./vendor/bin/sail logs"
echo "• Acessar container: ./vendor/bin/sail shell"
echo ""
echo "📖 Dados de demonstração foram criados automaticamente!"
echo "   - 5 usuários de exemplo"
echo "   - 50+ contas a pagar"
echo "   - Diversas categorias e status"
echo ""
print_success "Avaliação pode começar! 🚀"