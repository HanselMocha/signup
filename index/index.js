const cards = document.querySelectorAll('.card');
const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modal-title');
const modalText = document.getElementById('modal-text');
const closeBtn = document.querySelector('.close');

cards.forEach(card => {
    card.addEventListener('click', e => {
        e.preventDefault();
        modalTitle.textContent = card.dataset.title;
        modalText.textContent = card.dataset.text;
        modal.classList.add('show');
    });
});

closeBtn.addEventListener('click', () => {
    modal.classList.remove('show');
});

window.addEventListener('click', e => {
    if (e.target === modal) {
        modal.classList.remove('show');
    }
});

const fadeUpElements = document.querySelectorAll('.fade-up');
const fadeRightElements = document.querySelectorAll('.fade-right');

function animateFade(elements, type='up', delayStep=0.3) {
    elements.forEach((el, index) => {
        el.style.animationDelay = `${index * delayStep}s`;
        el.style.animationName = type === 'up' ? 'fadeUp' : 'fadeRight';
        el.style.animationDuration = '1s';
        el.style.animationFillMode = 'forwards';
        el.style.animationTimingFunction = 'ease';
    });
}

function animateCards(cards, delayStep=0.2) {
    cards.forEach((card, index) => {
        card.style.opacity = 0; // start hidden
        setTimeout(() => {
            card.style.animationName = 'fadeUp';
            card.style.animationDuration = '0.8s';
            card.style.animationFillMode = 'forwards';
            card.style.animationTimingFunction = 'ease';
        }, index * delayStep * 1000);
    });
}

animateFade(fadeUpElements, 'up', 0.3);
animateFade(fadeRightElements, 'right', 0.3);
animateCards(cards, 0.2);
