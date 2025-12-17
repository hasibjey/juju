import { defineStore } from 'pinia';
import slider1 from '@/assets/images/sliders/s-1_2048x.webp'
import slider2 from '@/assets/images/sliders/s-2_2048x.webp'
import slider3 from '@/assets/images/sliders/s-3_2048x.webp'

export const useSliderStore = defineStore('slider', {
    state: () => ({
        sliders: [
            {id: 1, image: slider1, alt: 'Slider 1'},
            {id: 2, image: slider2, alt: 'Slider 2'},
            {id: 3, image: slider3, alt: 'Slider 3'}
        ],
    }),
    
});