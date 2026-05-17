<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-5 border-b border-brand-bone/50 dark:border-gray-700">
            <div>
                <h1 class="text-3xl font-extrabold text-brand-taupe dark:text-white tracking-tight">
                    Explore Internships
                </h1>
                <p class="mt-2 text-sm text-brand-reseda">
                    Find the perfect opportunity to launch your career and build real-world experience.
                </p>
            </div>
            @if(auth()->user() && auth()->user()->role === 'company')
                <div class="mt-4 md:mt-0">
                    <a
                        href="{{ route('internships.create') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-lg shadow-sm text-white bg-brand-ebony hover:bg-brand-reseda focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-ebony transition ease-in-out duration-150"
                    >
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Post Internship
                    </a>
                </div>
            @endif
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/30 text-green-800 dark:text-green-300 border border-green-200 dark:border-green-805 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Internships Feed -->
        @if($internships->isEmpty())
            <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-brand-bone/60 dark:border-gray-700 px-4">
                <svg class="mx-auto h-14 w-14 text-brand-reseda" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-bold text-brand-taupe dark:text-white">No internships found</h3>
                <p class="mt-2 text-sm text-brand-reseda max-w-md mx-auto">
                    There are currently no internship postings available. Please check back later or post a new one if you are a company.
                </p>
                @if(auth()->user() && auth()->user()->role === 'company')
                    <div class="mt-6">
                        <a
                            href="{{ route('internships.create') }}"
                            class="inline-flex items-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-lg shadow-sm text-white bg-brand-ebony hover:bg-brand-reseda focus:outline-none transition ease-in-out duration-150"
                        >
                            Create first posting
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($internships as $internship)
                    <div class="flex flex-col bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-md border border-brand-bone/60 dark:border-gray-700 overflow-hidden transition ease-in-out duration-200">
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Top Badges -->
                                <div class="flex items-center justify-between mb-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-bone/35 text-brand-taupe dark:bg-gray-700 dark:text-gray-200">
                                        {{ $internship->location }}
                                    </span>
                                    @if($internship->salary)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-bone/25 text-brand-ebony dark:bg-brand-taupe/30 dark:text-brand-bone">
                                            {{ number_format($internship->salary) }} MAD
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-bone/15 text-brand-reseda dark:bg-gray-900/40 dark:text-gray-400">
                                            Unpaid
                                        </span>
                                    @endif
                                </div>

                                <!-- Title and Company -->
                                <h3 class="text-xl font-bold text-brand-taupe dark:text-white leading-snug hover:text-brand-ebony dark:hover:text-brand-bone transition duration-150">
                                    <a href="{{ route('internships.show', $internship) }}">
                                        {{ $internship->title }}
                                    </a>
                                </h3>
                                <p class="text-sm font-bold text-brand-reseda mt-1">
                                    {{ $internship->company_name }}
                                </p>

                                <!-- Brief Description excerpt -->
                                <p class="text-[#7A7369] dark:text-gray-300 text-sm mt-4 line-clamp-3 leading-relaxed font-medium">
                                    {{ Str::limit($internship->description, 130) }}
                                </p>
                            </div>

                            <!-- Footer Card Actions -->
                            <div class="mt-6 pt-4 border-t border-brand-bone/30 dark:border-gray-700 flex items-center justify-between text-xs text-brand-beaver font-medium">
                                <span>Posted {{ $internship->created_at->diffForHumans() }}</span>
                                <a
                                    href="{{ route('internships.show', $internship) }}"
                                    class="inline-flex items-center font-bold text-brand-ebony dark:text-brand-bone hover:text-brand-reseda dark:hover:text-brand-beaver gap-0.5 hover:underline transition duration-150"
                                >
                                    View Details
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination section -->
            <div class="mt-10">
                {{ $internships->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
