<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-brand-taupe dark:text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        @if(!auth()->user()->has_onboarded)
            <!-- Premium First-Time Onboarding Modal Overlay -->
            <div class="fixed inset-0 z-50 bg-brand-taupe/40 backdrop-blur-md flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl max-w-lg w-full border border-brand-bone shadow-2xl p-8 space-y-6 max-h-[90vh] overflow-y-auto animate-fade-in text-left">
                    <div class="text-center space-y-2 border-b border-brand-bone/35 pb-5">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-beaver">Onboarding Configuration</span>
                        <h3 class="text-2xl font-extrabold text-brand-taupe">Complete Your Profile</h3>
                        <p class="text-xs text-brand-reseda font-medium">
                            Provide a few details to align your profile with partner recruitment pipelines.
                        </p>
                    </div>

                    <form action="{{ route('profile.onboard') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Profile Photo Field -->
                        <div>
                            <x-input-label for="onboard_profile_photo" :value="__('Profile Photo (Optional)')" />
                            <div class="mt-2 flex items-center space-x-4">
                                <div class="shrink-0">
                                    <img class="h-12 w-12 object-cover rounded-full border border-brand-bone/45 shadow-sm" src="{{ auth()->user()->profile_photo_url }}" alt="Avatar Preview" />
                                </div>
                                <input type="file" name="profile_photo" id="onboard_profile_photo" accept="image/jpeg,image/png,image/webp"
                                    class="block w-full text-xs text-gray-500
                                    file:mr-3 file:py-1.5 file:px-3
                                    file:rounded-full file:border-0
                                    file:text-xs file:font-semibold
                                    file:bg-brand-bone file:text-brand-ebony
                                    hover:file:bg-brand-taupe hover:file:text-white
                                    transition duration-150 ease-in-out cursor-pointer"/>
                            </div>
                            <x-input-error :messages="$errors->get('profile_photo')" class="mt-1" />
                        </div>

                        <!-- Phone Field -->
                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" placeholder="+212 600 000 000" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                        </div>

                        <!-- City Field -->
                        <div>
                            <x-input-label for="city" :value="__('Current City / Hub')" />
                            <select id="city" name="city" required class="mt-1 block w-full rounded-xl border-brand-beaver/40 focus:border-brand-ebony focus:ring-brand-ebony bg-white text-brand-taupe font-bold text-xs py-3 px-4">
                                <option value="">Select your city...</option>
                                <option value="Casablanca">Casablanca</option>
                                <option value="Rabat">Rabat</option>
                                <option value="Marrakech">Marrakech</option>
                                <option value="Tangier">Tangier</option>
                                <option value="Fes">Fes</option>
                                <option value="Agadir">Agadir</option>
                                <option value="Oujda">Oujda</option>
                            </select>
                            <x-input-error :messages="$errors->get('city')" class="mt-1" />
                        </div>

                        @if(auth()->user()->role === 'student')
                            <!-- Education Field (Only for students) -->
                            <div>
                                <x-input-label for="education" :value="__('Education & Degree (e.g. EMSI, ENCG, 1337)')" />
                                <x-text-input id="education" name="education" type="text" class="mt-1 block w-full" placeholder="Software Engineering at EMSI" />
                                <x-input-error :messages="$errors->get('education')" class="mt-1" />
                            </div>

                            <!-- Skills Field -->
                            <div>
                                <x-input-label for="skills" :value="__('Core Skills & Technologies')" />
                                <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" placeholder="Laravel, React, Tailwind CSS, Python" />
                                <x-input-error :messages="$errors->get('skills')" class="mt-1" />
                                <p class="text-[10px] text-brand-reseda mt-1 font-semibold">Separate multiple skills with commas.</p>
                            </div>
                        @else
                            <!-- Company Education-like field as Industry -->
                            <div>
                                <x-input-label for="education" :value="__('Company Industry')" />
                                <x-text-input id="education" name="education" type="text" class="mt-1 block w-full" placeholder="Tech / Finance / Healthcare" />
                                <x-input-error :messages="$errors->get('education')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="skills" :value="__('Key Technologies Used')" />
                                <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" placeholder="Laravel, MySQL, Flutter" />
                                <x-input-error :messages="$errors->get('skills')" class="mt-1" />
                            </div>
                        @endif

                        <!-- GitHub URL -->
                        <div>
                            <x-input-label for="github_url" :value="__('GitHub Portfolio Link')" />
                            <x-text-input id="github_url" name="github_url" type="url" class="mt-1 block w-full" placeholder="https://github.com/username" />
                            <x-input-error :messages="$errors->get('github_url')" class="mt-1" />
                        </div>

                        <!-- LinkedIn URL -->
                        <div>
                            <x-input-label for="linkedin_url" :value="__('LinkedIn Profile Link')" />
                            <x-text-input id="linkedin_url" name="linkedin_url" type="url" class="mt-1 block w-full" placeholder="https://linkedin.com/in/username" />
                            <x-input-error :messages="$errors->get('linkedin_url')" class="mt-1" />
                        </div>

                        <button
                            type="submit"
                            class="w-full mt-2 inline-flex items-center justify-center px-5 py-3 border border-transparent text-xs font-extrabold uppercase tracking-wider rounded-xl text-white bg-brand-ebony hover:bg-brand-reseda transition shadow-sm"
                        >
                            Complete Profile Setup
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Toast notification messages -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/30 text-green-800 dark:text-green-300 border border-green-200 dark:border-green-850 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-800 dark:text-red-300 border border-red-200 dark:border-red-850 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Dynamic Profile Completion Warning & Progress Bar -->
            @if(auth()->user()->has_onboarded && auth()->user()->profile_completion_percentage < 100)
                <div class="bg-[#FAF8F5] border border-brand-beaver/30 rounded-2xl p-6 md:p-8 space-y-5 animate-fade-up">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#F4EFEB] text-[#8F443E]">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Profile Incomplete ({{ auth()->user()->profile_completion_percentage }}%)
                            </span>
                            <h3 class="text-lg font-bold text-brand-taupe">Maximize your placement visibility</h3>
                            <p class="text-xs text-brand-reseda max-w-2xl font-medium leading-relaxed">
                                <strong class="text-[#8F443E]">How this affects you:</strong> Recruiters prioritize fully detailed profiles. Unfinished profiles receive <span class="font-extrabold">70% fewer responses</span> and cannot be recommended by the Moroccan Ecosystem Match Engine.
                            </p>
                        </div>
                        <div>
                            <a
                                href="{{ route('profile.edit') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-brand-beaver text-xs font-bold text-brand-taupe bg-white hover:bg-brand-bone/15 transition shadow-sm"
                            >
                                Complete Profile &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="space-y-1">
                        <div class="flex justify-between text-[11px] font-bold text-brand-taupe">
                            <span>Profile Completion Progress</span>
                            <span>{{ auth()->user()->profile_completion_percentage }}%</span>
                        </div>
                        <div class="w-full h-3 bg-brand-bone/35 rounded-full overflow-hidden border border-brand-bone/60">
                            <div class="h-full bg-brand-reseda transition-all duration-500" style="width: {{ auth()->user()->profile_completion_percentage }}%"></div>
                        </div>
                    </div>

                    <!-- Remind What is Missing -->
                    <div class="pt-4 border-t border-brand-bone/45 space-y-2">
                        <p class="text-xs font-bold text-brand-taupe">Remaining steps to reach 100%:</p>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach(auth()->user()->missing_profile_fields as $field)
                                <div class="flex items-center gap-2 text-xs text-brand-reseda font-semibold">
                                    <svg class="h-4 w-4 text-brand-beaver/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $field }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Company Dashboard View -->
            @if(auth()->user()->role === 'company')
                <!-- Overview Stats & CTA -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total Postings Stats Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 flex items-center justify-between transition duration-200 hover:shadow-md">
                        <div>
                            <p class="text-xs font-bold text-brand-reseda uppercase tracking-wider">Total Internships Posted</p>
                            <p class="text-3.5xl font-extrabold text-brand-taupe dark:text-white mt-1">{{ $myInternships->count() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-xl bg-brand-bone/20 dark:bg-gray-700 flex items-center justify-center text-brand-ebony dark:text-brand-bone">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>

                    <!-- Welcome Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 md:col-span-2 flex flex-col justify-between transition duration-200 hover:shadow-md">
                        <div>
                            <h3 class="text-xl font-bold text-brand-taupe dark:text-white">Welcome back, {{ auth()->user()->name }}!</h3>
                            <p class="text-sm text-brand-reseda mt-1">Manage your active internship postings, edit listings, or create new opportunities for students.</p>
                        </div>
                        <div class="mt-4">
                            <a
                                href="{{ route('internships.create') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-lg text-white bg-brand-ebony hover:bg-brand-reseda transition ease-in-out duration-150 shadow-sm"
                            >
                                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Post a New Internship
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Managed Postings Table -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/50 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-brand-bone/40 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-brand-taupe dark:text-white">Your Internship Listings</h3>
                    </div>

                    @if($myInternships->isEmpty())
                        <div class="text-center py-12 px-4">
                            <svg class="mx-auto h-12 w-12 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h4 class="mt-4 text-sm font-bold text-brand-taupe dark:text-white">No internships posted yet</h4>
                            <p class="mt-1 text-xs text-brand-reseda">Get started by creating your first listing to attract talent.</p>
                            <div class="mt-4">
                                <a href="{{ route('internships.create') }}" class="text-xs font-bold text-brand-ebony hover:underline">
                                    Create a posting &rarr;
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-brand-bone/15 dark:bg-gray-800 text-xs font-bold text-brand-reseda uppercase tracking-wider border-b border-brand-bone/35 dark:border-gray-700">
                                        <th class="p-4 pl-6">Role Title</th>
                                        <th class="p-4">Location</th>
                                        <th class="p-4">Salary</th>
                                        <th class="p-4">Posted Date</th>
                                        <th class="p-4 pr-6 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-bone/30 dark:divide-gray-700 text-sm">
                                    @foreach($myInternships as $internship)
                                        <tr class="hover:bg-brand-bone/10 dark:hover:bg-gray-750/30 transition duration-150">
                                            <td class="p-4 pl-6 font-bold text-brand-taupe dark:text-white">
                                                <a href="{{ route('internships.show', $internship) }}" class="hover:underline">
                                                    {{ $internship->title }}
                                                </a>
                                            </td>
                                            <td class="p-4 text-brand-reseda">{{ $internship->location }}</td>
                                            <td class="p-4 font-bold text-brand-taupe dark:text-white">
                                                {{ $internship->salary ? number_format($internship->salary) . ' MAD' : 'Unpaid' }}
                                            </td>
                                            <td class="p-4 text-xs text-brand-beaver font-medium">{{ $internship->created_at->format('M d, Y') }}</td>
                                            <td class="p-4 pr-6 text-right space-x-3">
                                                <a href="{{ route('internships.show', $internship) }}" class="text-xs font-bold text-brand-reseda hover:text-brand-ebony hover:underline">View</a>
                                                <a href="{{ route('internships.edit', $internship) }}" class="text-xs font-bold text-brand-ebony hover:text-brand-reseda hover:underline">Edit</a>
                                                <form action="{{ route('internships.destroy', $internship) }}" method="POST" class="inline" onsubmit="return confirm('Delete this posting?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-bold text-red-650 hover:text-red-800 hover:underline">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Received Applications Panel -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/50 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-brand-bone/45 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-brand-taupe dark:text-white">Received Applications</h3>
                        <p class="text-xs text-brand-reseda mt-0.5">Manage and review candidates who applied to your postings.</p>
                    </div>

                    @if($receivedApplications->isEmpty())
                        <div class="text-center py-12 px-4">
                            <svg class="mx-auto h-12 w-12 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <h4 class="mt-4 text-sm font-bold text-brand-taupe dark:text-white">No applications received yet</h4>
                            <p class="mt-1 text-xs text-brand-reseda">Your postings are active. You will see candidates here once they apply.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-brand-bone/15 dark:bg-gray-800 text-xs font-bold text-brand-reseda uppercase tracking-wider border-b border-brand-bone/35 dark:border-gray-700">
                                        <th class="p-4 pl-6">Candidate</th>
                                        <th class="p-4">Applied Position</th>
                                        <th class="p-4">Resume</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4 pr-6 text-right">Update Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-bone/30 dark:divide-gray-700 text-sm">
                                    @foreach($receivedApplications as $application)
                                        <tr class="hover:bg-brand-bone/10 dark:hover:bg-gray-750/30 transition duration-150">
                                            <td class="p-4 pl-6">
                                                <div class="space-y-1.5">
                                                    <p class="font-bold text-brand-taupe dark:text-white">{{ $application->user->name }}</p>
                                                    <p class="text-xs text-brand-reseda font-medium">{{ $application->user->email }}</p>
                                                    
                                                    @if($application->user->phone || $application->user->city || $application->user->education)
                                                        <div class="pt-1 flex flex-wrap gap-1.5 text-[9px] font-bold text-brand-beaver">
                                                            @if($application->user->city)
                                                                <span class="bg-brand-bone/20 px-2 py-0.5 rounded-full border border-brand-bone/45">📍 {{ $application->user->city }}</span>
                                                            @endif
                                                            @if($application->user->education)
                                                                <span class="bg-brand-bone/20 px-2 py-0.5 rounded-full border border-brand-bone/45">🎓 {{ $application->user->education }}</span>
                                                            @endif
                                                            @if($application->user->phone)
                                                                <span class="bg-brand-bone/20 px-2 py-0.5 rounded-full border border-brand-bone/45">📞 {{ $application->user->phone }}</span>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    @if($application->user->skills)
                                                        <div class="pt-0.5 flex flex-wrap gap-1">
                                                            @foreach(explode(',', $application->user->skills) as $skill)
                                                                <span class="bg-brand-reseda/10 text-brand-reseda px-1.5 py-0.5 rounded-md text-[9px] font-semibold border border-brand-reseda/20">{{ trim($skill) }}</span>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                    @if($application->user->github_url || $application->user->linkedin_url)
                                                        <div class="pt-1 flex items-center gap-3">
                                                            @if($application->user->github_url)
                                                                <a href="{{ $application->user->github_url }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-brand-ebony hover:underline">
                                                                    <svg class="h-3.5 w-3.5 text-brand-taupe hover:text-brand-ebony" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                                                                    GitHub
                                                                </a>
                                                            @endif
                                                            @if($application->user->linkedin_url)
                                                                <a href="{{ $application->user->linkedin_url }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-brand-ebony hover:underline">
                                                                    <svg class="h-3.5 w-3.5 text-[#0A66C2]" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                                                    LinkedIn
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="p-4">
                                                <p class="font-semibold text-brand-reseda">{{ $application->internship->title }}</p>
                                                @if($application->status === 'accepted')
                                                    <div class="mt-1">
                                                        @if(!$application->convention)
                                                            <span class="text-[9px] font-bold text-brand-beaver uppercase tracking-wider block bg-brand-bone/10 border border-brand-bone/35 px-2 py-0.5 rounded-md w-fit">Awaiting Student Draft</span>
                                                        @else
                                                            <a href="{{ route('conventions.show', $application->convention) }}" class="inline-flex items-center gap-1 text-[9px] font-extrabold uppercase tracking-widest text-[#4F5743] hover:underline bg-green-50 px-2 py-0.5 rounded-md border border-green-200">
                                                                📄 View Convention
                                                                @if(!$application->convention->company_signed_at)
                                                                    <span class="text-[8px] text-[#8F443E] animate-pulse font-extrabold">(Needs Stamp)</span>
                                                                @endif
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="p-4">
                                                <a href="{{ route('applications.resume', $application) }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-ebony hover:underline bg-brand-bone/20 px-3 py-1.5 rounded-xl border border-brand-bone/45">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                    </svg>
                                                    CV (PDF)
                                                </a>
                                            </td>
                                            <td class="p-4">
                                                @php
                                                    $statusClass = 'bg-brand-beaver text-white';
                                                    if ($application->status === 'reviewing') {
                                                        $statusClass = 'bg-brand-reseda text-white';
                                                    } elseif ($application->status === 'accepted') {
                                                        $statusClass = 'bg-[#4F5743] text-white';
                                                    } elseif ($application->status === 'rejected') {
                                                        $statusClass = 'bg-[#8F443E] text-white';
                                                    }
                                                @endphp
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest {{ $statusClass }}">
                                                    {{ $application->status }}
                                                </span>
                                            </td>
                                            <td class="p-4 pr-6 text-right">
                                                <form action="{{ route('applications.update', $application) }}" method="POST" class="inline-flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="text-xs bg-white border border-brand-bone rounded-lg py-1.5 px-3 focus:outline-none focus:border-brand-ebony text-brand-taupe font-bold">
                                                        <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="reviewing" {{ $application->status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                                                        <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>Accept</option>
                                                        <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Reject</option>
                                                    </select>
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-bold bg-brand-ebony text-white rounded-lg hover:bg-brand-reseda transition shadow-sm">
                                                        Save
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @if($application->cover_letter)
                                            <tr class="bg-brand-bone/5">
                                                <td colspan="5" class="p-4 pl-8 text-xs text-brand-reseda leading-relaxed font-medium">
                                                    <span class="font-bold text-brand-taupe">Cover Note:</span> "{{ $application->cover_letter }}"
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            <!-- Student Dashboard View -->
            @else
                <!-- Student Welcome Hero Banner -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-taupe via-[#5A4E44] to-brand-ebony text-brand-bone p-8 md:p-10 shadow-lg border border-brand-beaver/25">
                    <div class="relative z-10 max-w-xl">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-ebony/60 text-brand-bone backdrop-blur-sm">
                            Student Portal
                        </span>
                        <h2 class="text-3.5xl md:text-4xl font-extrabold tracking-tight mt-4 leading-tight">
                            Find your dream internship today.
                        </h2>
                        <p class="mt-4 text-sm md:text-base text-brand-bone/90 leading-relaxed font-medium">
                            Discover open roles from top startups and global corporate partners. Get certified hands-on experience in your industry.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a
                                href="{{ route('internships.index') }}"
                                class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold rounded-lg text-brand-taupe bg-brand-bone hover:bg-white transition duration-150 shadow-sm"
                            >
                                Browse All Opportunities
                            </a>
                        </div>
                    </div>
                    <!-- Decorative background shapes -->
                    <div class="absolute right-0 top-0 h-full w-1/2 opacity-15 pointer-events-none hidden md:block">
                        <svg class="h-full w-full object-cover" fill="none" viewBox="0 0 400 400">
                            <path d="M50 0L400 350M0 50L350 400" stroke="currentColor" stroke-width="4" stroke-dasharray="10 15" />
                        </svg>
                    </div>
                </div>

                <!-- Submitted Applications Section -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/50 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-brand-bone/45 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-brand-taupe dark:text-white">Your Submitted Applications</h3>
                        <p class="text-xs text-brand-reseda mt-0.5">Track the status of your sent placement applications.</p>
                    </div>

                    @if($myApplications->isEmpty())
                        <div class="text-center py-12 px-4">
                            <svg class="mx-auto h-12 w-12 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h4 class="mt-4 text-sm font-bold text-brand-taupe dark:text-white">No applications submitted yet</h4>
                            <p class="mt-1 text-xs text-brand-reseda">Browse available roles and start applying to launch your career.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-brand-bone/15 dark:bg-gray-800 text-xs font-bold text-brand-reseda uppercase tracking-wider border-b border-brand-bone/35 dark:border-gray-700">
                                        <th class="p-4 pl-6">Company</th>
                                        <th class="p-4">Position</th>
                                        <th class="p-4">Date Applied</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4 pr-6 text-right">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-bone/30 dark:divide-gray-700 text-sm">
                                    @foreach($myApplications as $application)
                                        <tr class="hover:bg-brand-bone/10 dark:hover:bg-gray-750/30 transition duration-150">
                                            <td class="p-4 pl-6">
                                                <span class="font-extrabold text-brand-taupe dark:text-white">{{ $application->internship->company_name }}</span>
                                            </td>
                                            <td class="p-4 text-brand-reseda font-semibold">
                                                {{ $application->internship->title }}
                                            </td>
                                            <td class="p-4 text-xs text-brand-beaver font-medium">
                                                {{ $application->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="p-4">
                                                @php
                                                    $statusClass = 'bg-brand-beaver text-white';
                                                    if ($application->status === 'reviewing') {
                                                        $statusClass = 'bg-brand-reseda text-white';
                                                    } elseif ($application->status === 'accepted') {
                                                        $statusClass = 'bg-[#4F5743] text-white';
                                                    } elseif ($application->status === 'rejected') {
                                                        $statusClass = 'bg-[#8F443E] text-white';
                                                    }
                                                @endphp
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest {{ $statusClass }}">
                                                    {{ $application->status }}
                                                </span>
                                            </td>
                                            <td class="p-4 pr-6 text-right">
                                                <div class="flex flex-col items-end gap-1.5">
                                                    <a href="{{ route('internships.show', $application->internship) }}" class="text-xs font-bold text-brand-reseda hover:text-brand-ebony hover:underline">
                                                        View posting &rarr;
                                                    </a>
                                                    @if($application->status === 'accepted')
                                                        @if(!$application->convention)
                                                            <a href="{{ route('conventions.create', $application) }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg text-[10px] font-extrabold uppercase tracking-widest text-white bg-[#4F5743] hover:bg-brand-reseda shadow-sm transition">
                                                                📄 Draft Convention
                                                            </a>
                                                        @else
                                                            <a href="{{ route('conventions.show', $application->convention) }}" class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-lg text-[10px] font-extrabold uppercase tracking-widest text-brand-taupe border border-brand-bone/80 bg-[#FCFAF7] hover:bg-white shadow-sm transition">
                                                                📄 View Convention
                                                                @if(!$application->convention->company_signed_at || !$application->convention->university_signed_at)
                                                                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-yellow-500 animate-ping"></span>
                                                                @endif
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Recent Listings Preview -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/50 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-brand-bone/45 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-brand-taupe dark:text-white">Recent Internship Opportunities</h3>
                            <p class="text-xs text-brand-reseda mt-0.5">The newest internship postings on the board.</p>
                        </div>
                        <a href="{{ route('internships.index') }}" class="text-sm font-bold text-brand-ebony hover:text-brand-reseda hover:underline flex items-center gap-0.5">
                            See all
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    @if($latestInternships->isEmpty())
                        <div class="text-center py-12 px-4">
                            <svg class="mx-auto h-12 w-12 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="mt-4 text-sm font-bold text-brand-taupe dark:text-white">No internships posted yet</h4>
                            <p class="mt-1 text-xs text-brand-reseda">Keep an eye out! Companies will start posting opportunities soon.</p>
                        </div>
                    @else
                        <div class="divide-y divide-brand-bone/40 dark:divide-gray-700">
                            @foreach($latestInternships as $internship)
                                <div class="p-6 hover:bg-brand-bone/10 dark:hover:bg-gray-750/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition duration-150">
                                    <div class="space-y-1">
                                        <h4 class="text-base font-bold text-brand-taupe dark:text-white">
                                            <a href="{{ route('internships.show', $internship) }}" class="hover:underline">
                                                {{ $internship->title }}
                                            </a>
                                        </h4>
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-brand-reseda">
                                            <span class="font-bold text-brand-ebony dark:text-brand-beaver">{{ $internship->company_name }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $internship->location }}</span>
                                            @if($internship->salary)
                                                <span>&bull;</span>
                                                <span class="text-brand-ebony dark:text-brand-beaver font-bold">{{ number_format($internship->salary) }} MAD / Month</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between sm:justify-end gap-4">
                                        <span class="text-xs text-brand-beaver font-medium">Posted {{ $internship->created_at->diffForHumans() }}</span>
                                        <a
                                            href="{{ route('internships.show', $internship) }}"
                                            class="inline-flex items-center px-4 py-2 border border-brand-beaver/50 dark:border-gray-600 text-xs font-bold rounded-lg text-brand-taupe dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-brand-bone/10 dark:hover:bg-gray-700 transition"
                                        >
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
