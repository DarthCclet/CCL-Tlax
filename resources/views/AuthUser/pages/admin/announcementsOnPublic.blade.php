@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">

    <style>
        .fc {
            max-width: 100%;
        }

        .fc .fc-toolbar.fc-header-toolbar {
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .fc .fc-button {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.25rem;
        }

        .fc .fc-button-primary {
            background-color: #125B4D;
            border-color: #125B4D;
        }

        .fc .fc-button-primary:hover {
            background-color: #125B4D;
            border-color: #125B4D;
        }

        .fc .fc-button-primary:disabled {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .fc-event {
            cursor: pointer;
            border-radius: 0.25rem;
            padding: 2px 4px;
        }

        .event-primary {
            background-color: #125B4D !important;
            border-color: #125B4D !important;
        }

        .event-secondary {
            background-color: #6c757d !important;
            border-color: #6c757d !important;
        }

        .event-success {
            background-color: #2ca87f !important;
            border-color: #2ca87f !important;
        }

        .event-danger {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
        }

        .event-warning {
            background-color: #f59e0b !important;
            border-color: #f59e0b !important;
        }

        .event-info {
            background-color: #3b82f6 !important;
            border-color: #3b82f6 !important;
        }

        @media (max-width: 768px) {
            .fc .fc-toolbar.fc-header-toolbar {
                font-size: 0.875rem;
            }

            .fc .fc-toolbar-chunk {
                margin-bottom: 0.5rem;
            }
        }
    </style>

    <style>
        .swal2-container {
            z-index: 9999 !important;
        }

        .swal2-container.swal2-backdrop-show {
            z-index: 9998 !important;
        }
    </style>
@endpush

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            @include('AuthUser.components.breadcrumb', [
                'title' => 'Anuncios en página',
                'breadcrumbs' => [
                    ['title' => 'Inicio', 'route' => 'admin-index'],
                    ['title' => 'Tablero', 'route' => 'admin-index'],
                    ['title' => 'Anuncios en página', 'active' => true]
                ]
            ])

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Gestión de anuncios de cierre</h5>
                            <p class="text-muted mb-0">Configure los días y horarios en que no habrá actividades. Los
                                anuncios se mostrarán automáticamente 3 días antes del evento.</p>
                        </div>
                        <div class="card-body position-relative">
                            <div id="calendar" class="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles del evento -->
    <div class="modal fade" id="calendar-modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="calendar-modal-title f-w-600 text-truncate">Detalles del evento</h3>
                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                        <i class="ti ti-x f-20"></i>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="avtar avtar-xs bg-light-secondary">
                                <i class="ti ti-heading f-20"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1"><b>Título</b></h5>
                            <p class="pc-event-title text-muted"></p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="avtar avtar-xs bg-light-warning">
                                <i class="ti ti-building f-20"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1"><b>Área</b></h5>
                            <p class="pc-event-area text-muted"></p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="avtar avtar-xs bg-light-danger">
                                <i class="ti ti-calendar-event f-20"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1"><b>Fecha</b></h5>
                            <p class="pc-event-date text-muted"></p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="avtar avtar-xs bg-light-primary">
                                <i class="ti ti-file-text f-20"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1"><b>Descripción</b></h5>
                            <p class="pc-event-description text-muted"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <ul class="list-inline me-auto mb-0">
                        <li class="list-inline-item align-bottom">
                            <a href="#" id="pc_event_remove" class="avtar avtar-s btn-link-danger btn-pc-default w-sm-auto"
                                data-bs-toggle="tooltip" title="Eliminar">
                                <i class="ti ti-trash f-18"></i>
                            </a>
                        </li>
                        <li class="list-inline-item align-bottom">
                            <a href="#" id="pc_event_edit" class="avtar avtar-s btn-link-success btn-pc-default"
                                data-bs-toggle="tooltip" title="Editar">
                                <i class="ti ti-edit-circle f-18"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="flex-grow-1 text-end">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas para agregar/editar evento -->
    <div class="offcanvas offcanvas-end cal-event-offcanvas" tabindex="-1" id="calendar-add_edit_event">
        <div class="offcanvas-header">
            <h3 class="f-w-600 text-truncate">Agregar evento de cierre</h3>
            <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="offcanvas">
                <i class="ti ti-x f-20"></i>
            </a>
        </div>
        <div class="offcanvas-body">
            <form id="pc-form-event" novalidate>
                <div class="form-group mb-3">
                    <label class="form-label">Título del evento <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pc-e-title" placeholder="Ej: Suspensión de labores"
                        required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Área afectada <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pc-e-area" placeholder="Ej: Todas las áreas" required>
                </div>
                <div class="form-group mb-3">
                    <input type="hidden" class="form-control" id="pc-e-sdate">
                    <input type="hidden" class="form-control" id="pc-e-edate">
                    <input type="hidden" id="pc-e-id">
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" placeholder="Motivo del cierre o información adicional" rows="3"
                        id="pc-e-description"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Tipo de evento <span class="text-danger">*</span></label>
                    <select class="form-select" id="pc-e-type" required>
                        <option value="">Seleccione un tipo</option>
                        <option value="event-danger">Cierre total</option>
                        <option value="event-warning">Cierre parcial</option>
                        <option value="event-info">Mantenimiento</option>
                        <option value="event-primary">Día festivo</option>
                    </select>
                </div>
                <div class="row justify-content-between">
                    <div class="col-auto">
                        <button type="button" class="btn btn-link-danger btn-pc-default" data-bs-dismiss="offcanvas">
                            <i class="align-text-bottom me-1 ti ti-circle-x"></i> Cerrar
                        </button>
                    </div>
                    <div class="col-auto">
                        <button id="pc_event_add" type="submit" class="btn btn-secondary" data-pc-action="add">
                            <span id="pc-e-btn-text">
                                <i class="align-text-bottom me-1 ti ti-calendar-plus"></i> Agregar
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('resources/admin/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('resources/admin/js/pcoded.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/index.global.min.js') }}"></script>

    <script>
        (function () {
            const calendaroffcanvas = new bootstrap.Offcanvas('#calendar-add_edit_event');
            const calendarmodal = new bootstrap.Modal('#calendar-modal');
            let calendevent = '';
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },
                themeSystem: 'bootstrap',
                initialView: 'dayGridMonth',
                slotDuration: '00:30:00',
                navLinks: true,
                height: 'auto',
                droppable: false,
                selectable: true,
                selectMirror: true,
                editable: false,
                dayMaxEvents: true,
                handleWindowResize: true,
                locale: 'es',
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día',
                    list: 'Lista'
                },
                select: function (info) {
                    const sdt = new Date(info.start);
                    const edt = new Date(info.end);
                    edt.setDate(edt.getDate() - 1);

                    document.getElementById('pc-e-sdate').value = formatDateForInput(sdt);
                    document.getElementById('pc-e-edate').value = formatDateForInput(edt);
                    document.getElementById('pc-e-title').value = "";
                    document.getElementById('pc-e-area').value = "";
                    document.getElementById('pc-e-description').value = "";
                    document.getElementById('pc-e-type').value = "";
                    document.getElementById('pc-e-id').value = "";
                    document.getElementById('pc-e-btn-text').innerHTML = '<i class="align-text-bottom me-1 ti ti-calendar-plus"></i> Agregar';
                    document.querySelector('#pc_event_add').setAttribute('data-pc-action', 'add');

                    calendaroffcanvas.show();
                    calendar.unselect();
                },
                eventClick: function (info) {
                    calendevent = info.event;
                    const clickedevent = info.event;
                    const e_title = clickedevent.title || '';
                    const e_desc = clickedevent.extendedProps.description || '';
                    const e_area = clickedevent.extendedProps.area || '';
                    const e_date_start = clickedevent.start ? dateformat(clickedevent.start) : '';
                    let e_date_end = '';

                    if (clickedevent.end) {
                        const endDate = new Date(clickedevent.end);
                        endDate.setDate(endDate.getDate() - 1);
                        e_date_end = " <i class='text-sm'>hasta</i> " + dateformat(endDate);
                    }

                    document.querySelector('.calendar-modal-title').innerHTML = e_title;
                    document.querySelector('.pc-event-title').innerHTML = e_title;
                    document.querySelector('.pc-event-description').innerHTML = e_desc || 'Sin descripción';
                    document.querySelector('.pc-event-date').innerHTML = e_date_start + e_date_end;
                    document.querySelector('.pc-event-area').innerHTML = e_area;

                    calendarmodal.show();
                },
                events: function (info, successCallback, failureCallback) {
                    fetch('{{ route("admin-announcements-get-events") }}', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            successCallback(data);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            failureCallback(error);
                        });
                }
            });

            calendar.render();
            
            document.addEventListener('DOMContentLoaded', function () {
                const calbtn = document.querySelectorAll('.fc-toolbar-chunk');
                for (let t = 0; t < calbtn.length; t++) {
                    const c = calbtn[t];
                    if (c.children[0]) {
                        c.children[0].classList.remove('btn-group');
                        c.children[0].classList.add('d-inline-flex');
                    }
                }
            });

            // Eliminar evento
            document.querySelector('#pc_event_remove').addEventListener('click', function (e) {
                e.preventDefault();
                const eventId = calendevent.extendedProps.id || calendevent.id;

                Swal.fire({
                    title: '¿Está seguro?',
                    text: '¿Desea eliminar este evento de cierre?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`{{ url('admin/public-announcements/destroy') }}/${eventId}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    calendevent.remove();
                                    calendarmodal.hide();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Eliminado',
                                        text: data.message,
                                        customClass: {
                                            confirmButton: 'btn btn-success'
                                        }
                                    });
                                } else {
                                    throw new Error(data.message);
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: error.message || 'No se pudo eliminar el evento',
                                    customClass: {
                                        confirmButton: 'btn btn-danger'
                                    }
                                });
                            });
                    }
                });
            });

            // Formulario de agregar/editar
            document.getElementById('pc-form-event').addEventListener('submit', function (e) {
                e.preventDefault();

                const title = document.getElementById('pc-e-title').value.trim();
                const area = document.getElementById('pc-e-area').value.trim();
                const type = document.getElementById('pc-e-type').value;
                const startDate = document.getElementById('pc-e-sdate').value;
                const endDate = document.getElementById('pc-e-edate').value;

                if (!title || !area || !type || !startDate) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos requeridos',
                        text: 'Por favor complete todos los campos obligatorios',
                        customClass: {
                            confirmButton: 'btn btn-warning'
                        }
                    });
                    return;
                }

                const action = document.querySelector('#pc_event_add').getAttribute('data-pc-action');
                const eventData = {
                    title: title,
                    area: area,
                    start: startDate,
                    end: endDate || startDate,
                    description: document.getElementById('pc-e-description').value,
                    type: type
                };

                let url = '{{ route("admin-announcements-store") }}';
                let method = 'POST';

                if (action === 'edit') {
                    const eventId = document.getElementById('pc-e-id').value;
                    url = `{{ url('admin/public-announcements/update') }}/${eventId}`;
                    method = 'PUT';
                }

                fetch(url, {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(eventData)
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            calendar.refetchEvents();
                            calendaroffcanvas.hide();
                            Swal.fire({
                                icon: 'success',
                                title: 'Éxito',
                                text: data.message,
                                customClass: {
                                    confirmButton: 'btn btn-success'
                                }
                            });
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message || 'No se pudo guardar el evento',
                            customClass: {
                                confirmButton: 'btn btn-danger'
                            }
                        });
                    });
            });

            // Editar evento
            document.querySelector('#pc_event_edit').addEventListener('click', function (e) {
                e.preventDefault();
                const e_title = calendevent.title || '';
                const e_desc = calendevent.extendedProps.description || '';
                const e_area = calendevent.extendedProps.area || '';
                const e_type = calendevent.classNames[0] || '';
                const eventId = calendevent.extendedProps.id || calendevent.id;

                document.getElementById('pc-e-title').value = e_title;
                document.getElementById('pc-e-area').value = e_area;
                document.getElementById('pc-e-description').value = e_desc;
                document.getElementById('pc-e-type').value = e_type;
                document.getElementById('pc-e-id').value = eventId;

                const sdt = new Date(calendevent.start);
                let edt = calendevent.end ? new Date(calendevent.end) : new Date(calendevent.start);

                if (calendevent.end) {
                    edt.setDate(edt.getDate() - 1);
                }

                document.getElementById('pc-e-sdate').value = formatDateForInput(sdt);
                document.getElementById('pc-e-edate').value = formatDateForInput(edt);
                document.getElementById('pc-e-btn-text').innerHTML = '<i class="align-text-bottom me-1 ti ti-calendar-stats"></i> Actualizar';
                document.querySelector('#pc_event_add').setAttribute('data-pc-action', 'edit');

                calendarmodal.hide();
                calendaroffcanvas.show();
            });

            function formatDateForInput(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function dateformat(dt) {
                const mn = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                const d = new Date(dt);
                const month = mn[d.getMonth()];
                const day = d.getDate();
                const year = d.getFullYear();
                return `${day} de ${month}, ${year}`;
            }
        })();

        layout_change('light');
        change_box_container('false');
        layout_rtl_change('false');
        preset_change("preset-1");
        font_change("Public-Sans");
    </script>
@endpush