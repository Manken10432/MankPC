<x-guest-layout>
    <div>
        <!-- Título -->
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">
                Resetear Contraseña
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Ingresa tu nueva contraseña
            </p>
        </div>

        <!-- Errores de Validación -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                <div class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div>
                <flux:input
                    label="Correo Electrónico"
                    name="email"
                    type="email"
                    :value="old('email', $request->email)"
                    required
                    autofocus
                    autocomplete="username"
                />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <flux:input
                    label="Nueva Contraseña"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <flux:input
                    label="Confirmar Contraseña"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                />
            </div>

            <!-- Botón de Submit -->
            <div class="mt-6">
                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full"
                >
                    Resetear Contraseña
                </flux:button>
            </div>
        </form>
    </div>
</x-guest-layout>
