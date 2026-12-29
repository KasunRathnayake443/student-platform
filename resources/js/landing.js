import { initGhostFibers } from './ghost-fibers';

const heroFibers = document.getElementById('hero-fibers');

if (heroFibers) {
    initGhostFibers(heroFibers, {
        glowColor: heroFibers.dataset.glowColor || '#8b5cf6',
        lineColor: heroFibers.dataset.lineColor || undefined,
        secondaryColor: heroFibers.dataset.secondaryColor || undefined,
        layers: 3,
        twist: 1.2,
        threads: 72,
        fiberStyle: 'dots',
        depthOfField: 0.85,
        hoverEffect: 'focus',
        intro: true,
        mouseInteraction: true,
    });
}
