// Interactivity of the bottle collection page. Filtering, sorting and paging are done on the server,
// this file adds two AJAX calls (changing the rating in the table, deleting a bottle)
// and sends the filter form right after a select is changed.

class BottleList {
    constructor() {
        this.filterForm = document.querySelector('.filters');
        this.count = document.querySelector('#bottle-count');
        this.total = Number(this.count.dataset.total);
    }

    init() {
        // Choosing a country or a category sends the filter form at once, no need to click "Filter"
        for (const select of document.querySelectorAll('.auto-submit')) {
            select.addEventListener('change', () => this.filterForm.submit());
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

        // A short note next to the select shows that the rating was saved
        const result = await response.json();
        this.showSaved(select, result.rating);
    }

    // Shows "Saved" (or "Rating removed") next to the select for two seconds
    showSaved(select, rating) {
        const note = document.createElement('span');
        note.className = 'muted';
        if (rating === null) {
            note.textContent = ' Rating removed';
        } else {
            note.textContent = ' Saved';
        }
        select.after(note);
        setTimeout(() => note.remove(), 2000);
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

        form.closest('.bottle-row').remove();
        this.total--;
        this.count.textContent = 'Found: ' + this.total;

        // When the last row of the page is gone, the page is loaded again to show the next bottles
        if (document.querySelectorAll('.bottle-row').length === 0) {
            location.reload();
        }
    }
}

new BottleList().init();
