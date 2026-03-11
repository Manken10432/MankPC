<?php

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('nullable|string|max:20')]
    public string $phone = '';

    #[Validate('required|string|max:255')]
    public string $subject = '';

    #[Validate('required|string|min:10|max:1000')]
    public string $message = '';

    public bool $submitted = false;

    // Validación en tiempo real para campos específicos
    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        // Validar todos los campos
        $validated = $this->validate();

        // Guardar en la base de datos
        Inquiry::create($validated);

        // Mostrar mensaje de éxito
        $this->submitted = true;

        // Limpiar el formulario
        $this->reset(['name', 'email', 'phone', 'subject', 'message']);

        // Ocultar el mensaje de éxito después de 5 segundos
        $this->dispatch('inquiry-submitted');
    }
};
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold mb-4">Contáctanos</h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Envíanos tu consulta y nos pondremos en contacto lo antes posible
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Información de contacto -->
            <div class="lg:col-span-1 space-y-4">
                <flux:card>
                    <div class="flex items-start gap-3">
                        <flux:icon name="phone" class="w-6 h-6 text-blue-600 flex-shrink-0" />
                        <div>
                            <flux:heading size="sm">Teléfono</flux:heading>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">+1 (555) 123-4567</p>
                        </div>
                    </div>
                </flux:card>

                <flux:card>
                    <div class="flex items-start gap-3">
                        <flux:icon name="envelope" class="w-6 h-6 text-blue-600 flex-shrink-0" />
                        <div>
                            <flux:heading size="sm">Email</flux:heading>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">info@mankpc.com</p>
                        </div>
                    </div>
                </flux:card>

                <flux:card>
                    <div class="flex items-start gap-3">
                        <flux:icon name="clock" class="w-6 h-6 text-blue-600 flex-shrink-0" />
                        <div>
                            <flux:heading size="sm">Horario</flux:heading>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Lun-Vie: 9:00 - 18:00
                            </p>
                        </div>
                    </div>
                </flux:card>
            </div>

            <!-- Formulario -->
            <div class="lg:col-span-2">
                <flux:card>
                    <!-- Mensaje de éxito -->
                    @if($submitted)
                        <div class="mb-6">
                            <flux:callout variant="success" icon="check-circle">
                                <strong>¡Mensaje enviado con éxito!</strong>
                                <p class="mt-1">Nos pondremos en contacto contigo lo antes posible.</p>
                            </flux:callout>
                        </div>
                    @endif

                    <form wire:submit="submit" class="space-y-6">
                        <!-- Nombre -->
                        <flux:field>
                            <flux:label for="name">Nombre Completo *</flux:label>
                            <flux:input
                                wire:model.live.debounce.500ms="name"
                                id="name"
                                type="text"
                                placeholder="Tu nombre"
                            />
                            @error('name')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </flux:field>

                        <!-- Email -->
                        <flux:field>
                            <flux:label for="email">Correo Electrónico *</flux:label>
                            <flux:input
                                wire:model.live.debounce.500ms="email"
                                id="email"
                                type="email"
                                placeholder="tu@email.com"
                            />
                            @error('email')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </flux:field>

                        <!-- Teléfono -->
                        <flux:field>
                            <flux:label for="phone">Teléfono (Opcional)</flux:label>
                            <flux:input
                                wire:model.live.debounce.500ms="phone"
                                id="phone"
                                type="tel"
                                placeholder="Tu teléfono"
                            />
                            @error('phone')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </flux:field>

                        <!-- Asunto -->
                        <flux:field>
                            <flux:label for="subject">Asunto *</flux:label>
                            <flux:input
                                wire:model.live.debounce.500ms="subject"
                                id="subject"
                                type="text"
                                placeholder="Asunto de tu consulta"
                            />
                            @error('subject')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </flux:field>

                        <!-- Mensaje -->
                        <flux:field>
                            <div class="flex justify-between items-center mb-2">
                                <flux:label for="message">Mensaje *</flux:label>
                                <span class="text-sm text-gray-500">
                                    {{ strlen($this->message) }}/1000
                                </span>
                            </div>
                            <flux:textarea
                                wire:model.live.debounce.500ms="message"
                                id="message"
                                placeholder="Cuéntanos tu consulta..."
                                rows="6"
                            />
                            @error('message')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">
                                Mínimo 10 caracteres, máximo 1000
                            </p>
                        </flux:field>

                        <!-- Botones -->
                        <div class="flex gap-4">
                            <flux:button
                                type="submit"
                                variant="primary"
                                class="flex-1"
                                wire:loading.attr="disabled"
                            >
                                <span wire:loading.remove>Enviar Consulta</span>
                                <span wire:loading>
                                    <flux:icon.arrow-path class="animate-spin" />
                                    Enviando...
                                </span>
                            </flux:button>

                            <flux:button
                                type="button"
                                variant="ghost"
                                wire:click="$reset"
                                wire:loading.attr="disabled"
                            >
                                Limpiar
                            </flux:button>
                        </div>
                    </form>
                </flux:card>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('inquiry-submitted', () => {
            setTimeout(() => {
                @this.set('submitted', false);
            }, 5000);
        });
    });
</script>