// Interactivity of the bottle collection page, using AJAX (fetch):
// 1. filtering, sorting and paging load a new list without reloading the page,
// 2. the rating is saved directly in the table,
// 3. a bottle is deleted in the background.
// The list is replaced after every load, so the events are caught on the #bottle-list element
// that stays on the page (event delegation) and not on the buttons themselves.

class BottleList {
    constructor() {
        this.list = document.querySelector('#bottle-list');
        // The CSRF token is in the page header; requests that change data must send it
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    }

    init() {
        // Sending the filter form (Filter button or Enter in the search field)
        this.list.addEventListener('submit', (event) => {
            if (event.target.classList.contains('filters')) {
                event.preventDefault();
                this.loadFromForm(event.target);
            }
            if (event.target.classList.contains('delete-form')) {
                event.preventDefault();
                this.deleteBottle(event.target);
            }
        });

        // Changing a select: country or category filter, or the rating of a bottle
        this.list.addEventListener('change', (event) => {
            if (event.target.classList.contains('auto-submit')) {
                this.loadFromForm(event.target.form);
            }
            if (event.target.classList.contains('rating-select')) {
                this.saveRating(event.target);
            }
        });

        // Clicking a sort link in the table heading, a page number or "Reset filters"
        this.list.addEventListener('click', (event) => {
            const link = event.target.closest('th a, .pagination a, .ajax-link');
            if (link !== null) {
                event.preventDefault();
                this.loadList(link.href);
            }
        });

        // The browser's Back and Forward buttons load the list of the address they return to
        window.addEventListener('popstate', () => this.loadList(location.href, false));
    }

    // Builds the address from the filter form, e.g. ?c=collection&search=vin&country=&category=2
    loadFromForm(form) {
        const params = new URLSearchParams(new FormData(form));
        this.loadList('?' + params.toString());
    }

    // AJAX: asks the server for the list of the given address and puts it into the page
    async loadList(url, remember = true) {
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) {
            alert('Could not load the bottles.');
            return;
        }
        this.list.innerHTML = await response.text();

        // The address in the browser changes too (HTML5 History API), so the page can be bookmarked or reloaded
        if (remember) {
            history.pushState(null, '', url);
        }
    }

    // AJAX: saves the rating chosen directly in the table, without reloading the page
    async saveRating(select) {
        const data = new FormData();
        data.append('id', select.dataset.id);
        data.append('rating', select.value);
        data.append('csrf_token', this.csrfToken);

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

    // AJAX: sends the delete form in the background, then loads the current page of the list again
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

        // The reloaded list has the right count and moves the next bottle up from the following page
        this.loadList(location.href, false);
    }
}

new BottleList().init();
