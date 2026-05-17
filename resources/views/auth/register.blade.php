<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center space-y-1 pb-4 border-b border-brand-bone/50">
            <h2 class="text-2xl font-extrabold text-brand-taupe">Create your account</h2>
            <p class="text-xs text-brand-reseda font-medium">Join the Morocco direct placement internship network</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="E.g., Anis Benjelloun" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@domain.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Role Selector -->
            <div>
                <x-input-label for="role" :value="__('Account Role')" />
                <select
                    id="role"
                    name="role"
                    class="block w-full bg-white text-brand-taupe border-brand-beaver/40 focus:border-brand-ebony focus:ring-1 focus:ring-brand-ebony rounded-xl shadow-sm font-medium py-3 px-4 text-sm transition"
                    required
                >
                    <option value="student" {{ request()->query('role') === 'student' ? 'selected' : '' }}>Student / Intern Candidate</option>
                    <option value="company" {{ request()->query('role') === 'company' ? 'selected' : '' }}>Company / Placement Coordinator</option>
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block w-full"
                                type="password"
                                name="password"
                                required autocomplete="new-password"
                                placeholder="Choose a secure password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password"
                                placeholder="Re-enter your password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-brand-bone/50">
                <a class="underline text-xs font-bold text-brand-reseda hover:text-brand-taupe transition" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button>
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
