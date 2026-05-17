<x-app-layout>
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <div class="mb-6">
            <a
                href="{{ route('internships.show', $internship) }}"
                class="inline-flex items-center text-sm font-bold text-brand-reseda hover:text-brand-ebony dark:text-brand-beaver dark:hover:text-brand-bone transition gap-1"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Cancel and go back
            </a>
        </div>

        <h1 class="text-3xl font-extrabold text-brand-taupe dark:text-white tracking-tight mb-8">
            Edit Internship Posting
        </h1>

        <form method="POST" action="{{ route('internships.update', $internship) }}" class="space-y-6 bg-white dark:bg-gray-800 p-6 md:p-8 rounded-2xl border border-brand-bone/60 dark:border-gray-700 shadow-sm">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-bold text-brand-taupe dark:text-gray-300 mb-1">
                    Title
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $internship->title) }}"
                    class="block w-full rounded-lg border-brand-beaver/50 dark:border-gray-600 dark:bg-gray-900 dark:text-white shadow-sm focus:border-brand-ebony focus:ring-brand-ebony focus:ring-2 focus:ring-offset-0 transition duration-150"
                    placeholder="e.g. Full-Stack Web Developer"
                    required
                >
                @error('title')
                    <p class="mt-1.5 text-xs text-red-650 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Company Name -->
            <div>
                <label for="company_name" class="block text-sm font-bold text-brand-taupe dark:text-gray-300 mb-1">
                    Company Name
                </label>
                <input
                    type="text"
                    id="company_name"
                    name="company_name"
                    value="{{ old('company_name', $internship->company_name) }}"
                    class="block w-full rounded-lg border-brand-beaver/50 dark:border-gray-600 dark:bg-gray-900 dark:text-white shadow-sm focus:border-brand-ebony focus:ring-brand-ebony focus:ring-2 focus:ring-offset-0 transition duration-150"
                    placeholder="Company name"
                    required
                >
                @error('company_name')
                    <p class="mt-1.5 text-xs text-red-650 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-bold text-brand-taupe dark:text-gray-300 mb-1">
                    Location
                </label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $internship->location) }}"
                    class="block w-full rounded-lg border-brand-beaver/50 dark:border-gray-600 dark:bg-gray-900 dark:text-white shadow-sm focus:border-brand-ebony focus:ring-brand-ebony focus:ring-2 focus:ring-offset-0 transition duration-150"
                    placeholder="e.g. Casablanca, Morocco"
                    required
                >
                @error('location')
                    <p class="mt-1.5 text-xs text-red-650 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Salary -->
            <div>
                <label for="salary" class="block text-sm font-bold text-brand-taupe dark:text-gray-300 mb-1">
                    Salary (MAD / Month)
                </label>
                <input
                    type="number"
                    id="salary"
                    name="salary"
                    value="{{ old('salary', $internship->salary) }}"
                    class="block w-full rounded-lg border-brand-beaver/50 dark:border-gray-600 dark:bg-gray-900 dark:text-white shadow-sm focus:border-brand-ebony focus:ring-brand-ebony focus:ring-2 focus:ring-offset-0 transition duration-150"
                    placeholder="Leave empty or 0 if unpaid"
                >
                @error('salary')
                    <p class="mt-1.5 text-xs text-red-650 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-bold text-brand-taupe dark:text-gray-300 mb-1">
                    Description & Requirements
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    class="block w-full rounded-lg border-brand-beaver/50 dark:border-gray-600 dark:bg-gray-900 dark:text-white shadow-sm focus:border-brand-ebony focus:ring-brand-ebony focus:ring-2 focus:ring-offset-0 transition duration-150"
                    placeholder="Describe the internship duties, required skills, and duration..."
                    required
                >{{ old('description', $internship->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-650 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-t border-brand-bone/30 dark:border-gray-700 flex justify-end gap-3">
                <a
                    href="{{ route('internships.show', $internship) }}"
                    class="inline-flex items-center px-5 py-2.5 border border-brand-beaver/50 dark:border-gray-600 text-sm font-bold rounded-lg text-brand-taupe dark:text-brand-bone bg-white dark:bg-gray-850 hover:bg-brand-bone/15 dark:hover:bg-gray-800 transition"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-lg text-white bg-brand-ebony hover:bg-brand-reseda focus:outline-none transition shadow-sm"
                >
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
