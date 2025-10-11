<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Contact Form --}}
        <div class="p-6 bg-white rounded-xl shadow">
            <h2 class="text-lg font-semibold mb-4">Send us a message</h2>
            {{ $this->form }}
            <x-filament::button wire:click="submit" class="mt-4">
                Send Message
            </x-filament::button>
        </div>
        {{-- Contact Information (from Settings) --}}
        <div class="p-6 bg-white rounded-xl shadow">
            <h2 class="text-lg font-semibold mb-4">Contact Information</h2>
            @if ($this->settings)
                <p><strong>Name:</strong> {{ $this->settings->name }}</p>
                <p><strong>Email:</strong> {{ $this->settings->email }}</p>
                <p><strong>Phone:</strong> {{ $this->settings->phone }}</p>
                <p><strong>Address:</strong> {{ $this->settings->address }}</p>
                <div class="mt-3">
                    <strong>Follow us:</strong><br>

                </div>
            @else
                <p>No settings data found.</p>
            @endif
        </div>
    </div>
</x-filament-panels::page>
