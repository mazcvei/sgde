@extends('layouts.master')

@section('styles')




<link rel="stylesheet" href="{{asset('build/assets/libs/dropzone/dropzone.css')}}">
<!-- FILEPOND FILE UPLOAD CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/filepond/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css')}}">
<link rel="stylesheet" href="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.css')}}">
@endsection

@section('content')

<div class="content">

    <!-- Start::main-content -->
    <div class="main-content">

        <!-- Page Header -->
        <div class="block justify-between page-header sm:flex">
            <div>
                <h3 class="text-gray-700 hover:text-gray-900 text-2xl font-medium">Subir documentos</h3>
            </div>
        </div>
        <!-- Page Header Close -->

        <!-- Start::row-1 -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 xxl:col-span-12">
                @include('layouts.messages-flash')
                
                
                <form method="POST" action="{{ route('document.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="box">
                        <div class="box-body">
                            <div class="grid lg:grid-cols-2 gap-6">

                                <div class="space-y-2">
                                    <label class="ti-form-label">Título del fichero</label>
                                    <input type="text" name="title"
                                        value="{{ old('title') }}" id="title" required min="5" max="250"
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
                                        <option value="{{ $category->id }}">
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>


                            </div>
                            <div class="grid lg:grid-cols-12 gap-6 mt-4">
                                <div class="col-span-12">
                                    <div class="space-y-2">
                                        <label class="ti-form-label">Descripción</label>
                                        <textarea name="description" id="description" class="ti-form-input @error('description') border-red-500 @enderror"></textarea>
                                        @error('description')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box">
                        <div class="box-body">
                            <input type="file" id="file_input" class="filepond basic-filepond dropzone" name="file" required accept="image/*,application/pdf,application/zip,application/x-zip-compressed,text/plain,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                                data-allow-reorder="true" data-max-file-size="5MB" data-max-files="1">
                                                <small class="text-muted">Tamaño máximo: 5MB</small>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="ti-btn ti-btn-primary block mx-auto mt-6">
                                Subir documento
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <!-- End::row-1 -->

    </div>
    <!-- Start::main-content -->

</div>

@endsection

@section('scripts')




<!-- DROPZONE FILE UPLOAD JS -->
<script src="{{asset('build/assets/libs/dropzone/dropzone-min.js')}}"></script>

<!-- FILEPOND FILE UPLOAD JS -->
<script src="{{asset('build/assets/libs/filepond/filepond.min.js')}}"></script>
<script
    src="{{asset('build/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js')}}"></script>
<script src="{{asset('build/assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js')}}"></script>
<script
    src="{{asset('build/assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js')}}"></script>
<script
    src="{{asset('build/assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js')}}"></script>
<script src="{{asset('build/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.js')}}"></script>
<script
    src="{{asset('build/assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js')}}"></script>
<script src="{{asset('build/assets/libs/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js')}}"></script>
<script src="{{asset('build/assets/libs/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js')}}"></script>
<script
    src="{{asset('build/assets/libs/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js')}}"></script>

@vite('resources/assets/js/fileupload.js')

<script>
    FilePond.registerPlugin(
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize
    );

    FilePond.setOptions({
        acceptedFileTypes: [ 'image/*',
            'application/pdf',
            'text/plain',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/x-zip-compressed'], 
        labelIdle: 'Arrastra y suelta tu archivo o <span class="filepond--label-action">Examinar</span>',
        labelInvalidField: 'El campo contiene archivos inválidos',
        labelFileWaitingForSize: 'Esperando tamaño',
        labelFileSizeNotAvailable: 'Tamaño no disponible',
        labelFileLoading: 'Cargando',
        labelFileLoadError: 'Error durante la carga',
        labelFileProcessing: 'Subiendo',
        labelFileProcessingComplete: 'Subida completada',
        labelFileProcessingAborted: 'Subida cancelada',
        labelFileProcessingError: 'Error durante la subida',
        labelFileProcessingRevertError: 'Error al revertir',
        labelFileTypeNotAllowed: 'El archivo no es de un tipo válido',
        fileValidateTypeLabelExpectedTypes: 'Se permiten solo imágenes',
        labelFileRemoveError: 'Error al eliminar',
        labelTapToCancel: 'toca para cancelar',
        labelTapToRetry: 'toca para reintentar',
        labelTapToUndo: 'toca para deshacer',
        labelButtonRemoveItem: 'Eliminar',
        labelButtonAbortItemLoad: 'Abortar',
        labelButtonRetryItemLoad: 'Reintentar',
        labelButtonAbortItemProcessing: 'Cancelar',
        labelButtonUndoItemProcessing: 'Deshacer',
        labelButtonRetryItemProcessing: 'Reintentar',
        labelButtonProcessItem: 'Subir',
        labelMaxFileSizeExceeded: 'El archivo es demasiado grande',
        labelMaxFileSize: 'El tamaño máximo permitido es  {filesize}'
    });

    const inputElement = document.querySelector('#file_input');


    const pond = FilePond.create(inputElement, {
        allowMultiple: false,
        acceptedFileTypes: [
            'image/*',
            'application/pdf',
            'text/plain',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/x-zip-compressed'
        ],
         labelIdle: 'Arrastra y suelta tu archivo o <span class="filepond--label-action">Examinar</span>',
        labelInvalidField: 'El campo contiene archivos inválidos',
        labelFileWaitingForSize: 'Esperando tamaño',
        labelFileSizeNotAvailable: 'Tamaño no disponible',
        labelFileLoading: 'Cargando',
        labelFileLoadError: 'Error durante la carga',
        labelFileProcessing: 'Subiendo',
        labelFileProcessingComplete: 'Subida completada',
        labelFileProcessingAborted: 'Subida cancelada',
        labelFileProcessingError: 'Error durante la subida',
        labelFileProcessingRevertError: 'Error al revertir',
        labelFileTypeNotAllowed: 'El archivo no es de un tipo válido',
        fileValidateTypeLabelExpectedTypes: 'Se permiten solo imágenes',
        labelFileRemoveError: 'Error al eliminar',
        labelTapToCancel: 'toca para cancelar',
        labelTapToRetry: 'toca para reintentar',
        labelTapToUndo: 'toca para deshacer',
        labelButtonRemoveItem: 'Eliminar',
        labelButtonAbortItemLoad: 'Abortar',
        labelButtonRetryItemLoad: 'Reintentar',
        labelButtonAbortItemProcessing: 'Cancelar',
        labelButtonUndoItemProcessing: 'Deshacer',
        labelButtonRetryItemProcessing: 'Reintentar',
        labelButtonProcessItem: 'Subir',
        labelMaxFileSizeExceeded: 'El archivo es demasiado grande',
        labelMaxFileSize: 'El tamaño máximo permitido es  {filesize}',
        storeAsFile: true,
    });

    pond.on('addfile', (error, file) => {
        if (!error) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.getElementById('preview-img');
                if (previewDiv) previewDiv.src = e.target.result;
            }
            reader.readAsDataURL(file.file);

        }
    });

    pond.on('removefile', () => {
        const previewDiv = document.getElementById('preview-img');
        if (previewDiv) previewDiv.src = 'https://placehold.co/600x300';
    });
</script>

@endsection