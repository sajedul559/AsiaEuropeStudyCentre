export function imagePicker() {
    return {
        imageUrl: null,
        fileInputId: null,
        init() {
            this.imageUrl = this.$el.dataset.initialImage
                ? this.$el.dataset.initialImage
                : null;
        },
        handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.imageUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
}

export function accordion() {
    return {
        open: false,
        init() {
            if (!this.$el) console.error('Accordion element not found');
        },
        toggle() {
            this.open = !this.open;
        }
    }
}

export function templateSwitcher() {
    return {
        selectedTemplate: null,
        templates: [],
        async fetchTemplate(templateSlug) {
            const response = await fetch(`/pages/template-data/${templateSlug}`);
            const html = await response.text();
            document.getElementById('templateContainer').innerHTML = html;
        }
    }
}
