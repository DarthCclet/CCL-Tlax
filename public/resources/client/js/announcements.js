// Sistema de notificaciones de anuncios para el portal público
(function () {
    'use strict';

    const ANNOUNCEMENTS_KEY = 'announcements_viewed_session';
    const CHECK_INTERVAL = 300000;

    function hasViewedInSession() {
        return sessionStorage.getItem(ANNOUNCEMENTS_KEY) === 'true';
    }

    function markAsViewed() {
        sessionStorage.setItem(ANNOUNCEMENTS_KEY, 'true');
    }

    function createTopBanner(announcements) {
        const banner = document.createElement('div');
        banner.id = 'announcements-top-banner';
        banner.className = 'announcements-banner';
        banner.style.cssText = `
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            padding: 16px 24px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1001;
            animation: slideDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        `;

        const count = announcements.length;
        const text = count === 1
            ? 'Aviso importante: Hay una suspensión de actividades programada'
            : `Aviso importante: Hay ${count} suspensiones de actividades programadas`;

        banner.innerHTML = `
            <div style="display: flex; align-items: center; justify-content: center; gap: 16px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto;">
                <span style="font-size: 1rem; letter-spacing: 0.3px;">${text}</span>
                <button onclick="showAnnouncementsModal()" style="
                    background: white;
                    color: #dc2626;
                    border: none;
                    padding: 10px 24px;
                    border-radius: 8px;
                    font-weight: 600;
                    cursor: pointer;
                    font-size: 0.9rem;
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                " 
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'" 
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.15)'">
                    Ver detalles
                </button>
            </div>
        `;

        setTimeout(() => {
            adjustNavbarPosition(true);
            initScrollBehavior();
        }, 100);

        return banner;
    }

    function adjustNavbarPosition(hasBanner) {
        const navbar = document.querySelector('.navbar-static');
        const banner = document.getElementById('announcements-top-banner');

        if (navbar) {
            if (hasBanner && banner) {
                // Obtener la altura real del banner
                const bannerHeight = banner.offsetHeight;
                navbar.style.top = `${bannerHeight}px`;
                navbar.style.transition = 'top 0.3s ease';
            } else {
                navbar.style.top = '0';
            }
        }
    }

    let lastScrollTop = 0;
    let scrollTimeout;

    function handleScroll() {
        clearTimeout(scrollTimeout);

        scrollTimeout = setTimeout(() => {
            const banner = document.getElementById('announcements-top-banner');
            const navbar = document.querySelector('.navbar-static');

            if (!banner || !navbar) return;

            const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
            const bannerHeight = banner.offsetHeight;

            if (currentScroll > lastScrollTop && currentScroll > 50) {
                banner.style.transform = 'translateY(-100%)';
                navbar.style.top = '0';
            } else {
                banner.style.transform = 'translateY(0)';
                navbar.style.top = `${bannerHeight}px`;
            }

            lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        }, 10);
    }

    function initScrollBehavior() {
        window.addEventListener('scroll', handleScroll, { passive: true });
    }

    function removeScrollBehavior() {
        window.removeEventListener('scroll', handleScroll);
    }

    function createAnnouncementsModal(announcements) {
        const modal = document.createElement('div');
        modal.id = 'announcements-public-modal';
        modal.className = 'announcements-modal-custom';

        const eventsHTML = announcements.map((event, index) => {
            const startDate = new Date(event.start);
            const endDate = new Date(event.end);
            const dateText = formatDateRange(startDate, endDate);

            let gradientColor = 'linear-gradient(135deg, #dc2626 0%, #991b1b 100%)';

            if (event.className.includes('warning')) {
                gradientColor = 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)';
            } else if (event.className.includes('info')) {
                gradientColor = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
            } else if (event.className.includes('primary')) {
                gradientColor = 'linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)';
            }

            return `
                <div class="announcement-card" style="
                    background: white;
                    border-radius: 16px;
                    padding: 24px;
                    margin-bottom: 20px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    border-left: 5px solid;
                    border-image: ${gradientColor} 1;
                    animation: fadeInUp 0.5s ease-out ${index * 0.1}s both;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                " 
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0, 0, 0, 0.12)'" 
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.08)'">
                    <h3 style="
                        font-size: 1.25rem;
                        font-weight: 700;
                        color: #1f2937;
                        margin-bottom: 16px;
                        line-height: 1.4;
                    ">${escapeHtml(event.title)}</h3>
                    
                    <div style="
                        display: flex;
                        flex-direction: column;
                        gap: 12px;
                        color: #6b7280;
                        font-size: 0.95rem;
                    ">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-weight: 600; color: #374151; min-width: 120px;">Área afectada:</span>
                            <span>${escapeHtml(event.area)}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-weight: 600; color: #374151; min-width: 120px;">Fecha:</span>
                            <span>${dateText}</span>
                        </div>
                        ${event.description ? `
                            <div style="
                                margin-top: 8px;
                                padding-top: 16px;
                                border-top: 1px solid #e5e7eb;
                            ">
                                <p style="
                                    font-weight: 600;
                                    color: #374151;
                                    margin-bottom: 8px;
                                ">Información adicional:</p>
                                <p style="
                                    color: #6b7280;
                                    line-height: 1.6;
                                    margin: 0;
                                ">${escapeHtml(event.description)}</p>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }).join('');

        modal.innerHTML = `
            <div class="modal-backdrop-custom" onclick="closeAnnouncementsModal()"></div>
            <div class="modal-content-custom">
                <div class="modal-header-custom">
                    <h2 style="
                        font-size: 1.75rem;
                        font-weight: 700;
                        color: white;
                        margin: 0;
                        letter-spacing: -0.5px;
                    ">Avisos de Suspensión de Actividades</h2>
                    <button onclick="closeAnnouncementsModal()" style="
                        background: rgba(255, 255, 255, 0.2);
                        border: none;
                        color: white;
                        width: 36px;
                        height: 36px;
                        border-radius: 8px;
                        cursor: pointer;
                        font-size: 1.5rem;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: all 0.3s ease;
                        line-height: 1;
                    "
                    onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'; this.style.transform='rotate(90deg)'"
                    onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='rotate(0deg)'"
                    aria-label="Cerrar">&times;</button>
                </div>
                <div class="modal-body-custom">
                    <div style="
                        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                        border-radius: 12px;
                        padding: 20px;
                        margin-bottom: 24px;
                        border-left: 4px solid #3b82f6;
                    ">
                        <p style="
                            color: #1e40af;
                            line-height: 1.6;
                            margin: 0;
                            font-size: 0.95rem;
                        ">Le informamos sobre las siguientes suspensiones de actividades programadas. Por favor tome en cuenta estas fechas para planificar sus visitas.</p>
                    </div>
                    ${eventsHTML}
                </div>
                <div class="modal-footer-custom">
                    <button onclick="closeAnnouncementsModal()" style="
                        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
                        color: white;
                        border: none;
                        padding: 14px 32px;
                        border-radius: 10px;
                        font-weight: 600;
                        cursor: pointer;
                        font-size: 1rem;
                        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
                    "
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(220, 38, 38, 0.4)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)'">
                        Entendido
                    </button>
                </div>
            </div>
        `;

        return modal;
    }

    function formatDateRange(startDate, endDate) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        const start = startDate.toLocaleDateString('es-MX', options);

        if (startDate.toDateString() === endDate.toDateString()) {
            return start;
        }

        const end = endDate.toLocaleDateString('es-MX', options);
        return `${start} al ${end}`;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    async function fetchActiveAnnouncements() {
        try {
            const response = await fetch('/api/active-announcements');
            if (!response.ok) {
                throw new Error('Error al cargar anuncios');
            }
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching announcements:', error);
            return [];
        }
    }

    window.closeAnnouncementsModal = function () {
        const modal = document.getElementById('announcements-public-modal');
        if (modal) {
            modal.classList.add('modal-closing');
            setTimeout(() => {
                modal.remove();
                markAsViewed();
            }, 300);
        }
    };

    async function displayAnnouncements(forceShow = false) {
        const announcements = await fetchActiveAnnouncements();

        if (announcements.length === 0) {
            const existingBanner = document.getElementById('announcements-top-banner');
            if (existingBanner) {
                existingBanner.remove();
                adjustNavbarPosition(false);
                removeScrollBehavior();
            }
            return;
        }

        let banner = document.getElementById('announcements-top-banner');
        if (!banner) {
            banner = createTopBanner(announcements);
            document.body.insertBefore(banner, document.body.firstChild);
        }

        if (!hasViewedInSession() || forceShow) {
            const existingModal = document.getElementById('announcements-public-modal');
            if (existingModal) {
                existingModal.remove();
            }

            const modal = createAnnouncementsModal(announcements);
            document.body.appendChild(modal);

            setTimeout(() => {
                modal.classList.add('modal-active');
            }, 10);
        }
    }

    window.showAnnouncementsModal = function () {
        displayAnnouncements(true);
    };

    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes modalSlideUp {
            from {
                transform: translateY(40px) scale(0.95);
                opacity: 0;
            }
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .announcements-banner {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .announcements-modal-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .modal-backdrop-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            animation: modalFadeIn 0.3s ease-out;
            z-index: 1;
        }

        .announcements-modal-custom.modal-closing .modal-backdrop-custom {
            animation: modalFadeIn 0.3s ease-out reverse;
        }

        .modal-content-custom {
            position: relative;
            background: white;
            border-radius: 24px;
            max-width: 800px;
            width: 100%;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            animation: modalSlideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 2;
            overflow: hidden;
        }

        .announcements-modal-custom.modal-closing .modal-content-custom {
            animation: modalSlideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1) reverse;
        }

        .modal-header-custom {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 24px 24px 0 0;
        }

        .modal-body-custom {
            padding: 32px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-body-custom::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body-custom::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 10px;
        }

        .modal-body-custom::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        .modal-body-custom::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        .modal-footer-custom {
            padding: 24px 32px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: center;
            background: #f9fafb;
            border-radius: 0 0 24px 24px;
        }

        @media (max-width: 768px) {
            .announcements-banner {
                padding: 14px 16px;
            }
            
            .announcements-banner > div {
                flex-direction: column;
                gap: 12px;
            }

            .announcements-banner span {
                font-size: 0.9rem;
            }
            
            .announcements-banner button {
                width: 100%;
                max-width: 280px;
            }

            .announcements-modal-custom {
                padding: 12px;
            }

            .modal-content-custom {
                max-height: 90vh;
                border-radius: 20px;
            }

            .modal-header-custom {
                padding: 20px 20px;
                border-radius: 20px 20px 0 0;
            }

            .modal-header-custom h2 {
                font-size: 1.35rem !important;
            }

            .modal-body-custom {
                padding: 20px;
            }

            .modal-footer-custom {
                padding: 16px 20px;
                border-radius: 0 0 20px 20px;
            }

            .announcement-card {
                padding: 20px !important;
            }
        }

        @media (max-width: 991px) {
            /* Asegurar que el navbar móvil (hamburger menu) esté debajo del banner */
            .navbar-menu {
                top: 0 !important;
                z-index: 1000;
            }
            
            .navbar-menu.active {
                top: 0 !important;
            }
        }

        @media (max-width: 480px) {
            .modal-header-custom h2 {
                font-size: 1.15rem !important;
            }

            .announcement-card h3 {
                font-size: 1.1rem !important;
            }

            .announcements-banner {
                padding: 12px 12px;
            }

            .announcements-banner span {
                font-size: 0.85rem;
            }
        }
    `;
    document.head.appendChild(style);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            displayAnnouncements();
        });
    } else {
        displayAnnouncements();
    }

    setInterval(function () {
        fetchActiveAnnouncements().then(announcements => {
            if (announcements.length > 0) {
                let banner = document.getElementById('announcements-top-banner');
                if (!banner) {
                    banner = createTopBanner(announcements);
                    document.body.insertBefore(banner, document.body.firstChild);
                }
            } else {
                const existingBanner = document.getElementById('announcements-top-banner');
                if (existingBanner) {
                    existingBanner.remove();
                    adjustNavbarPosition(false);
                    removeScrollBehavior();
                }
            }
        });
    }, CHECK_INTERVAL);
})();