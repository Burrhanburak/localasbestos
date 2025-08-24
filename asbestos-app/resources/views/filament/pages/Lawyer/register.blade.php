<x-filament-panels::page.simple>
    {{-- ✅ Bu satır yukarıdaki subheading'i iptal eder --}}
    <x-slot name="subheading">Please fill in the form below</x-slot>
     

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    <x-filament-panels::form id="form" wire:submit="register">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />

        {{-- ✅ Sadece formun altında görünsün --}}
        @if (filament()->hasLogin())
            <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                {{ __('filament-panels::pages/auth/register.actions.login.before') }}
                {!! $this->loginAction->render() !!}
            </div>
        @endif
    </x-filament-panels::form>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>
