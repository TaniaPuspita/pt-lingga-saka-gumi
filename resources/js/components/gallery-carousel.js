export function registerGalleryCarousel(Alpine) {
    Alpine.data('galleryCarousel', (items) => ({
        activeIndex: 0,
        items,
        viewerOpen: false,

        itemAt(offset) {
            const index =
                (this.activeIndex + offset + this.items.length) % this.items.length;

            return this.items[index];
        },

        move(step) {
            if (this.items.length === 0) {
                return;
            }

            this.activeIndex =
                (this.activeIndex + step + this.items.length) % this.items.length;
        },

        setIndex(index) {
            this.activeIndex =
                (index + this.items.length) % this.items.length;
        },

        openViewer() {
            this.viewerOpen = true;

            this.$nextTick(() => {
                this.$refs.closeButton?.focus();
            });
        },

        closeViewer() {
            this.viewerOpen = false;

            this.$nextTick(() => {
                this.$refs.openButton?.focus();
            });
        },
    }));
}