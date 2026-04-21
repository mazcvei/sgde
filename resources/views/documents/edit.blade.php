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
                                <h5 class="box-title">Editar documento </h5>
                            </div>
                         

                            <form method="POST" action="{{ route('document.update', $document->id)}}" novalidate id="document_form">
                                <div class="box-body">
                                    @csrf
                                   
                                    @method('PUT')
                                    

                                    <div class="grid lg:grid-cols-1 gap-6">
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Nombre</label>
                                            <input type="text" name="title" id="title" required min="5" max="250"
                                                value="{{ $document->title}}"
                                                class="ti-form-input @error('title') border-red-500 @enderror">
                                            @error('title')
                                                <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="space-y-2">
                                            <label class="ti-form-label">Categoría</label>
                                            <select name="category_id" required
                                                class="ti-form-select @error('category_id') border-red-500 @enderror">
                                                @foreach($categories as $category)
                                                <option value="{{ $category->id }}" @if (isset($document) && $document->category_id === $category->id)
                                                    selected
                                                @endif>
                                                    {{ $category->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Descripción</label>
                                            <textarea name="description" id="description" class="ti-form-input @error('description') border-red-500 @enderror">{{ old('description', $document->description ?? '') }}</textarea>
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