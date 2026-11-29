// Filtering and sorting of the bottle collection without reloading the page

// Lowercase and without diacritics, so "skalicky" also finds "Skalický"
function normalize(text) {
    return text.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
}

// Numbers are compared as numbers, texts alphabetically
function compare(a, b) {
    return isNaN(a) ? a.localeCompare(b, 'sk') : a - b;
}

class BottleList {
    constructor() {
        this.rows = Array.from(document.querySelectorAll('.bottle-row'));
        this.tbody = document.querySelector('.bottle-table tbody');
        this.search = document.querySelector('#search');
        this.country = document.querySelector('#country');
        this.count = document.querySelector('#bottle-count');
        this.categoryLinks = document.querySelectorAll('[data-category]');
        this.category = '';
        this.sortKey = null;
        this.ascending = true;
    }

    init() {
        this.search.addEventListener('input', () => this.filter());
        this.country.addEventListener('change', () => this.filter());
        document.querySelector('.filters-reset').addEventListener('click', () => this.reset());

        for (const link of this.categoryLinks) {
            link.addEventListener('click', event => {
                event.preventDefault();
                this.selectCategory(link.dataset.category);
                this.filter();
            });
        }

        for (const button of document.querySelectorAll('[data-sort]')) {
            button.addEventListener('click', () => this.sort(button.dataset.sort));
        }
    }

    selectCategory(category) {
        this.category = category;
        for (const link of this.categoryLinks) {
            if (link.dataset.category === category) {
                link.setAttribute('aria-current', 'true');
            } else {
                link.removeAttribute('aria-current');
            }
        }
    }

    matches(bottle) {
        return normalize(bottle.name + ' ' + bottle.producer).includes(normalize(this.search.value))
            && (this.category === '' || bottle.category === this.category)
            && (this.country.value === '' || bottle.country === this.country.value);
    }

    filter() {
        let visible = 0;
        for (const row of this.rows) {
            row.hidden = !this.matches(row.dataset);
            if (!row.hidden) {
                visible++;
            }
        }
        this.count.textContent = `Zobrazené: ${visible} z ${this.rows.length}`;
    }

    reset() {
        this.search.value = '';
        this.country.value = '';
        this.selectCategory('');
        this.filter();
    }

    // A second click on the same column reverses the order
    sort(key) {
        this.ascending = this.sortKey === key ? !this.ascending : true;
        this.sortKey = key;
        this.rows.sort((a, b) => compare(a.dataset[key], b.dataset[key]) * (this.ascending ? 1 : -1));
        this.rows.forEach(row => this.tbody.append(row));
    }
}

new BottleList().init();
