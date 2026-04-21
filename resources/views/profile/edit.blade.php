@extends('layouts.master')

@section('content')

<div class="content relative">
    <div class="main-content mt-10 mb-12">
        <div class="flex justify-center">
            <div class="w-full xl:w-[60%]">

                @include('layouts.messages-flash')

                <div class="box">
                    <div class="box-header">
                        <h5 class="box-title text-lg">Editar perfil</h5>
                    </div>

                    <form method="POST" action="{{ route('profile.update', $user->id) }}" id="edit_profile">
                        @csrf
                        @method('PUT')

                        <div class="box-body">
                            <div class="grid lg:grid-cols-2 gap-6">

                                <div class="space-y-2">
                                    <label class="ti-form-label">Nombre</label>
                                    <input type="text" name="name"
                                        value="{{ old('name', $user->name) }}"
                                        class="ti-form-input @error('name') border-red-500 @enderror">
                                    @error('name')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="ti-form-label">Apellidos</label>
                                    <input type="text" name="lastname"
                                        value="{{ old('lastname', $user->lastname) }}"
                                        class="ti-form-input @error('lastname') border-red-500 @enderror">
                                    @error('lastname')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="ti-form-label">DNI/NIE</label>
                                    <input type="text" name="dni"
                                        value="{{ old('dni', $user->dni) }}"
                                        class="ti-form-input @error('dni') border-red-500 @enderror">
                                    @error('dni')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="ti-form-label">Email</label>
                                    <input type="email" name="email"
                                        value="{{ old('email', $user->email) }}"
                                        class="ti-form-input @error('email') border-red-500 @enderror">
                                    @error('email')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="ti-form-label">Nueva contraseña</label>
                                    <input type="password" name="password"
                                        class="ti-form-input @error('password') border-red-500 @enderror">
                                    @error('password')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="ti-form-label">Confirmar contraseña</label>
                                    <input type="password" name="password_confirmation"
                                        class="ti-form-input">
                                </div>

                            </div>
                        </div>

                        <div class="box-footer mt-6">
                            <button type="submit"
                                class="ti-btn ti-btn-primary block m-auto">
                                Guardar cambios
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.getElementById('edit_profile').addEventListener('submit', function(e) {

    let errors = [];

    const name = document.querySelector('[name="name"]').value.trim();
    const lastname = document.querySelector('[name="lastname"]').value.trim();
    const email = document.querySelector('[name="email"]').value.trim();
    const dni = document.querySelector('[name="dni"]').value.trim();
    const password = document.querySelector('[name="password"]').value;
    const confirm = document.querySelector('[name="password_confirmation"]').value;

    if (name.length < 3) {
        errors.push("El nombre debe tener al menos 3 caracteres");
    }

    if (lastname.length < 3) {
        errors.push("Los apellidos deben tener al menos 3 caracteres");
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errors.push("El email no es válido");
    }

    const dniRegex = /^[0-9XYZ][0-9]{7}[A-Z]$/i;
    if (!dniRegex.test(dni)) {
        errors.push("El DNI/NIE no es válido");
    }

    if (password.length > 0 && password.length < 8) {
        errors.push("La contraseña debe tener al menos 8 caracteres");
    }

    if (password !== confirm) {
        errors.push("Las contraseñas no coinciden");
    }

    if (errors.length > 0) {
        e.preventDefault();
        alert(errors.join("\n"));
    }
});
</script>
@endsection