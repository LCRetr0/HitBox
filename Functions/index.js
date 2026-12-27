// Controle do Menu Lateral
const btnToggle = document.getElementById('btnSidebarToggle');
document.getElementById('btnSidebarToggle');
const btnClose = document.getElementById('btnCloseSidebar');
const sidebar = document.getElementById('sidebar');


if (btnToggle) {

    btnToggle.addEventListener('click', () => {

        sidebar.classList.toggle('active');

    });

}



if (btnClose) {

    btnClose.addEventListener('click', () => {
        sidebar.classList.remove('active');

    });
}



// Controle do Carrossel de Notícias
const trilho = document.getElementById('trilhoNoticias');
const btnPrev = document.getElementById('btnPrev');
const btnNext = document.getElementById('btnNext');

// Botão Next (Direita): rola para a direita (ou ajuste o sinal se quiser inverter o fluxo)
if (btnNext && trilho) {
    btnNext.addEventListener('click', () => {
        trilho.scrollBy({ left: 350, behavior: 'smooth' }); // Mantém positivo para ir para a direita
    });
}

// Botão Prev (Esquerda): rola para a esquerda
if (btnPrev && trilho) {
    btnPrev.addEventListener('click', () => {
        trilho.scrollBy({ left: -350, behavior: 'smooth' }); // Mantém negativo para voltar para a esquerda
    });
}

// Funcionalidade de arrastar o carrossel com o mouse
if (trilho) {
    let isDown = false;
    let startX;
    let scrollLeft;

    trilho.addEventListener('mousedown', (e) => {
        isDown = true;
        trilho.style.cursor = 'grabbing';
        startX = e.pageX - trilho.offsetLeft;
        scrollLeft = trilho.scrollLeft;
    });

    trilho.addEventListener('mouseleave', () => {
        isDown = false;
        trilho.style.cursor = 'default';
    });

    trilho.addEventListener('mouseup', () => {
        isDown = false;
        trilho.style.cursor = 'default';
    });

    trilho.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - trilho.offsetLeft;
        const walk = (x - startX) * 2; 
        trilho.scrollLeft = scrollLeft - walk;
    });
}