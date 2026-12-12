import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.Chart = Chart;

function renderLucideIcons() {
    createIcons({
        icons,
        attrs: {
            'stroke-width': '2',
        },
    });
}

document.addEventListener('DOMContentLoaded', () => {
    renderLucideIcons();
});

Alpine.start();

document.addEventListener('alpine:initialized', () => {
    renderLucideIcons();
});