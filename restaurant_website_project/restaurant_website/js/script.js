document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    const search = document.getElementById('menuSearch');
    const grid = document.getElementById('menuGrid');
    if (search && grid) {
        const cards = [...grid.querySelectorAll('.menu-item')];
        const buttons = [...document.querySelectorAll('.filter-btn')];
        let activeCategory = 'all';

        function filterMenu() {
            const term = search.value.trim().toLowerCase();
            let visible = 0;
            cards.forEach(card => {
                const matchesText = card.dataset.name.includes(term) || card.textContent.toLowerCase().includes(term);
                const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
                const show = matchesText && matchesCategory;
                card.hidden = !show;
                if (show) visible++;
            });
            const empty = document.getElementById('noResults');
            if (empty) empty.hidden = visible !== 0;
        }

        search.addEventListener('input', filterMenu);
        buttons.forEach(button => button.addEventListener('click', () => {
            buttons.forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            activeCategory = button.dataset.filter;
            filterMenu();
        }));
    }
});
