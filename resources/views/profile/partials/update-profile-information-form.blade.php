<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="flex items-center space-x-6">
            <div class="shrink-0">
                <img class="h-16 w-16 object-cover rounded-full border border-brand-bone/45 shadow-sm" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" />
            </div>
            <label class="block">
                <span class="sr-only">Choose profile photo</span>
                <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-gray-500 dark:text-gray-400
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-brand-bone file:text-brand-ebony
                    hover:file:bg-brand-taupe hover:file:text-white
                    transition duration-150 ease-in-out cursor-pointer"/>
            </label>
        </div>
        <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" placeholder="+212 600 000 000" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="city" :value="__('Current City / Hub')" />
            <select id="city" name="city" required class="mt-1 block w-full rounded-xl border-brand-beaver/40 focus:border-brand-ebony focus:ring-brand-ebony bg-white text-brand-taupe font-bold text-xs py-3 px-4">
                <option value="">Select your city...</option>
                <option value="Casablanca" {{ old('city', $user->city) === 'Casablanca' ? 'selected' : '' }}>Casablanca</option>
                <option value="Rabat" {{ old('city', $user->city) === 'Rabat' ? 'selected' : '' }}>Rabat</option>
                <option value="Marrakech" {{ old('city', $user->city) === 'Marrakech' ? 'selected' : '' }}>Marrakech</option>
                <option value="Tangier" {{ old('city', $user->city) === 'Tangier' ? 'selected' : '' }}>Tangier</option>
                <option value="Fes" {{ old('city', $user->city) === 'Fes' ? 'selected' : '' }}>Fes</option>
                <option value="Agadir" {{ old('city', $user->city) === 'Agadir' ? 'selected' : '' }}>Agadir</option>
                <option value="Oujda" {{ old('city', $user->city) === 'Oujda' ? 'selected' : '' }}>Oujda</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('city')" />
        </div>

        @if($user->role === 'student')
            <div>
                <x-input-label for="education" :value="__('Education & Degree (e.g. EMSI, ENCG, 1337)')" />
                <x-text-input id="education" name="education" type="text" class="mt-1 block w-full" :value="old('education', $user->education)" placeholder="Software Engineering at EMSI" />
                <x-input-error class="mt-2" :messages="$errors->get('education')" />
            </div>

            <div>
                <x-input-label for="skills" :value="__('Core Skills & Technologies')" />
                <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" :value="old('skills', $user->skills)" placeholder="Laravel, React, Tailwind CSS, Python" />
                <x-input-error class="mt-2" :messages="$errors->get('skills')" />
            </div>
        @else
            <div>
                <x-input-label for="education" :value="__('Company Industry')" />
                <x-text-input id="education" name="education" type="text" class="mt-1 block w-full" :value="old('education', $user->education)" placeholder="Tech / Finance / Healthcare" />
                <x-input-error class="mt-2" :messages="$errors->get('education')" />
            </div>

            <div>
                <x-input-label for="skills" :value="__('Key Technologies Used')" />
                <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" :value="old('skills', $user->skills)" placeholder="Laravel, MySQL, Flutter" />
                <x-input-error class="mt-2" :messages="$errors->get('skills')" />
            </div>
        @endif

        <div>
            <x-input-label for="github_url" :value="__('GitHub Portfolio Link')" />
            <x-text-input id="github_url" name="github_url" type="url" class="mt-1 block w-full" :value="old('github_url', $user->github_url)" placeholder="https://github.com/username" />
            <x-input-error class="mt-2" :messages="$errors->get('github_url')" />
        </div>

        <div>
            <x-input-label for="linkedin_url" :value="__('LinkedIn Profile Link')" />
            <x-text-input id="linkedin_url" name="linkedin_url" type="url" class="mt-1 block w-full" :value="old('linkedin_url', $user->linkedin_url)" placeholder="https://linkedin.com/in/username" />
            <x-input-error class="mt-2" :messages="$errors->get('linkedin_url')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
