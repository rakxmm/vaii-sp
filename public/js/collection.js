// Filtering and sorting of the bottle collection without reloading the page,
// plus two AJAX calls: changing the rating in the table and deleting a bottle

class BottleList {
    constructor() {
        this.rows = Array.from(document.querySelectorAll('.bottle-row'));
        this.tbody = document.querySelector('tbody');
        this.search = document.querySelector('#search');
        this.country = document.querySelector('#country');
        this.count = document.querySelector('#bottle-count');
        // Only the links in the category list; table rows also have data-category
        this.categoryLinks = document.querySelectorAll('.category-list [data-category]');
        this.category = '';
        this.sortKey = '';
        this.ascending = true;
    }

    init() {
        this.search.addEventListener('input', () => this.filter());
        this.country.addEventListener('change', () => this.filter());
        document.querySelector('.filters-reset').addEventListener('click', () => this.reset());

        for (const link of this.categoryLinks) {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                this.selectCategory(link.dataset.category);
                this.filter();
            });
        }

        for (const button of document.querySelectorAll('[data-sort]')) {
            button.addEventListener('click', () => this.sort(button.dataset.sort));
        }

        for (const select of document.querySelectorAll('.rating-select')) {
            select.addEventListener('change', () => this.saveRating(select));
        }

        for (const form of document.querySelectorAll('.delete-form')) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                this.deleteBottle(form);
            });
        }
    }

    // AJAX: saves the rating chosen directly in the table, without reloading the page
    async saveRating(select) {
        const data = new FormData();
        data.append('id', select.dataset.id);
        data.append('rating', select.value);

        const response = await fetch(select.dataset.url, {
            method: 'POST',
            body: data,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) {
            alert('Could not save the rating.');
            return;
        }

        // The row keeps the saved rating, so sorting by rating still works
        const result = await response.json();
        const row = select.closest('.bottle-row');
        if (result.rating === null) {
            row.dataset.rating = 0;
        } else {
            row.dataset.rating = result.rating;
        }
    }

    // AJAX: sends the delete form in the background and removes the row from the table
    async deleteBottle(form) {
        if (!confirm('Really delete this bottle along with its notes?')) {
            return;
        }

        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) {
            alert('Could not delete the bottle.');
            return;
        }

        const row = form.closest('.bottle-row');
        row.remove();
        const index = this.rows.indexOf(row);
        this.rows.splice(index, 1);
        this.filter();
    }

    // Marks the clicked category as the selected one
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

    // Checks whether one row passes all three filters
    matches(row) {
        const text = (row.dataset.name + ' ' + row.dataset.producer).toLowerCase();
        if (!text.includes(this.search.value.toLowerCase())) {
            return false;
        }
        if (this.category !== '' && row.dataset.category !== this.category) {
            return false;
        }
        if (this.country.value !== '' && row.dataset.country !== this.country.value) {
            return false;
        }
        return true;
    }

    filter() {
        let visible = 0;
        for (const row of this.rows) {
            if (this.matches(row)) {
                row.hidden = false;
                visible++;
            } else {
                row.hidden = true;
            }
        }
        this.count.textContent = 'Showing ' + visible + ' of ' + this.rows.length;
    }

    reset() {
        this.search.value = '';
        this.country.value = '';
        this.selectCategory('');
        this.filter();
    }

    // Sorts the rows by the clicked column; a second click on the same column reverses the order
    sort(key) {
        if (this.sortKey === key) {
            this.ascending = !this.ascending;
        } else {
            this.sortKey = key;
            this.ascending = true;
        }

        this.rows.sort((a, b) => {
            let result;
            if (key === 'name') {
                result = a.dataset.name.localeCompare(b.dataset.name, 'sk');
            } else {
                result = Number(a.dataset[key]) - Number(b.dataset[key]);
            }
            if (this.ascending) {
                return result;
            }
            return -result;
        });

        // Appending an existing row moves it to the end, so the rows end up in the new order
        for (const row of this.rows) {
            this.tbody.append(row);
        }
    }
}

new BottleList().init();
