// public/js/dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    // Configurações do carrossel
    const carouselTrack = document.getElementById('carouselTrack');
    const products = document.querySelectorAll('.product');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    
    // Criar indicadores
    createIndicators();
    
    let currentIndex = 0;
    const productsPerView = getProductsPerView();
    
    // Configurar largura dos produtos
    setupProductWidth();
    
    // Event listeners para os botões
    prevBtn.addEventListener('click', () => moveCarousel(-1));
    nextBtn.addEventListener('click', () => moveCarousel(1));
    
    // Touch events para mobile
    let startX = 0;
    let endX = 0;
    
    carouselTrack.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });
    
    carouselTrack.addEventListener('touchend', (e) => {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });
    
    // Auto play (opcional)
    let autoPlayInterval = setInterval(() => moveCarousel(1), 5000);
    
    // Pausar auto play quando hover
    carouselTrack.addEventListener('mouseenter', () => {
        clearInterval(autoPlayInterval);
    });
    
    carouselTrack.addEventListener('mouseleave', () => {
        autoPlayInterval = setInterval(() => moveCarousel(1), 5000);
    });
    
    // Função para mover o carrossel
    window.moveCarousel = function(direction) {
        const totalProducts = products.length;
        const maxIndex = Math.ceil(totalProducts / productsPerView) - 1;
        
        currentIndex += direction;
        
        // Loop infinito
        if (currentIndex < 0) {
            currentIndex = maxIndex;
        } else if (currentIndex > maxIndex) {
            currentIndex = 0;
        }
        
        updateCarousel();
        updateIndicators();
    }
    
    // Função para atualizar a posição do carrossel
    function updateCarousel() {
        const productWidth = products[0].offsetWidth + 20; // width + gap
        const translateX = -currentIndex * productWidth * productsPerView;
        
        carouselTrack.style.transform = `translateX(${translateX}px)`;
    }
    
    // Função para criar indicadores
    function createIndicators() {
        const totalProducts = products.length;
        const indicatorsCount = Math.ceil(totalProducts / productsPerView);
        const indicatorsContainer = document.createElement('div');
        indicatorsContainer.className = 'carousel-indicators';
        
        for (let i = 0; i < indicatorsCount; i++) {
            const indicator = document.createElement('div');
            indicator.className = 'carousel-indicator';
            if (i === 0) indicator.classList.add('active');
            indicator.addEventListener('click', () => {
                currentIndex = i;
                updateCarousel();
                updateIndicators();
            });
            indicatorsContainer.appendChild(indicator);
        }
        
        document.querySelector('.carousel').appendChild(indicatorsContainer);
    }
    
    // Função para atualizar indicadores ativos
    function updateIndicators() {
        const indicators = document.querySelectorAll('.carousel-indicator');
        indicators.forEach((indicator, index) => {
            if (index === currentIndex) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }
    
    // Função para lidar com swipe em mobile
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = startX - endX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                moveCarousel(1); // Swipe para esquerda
            } else {
                moveCarousel(-1); // Swipe para direita
            }
        }
    }
    
    // Função para calcular produtos por view baseado na tela
    function getProductsPerView() {
        const width = window.innerWidth;
        if (width <= 768) return 1;
        if (width <= 1024) return 2;
        return 3;
    }
    
    // Função para ajustar largura dos produtos
    function setupProductWidth() {
        const productsPerView = getProductsPerView();
        const productWidth = `calc(100% / ${productsPerView} - 14px)`;
        
        products.forEach(product => {
            product.style.flex = `0 0 ${productWidth}`;
        });
        
        updateCarousel();
    }
    
    // Redimensionar janela
    window.addEventListener('resize', () => {
        setupProductWidth();
        updateCarousel();
        updateIndicators();
    });
    
    // Inicializar
    updateCarousel();
});