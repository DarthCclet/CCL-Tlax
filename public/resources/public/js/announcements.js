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
            padding: 12px 20px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1000;
            animation: slideDown 0.5s ease-out;
        `;

        const count = announcements.length;
        const text = count === 1
            ? 'Aviso importante: Hay una suspensión de actividades programada'
            : `Aviso importante: Hay ${count} suspensiones de actividades programadas`;

        banner.innerHTML = `
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap;">
                <i class="fas fa-exclamation-triangle" style="font-size: 1.2rem;"></i>
                <span style="font-size: 0.95rem;">${text}</span>
                <button onclick="showAnnouncementsModal()" style="
                    background: white;
                    color: #dc2626;
                    border: none;
                    padding: 6px 16px;
                    border-radius: 4px;
                    font-weight: 600;
                    cursor: pointer;
                    font-size: 0.85rem;
                    transition: all 0.3s ease;
                " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    Ver detalles
                </button>
            </div>
        `;

        return banner;
    }

    function createAnnouncementsModal(announcements) {
        const modal = document.createElement('div');
        modal.id = 'announcements-public-modal';
        modal.className = 'modal fade';
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('aria-hidden', 'true');
        modal.setAttribute('data-bs-backdrop', 'static');
        modal.setAttribute('data-bs-keyboard', 'false');

        const eventsHTML = announcements.map(event => {
            const startDate = new Date(event.start);
            const endDate = new Date(event.end);
            const dateText = formatDateRange(startDate, endDate);

            let iconClass = 'fa-exclamation-circle';
            let colorClass = 'danger';

            if (event.className.includes('warning')) {
                iconClass = 'fa-exclamation-triangle';
                colorClass = 'warning';
            } else if (event.className.includes('info')) {
                iconClass = 'fa-info-circle';
                colorClass = 'info';
            } else if (event.className.includes('primary')) {
                iconClass = 'fa-calendar-day';
                colorClass = 'primary';
            }

            return `
                <div class="alert alert-${colorClass} mb-3" style="border-left: 4px solid var(--bs-${colorClass}); animation: fadeInUp 0.5s ease-out;">
                    <div class="d-flex align-items-start">
                        <div style="font-size: 2rem; margin-right: 15px;">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">
                                <i class="fas fa-calendar-times me-2"></i>${escapeHtml(event.title)}
                            </h5>
                            <p class="mb-2">
                                <strong><i class="fas fa-building me-2"></i>Área afectada:</strong> ${escapeHtml(event.area)}
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-clock me-2"></i>Fecha:</strong> ${dateText}
                            </p>
                            ${event.description ? `
                                <p class="mb-0">
                                    <strong><i class="fas fa-info-circle me-2"></i>Información adicional:</strong><br>
                                    ${escapeHtml(event.description)}
                                </p>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Avisos de Suspensión de Actividades
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Le informamos sobre las siguientes suspensiones de actividades programadas. 
                            Por favor tome en cuenta estas fechas para planificar sus visitas.
                        </div>
                        ${eventsHTML}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                            <i class="fas fa-check me-2"></i>Entendido
                        </button>
                    </div>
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

    async function displayAnnouncements(forceShow = false) {
        const announcements = await fetchActiveAnnouncements();

        if (announcements.length === 0) {
            const existingBanner = document.getElementById('announcements-top-banner');
            if (existingBanner) {
                existingBanner.remove();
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

            if (typeof bootstrap !== 'undefined') {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();

                modal.addEventListener('hidden.bs.modal', function () {
                    markAsViewed();
                });
            }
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
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .announcements-banner {
            animation: slideDown 0.5s ease-out;
        }

        @media (max-width: 768px) {
            .announcements-banner {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
            
            .announcements-banner button {
                margin-top: 8px;
                width: 100%;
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
                }
            }
        });
    }, CHECK_INTERVAL);
})();