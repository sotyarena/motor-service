#!/bin/bash

# ============================================
# Motor Service - Deployment Script
# ============================================
# Script untuk otomasi deployment aplikasi
# Motor Service menggunakan Docker
# ============================================

set -e

# Warna untuk output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Variabel
APP_NAME="motor-service"
COMPOSE_FILE="docker-compose.yml"
DB_CONTAINER="motor-service-db"
APP_CONTAINER="motor-service-app"

# Functions
log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

check_docker() {
    if ! command -v docker &> /dev/null; then
        log_error "Docker tidak terinstall!"
        exit 1
    fi

    if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
        log_error "Docker Compose tidak terinstall!"
        exit 1
    fi

    log_success "Docker dan Docker Compose tersedia"
}

build() {
    log_info "Membangun Docker images..."
    
    if docker compose version &> /dev/null 2>&1; then
        docker compose -f $COMPOSE_FILE build --no-cache
    else
        docker-compose -f $COMPOSE_FILE build --no-cache
    fi
    
    log_success "Docker images berhasil dibangun"
}

start() {
    log_info "Menjalankan aplikasi..."
    
    if docker compose version &> /dev/null 2>&1; then
        docker compose -f $COMPOSE_FILE up -d
    else
        docker-compose -f $COMPOSE_FILE up -d
    fi
    
    log_success "Aplikasi berjalan di background"
}

stop() {
    log_info "Menghentikan aplikasi..."
    
    if docker compose version &> /dev/null 2>&1; then
        docker compose -f $COMPOSE_FILE down
    else
        docker-compose -f $COMPOSE_FILE down
    fi
    
    log_success "Aplikasi dihentikan"
}

restart() {
    log_info "Merestart aplikasi..."
    stop
    start
    log_success "Aplikasi berhasil direstart"
}

status() {
    log_info "Status containers:"
    echo ""
    
    if docker compose version &> /dev/null 2>&1; then
        docker compose -f $COMPOSE_FILE ps
    else
        docker-compose -f $COMPOSE_FILE ps
    fi
}

logs() {
    log_info "Menampilkan logs..."
    
    if docker compose version &> /dev/null 2>&1; then
        docker compose -f $COMPOSE_FILE logs -f
    else
        docker-compose -f $COMPOSE_FILE logs -f
    fi
}

clean() {
    log_warning "Menghapus semua containers, volumes, dan images..."
    read -p "Apakah Anda yakin? (y/N): " confirm
    
    if [ "$confirm" = "y" ] || [ "$confirm" = "Y" ]; then
        if docker compose version &> /dev/null 2>&1; then
            docker compose -f $COMPOSE_FILE down -v --rmi local
        else
            docker-compose -f $COMPOSE_FILE down -v --rmi local
        fi
        
        log_success "Semua resources berhasil dibersihkan"
    else
        log_info "Operasi dibatalkan"
    fi
}

deploy() {
    log_info "===== DEPLOYMENT APP $APP_NAME ====="
    echo ""
    
    check_docker
    build
    start
    
    echo ""
    log_info "Menunggu database siap..."
    sleep 10
    
    log_success "===== DEPLOYMENT SELESAI ====="
    echo ""
    log_info "Aplikasi dapat diakses di: http://localhost:8080"
    log_info "Database dapat diakses di: localhost:3306"
    echo ""
    log_info "Gunakan './deploy.sh logs' untuk melihat logs"
    log_info "Gunakan './deploy.sh status' untuk melihat status"
}

# Main script
case "${1:-help}" in
    build)
        check_docker
        build
        ;;
    start)
        check_docker
        start
        ;;
    stop)
        check_docker
        stop
        ;;
    restart)
        check_docker
        restart
        ;;
    status)
        check_docker
        status
        ;;
    logs)
        check_docker
        logs
        ;;
    clean)
        check_docker
        clean
        ;;
    deploy)
        deploy
        ;;
    help|*)
        echo "========================================"
        echo "  $APP_NAME - Deployment Script"
        echo "========================================"
        echo ""
        echo "Usage: ./deploy.sh <command>"
        echo ""
        echo "Commands:"
        echo "  deploy    - Build dan deploy aplikasi (full deployment)"
        echo "  build     - Build Docker images saja"
        echo "  start     - Jalankan aplikasi"
        echo "  stop      - Hentikan aplikasi"
        echo "  restart   - Restart aplikasi"
        echo "  status    - Lihat status containers"
        echo "  logs      - Lihat logs (follow mode)"
        echo "  clean     - Hapus semua containers, volumes, dan images"
        echo "  help      - Tampilkan bantuan ini"
        echo ""
        echo "Contoh:"
        echo "  ./deploy.sh deploy      # Full deployment"
        echo "  ./deploy.sh status      # Cek status"
        echo "  ./deploy.sh logs        # Lihat logs"
        echo ""
        ;;
esac
