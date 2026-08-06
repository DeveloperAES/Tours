import { Splide } from '@splidejs/splide';
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';
import "@splidejs/splide/css";

document.addEventListener('DOMContentLoaded', () => {
    const categoriesSplide = document.querySelector('#categories-splide');
    if (categoriesSplide) {
        new Splide(categoriesSplide, {
            type: 'slide',
            perPage: 4,
            perMove: 1,
            gap: '1.25rem',
            pagination: false,
            arrows: false,
            breakpoints: {
                1200: {
                    perPage: 3,
                    gap: '16px',
                },
                992: {
                    perPage: 2,
                    gap: '16px',
                },
                576: {
                    perPage: 1.2,
                    gap: '12px',
                }
            }
        }).mount();
    }

    const reviewsSplide = document.querySelector('#reviews-splide');
    if (reviewsSplide) {
        new Splide(reviewsSplide, {
            type: 'slide',
            perPage: 3,
            perMove: 1,
            gap: '1.25rem',
            pagination: false,
            arrows: true,
            breakpoints: {
                992: {
                    perPage: 2,
                    gap: '1rem',
                },
                640: {
                    perPage: 1,
                    gap: '1rem',
                }
            }
        }).mount();
    }
});