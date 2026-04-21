@extends('layouts.master')

@section('styles')

<!-- GLIGHTBOX CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">

<!-- SWIPER CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/swiper/swiper-bundle.min.css')}}">

@endsection

@section('content')

<div class="content">

    <!-- Start::main-content -->
    <div class="main-content">

        <!-- Page Header -->
        <div class="block justify-between page-header sm:flex">
            <div>
                <h3 class="text-gray-700 hover:text-gray-900 text-2xl font-medium"> Detalles del documentos</h3>
            </div>
            <ol class="flex items-center whitespace-nowrap min-w-0">
                <li class="text-sm">
                    <a class="flex items-center font-semibold text-primary hover:text-primary truncate" href="{{ route('documents.my') }}">
                        Mis documentos
                        <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 rtl:rotate-180"></i>
                    </a>
                </li>
                <li class="text-sm text-gray-500 hover:text-primary " aria-current="page">
                    Detalles del documento
                </li>
            </ol>
        </div>
        <!-- Page Header Close -->

        <!-- Start::row-1 -->
        <div class="grid grid-cols-12 xl:gap-6">
            <div class="col-span-12 xl:col-span-6">
                <div class="box">
                    <div class="box-body space-y-4">
                        
                        <div class="sm:flex justify-between space-y-2 sm:space-y-0">
                            <div class="flex space-x-2 rtl:space-x-reverse"><i class="ri ri-file-line text-primary p-2 leading-none bg-primary/20 rounded-sm"></i>
                                <h3 class="my-auto font-bold">{{ $document->file_path }}</h3>
                            </div>
                            <div class="flex space-x-3 rtl:space-x-reverse">
                                <a href="{{ route('document.edit',$document) }}">
                                    <i class="ri ri-edit-2-line p-2 leading-none bg-gray-200 text-gray-500 rounded-sm"></i>
                                </a>

                                <a href="{{ route('document.download',$document) }}">
                                    <i class="ri ri-download-2-line p-2 leading-none bg-gray-200 text-gray-500 rounded-sm"></i>
                                </a>
                                <a href="#" onclick="confirmDelete({{ $document->id }})">
                                    <i class="ri ri-delete-bin-6-line p-2 leading-none bg-gray-200 text-gray-500 rounded-sm"></i>
                                </a>
                                <form id="delete-form-{{ $document->id }}"
                                    action="{{ route('document.destroy', $document) }}"
                                    method="POST"
                                    style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
                 <div class="box">
                    <div class="box-header">
                        <h5 class="box-title">Descripción</h5>
                    </div>
                    <div class="box-body">
                        <p class="mb-3">
                            {{ $document->description }}
                        </p>

                    </div>
                </div>
            </div>
            <div class="col-span-12 xl:col-span-6">
                <div class="box">
                    <div class="box-header">
                        <h5 class="box-title">Detalles del documento</h5>
                    </div>
                    <div class="box-body p-0">
                        <div class="rounded-sm overflow-auto">
                            <table class="ti-custom-table ti-custom-table-head">
                                <tbody>
                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Nombre documento</td>
                                        <td>{{$document->file_path}}</td>
                                    </tr>
                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Tipo</td>
                                        <td>{{$document->mime_type}}</td>
                                    </tr>
                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Tamaño</td>
                                        <td>{{$document->size.'  bytes'}}</td>
                                    </tr>

                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Fecha creación</td>
                                        <td>{{$document->created_at}}</td>
                                    </tr>

                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Sha</td>
                                        <td>{{$document->sha}}</td>
                                    </tr>

                                    <tr class="divide-x divide-gray-200">
                                        <td class="font-medium">Categoría</td>
                                        <td>{{$document->category?->name}}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-1 -->

    </div>
    <!-- Start::main-content -->

</div>

@endsection
@section('scripts')
<!-- SWIPER JS -->
<script src="{{asset('build/assets/libs/swiper/swiper-bundle.min.js')}}"></script>

<!-- GLIGHTBOX JS -->
<script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

<!-- FILE-DETAILS JS -->
@vite('resources/assets/js/file-details.js')

<script src="{{asset('build/assets/libs/awesome-notifications/index2.js')}}"></script>

<!-- GLIGHTBOX JS -->
<script src="{{asset('build/assets/libs/glightbox/js/glightbox.min.js')}}"></script>

<!-- CHOICES JS -->
<script src="{{asset('build/assets/libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>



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
</script>

<script>
    function confirmDelete(id) {
        if (confirm('¿Estás seguro de que quieres eliminar este documento?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>

@endsection