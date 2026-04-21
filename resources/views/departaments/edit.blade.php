@extends('layouts.master')

@section('styles')
    <!-- FLATPICKR CSS -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">
    <!-- GLIGHTBOX CSS -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">
    <!-- CHOICES CSS -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/choices.js/public/assets/styles/choices.min.css')}}">
    <!-- NOTIFICATION CSS -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/awesome-notifications/style.css')}}">
    <!-- DROPZONE FILE UPLOAD CSS -->

    <link rel="stylesheet" href="{{asset('build/assets/libs/dropzone/dropzone.css')}}">
    <!-- FILEPOND FILE UPLOAD CSS -->
    <link rel="stylesheet" href="{{asset('build/assets/libs/filepond/filepond.min.css')}}">
    <link rel="stylesheet"
        href="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css')}}">
    <link rel="stylesheet"
        href="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.css')}}">
    <style>
        .dropzone {
            min-height: 78px;
            cursor: pointer;
        }

        .dropzone_error {
            --tw-border-opacity: 1;
            border-color: rgb(239 68 68 / var(--tw-border-opacity, 1)) !important;
        }
    </style>
@endsection

@section('content')

    <div class="content relative">
        <div class="main-content mt-10 mb-12">
            <div class="flex justify-center">
                <div class="w-full lg:w-1/2">
                    <div class="col-span-12 xxl:col-span-6">
                        @include('layouts.messages-flash')
                        <div class="box">
                            <div class="box-header">
                                <h5 class="box-title"> @if(isset($departament)) Editar @else Nuevo @endif departamento</h5>
                            </div>
                            {{-- <div class="box-header">
                                <nav class="sm:flex sm:space-x-2 space-y-2 sm:space-y-0 rtl:space-x-reverse block"
                                    aria-label="Tabs" role="tablist">
                                    <button type="button"
                                        class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white py-2 px-3 inline-flex items-center w-full justify-center gap-2 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300 active"
                                        id="rol-item-1" data-hs-tab="#rol-1" aria-controls="rol-1" role="tab">
                                        Rol
                                    </button>
                                    <button type="button"
                                        class="hs-tab-active:bg-primary hs-tab-active:border-primary hs-tab-active:text-white dark:hs-tab-active:bg-primary dark:hs-tab-active:border-primary dark:hs-tab-active:text-white py-2 px-3 inline-flex items-center w-full justify-center gap-2 text-sm font-medium text-center border text-gray-500 rounded-sm hover:text-gray-700 dark:bg-black/20 dark:border-white/10 dark:text-white/70 dark:hover:text-gray-300"
                                        id="rol-item-2" data-hs-tab="#rol-2" aria-controls="rol-2" role="tab">
                                        Permisos
                                    </button>
                                </nav>
                                <div class="bg-danger border border-danger text-white alert text-center mt-4" role="alert">
                                    <span class="font-bold">¡Precaución!</span> La modificación de las operaciones puede
                                    producir errores en la aplicación.
                                </div>
                            </div> --}}

                            <form method="POST" @if(isset($departament)) action="{{ route('departament.update', $departament->id)}}" @else  action="{{ route('departament.store') }}" @endif novalidate id="departament_form">
                                <div class="box-body">
                                    @csrf
                                    @isset($departament)
                                        @method('PUT')
                                    @endisset

                                    <div class="grid lg:grid-cols-1 gap-6">
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Nombre</label>
                                            <input type="text" name="name" id="name" required min="5" max="250"
                                                value="{{old('name', $departament->name ?? '') }}"
                                                class="ti-form-input @error('name') border-red-500 @enderror">
                                            @error('name')
                                                <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Descripción</label>
                                            <textarea name="description" id="description" class="ti-form-input @error('description') border-red-500 @enderror">{{ old('description', $departament->description ?? '') }}</textarea>
                                            @error('description')
                                                <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="box-footer">
                                    <button type="submit" class="ti-btn ti-btn-primary block mx-auto mt-6">
                                        Guardar
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

    <script src="{{asset('build/assets/libs/awesome-notifications/index2.js')}}"></script>

    <!-- GLIGHTBOX JS -->
    <script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

    <!-- CHOICES JS -->
    <script src="{{asset('build/assets/libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>

    <!-- RATING JS -->
    <script src="{{asset('build/assets/libs/awesome-notifications/index2.js')}}"></script>

    <script>
        var optionsNotification = {
            maxNotifications: 2,
            animationDuration: 500,
            position: "bottom-right",
            durations: {
                global: 330500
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
    </script>

    <script>

        const form = document.getElementById('departament_form');

        form.addEventListener('submit', function (e) {
            e.preventDefault(); // siempre prevenimos el envío
            const requiredFields = form.querySelectorAll('[required]');

            let firstInvalid = null;

            requiredFields.forEach(field => {
                field.classList.remove('border-red-500');
                if (!field.value || field.value.length <5 || field.value.length > 250 ) {
                    field.classList.add('border-red-500');
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (firstInvalid) {
                return false;
            }
            form.submit();
        });

    </script>
  
    
@endsection