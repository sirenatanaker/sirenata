import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

import "./bootstrap";

window.Chart = Chart;

// Scroll-linked vertical timeline progress fill (Detail Kursus & Detail Section)
document.addEventListener("DOMContentLoaded", () => {
    const tracks = Array.from(document.querySelectorAll("[data-scroll-timeline-track]"));
    if (!tracks.length) return;

    let ticking = false;

    const updateTimelineProgress = () => {
        ticking = false;
        const vh = window.innerHeight || document.documentElement.clientHeight;
        const maxScroll = Math.max(0, document.documentElement.scrollHeight - vh);
        const scrollY = window.scrollY || window.pageYOffset || 0;

        // Titik fokus di ~55% viewport; saat mendekati dasar halaman, meluncur mulus ke 100%
        const baseAnchor = vh * 0.55;
        const bottomBuffer = 200;
        const bottomRatio =
            maxScroll <= 0
                ? 1
                : Math.max(0, Math.min(1, (scrollY - (maxScroll - bottomBuffer)) / bottomBuffer));
        const anchorY = baseAnchor + (vh - baseAnchor) * bottomRatio;

        tracks.forEach((track) => {
            const fill = track.querySelector("[data-scroll-timeline-fill]");
            if (!fill) return;
            const rect = track.getBoundingClientRect();
            if (rect.height <= 0) return;

            const pct = Math.max(0, Math.min(100, ((anchorY - rect.top) / rect.height) * 100));
            fill.style.height = `${pct.toFixed(2)}%`;
        });
    };

    const requestUpdate = () => {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateTimelineProgress);
        }
    };

    window.addEventListener("scroll", requestUpdate, { passive: true });
    window.addEventListener("resize", requestUpdate, { passive: true });
    updateTimelineProgress();
});
