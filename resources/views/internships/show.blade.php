<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a
                href="{{ route('internships.index') }}"
                class="inline-flex items-center text-sm font-bold text-brand-reseda hover:text-brand-ebony dark:text-brand-beaver dark:hover:text-brand-bone transition gap-1"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to all internships
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/30 text-green-800 dark:text-green-300 border border-green-200 dark:border-green-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Header Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-extrabold text-brand-taupe dark:text-white tracking-tight leading-tight">
                                {{ $internship->title }}
                            </h1>
                            <p class="text-lg font-bold text-brand-reseda mt-2">
                                {{ $internship->company_name }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-bone/35 text-brand-taupe dark:bg-gray-700 dark:text-gray-200">
                                {{ $internship->location }}
                            </span>
                            @if($internship->salary)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-bone/25 text-brand-ebony dark:bg-brand-taupe/30 dark:text-brand-bone">
                                    {{ number_format($internship->salary) }} MAD
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Owner Action Controls (Edit / Delete) -->
                    @if($internship->user_id === auth()->id())
                        <div class="mt-6 pt-6 border-t border-brand-bone/30 dark:border-gray-700 flex flex-wrap gap-3">
                            <a
                                href="{{ route('internships.edit', $internship) }}"
                                class="inline-flex items-center px-4 py-2 border border-brand-beaver/50 dark:border-gray-600 text-sm font-bold rounded-lg text-brand-taupe dark:text-gray-250 bg-white dark:bg-gray-850 hover:bg-brand-bone/10 dark:hover:bg-gray-800 focus:outline-none transition"
                            >
                                <svg class="-ml-1 mr-2 h-4 w-4 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                Edit Posting
                            </a>
                            <form
                                action="{{ route('internships.destroy', $internship) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this internship posting? This action cannot be undone.');"
                                class="inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-bold rounded-lg text-white bg-red-650 hover:bg-red-750 focus:outline-none transition shadow-sm"
                                >
                                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Delete Posting
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Description Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 p-6 md:p-8">
                    <h2 class="text-xl font-bold text-brand-taupe dark:text-white mb-4">
                        Job Description & Requirements
                    </h2>
                    <div class="prose dark:prose-invert max-w-none text-[#7A7369] dark:text-gray-300 text-base leading-relaxed whitespace-pre-line font-medium">
                        {{ $internship->description }}
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div class="space-y-6">
                <!-- Quick Info Panel -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-brand-taupe dark:text-white mb-5 pb-3 border-b border-brand-bone/35 dark:border-gray-700">
                        Overview
                    </h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-xs font-bold text-brand-beaver uppercase tracking-wider">Company</dt>
                            <dd class="mt-1 text-sm font-extrabold text-brand-taupe dark:text-white">{{ $internship->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-brand-beaver uppercase tracking-wider">Location</dt>
                            <dd class="mt-1 text-sm font-extrabold text-brand-taupe dark:text-white">{{ $internship->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-brand-beaver uppercase tracking-wider">Compensation</dt>
                            <dd class="mt-1 text-sm font-extrabold text-brand-taupe dark:text-white">
                                {{ $internship->salary ? number_format($internship->salary) . ' MAD / Month' : 'Unpaid' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-brand-beaver uppercase tracking-wider">Date Posted</dt>
                            <dd class="mt-1 text-sm font-extrabold text-brand-taupe dark:text-white">
                                {{ $internship->created_at->format('M d, Y') }}
                            </dd>
                        </div>
                    </dl>

                    <!-- Student Application Panel -->
                    @if(auth()->user() && auth()->user()->role === 'student')
                        <div class="mt-6 pt-6 border-t border-brand-bone/35 dark:border-gray-700 space-y-4">
                            @if($existingApplication)
                                @php
                                    $badgeClass = 'bg-brand-beaver text-white';
                                    if ($existingApplication->status === 'reviewing') {
                                        $badgeClass = 'bg-brand-reseda text-white';
                                    } elseif ($existingApplication->status === 'accepted') {
                                        $badgeClass = 'bg-[#4F5743] text-white';
                                    } elseif ($existingApplication->status === 'rejected') {
                                        $badgeClass = 'bg-[#8F443E] text-white';
                                    }
                                @endphp
                                <div class="p-4 rounded-xl border border-brand-bone bg-brand-bone/10 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-bold text-brand-taupe">Your Application</span>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest {{ $badgeClass }}">
                                            {{ $existingApplication->status }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] font-medium text-brand-reseda leading-relaxed">
                                        Submitted on {{ $existingApplication->created_at->format('M d, Y') }}.
                                    </p>
                                </div>
                            @else
                                <form action="{{ route('applications.store', $internship->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-left">
                                    @csrf
                                    <div>
                                        <x-input-label for="resume" :value="__('Upload PDF CV (Max 10MB)')" />
                                        <input
                                            type="file"
                                            id="resume"
                                            name="resume"
                                            accept=".pdf"
                                            required
                                            class="block w-full text-xs text-brand-reseda file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-bone/35 file:text-brand-taupe hover:file:bg-brand-bone/60 transition cursor-pointer"
                                        />
                                        <x-input-error :messages="$errors->get('resume')" class="mt-1" />
                                    </div>

                                    <div>
                                        <x-input-label for="cover_letter" :value="__('Cover Note (Optional)')" />
                                        <textarea
                                            id="cover_letter"
                                            name="cover_letter"
                                            rows="3"
                                            placeholder="Why are you a good fit for this role?"
                                            class="w-full text-xs rounded-xl border-brand-beaver/40 focus:border-brand-ebony focus:ring-brand-ebony bg-white text-brand-taupe font-medium placeholder-brand-beaver/50"
                                        ></textarea>
                                        <x-input-error :messages="$errors->get('cover_letter')" class="mt-1" />
                                    </div>

                                    <button
                                        type="submit"
                                        class="w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-brand-ebony hover:bg-brand-reseda transition duration-150"
                                    >
                                        Submit Application
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
