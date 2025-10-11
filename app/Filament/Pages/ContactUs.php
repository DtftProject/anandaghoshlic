<?php
namespace App\Filament\Pages;

use App\Models\ContactMessage;
use App\Models\Setting;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use BackedEnum;

class ContactUs extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Contact Us';
    protected static ?string $slug = 'contact-us';
    protected string $view = 'filament.pages.contact-us';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Your Name')->required(),
            Forms\Components\TextInput::make('email')->label('Email')->email()->required(),
            Forms\Components\Textarea::make('message')->label('Message')->rows(4)->required(),
        ];
    }

    protected function getFormModel(): ContactMessage
    {
        return new ContactMessage();
    }

    public function submit(): void
    {
        $data = $this->form->getState(); // ✅ Correct way to get form values

        ContactMessage::create($data);

        Notification::make()
            ->title('Message sent successfully!')
            ->success()
            ->send();

        $this->form->fill(); // ✅ Clears form
    }

    public function getSettingsProperty()
    {
        return Setting::first();
    }
}
