<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto">
        {{-- Encabezado --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Contáctanos</h1>
            <p class="text-lg text-gray-600">
                ¿Tienes alguna pregunta o necesitas ayuda? Envíanos un mensaje y te responderemos pronto.
            </p>
        </div>

        {{-- Mensaje de éxito --}}
        @if($successMessage)
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg flex items-start gap-3">
                <flux:icon.check-circle class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold">{{ $successMessage }}</p>
                    <p class="text-sm mt-1">Nos pondremos en contacto contigo en las próximas 24-48 horas.</p>
                </div>
            </div>
        @endif

        {{-- Formulario --}}
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form wire:submit="submit">
                <div class="space-y-6">
                    {{-- Nombre --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre Completo <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            wire:model.live="name"
                            placeholder="Juan Pérez"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            wire:model.live="email"
                            placeholder="juan@ejemplo.com"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Teléfono (opcional) --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono <span class="text-gray-400 text-xs">(opcional)</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            wire:model="phone"
                            placeholder="(555) 123-4567"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>

                    {{-- Asunto --}}
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Asunto <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="subject"
                            wire:model.live="subject"
                            placeholder="Ejemplo: Consulta sobre reparación de laptop"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('subject') border-red-500 @enderror"
                        >
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mensaje --}}
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Mensaje <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="message"
                            wire:model.live="message"
                            rows="6"
                            placeholder="Describe tu consulta o problema..."
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('message') border-red-500 @enderror"
                        ></textarea>
                        @error('message')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">
                            Mínimo 10 caracteres. Actual: {{ strlen($message) }}
                        </p>
                    </div>

                    {{-- Botón de envío --}}
                    <div>
                        <button
                            type="submit"
                            class="w-full bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-200 flex items-center justify-center gap-2"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove>Enviar Consulta</span>
                            <span wire:loading>
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Enviando...
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Información adicional --}}
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <flux:icon.envelope class="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <h3 class="font-semibold mb-1">Email</h3>
                <p class="text-gray-600 text-sm">info@mankpc.com</p>
            </div>
            <div class="text-center">
                <flux:icon.phone class="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <h3 class="font-semibold mb-1">Teléfono</h3>
                <p class="text-gray-600 text-sm">(555) 123-4567</p>
            </div>
            <div class="text-center">
                <flux:icon.clock class="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <h3 class="font-semibold mb-1">Horario</h3>
                <p class="text-gray-600 text-sm">Lun-Vie 9:00-18:00</p>
            </div>
        </div>
    </div>
</div>
