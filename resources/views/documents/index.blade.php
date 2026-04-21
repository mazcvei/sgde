@extends('layouts.master')

@section('styles')
<!-- TABULATOR CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/libs/tabulator-tables/css/tabulator.min.css') }}">
<!-- GLIGHTBOX CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/libs/glightbox/css/glightbox.min.css') }}">

<!-- CHOICES CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
<!-- NOTIFICATION CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/libs/awesome-notifications/style.css') }}">
<style>
    .qr-container svg {
        width: 100%;
        height: auto;
    }
</style>
@endsection

@section('content')
<div class="content relative">
    <!-- Start::main-content -->
    <div class="main-content mt-10">

        <!-- Start::row-1 -->
        <div class="flex justify-center">
            <div class="w-full ">

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12">
                        <div class="box">
                            <div class="box-header">
                                <h5 class="box-title">Documentos @if(isset($user)) de {{ $user->name }} @endif</h5>
                            </div>
                            <div class="grid grid-cols-12 gap-6">
                                <div class="col-span-12">
                                    @include('layouts.messages-flash')
                                </div>
                            </div>
                            <div class="box-body space-y-3">
                                <div class="download-data grid grid-cols-1 lg:flex lg:flex-wrap gap-3">
                                    
                                    <button type="button" class="ti-btn ti-btn-primary w-full sm:w-auto" id="download-pdf">Descargar
                                        PDF</button>
                                    <a href="{{ route('document.create') }}"
                                        class="ti-btn ti-btn-secondary text-center w-full sm:w-auto">
                                        Subir documento
                                    </a>
                                </div>
                                <div class="overflow-hidden table-bordered">
                                    <div id="categories-table"
                                        class="ti-custom-table ti-striped-table ti-custom-table-hover"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End::row-3 -->


            </div>
            <!-- End::row-1 -->

        </div>
        <!-- Start::main-content -->

    </div>
    @endsection

    @section('scripts')
    <!-- GLIGHTBOX JS -->
    <script src="{{ asset('build/assets/libs/glightbox/js/glightbox.min.js') }}"></script>

    <!-- TABULATOR JS -->
    <script src="{{ asset('build/assets/libs/tabulator-tables/js/tabulator.min.js') }}"></script>

    <!-- CHOICES JS -->
    <script src="{{ asset('build/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>


     <script src="https://cdn.jsdelivr.net/npm/awesome-notifications@3/dist/index.var.min.js"></script>

    <!-- JSPDF JS -->
    <script src="{{ asset('build/assets/libs/jspdf/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('build/assets/libs/jspdf-autotable/jspdf.plugin.autotable.min.js') }}"></script>

    <!-- TABULATOR CUSTOM JS -->


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var genericExamples = document.querySelectorAll("[data-trigger]");
            for (let i = 0; i < genericExamples.length; ++i) {
                var element = genericExamples[i];
                new Choices(element, {
                    allowHTML: false,
                });
            }
        });

        //define data
        var tableData = @json($documents);
        tableData.forEach(col => {
            col.responsive = true; // todas las demás colapsan
        });
        var tableCategories = new Tabulator("#categories-table", {
            layout: "fitColumns",
            locale: "es-es",
            langs: {
                "es-es": {
                    "pagination": {
                        "page_size": "Filas por página",
                        "page_title": "Mostrar página",
                        "first": "Primera",
                        "first_title": "Primera página",
                        "last": "Última",
                        "last_title": "Última página",
                        "prev": "Anterior",
                        "prev_title": "Página anterior",
                        "next": "Siguiente",
                        "next_title": "Página siguiente",
                        "all": "Todo",
                        "counter": {
                            "showing": "Mostrando",
                            "of": "de",
                            "rows": "filas",
                            "pages": "páginas",
                        }
                    },
                    "headerFilters": {
                        "default": "filtrar columna..."
                    }
                }
            },
            pagination: "local",
            paginationSize: 20,
            paginationSizeSelector: [5, 10, 15, 20, 25],
            paginationCounter: "rows",
            movableColumns: true,
            reactiveData: true, //turn on data reactivity
            data: tableData, //load data into table
            responsiveLayout: "collapse",
            rowHeader: {
                formatter: "responsiveCollapse",
                width: 30,
                minWidth: 30,
                hozAlign: "center",
                resizable: false,
                headerSort: false
            },
            columns: [{
                    title: "Id",
                    field: "id",
                    sorter: "number",
                    width: 95,
                    responsive: 0
                },
                {
                    title: "Nombre",
                    field: "title",
                    sorter: "string",
                    headerFilter: "input",
                    responsive: 1
                },
                {
                    title: "Categoría",
                    field: "category.name",
                    sorter: "string",
                    headerFilter: "input",
                    responsive: 1
                },
                 {
                    title: "Usuario",
                    field: "user.name",
                    sorter: "string",
                    headerFilter: "input",
                    responsive: 1,
                    formatter: function(cell) {
                        let user = cell.getRow().getData().user;

                        if (!user) return "";

                        return user.name + " " + user.lastname;
                    }
                },
                 {
                    title: "Tamaño",
                    field: "size",
                    sorter: "number",
                    headerFilter: "input",
                    responsive: 1
                },
                {
                    title: "Fecha de creación",
                    field: "created_at",
                    sorter: "string",
                    headerFilter: "date",
                    width: 200,
                    responsive: 1,
                    formatter: function(cell) {
                        let date = new Date(cell.getValue());
                        return date.toLocaleString('es-ES');
                    }
                },
                {
                    title: "Acciones",
                    hozAlign: "center",
                    field: "acciones",
                    headerSort: false,
                    width: 175,
                    cssClass: "border-l border-gray-200",
                    formatter: function(cell) {
                        let data = cell.getRow().getData();
                        return `
                                    <button class="show-button m-0 hs-tooltip-toggle relative w-8 h-8 ti-btn rounded-full p-0 transition-none focus:outline-none ti-btn-soft-primary dark:ti-btn-soft-primary" data-id="${data.id}">  <i class="ti ti-eye"></i></button>
                                    <button class="edit-button m-0 hs-tooltip-toggle relative w-8 h-8 ti-btn rounded-full p-0 transition-none focus:outline-none ti-btn-soft-secondary" data-id="${data.id}">  <i class="ti ti-pencil"></i></button>
                                    <button class="delete-button m-0 hs-tooltip-toggle relative w-8 h-8 ti-btn rounded-full p-0 transition-none focus:outline-none ti-btn-soft-danger" data-id="${data.id}"><i class="ti ti-trash"></i></button>
                                `;
                    },
                },
            ],
        });


        tableCategories.on("rowClick", function(e, row) {
            if (
                e.target.tagName.toLowerCase() === "button" ||
                e.target.closest("button")
            )
                return;
            var rowData = row.getData();

            let url = "{{ route('category.edit', ':category_id') }}";
            url = url.replace(':category_id', rowData.id);
            window.location.href = url;
        });
       


        document
            .getElementById("download-pdf")
            .addEventListener("click", function() {
                tableCategories.hideColumn("acciones"); // <-- Ocultamos columna con field = acciones para que no salga en el pdf
                tableCategories.download("pdf", "Categorias.pdf", {

                    orientation: "portrait", //set page orientation to portrait
                    title: "Categorias", //add title to report
                });
                tableCategories.showColumn("acciones"); // <-- Lo volvemos a mostrar en la tabla
            });


        document.addEventListener("click", function(e) {
            const btn = e.target.closest("button");
            if (!btn) return;

            const id = btn.dataset.id;

            if (btn.classList.contains("show-button")) {
                let url = "{{ route('document.show', ':document_id') }}";
                url = url.replace(':document_id', id);
                window.location.href = url;

            } else if (btn.classList.contains("edit-button")) {

                let url = "{{ route('document.edit', ':document_id') }}";
                url = url.replace(':document_id', id);
                window.location.href = url;

            } else if (btn.classList.contains("delete-button")) {

                if (confirm("¿Eliminar este documento?")) {
                    let url = "{{ route('document.destroy', ':document_id') }}";
                    url = url.replace(':document_id', id);
                    fetch(url, {
                        method: "DELETE",
                        headers: {
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        }
                    }).then(function(response) {
                        if (!response.ok) {
                            throw new Error(response.message);
                        } else {
                            tableCategories.deleteRow(id);
                            notifier.success('Documento eliminado correctamente.');
                        }
                        return response.json();
                    }).catch(function(error) {
                        notifier.alert("Ha ocurrido un error.");
                    });
                }
            }
        });
    </script>
    <script>
        var optionsNotification = {
            maxNotifications: 2,
            animationDuration: 500,
            position: "bottom-right",
            durations: {
                global: 5000
            },
            labels: {
                tip: "Tip",
                info: "Info",
                success: "Éxito",
                warning: "Attention",
                alert: "Error",
                async: "Espere",
                confirm: "Confirmation required",
                confirmOk: "OK",
                confirmCancel: "Cancel",
            },
            messages: {
                tip: "",
                info: "",
                success: "Perfil actualizado correctamente",
                warning: "",
                alert: "Action has been failed",
                confirm: "This action can't be undone. Continue?",
                async: "Please, wait...",
                "async-block": "Espere",
            }
        }
        const notifier = new AWN(optionsNotification);
    </script>
    @endsection