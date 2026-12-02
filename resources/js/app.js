import './bootstrap';
import Alpine from 'alpinejs';

window.loadFormnexaPdf = () => (window.FormnexaPdf
    ? Promise.resolve(window.FormnexaPdf)
    : import('./pdf-tools').then(() => window.FormnexaPdf));

window.Alpine = Alpine;
Alpine.start();
