<?php

namespace App\Livewire\Contact;

use App\Models\Inquiry;
use Livewire\Component;

class ContactForm extends Component
{
    // Propiedades del formulario
    public $name = '';
    public $email = '';
    public $phone = '';
    public $subject = '';
    public $message = '';

    // Estado del formulario
    public $successMessage = '';

    /**
     * Reglas de validación
     * Como los requisitos para entrar a ranked
     */
    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|max:20',
            'subject' => 'required|min:3|max:255',
            'message' => 'required|min:10|max:2000',
        ];
    }

    /**
     * Mensajes de error personalizados
     */
    protected $messages = [
        'name.required' => 'El nombre es obligatorio.',
        'name.min' => 'El nombre debe tener al menos 3 caracteres.',
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'El correo electrónico debe ser válido.',
        'subject.required' => 'El asunto es obligatorio.',
        'message.required' => 'El mensaje es obligatorio.',
        'message.min' => 'El mensaje debe tener al menos 10 caracteres.',
    ];

    /**
     * Validación en tiempo real por campo
     */
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Enviar formulario
     */
    public function submit()
    {
        // Validar todo
        $validatedData = $this->validate();

        // Crear consulta en BD
        Inquiry::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => 'pending', // Estado inicial
        ]);

        // Mostrar mensaje de éxito
        $this->successMessage = '¡Gracias por tu consulta! Te contactaremos pronto.';

        // Limpiar formulario
        $this->reset(['name', 'email', 'phone', 'subject', 'message']);

        // Opcional: Enviar email al admin (implementar después)
        // Mail::to('admin@mankpc.com')->send(new NewInquiry($validatedData));
    }

    public function render()
    {
        return view('livewire.contact.contact-form');
    }
}
