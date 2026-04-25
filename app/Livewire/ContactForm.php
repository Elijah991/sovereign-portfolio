<?php

namespace App\Livewire;

use App\Models\Inquiry;
use App\Models\SiteSetting;
use Livewire\Component;

class ContactForm extends Component
{
    public string $visitor_name = '';

    public string $visitor_email = '';

    public string $subject = '';

    public string $message = '';

    public bool $showSuccess = false;

    /**
     * Honeypot field — must remain empty (Spatie-style anti-spam pattern).
     */
    public string $website = '';

    public function mount(): void
    {
        session()->put('contact_form_opened_at', now()->getTimestamp());
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'visitor_name' => ['required', 'string', 'max:255'],
            'visitor_email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'],
        ];
    }

    public function updatedShowSuccess(bool $value): void
    {
        if ($value) {
            $this->js('setTimeout(() => $wire.set("showSuccess", false), 6000)');
        }
    }

    public function submit(): void
    {
        $this->showSuccess = false;

        $openedAt = session('contact_form_opened_at');
        if (is_int($openedAt) && (now()->getTimestamp() - $openedAt) < 2) {
            $this->addError('message', 'Please wait a moment before sending.');

            return;
        }

        $this->validate();

        Inquiry::query()->create([
            'visitor_name' => $this->visitor_name,
            'visitor_email' => $this->visitor_email,
            'subject' => $this->subject !== '' ? $this->subject : null,
            'message' => $this->message,
            'status' => 'new',
        ]);

        session()->forget('contact_form_opened_at');
        session()->put('contact_form_opened_at', now()->getTimestamp());

        $this->reset(['visitor_name', 'visitor_email', 'subject', 'message', 'website']);
        $this->showSuccess = true;
    }

    public function render()
    {
        return view('livewire.contact-form', [
            'siteSettings' => SiteSetting::current(),
        ]);
    }
}
