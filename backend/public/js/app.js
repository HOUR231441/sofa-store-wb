const header = document.querySelector('.site-header');
const navToggle = document.querySelector('.nav-toggle');

if (header && navToggle) {
    navToggle.addEventListener('click', () => {
        const isOpen = header.classList.toggle('nav-open');
        navToggle.setAttribute('aria-expanded', String(isOpen));
    });
}

const productGrid = document.querySelector('#productGrid');
const loadMore = document.querySelector('#loadMore');

if (productGrid && loadMore) {
    const cards = Array.from(productGrid.querySelectorAll('.product-card'));
    const pageSize = 6;
    let visibleCount = pageSize;

    const renderCards = () => {
        cards.forEach((card, index) => {
            card.classList.toggle('is-hidden', index >= visibleCount);
        });

        loadMore.style.display = visibleCount >= cards.length ? 'none' : 'block';
    };

    loadMore.addEventListener('click', () => {
        visibleCount += pageSize;
        renderCards();
    });

    renderCards();
}

const orderNotification = document.querySelector('.order-notification');

if (orderNotification) {
    const closeButton = orderNotification.querySelector('.order-notification-close');
    const closeNotification = () => orderNotification.classList.add('is-closing');

    closeButton?.addEventListener('click', closeNotification);
    window.setTimeout(closeNotification, 6000);
}
