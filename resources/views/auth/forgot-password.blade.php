<x-guest-layout>
    <div>
        <!-- Título -->
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">
                ¿Olvidaste tu contraseña?
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                No hay problema. Ingresa tu email y te enviaremos un enlace para resetearla.
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                <p class="text-sm text-green-600">
                    {{ session('status') }}
                </p>
            </div>
        @endif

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
        <form method="POST" action="{{ route('password.email') }}">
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
                />
            </div>

            <!-- Botón de Submit -->
            <div class="mt-6">
                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full"
                >
                    Enviar Enlace de Reseteo
                </flux:button>
            </div>

            <!-- Volver a Login -->
            <div class="mt-4 text-center">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800">
                    Volver al login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
