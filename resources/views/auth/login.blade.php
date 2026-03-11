<x-guest-layout>
    <div>
        <!-- Logo/Título -->
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">
                MankPC Admin
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Inicia sesión para acceder al panel de administración
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <!-- Errores de Validación -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                <div class="text-sm text-red-600">
                    <strong>¡Ups! Algo salió mal:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Formulario de Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <flux:input
                    label="Correo Electrónico"
                    name="email"
                    type="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <flux:input
                    label="Contraseña"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                />
            </div>

            <!-- Remember Me -->
            <div class="mt-4">
                <flux:checkbox
                    name="remember"
                    label="Recordarme"
                />
            </div>

            <!-- Botón de Submit -->
            <div class="mt-6">
                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full"
                >
                    Iniciar Sesión
                </flux:button>
            </div>

            <!-- Olvidé mi contraseña -->
            @if (Route::has('password.request'))
                <div class="mt-4 text-center">
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            @endif
        </form>

        <!-- Información de Prueba (SOLO PARA DESARROLLO) -->
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
            <p class="text-xs text-blue-600">
                <strong>Credenciales de prueba:</strong><br>
                Email: admin@mankpc.com<br>
                Contraseña: password
            </p>
        </div>
    </div>
</x-guest-layout>
