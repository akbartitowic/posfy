<?php

namespace App\Filament\Tenant\Pages;

use Filament\Facades\Filament;
use Filament\Forms\Components\Component;
use Filament\Http\Responses\Auth\LoginResponse;
use Filament\Pages\Auth\Login;
use Illuminate\Validation\ValidationException;

class TenantLogin extends Login
{
    protected static string $view = 'filament.tenant.pages.tenant-login';

    protected function getFormSchema(): array
    {
        return [
            \Filament\Forms\Components\Placeholder::make('dev_credentials')
                ->hiddenLabel()
                ->content(new \Illuminate\Support\HtmlString('
                    <div class="p-4 border rounded-lg bg-primary-50 dark:bg-primary-950 border-primary-200 dark:border-primary-800 text-primary-700 dark:text-primary-300">
                        <p class="text-sm font-medium mb-1">Development Credentials:</p>
                        <div class="grid grid-cols-[auto,1fr] gap-x-2 text-xs font-mono">
                            <span>Email:</span>
                            <span class="select-all font-bold">admin@admin.com</span>
                            <span>Pass:</span>
                            <span class="select-all font-bold">admin</span>
                        </div>
                    </div>
                '))
                ->visible(fn() => app()->isLocal()),
            ...parent::getFormSchema(),
        ];
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        if (app()->isLocal()) {
            $actions[] = \Filament\Actions\Action::make('autoLoginBtn')
                ->label('Login Setup as Admin')
                ->color('gray')
                ->extraAttributes(['class' => 'mt-4'])
                ->action('autoLogin');
        }

        return $actions;
    }

    public function autoLogin()
    {
        $this->data['email'] = 'admin@admin.com';
        $this->data['password'] = 'admin';
        $this->data['remember'] = true;

        return $this->authenticate();
    }

    public function authenticate(): ?LoginResponse
    {
        $loginResponse = parent::authenticate();
        /** @var \App\Models\Tenants\User $user */
        $user = Filament::auth()->user();
        if (!$user->can('access web app')) {
            throw ValidationException::withMessages([
                'data.email' => 'You do not have permission to access the web app',
            ]);

            return null;
        }
        $user->profile()->updateOrCreate(
            [
                'user_id' => $user->getKey(),
            ],
            [
                'timezone' => 'Asia/Jakarta',
            ]
        );

        return $loginResponse;
    }

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }

        if (app()->environment('demo')) {
            $this->form->fill([
                'email' => 'demo@lakasir.com',
                'password' => 'passwordsangatrahasia'
            ]);
        }
    }
}
