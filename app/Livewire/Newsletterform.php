<?php

namespace App\Livewire;

use Livewire\Component;

class NewsletterForm extends Component
{
    public $name = '';
    public $email = '';
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|min:3',
        'email' => [
            'required',
            'email',
            'regex:/^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/i'
        ],
    ];

    protected $messages = [
        'email.regex' => 'Only Gmail or Yahoo email addresses are allowed.',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function subscribe()
    {
        $this->validate();

        // Simulate subscription (no database, just success message)
        $this->reset(['name', 'email']);
        $this->successMessage = 'You have successfully subscribed!';
    }

    public function render()
    {
        return view('livewire.newsletterform');
    }
}
