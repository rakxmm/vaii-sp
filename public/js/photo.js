class PhotoInput {
    constructor() {
        this.input = document.querySelector('#photo');
        this.preview = document.querySelector('#photo-new');
        this.maxSize = Number(this.input.dataset.maxSize);
    }

    init() {
        this.input.addEventListener('change', () => this.check());
    }

    check() {
        const file = this.input.files[0];
        if (file === undefined) {
            this.preview.hidden = true;
            return;
        }

        // setCustomValidity makes the browser refuse to send the form and show this message
        if (file.size > this.maxSize) {
            this.input.setCustomValidity('The photo can have at most 10 MB.');
            this.input.reportValidity();
            this.preview.hidden = true;
            return;
        }
        this.input.setCustomValidity('');

        // The chosen file is shown before uploading, through a temporary address made by the browser
        this.preview.src = URL.createObjectURL(file);
        this.preview.hidden = false;
    }
}

new PhotoInput().init();
