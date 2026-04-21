@extends('layouts.master')

@section('styles')

@isset($organization)
<!-- TABULATOR CSS -->
<link rel="stylesheet" href="{{ asset('build/assets/libs/tabulator-tables/css/tabulator.min.css') }}">
@endisset
<!-- FLATPICKR CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/flatpickr/flatpickr.min.css')}}">
<!-- GLIGHTBOX CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">
<!-- CHOICES CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/choices.js/public/assets/styles/choices.min.css')}}">
<!-- NOTIFICATION CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/awesome-notifications/style.css')}}">
<!-- DROPZONE FILE UPLOAD CSS -->


<style>
    .dropzone {
        min-height: 78px;
        cursor: pointer;
    }

    .dropzone_error {
        --tw-border-opacity: 1;
        border-color: rgb(239 68 68 / var(--tw-border-opacity, 1)) !important;
    }

    .ti-custom-table td {
        padding: 0.5rem;
    }
</style>
@endsection

@section('content')

<div class="content relative">
    <div class="main-content mt-10 mb-12">
        <div class="flex justify-center">
            <div class="w-full  xl:w-[70%]">
                <div class="col-span-12 xxl:col-span-6">
                    @include('layouts.messages-flash')
                    <div class="box">
                        <div class="box-header">
                            <h5 class="box-title text-lg"> @if(isset($employee)) Editar @else Nuevo @endif empleado</h5>
                        </div>

                        <form method="POST" @if(isset($employee))
                            action="{{ route('employee.update', $employee->id) }}" @else
                            action="{{ route('employee.store') }}" @endif novalidate id="edit_employee">
                            <div class="box-body">
                                @csrf
                                @isset($employee)
                                @method('PUT')
                                @endisset
                                <div id="employee-1" class="" role="tabpanel" aria-labelledby="employee-item-1">
                                    <div class="grid lg:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Nombre</label>
                                            <input type="text" name="name" id="name" required min="3" max="150"
                                                value="{{old('name', $employee->name ?? '') }}"
                                                class="ti-form-input @error('name') border-red-500 @enderror">
                                            @error('name')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Apellidos</label>
                                            <input type="text" name="lastname" id="lastname" required min="5"
                                                max="150"
                                                value="{{old('lastname', $employee->lastname ?? '') }}"
                                                class="ti-form-input @error('lastname') border-red-500 @enderror">
                                            @error('lastname')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Email</label>
                                            <input type="email" name="email" id="email" required min="5"
                                                max="150"
                                                value="{{old('email', $employee->email ?? '') }}"
                                                class="ti-form-input @error('email') border-red-500 @enderror">
                                            @error('email')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="ti-form-label">DNI/NIE</label>
                                            <input type="text" name="dni" id="dni" required min="5" max="20"
                                                value="{{old('dni', $employee->dni ?? '') }}"
                                                class="ti-form-input @error('dni') border-red-500 @enderror">
                                            @error('dni')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="space-y-2">
                                            <label class="ti-form-label">Contraseña</label>
                                            <input type="password" name="password" id="password" required min="8" max="20"
                                                class="ti-form-input @error('password') border-red-500 @enderror">
                                            @error('password')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="space-y-2">
                                            <label class="ti-form-label">Confirmar contraseña</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation" required min="8" max="20"
                                                class="ti-form-input @error('password_confirmation') border-red-500 @enderror">
                                            @error('password_confirmation')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror 
                                        </div>
                                        
                                        <div class="space-y-2">
                                            <label class="ti-form-label">Departamentos</label>
                                            <select name="departament_id[]" required multiple
                                                class="ti-form-select @error('departament_id') border-red-500 @enderror">
                                                @foreach($departaments as $departament)
                                                <option value="{{ $departament->id }}"
                                                    {{isset($employee) && $employee->departaments->contains($departament->id) ? 'selected' : '' }}>
                                                    {{ $departament->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('departament_id')
                                            <p class="text-red-500 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer mt-6">

                                    <button type="submit" class="ti-btn ti-btn-primary text-center block m-auto mt-6">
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
<script src="{{asset('build/assets/libs/awesome-notifications/index.js')}}"></script>


<script>
    let optionsNotification = {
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
    notifier.success("Perfil actualizado correctamente");
</script>



<!-- VALIDACIONES -->
<script>
document.getElementById('edit_employee').addEventListener('submit', function(e) {

    let errors = [];

    const name = document.getElementById('name').value.trim();
    const lastname = document.getElementById('lastname').value.trim();
    const email = document.getElementById('email').value.trim();
    const dni = document.getElementById('dni').value.trim();
    const departament = document.querySelector('[name="departament_id"]').value;


    if (name.length < 3 || name.length > 150) {
        errors.push("El nombre debe tener entre 3 y 150 caracteres");
    }

    if (lastname.length < 5 || lastname.length > 150) {
        errors.push("Los apellidos deben tener entre 5 y 150 caracteres");
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errors.push("El email no es válido");
    }

    const dniRegex = /^[XYZ]?\d{5,8}[A-Z]$/;
    if (!dniRegex.test(dni)) {
        errors.push("El DNI/NIE no es válido");
    }

    if (!departament) {
        errors.push("Debes seleccionar un departamento");
    }

    if (errors.length > 0) {
        e.preventDefault();
        alert(errors.join("\n"));
    }
});
</script>


@endsection