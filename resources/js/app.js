import { initCosmicBackground, initLightningPreloader } from './cosmic';

const bootCosmic = () => {
    if (window.__cosmicPortfolioBooted) return;
    window.__cosmicPortfolioBooted = true;
    initCosmicBackground();
    initLightningPreloader();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootCosmic, { once: true });
} else {
    bootCosmic();
}
