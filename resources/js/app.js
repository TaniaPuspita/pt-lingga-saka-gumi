import Alpine from 'alpinejs';
import { registerGalleryCarousel } from './components/gallery-carousel';

window.Alpine = Alpine;

registerGalleryCarousel(Alpine);

Alpine.start();