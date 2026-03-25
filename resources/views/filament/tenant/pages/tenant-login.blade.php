<div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-slate-950 p-4">
    <div style="max-width: 400px; width: 100%;" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm text-slate-900 dark:text-slate-100 overflow-hidden">
        
        <!-- Header -->
        <div class="flex flex-col items-center pt-8 pb-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 dark:bg-slate-800 mb-4 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="h-6 w-6 text-orange-500" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">POSFY</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sign in to your account</p>
        </div>

        <div class="px-6 pb-6 pt-2">
            <!-- Errors -->
            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200 dark:bg-red-900/30 dark:border-red-900/50">
                    <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ $errors->first() }}</p>
                </div>
            @endif
            
            <!-- Standard Form -->
            <form method="POST" action="{{ route('filament.tenant.auth.login.fallback') }}" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium leading-none text-slate-700 dark:text-slate-300">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com"
                        class="block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 dark:focus:ring-orange-500 transition-colors shadow-sm" />
                </div>
                
                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium leading-none text-slate-700 dark:text-slate-300">Password</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                        class="block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 dark:focus:ring-orange-500 transition-colors shadow-sm" />
                </div>

                <div class="flex items-center space-x-2 pt-1">
                    <input type="checkbox" id="remember" name="remember" class="h-4 w-4 rounded border-slate-300 text-orange-500 focus:ring-orange-500 dark:border-slate-700 dark:bg-slate-800 dark:checked:bg-orange-500" />
                    <label for="remember" class="text-sm font-medium text-slate-600 dark:text-slate-400">Keep me logged in</label>
                </div>
                
                <button type="submit" class="w-full rounded-lg bg-orange-500 dark:bg-orange-600 text-white px-4 py-2.5 text-sm font-semibold transition-colors hover:bg-orange-600 dark:hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 shadow-sm">
                    Sign in
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <span class="w-full border-t border-slate-200 dark:border-slate-800"></span>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-white dark:bg-slate-900 px-2 text-slate-500">Development</span>
                </div>
            </div>

            <!-- Auto Login Bypass -->
            <a href="{{ route('filament.tenant.auth.autologin') }}" class="flex w-full items-center justify-center rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 px-4 py-2.5 text-sm font-medium transition-colors hover:bg-slate-50 dark:hover:bg-slate-700 shadow-sm">
                <span class="text-orange-500 mr-2">⚡</span> Login Otomatis (Admin)
            </a>
        </div>
        
        <div class="bg-slate-50 dark:bg-slate-800/50 p-4 border-t border-slate-200 dark:border-slate-800">
            <div class="flex flex-col space-y-1 text-center text-xs text-slate-500 dark:text-slate-400">
                <p>Admin Email: <span class="font-mono font-bold text-slate-700 dark:text-slate-200">admin@admin.com</span></p>
                <p>Admin Password: <span class="font-mono font-bold text-slate-700 dark:text-slate-200">admin</span></p>
            </div>
        </div>
    </div>
</div>

