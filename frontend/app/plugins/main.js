export default defineNuxtPlugin((nuxtApp) => {
    if (process.client) {

        // Login Section Toggle
        const LoginButton = document.querySelectorAll('.login');
        const LoginSection = document.querySelector('.login-section');

        LoginButton.forEach(button => {
            button.addEventListener('click', () => {
                LoginSection.classList.toggle('-right-full');
                LoginSection.classList.toggle('right-0');
            });
        });
        // Close Login Section
        const CloseLogin = document.querySelectorAll('.close-login');
        CloseLogin.forEach(button => {
            button.addEventListener('click', () => {
                LoginSection.classList.toggle('-right-full');
                LoginSection.classList.toggle('right-0');
            });
        });

        // Password visibility toggle
        const togglePassword = document.querySelectorAll('.toggle-password');
        const passwordVisibility = document.querySelector('.password-visibility');
        const passwordHidden = document.querySelector('.password-visibility-off');
        const passwordField = document.querySelector('#password');

        togglePassword.forEach(item => {
            item.addEventListener('click', () => {
                console.log(passwordField.type);

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    passwordVisibility.classList.toggle('opacity-100');
                    passwordHidden.classList.toggle('opacity-0');
                } else {
                    passwordField.type = 'password';
                    passwordHidden.classList.toggle('opacity-0');
                    passwordVisibility.classList.toggle('opacity-100');
                }
            });
        });


        // Customer Popup Nav Toggle
        const customerButton = document.querySelector('.customer-btn');
        const customerPopupNav = document.querySelector('.customer-popup-nav');

        customerButton.addEventListener('click', () => {
            customerPopupNav.classList.toggle('rotate-x-90');
            customerPopupNav.classList.toggle('rotate-x-0');
        });
        // Close customer popup when clicking outside
        document.addEventListener('click', (event) => {
            const isClickInside = customerButton.contains(event.target) || customerPopupNav.contains(event.target);
            if (!isClickInside) {
                if (!customerPopupNav.classList.contains('rotate-x-90')) {
                    customerPopupNav.classList.add('rotate-x-90');
                    customerPopupNav.classList.remove('rotate-x-0');
                }
            }
        });


        // Search Section Toggle
        const searchButton = document.querySelectorAll('.search-btn');
        const searchSection = document.querySelector('.search-section');

        searchButton.forEach(button => {
            button.addEventListener('click', () => {
                searchSection.classList.toggle('-right-full');
                searchSection.classList.toggle('right-0');
            });
        });

        // Close Search Section
        const CloseSearch = document.querySelector('.close-search');
        CloseSearch.addEventListener('click', () => {
            searchSection.classList.toggle('-right-full');
            searchSection.classList.toggle('right-0');
        });


        // Cart Section Toggle
        const cartButton = document.querySelectorAll('.cart');
        const cartSection = document.querySelector('.cart-section');

        cartButton.forEach(button => {
            button.addEventListener('click', () => {
                cartSection.classList.toggle('-right-full');
                cartSection.classList.toggle('right-0');
            });
        });

        // Close Cart Section
        const CloseCart = document.querySelector('.close-cart');
        CloseCart.addEventListener('click', () => {
            cartSection.classList.toggle('-right-full');
            cartSection.classList.toggle('right-0');
        });


        // Mobile Navigation Toggle
        const mobileNavButton = document.querySelector('.mobile-nav-btn');
        const navigation = document.querySelector('.navigation');

        mobileNavButton.addEventListener('click', () => {
            console.log('navigation toggle');

            navigation.classList.toggle('-left-full');
            navigation.classList.toggle('left-0');
        });

        // Close Navigation Section
        const CloseNavigation = document.querySelector('.close-nav');
        CloseNavigation.addEventListener('click', () => {
            navigation.classList.toggle('-left-full');
            navigation.classList.toggle('left-0');
        });

        // Submenu Toggle
        let resizeTimer;
        function handleClick(event) {
            const item = event.currentTarget;
            const subMenu = item.querySelector('.nav-sub-group');
            const navAngle = item.querySelector('.nav-angle');

            if (subMenu) {
                subMenu.classList.toggle('hidden');
                navAngle.classList.toggle('rotate-90');
            }
        }

        function subMenuToggle() {
            const navItems = document.querySelectorAll('.nav-item');

            navItems.forEach(item => {
                item.removeEventListener('click', handleClick);

                if (window.innerWidth < 1024) {
                    item.addEventListener('click', handleClick);
                } else {
                    const subMenu = item.querySelector('.nav-sub-group');
                    const navAngle = item.querySelector('.nav-angle');
                    if (subMenu) {
                        subMenu.classList.add('hidden');
                    }
                    if (navAngle) {
                        navAngle.classList.remove('rotate-90');
                    }
                }
            });
        }

        if (document.readyState === 'complete') {
            subMenuToggle();
        } else {
            window.addEventListener('load', subMenuToggle, { once: true });
        }

        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                subMenuToggle();
            }, 300);
        });


        // Tab Functionality
        const router = nuxtApp.$router 
        const reInitTabs = () => {
            // Wait for DOM to fully update after route change
            setTimeout(() => {
                requestAnimationFrame(() => initTab())
            }, 200)
        }

        onNuxtReady(() => initTab())

        router.afterEach(() => {
            reInitTabs()
        })


    }
});

const initTab = () => {
    const containers = document.querySelectorAll('.tab-container')
    if (!containers.length) return

    containers.forEach(container => {
        const tabs = container.querySelectorAll('.tab-item')
        const contents = container.querySelectorAll('.tab-content')

        tabs.forEach(tab => {
            // ✅ Avoid adding duplicate listeners
            if (tab.dataset.listenerAdded) return
            tab.dataset.listenerAdded = 'true'

            tab.addEventListener('click', () => {
                const targetId = tab.dataset.target

                // Remove active state only inside this container
                tabs.forEach(t => t.classList.remove('active'))
                contents.forEach(c => c.classList.remove('active'))

                // Activate clicked tab + its target content
                tab.classList.add('active')
                container.querySelector(`#${targetId}`)?.classList.add('active')
            })
        })
    })
}
