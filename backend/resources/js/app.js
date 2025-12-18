import './bootstrap';
import xMultiImageUpload from './x_multi_image_uploder.js';
import xMultiSelector from './x_multi_selector.js';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (typeof window !== 'undefined') {
    window.xMultiImageUpload = xMultiImageUpload;
    window.xMultiSelector = xMultiSelector;
}

const zbItems = document.querySelectorAll(".zb-nav-item");
const zbSubNavGroup = document.querySelectorAll(".zb-sub-nav-group");

zbItems.forEach((item, i) => {
    item.addEventListener("click", (e) => {
        const navLink = e.target;
        const arrow = e.target.children[2];
        const subNav = e.target.nextElementSibling;

        // Lick active
        if (navLink) {
            if (navLink.classList.contains("active")) {
                navLink.classList.remove("active");
                if (arrow) arrow.classList.remove("-rotate-90");
            } else {
                zbItems.forEach((item) => {
                    item.children[0].classList.remove("active");
                    if (item.children[0].children[2])
                        if (item.children[0].children[2])
                            item.children[0].children[2].classList.remove("rotate-0");
                });
                navLink.classList.add("active");
                if (arrow) arrow.classList.add("-rotate-90");
            }
        }

        // Sub navigation toggle
        if (subNav) {

            if (subNav.classList.contains("sub-active")) {
                subNav.classList.remove("sub-active");
                subNav.classList.add("active");
            } else {
                zbSubNavGroup.forEach((sub) => {
                    sub.classList.remove("sub-active");
                    sub.classList.add("active");
                });
                subNav.classList.add("sub-active");
                subNav.classList.remove("active");
            }
        }
    });
});

/**
 * Aside toggle
 */
const navBar = document.querySelector(".nav-bar");
const aside = document.querySelector(".aside");
const asideBlank = document.querySelector(".aside-blank");
let windowWidth = window.innerWidth;
window.addEventListener("resize", () => {
    windowWidth = window.innerWidth;
});

if (navBar) {
    navBar.addEventListener("click", (e) => {
        if (windowWidth <= 1279) {
            aside.classList.toggle("active-sm");
        } else {
            aside.classList.toggle("active");
            asideBlank.classList.toggle("!w-0");
        }
    });
}

/**
 * Custom upload file
 */
const inputFile = document.querySelector(".custom-file-upload");
const textFile = document.querySelector(".custom-file-upload p");
const fileButton = document.querySelector(".custom-file-upload button");

if (fileButton) {
    fileButton.addEventListener("click", (e) => {
        e.preventDefault();
        e.target.previousElementSibling.previousElementSibling.click();
    });
}

if (inputFile) {
    inputFile.addEventListener("change", (e) => {
        let fileName =
            e.target.files.length > 0 ? e.target.files[0].name : "Choose file";
        e.target.nextElementSibling.textContent = fileName;
    });
}

/**
 * Full screen the browser window
 */
const toggleFullScreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch((err) => {
            alert(`Error: ${err.message}`);
        });
    } else {
        document.exitFullscreen();
    }
};



document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.otp-input');

    inputs.forEach((input, index) => {

        // Allow only digits & move next
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');

            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        // Backspace → previous input
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const countdownEl = document.getElementById('countdown');
    const resendEl = document.getElementById('resend');

    if(!countdownEl || !resendEl) {
        return;
    }

    let time = 60; // 1 minute in seconds

    const timer = setInterval(() => {
        const minutes = Math.floor(time / 60);
        const seconds = time % 60;

        countdownEl.textContent = `Resend code after ${minutes}:${seconds.toString().padStart(2, '0')}`;

        time--;

        if (time < 0) {
            clearInterval(timer);
            countdownEl.style.display = 'none';
            resendEl.style.display = 'inline-block';
        }
    }, 1000);
});
