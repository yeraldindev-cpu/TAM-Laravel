// =========== LOAD COMPONENTS ===========
// Carga el header y footer dinámicamente desde componentes HTML

document.addEventListener('DOMContentLoaded', function() {
    const basePath = './';

    // Cargar CSS del header si no está cargado
    if (!document.querySelector('link[href*="header.css"]')) {
        const headerCSS = document.createElement('link');
        headerCSS.rel = 'stylesheet';
        headerCSS.href = basePath + 'assets/css/header.css';
        document.head.appendChild(headerCSS);
    }

    async function guardProtectedPages() {
        const publicPages = ['login.html', 'forgot_password.html', 'reset_password.html'];
        const currentPage = window.location.pathname.split('/').pop().toLowerCase() || 'index.html';

        if (!publicPages.includes(currentPage)) {
            try {
                const response = await fetch(basePath + 'backend/check_session.php', {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store'
                });

                if (!response.ok) {
                    throw new Error('Sesión no verificada');
                }

                const session = await response.json();
                if (!session.loggedIn) {
                    window.location.href = 'login.html';
                }
            } catch (error) {
                window.location.href = 'login.html';
            }
        }
    }

    guardProtectedPages();

    function loadHeader() {
        const headerDiv = document.getElementById('header');
        if (!headerDiv) {
            console.warn('Elemento #header no encontrado');
            return;
        }

        fetch(basePath + 'components/header.html')
            .then(res => {
                if (!res.ok) {
                    throw new Error(`Error HTTP: ${res.status} - ${res.statusText}`);
                }
                return res.text();
            })
            .then(data => {
                headerDiv.innerHTML = data;
                console.log('Header cargado exitosamente');
                initHeaderListeners();
                setActiveNavLink();
                updateCartCount();
                updateUserUI();
            })
            .catch(err => {
                console.error('Error cargando header:', err);
                headerDiv.innerHTML = `
                    <header class="header">
                        <div class="header-container" style="background: #d32f2f; color: white; padding: 15px; text-align: center; border-radius: 8px;">
                            <div>⚠️ Error cargando header: ${err.message}</div>
                            <div style="font-size: 12px; margin-top: 5px;">Revisa la consola para más detalles</div>
                        </div>
                    </header>
                `;
            });
    }

    function loadFooter() {
        const footerDiv = document.getElementById('footer');
        if (!footerDiv) {
            console.warn('Elemento #footer no encontrado');
            return;
        }

        fetch(basePath + 'components/footer.html')
            .then(res => {
                if (!res.ok) {
                    throw new Error(`Error HTTP: ${res.status} - ${res.statusText}`);
                }
                return res.text();
            })
            .then(data => {
                footerDiv.innerHTML = data;
                console.log('Footer cargado exitosamente');
                loadFooterCSS();
            })
            .catch(err => {
                console.error('Error cargando footer:', err);
                footerDiv.innerHTML = `
                    <footer class="footer" style="background: #d32f2f; color: white; padding: 15px; text-align: center; border-radius: 8px;">
                        <div>⚠️ Error cargando footer: ${err.message}</div>
                        <div style="font-size: 12px; margin-top: 5px;">Revisa la consola para más detalles</div>
                    </footer>
                `;
            });
    }

    function loadFooterCSS() {
        if (document.querySelector('link[href*="footer.css"]')) return;

        const footerCSS = document.createElement('link');
        footerCSS.rel = 'stylesheet';
        footerCSS.href = basePath + 'assets/css/components/footer.css';
        footerCSS.onload = function() {
            console.log('CSS del footer cargado');
        };
        footerCSS.onerror = function() {
            console.error('Error cargando CSS del footer');
        };
        document.head.appendChild(footerCSS);
    }

    function initHeaderListeners() {
        // Botón de menú móvil
        const menuToggle = document.getElementById('menuToggle');
        const menuDropdown = document.getElementById('menuDropdown');

        if (menuToggle && menuDropdown) {
            menuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const isOpen = menuDropdown.classList.contains('open');
                menuDropdown.classList.toggle('open');
                menuToggle.classList.toggle('open');
            });

            // Cerrar menú al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!menuToggle.contains(e.target) && !menuDropdown.contains(e.target)) {
                    menuDropdown.classList.remove('open');
                    menuToggle.classList.remove('open');
                }
            });
        }

        // Buscador
        const searchButton = document.getElementById('searchButton');
        const searchInput = document.getElementById('searchInput');

        if (searchButton && searchInput) {
            searchButton.addEventListener('click', function() {
                const query = searchInput.value.trim();
                if (query) {
                    // Redirigir a catálogo con búsqueda
                    window.location.href = `catalogo.html?search=${encodeURIComponent(query)}`;
                }
            });

            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchButton.click();
                }
            });
        }

        // Actualizar contador del carrito móvil
        updateMobileCartCount();
    }

    function setActiveNavLink() {
        const currentPath = window.location.pathname.split('/').pop().toLowerCase() || 'index.html';
        const navLinks = document.querySelectorAll('.nav-link[data-page]');

        navLinks.forEach(link => {
            const page = link.getAttribute('data-page');
            let isActive = false;

            if (currentPath === 'index.html' && page === 'index') isActive = true;
            else if (currentPath.includes(page)) isActive = true;

            link.classList.toggle('active', isActive);
        });
    }

    async function updateCartCount() {
        let total = 0;
        const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';

        if (isLoggedIn) {
            try {
                const response = await fetch(basePath + 'backend/carrito.php?action=list');
                const data = await response.json();
                if (data.success && Array.isArray(data.items)) {
                    total = data.items.reduce((acc, item) => acc + (item.cantidad || 1), 0);
                } else {
                    const cart = JSON.parse(localStorage.getItem('tamCart') || '[]');
                    total = cart.reduce((acc, item) => acc + (item.quantity || 1), 0);
                }
            } catch (err) {
                const cart = JSON.parse(localStorage.getItem('tamCart') || '[]');
                total = cart.reduce((acc, item) => acc + (item.quantity || 1), 0);
            }
        } else {
            const cart = JSON.parse(localStorage.getItem('tamCart') || '[]');
            total = cart.reduce((acc, item) => acc + (item.quantity || 1), 0);
        }

        // Actualizar contador principal
        const navCount = document.getElementById('navCartCount');
        if (navCount) {
            navCount.textContent = total;
            navCount.style.display = total > 0 ? 'flex' : 'none';
        }

        // Actualizar contador móvil
        updateMobileCartCount(total);
    }

    function updateMobileCartCount(total = null) {
        if (total === null) {
            const cart = JSON.parse(localStorage.getItem('tamCart') || '[]');
            total = cart.reduce((acc, item) => acc + (item.quantity || 1), 0);
        }

        const mobileCount = document.getElementById('mobileCartCount');
        if (mobileCount) {
            mobileCount.textContent = total > 0 ? total : '';
            mobileCount.classList.toggle('hide', total === 0);
        }
    }

    function updateUserUI() {
        const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
        const userName = localStorage.getItem('userName');

        // Mostrar/ocultar elementos según estado de login
        const userIcons = document.querySelector('.user-icons');
        if (userIcons) {
            userIcons.style.display = isLoggedIn ? 'flex' : 'none';
        }

        // Actualizar nombre de usuario si está disponible
        if (isLoggedIn && userName) {
            console.log(`Usuario logueado: ${userName}`);
        }
    }

    loadHeader();
    loadFooter();
    window.updateCartCount = updateCartCount;
});

function logout() {
    if (confirm('¿Cerrar sesión?')) {
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('userName');
        localStorage.removeItem('userId');
        window.location.href = 'login.html';
    }
}
