<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center space-y-1 pb-4 border-b border-brand-bone/50">
            <h2 class="text-2xl font-extrabold text-brand-taupe">Welcome back</h2>
            <p class="text-xs text-brand-reseda font-medium">Log in to coordinate your matches and applications</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@domain.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <x-input-label for="password" :value="__('Password')" class="mb-0" />
                    @if (Route::has('password.request'))
                        <a class="underline text-[10px] font-bold text-brand-reseda hover:text-brand-taupe transition" href="{{ route('password.request') }}">
                            {{ __('Forgot?') }}
                        </a>
                    @endif
                </div>
                <x-text-input id="password" class="block w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password"
                                placeholder="Enter your password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-brand-beaver/40 text-brand-ebony focus:ring-brand-ebony" name="remember">
                    <span class="ms-2.5 text-xs font-semibold text-brand-reseda">{{ __('Keep me logged in') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-brand-bone/50">
                <a class="underline text-xs font-bold text-brand-reseda hover:text-brand-taupe transition" href="{{ route('register') }}">
                    {{ __('Create account') }}
                </a>

                <x-primary-button>
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
