<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="InternHub is Morocco's premium internship placement portal connecting university talents with corporate leaders, startups, and official Convention de Stage contract workflows.">
        <meta name="keywords" content="internships Morocco, stage Maroc, Convention de Stage, Casablanca placements, Rabat stages, engineer internship, business stages, ENCG, EMSI, 1337">
        <meta name="robots" content="index, follow">
        <meta property="og:title" content="InternHub — Direct Internship Placements for Next-Gen Moroccan Talents">
        <meta property="og:description" content="Secure premium internship opportunities with top startups and corporations. Generate official Conventions de Stage instantly and track your application status in real-time.">
        <meta property="og:image" content="{{ asset('logo.png') }}">
        <meta property="og:type" content="website">

        <title>{{ config('app.name', 'InternHub') }} &mdash; Direct Internship Placements for Next-Gen Talents</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

        <!-- Google Fonts: Outfit (Sans) and Playfair Display (Serif Accent) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <!-- Fallback Tailwind CSS if Vite isn't active, though we'll compile right after -->
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    theme: {
                        extend: {
                            colors: {
                                brand: {
                                    ebony: '#4F5743',
                                    reseda: '#6B7460',
                                    bone: '#DCD1C3',
                                    beaver: '#B29784',
                                    taupe: '#483C32'
                                }
                            }
                        }
                    }
                }
            </script>
        @endif

        <style>
            body {
                font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif;
                background-color: #F7F5F0;
                overflow-x: hidden;
            }
            .serif-title {
                font-family: 'Playfair Display', Georgia, serif;
            }
            
            /* Ambient Organic Floating Animations */
            @keyframes float-blob-1 {
                0% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
                33% { transform: translate(30px, -50px) scale(1.1) rotate(120deg); }
                66% { transform: translate(-20px, 20px) scale(0.9) rotate(240deg); }
                100% { transform: translate(0px, 0px) scale(1) rotate(360deg); }
            }
            @keyframes float-blob-2 {
                0% { transform: translate(0px, 0px) scale(1) rotate(360deg); }
                50% { transform: translate(-40px, 30px) scale(1.15) rotate(180deg); }
                100% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
            }
            
            .floating-blob-1 {
                animation: float-blob-1 22s infinite ease-in-out;
            }
            .floating-blob-2 {
                animation: float-blob-2 18s infinite ease-in-out;
            }

            /* Elegant Fade & Vertical Entrance Transitions */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .animate-fade-up {
                opacity: 0;
                animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            .animate-delay-1 { animation-delay: 0.15s; }
            .animate-delay-2 { animation-delay: 0.3s; }
            .animate-delay-3 { animation-delay: 0.45s; }
            
            /* Soft glassmorphism panel */
            .glass-panel {
                background: rgba(255, 255, 255, 0.4);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }
        </style>
    </head>
    <body class="antialiased text-brand-taupe">
        <!-- Ambient Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
            <!-- Left Soft Green Blob -->
            <div class="absolute -top-40 -left-40 w-96 h-96 md:w-[500px] md:h-[500px] rounded-full bg-[#E5ECE7] opacity-60 filter blur-3xl floating-blob-1"></div>
            <!-- Right Creamy Sand Blob -->
            <div class="absolute top-1/4 -right-40 w-96 h-96 md:w-[600px] md:h-[600px] rounded-full bg-[#EFECE6] opacity-75 filter blur-3xl floating-blob-2"></div>
            <!-- Bottom Deep Taupe Accent Blob -->
            <div class="absolute -bottom-60 left-1/3 w-[500px] h-[500px] rounded-full bg-brand-bone/15 opacity-40 filter blur-3xl floating-blob-1"></div>
            
            <!-- Structural Vector Grid overlay -->
            <svg class="absolute inset-0 w-full h-full opacity-[0.03]" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#B29784" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>

        <!-- Content Layout -->
        <div class="relative z-10 min-h-screen flex flex-col justify-between">
            <!-- Luxury Sticky Glass Header Navigation -->
            <header class="sticky top-0 z-50 w-full bg-[#F7F5F0]/80 backdrop-blur-md border-b border-brand-bone/35 transition duration-200">
                <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="InternHub Logo" class="h-9 w-auto transform hover:scale-105 transition duration-150 object-contain">
                        <span class="font-extrabold text-xl tracking-tight text-brand-taupe">Intern<span class="text-brand-ebony">Hub</span></span>
                    </div>

                    @if (Route::has('login'))
                        <nav class="flex items-center gap-2 md:gap-4 font-semibold text-sm">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="inline-flex items-center justify-center px-5 py-2 rounded-xl bg-brand-ebony hover:bg-brand-reseda text-[#F7F5F0] transition ease-in-out duration-150 shadow-sm"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="px-4 py-2 text-brand-reseda hover:text-brand-ebony transition duration-150"
                                >
                                    Sign In
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-brand-taupe hover:bg-[#5A4E44] text-[#F7F5F0] transition ease-in-out duration-150 shadow-sm"
                                    >
                                        Join Network
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </header>

            <!-- Hero Section with Premium Matching Animation Layout -->
            <main class="w-full max-w-7xl mx-auto px-6 py-12 md:py-20 flex-1 flex flex-col items-center justify-center">
                <!-- Hero Grid Section -->
                <section class="w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center justify-center">
                    <!-- Left Content Block -->
                    <div class="lg:col-span-7 text-center lg:text-left space-y-6 md:space-y-8 animate-fade-up">
                        <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-bold bg-brand-bone/35 text-brand-ebony border border-brand-beaver/25 uppercase tracking-widest">
                            Morocco Internship Platform
                        </span>
                        <h1 class="text-4.5xl md:text-6.5xl font-extrabold tracking-tight leading-[1.05] text-brand-taupe">
                            Accelerate your <br/>
                            <span class="serif-title italic text-brand-ebony font-semibold">professional path</span>
                        </h1>
                        <p class="text-base md:text-lg text-brand-reseda max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                            Bridging the gap between university excellence and forward-thinking corporate ecosystems in Morocco. Purely direct placements—structured for ambitious student candidates.
                        </p>
                        
                        <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-base font-bold text-white bg-brand-ebony hover:bg-brand-reseda transition ease-in-out duration-150 shadow-md hover:shadow-lg"
                            >
                                Get Started
                            </a>
                            <a
                                href="#open-opportunities"
                                class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-base font-bold text-brand-taupe border border-brand-beaver/50 bg-white/35 hover:bg-brand-bone/20 transition ease-in-out duration-150 shadow-sm"
                            >
                                Browse Open Roles
                            </a>
                        </div>
                    </div>

                    <!-- Right Placement Radar Canvas Container -->
                    <div class="lg:col-span-5 w-full flex items-center justify-center animate-fade-up animate-delay-1">
                        <div class="relative w-full max-w-md aspect-[4/3] bg-white/70 backdrop-blur-md rounded-3xl border border-brand-bone/70 shadow-lg overflow-hidden flex flex-col justify-between p-6">
                            <div class="flex items-center justify-between pb-3 border-b border-brand-bone/45">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-ebony opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-brand-ebony"></span>
                                    </span>
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-taupe">Moroccan Matching Radar</span>
                                </div>
                                <span class="text-[9px] font-bold bg-[#FAF8F5] px-2.5 py-1 rounded-full border border-brand-bone/45 text-brand-beaver animate-pulse">Live Placements</span>
                            </div>
                            
                            <!-- Dynamic Canvas -->
                            <div class="relative flex-1 w-full min-h-[220px]">
                                <canvas id="placementRadarCanvas" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                            
                            <div class="pt-3 border-t border-brand-bone/45 text-center">
                                <p id="radarMatchStatus" class="text-xs font-bold text-brand-reseda italic">Scanning active candidates...</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Asymmetrical Asynchronous Split Workspace Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 w-full max-w-6xl mt-20 md:mt-32 animate-fade-up animate-delay-2">
                    <!-- Left Column: Elegant Visual Pipeline Timeline Workspace Layout (Handcrafted and Premium) -->
                    <div class="lg:col-span-5 bg-white/70 p-6 md:p-8 rounded-3xl border border-brand-bone/70 shadow-sm flex flex-col justify-between space-y-6">
                        <div class="space-y-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Application Lifecycle</span>
                            <h3 class="text-2xl font-bold text-brand-taupe">Direct placement pipelines</h3>
                            <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                A streamlined, transparent application channel that delivers your profile directly to decision makers, eliminating lengthy delays.
                            </p>
                        </div>
                        
                        <!-- Premium Interactive Outline Flow Panel -->
                        <div class="space-y-4 pt-2">
                            <!-- Step 1 -->
                            <div class="flex items-start gap-4 p-3 rounded-2xl bg-white border border-brand-bone/45 shadow-sm">
                                <div class="h-6 w-6 rounded-full bg-brand-bone/40 text-brand-ebony text-xs font-bold flex items-center justify-center shrink-0">1</div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-taupe">Direct Submission</p>
                                    <p class="text-[10px] text-brand-reseda font-medium">Profile and requirements are routed instantly to the target company's dashboard.</p>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="flex items-start gap-4 p-3 rounded-2xl bg-white border border-brand-bone/45 shadow-sm">
                                <div class="h-6 w-6 rounded-full bg-brand-bone/40 text-brand-ebony text-xs font-bold flex items-center justify-center shrink-0">2</div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-taupe">Recruiter Assessment</p>
                                    <p class="text-[10px] text-brand-reseda font-medium">Decision makers review verified details, stipend proposals, and location targets.</p>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="flex items-start gap-4 p-3 rounded-2xl bg-brand-ebony text-brand-bone shadow-sm">
                                <div class="h-6 w-6 rounded-full bg-brand-bone/15 text-brand-bone text-xs font-bold flex items-center justify-center shrink-0">3</div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold">Direct Connection</p>
                                    <p class="text-[10px] text-brand-bone/80 font-medium">Placement confirmed with streamlined coordination metrics and direct messaging.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Split Student / Partner Definitions (Professional Copy) -->
                    <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Student Panel -->
                        <div class="glass-panel p-6 rounded-3xl border border-brand-bone/70 shadow-sm flex flex-col justify-between hover:border-brand-beaver/50 transition duration-200">
                            <div class="space-y-3">
                                <h4 class="text-xl font-bold text-brand-taupe">Ambitious Candidates</h4>
                                <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                    Step directly into verified career placements. Filter by regional clusters, compensation structures, and corporate cultures.
                                </p>
                                <ul class="space-y-1.5 text-[11px] font-semibold text-brand-taupe/90">
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Direct recruiter review
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Disclosed stipend structures
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Zero intermediary delays
                                    </li>
                                </ul>
                            </div>
                            <div class="pt-6">
                                <a href="{{ route('register', ['role' => 'student']) }}" class="text-xs font-bold text-brand-ebony hover:underline flex items-center gap-1">
                                    Access Student Network &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- Partner Company Panel -->
                        <div class="glass-panel p-6 rounded-3xl border border-brand-bone/70 shadow-sm flex flex-col justify-between hover:border-brand-beaver/50 transition duration-200">
                            <div class="space-y-3">
                                <h4 class="text-xl font-bold text-brand-taupe">Forward-Thinking Partners</h4>
                                <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                    Engage and recruit top-performing Moroccan student talent. Manage applications, review student profiles, and scale your organization.
                                </p>
                                <ul class="space-y-1.5 text-[11px] font-semibold text-brand-taupe/90">
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Target university cohorts
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Inline profile summaries
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-ebony">✔</span> Streamlined pipeline tracking
                                    </li>
                                </ul>
                            </div>
                            <div class="pt-6">
                                <a href="{{ route('register', ['role' => 'company']) }}" class="text-xs font-bold text-brand-ebony hover:underline flex items-center gap-1">
                                    Enterprise Registration &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Statistics metrics row -->
                <div class="grid grid-cols-3 gap-6 md:gap-12 w-full max-w-4xl text-center mt-20 md:mt-32 border-t border-brand-bone/55 pt-12 animate-fade-up animate-delay-3">
                    <div class="space-y-1">
                        <p class="text-3xl md:text-5xl font-extrabold text-brand-taupe tracking-tight">120+</p>
                        <p class="text-xs md:text-sm font-bold text-brand-reseda uppercase">Active Partners</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl md:text-5xl font-extrabold text-brand-taupe tracking-tight">4,500+</p>
                        <p class="text-xs md:text-sm font-bold text-brand-reseda uppercase">Matches Made</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl md:text-5xl font-extrabold text-brand-taupe tracking-tight">98%</p>
                        <p class="text-xs md:text-sm font-bold text-brand-reseda uppercase">Direct Success</p>
                    </div>
                </div>

                <!-- Live Opportunities Showcase Section (Dynamic Database Integration) -->
                <div id="open-opportunities" class="w-full max-w-6xl mt-24 md:mt-40 space-y-8 animate-fade-up">
                    <div class="text-center space-y-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Available Opportunities</span>
                        <h2 class="text-3xl font-extrabold text-brand-taupe">Direct listings live from the network</h2>
                        <p class="text-xs text-brand-reseda max-w-xl mx-auto font-medium">
                            Select tabs to filter listings dynamically based on active database postings and categorized profiles.
                        </p>
                    </div>

                    @php
                        // Group the DB internships dynamically using smart keyword categorization in PHP
                        $techItems = [];
                        $creativeItems = [];
                        $marketingItems = [];

                        foreach($internships as $item) {
                            $text = strtolower($item->title . ' ' . $item->description);
                            if (preg_match('/(dev|software|engineer|python|php|web|code|tech|data|system|cloud|front|back|full)/', $text)) {
                                $techItems[] = $item;
                            } elseif (preg_match('/(design|ui|ux|creative|video|art|figma|media|copywriter|content)/', $text)) {
                                $creativeItems[] = $item;
                            } else {
                                $marketingItems[] = $item;
                            }
                        }
                    @endphp

                    <!-- Filter Tabs -->
                    <div class="flex flex-wrap justify-center gap-2 pb-4">
                        <button onclick="filterOpportunities('all')" id="tab-all" class="px-5 py-2.5 rounded-full text-xs font-bold border border-brand-ebony bg-brand-ebony text-white transition duration-150 shadow-sm">
                            All Roles ({{ count($internships) }})
                        </button>
                        <button onclick="filterOpportunities('tech')" id="tab-tech" class="px-5 py-2.5 rounded-full text-xs font-bold border border-brand-bone/70 bg-white/45 text-brand-taupe hover:border-brand-beaver transition duration-150">
                            Tech &amp; Dev ({{ count($techItems) }})
                        </button>
                        <button onclick="filterOpportunities('creative')" id="tab-creative" class="px-5 py-2.5 rounded-full text-xs font-bold border border-brand-bone/70 bg-white/45 text-brand-taupe hover:border-brand-beaver transition duration-150">
                            Creative &amp; Design ({{ count($creativeItems) }})
                        </button>
                        <button onclick="filterOpportunities('marketing')" id="tab-marketing" class="px-5 py-2.5 rounded-full text-xs font-bold border border-brand-bone/70 bg-white/45 text-brand-taupe hover:border-brand-beaver transition duration-150">
                            Marketing &amp; Biz ({{ count($marketingItems) }})
                        </button>
                    </div>

                    <!-- Opportunities Display Grid -->
                    <div id="opportunities-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6 transition-all duration-300">
                        @forelse($internships as $internship)
                            @php
                                // Assign categorization category string to match JS filters
                                $cardText = strtolower($internship->title . ' ' . $internship->description);
                                $category = 'marketing';
                                if (preg_match('/(dev|software|engineer|python|php|web|code|tech|data|system|cloud|front|back|full)/', $cardText)) {
                                    $category = 'tech';
                                } elseif (preg_match('/(design|ui|ux|creative|video|art|figma|media|copywriter|content)/', $cardText)) {
                                    $category = 'creative';
                                }
                            @endphp
                            
                            <!-- Real DB Internship Card -->
                            <div class="op-card {{ $category }} bg-white p-6 rounded-2xl border border-brand-bone/60 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between h-72">
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center text-[10px] font-bold">
                                        <span class="px-2.5 py-1 rounded-full bg-brand-bone/35 text-brand-taupe uppercase tracking-wider">{{ $internship->location }}</span>
                                        @if($internship->salary)
                                            <span class="px-2.5 py-1 rounded-full bg-[#E5ECE7] text-brand-ebony">{{ number_format($internship->salary) }} MAD</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full bg-brand-bone/15 text-brand-reseda">Stipend TBD</span>
                                        @endif
                                    </div>
                                    <div class="space-y-0.5">
                                        <h4 class="text-lg font-bold text-brand-taupe leading-snug line-clamp-2">{{ $internship->title }}</h4>
                                        <p class="text-xs font-semibold text-brand-reseda">{{ $internship->company_name }}</p>
                                    </div>
                                    <p class="text-xs text-brand-taupe/85 font-medium line-clamp-3 leading-relaxed">{{ $internship->description }}</p>
                                </div>
                                <div class="pt-4 border-t border-brand-bone/35 flex justify-between items-center text-xs font-bold text-brand-beaver">
                                    <span>{{ $internship->created_at ? $internship->created_at->diffForHumans() : 'Active now' }}</span>
                                    <a href="{{ route('internships.show', $internship->id) }}" class="text-brand-ebony hover:underline flex items-center gap-0.5">
                                        View Details &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <!-- Beautiful Fallback Showcase when the database is empty (keeps layout gorgeous) -->
                            <div class="col-span-full py-16 text-center space-y-6 bg-white/50 border border-brand-bone/60 rounded-3xl p-8">
                                <div class="max-w-md mx-auto space-y-3">
                                    <h4 class="text-xl font-bold text-brand-taupe">No Active Database Postings</h4>
                                    <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                        The internship network is currently fresh. Register as a partner company to publish the first opportunity today.
                                    </p>
                                    <div class="pt-4">
                                        <a href="{{ route('register', ['role' => 'company']) }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-brand-ebony hover:bg-brand-reseda transition shadow-sm">
                                            Publish First Opportunity
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Deep Olive Gradient signup CTA Card -->
                <div class="w-full max-w-5xl rounded-3xl bg-gradient-to-br from-brand-taupe via-[#5A4E44] to-brand-ebony text-brand-bone p-8 md:p-12 mt-32 md:mt-48 text-center space-y-6 relative overflow-hidden border border-brand-beaver/25 shadow-lg">
                    <div class="relative z-10 max-w-xl mx-auto space-y-4">
                        <h2 class="text-3xl md:text-4.5xl font-extrabold tracking-tight">Register for direct placement</h2>
                        <p class="text-xs md:text-sm text-brand-bone/90 leading-relaxed font-medium">
                            Join university graduates and partner startups in Moroccan hubs. Complete details, match pipelines, and coordinate applications.
                        </p>
                        <div class="pt-4">
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-8 py-4 rounded-xl text-base font-bold text-brand-taupe bg-brand-bone hover:bg-white transition duration-150 shadow-md hover:shadow-lg"
                            >
                                Get Started Today
                            </a>
                        </div>
                    </div>
                    <!-- Decorative abstract ambient mesh shapes -->
                    <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-brand-bone/10 opacity-30 pointer-events-none"></div>
                </div>

                <!-- Ecosystem Hubs Section -->
                <div class="w-full max-w-6xl mt-32 md:mt-48 space-y-12 animate-fade-up">
                    <div class="text-center space-y-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Regional Footprint</span>
                        <h2 class="text-3xl font-extrabold text-brand-taupe">Active Moroccan Placement Hubs</h2>
                        <p class="text-xs text-brand-reseda max-w-xl mx-auto font-medium">
                            Coordinating direct student placements with top enterprises, accelerators, and tech agencies in core regional clusters.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Casa Hub -->
                        <div class="bg-white p-6 rounded-2xl border border-brand-bone/60 shadow-sm hover:border-brand-beaver/55 transition duration-200 space-y-4">
                            <span class="text-xs font-bold text-brand-beaver">01</span>
                            <div class="space-y-1">
                                <h4 class="text-lg font-bold text-brand-taupe">Casablanca</h4>
                                <p class="text-[11px] font-bold text-brand-ebony uppercase tracking-wider">Enterprise &amp; Tech Hub</p>
                            </div>
                            <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                Direct integration with multinational corporations, SaaS startups, and digital transformation agencies.
                            </p>
                            <div class="text-[10px] font-bold text-brand-taupe">
                                45+ Active Partners
                            </div>
                        </div>

                        <!-- Rabat Hub -->
                        <div class="bg-white p-6 rounded-2xl border border-brand-bone/60 shadow-sm hover:border-brand-beaver/55 transition duration-200 space-y-4">
                            <span class="text-xs font-bold text-brand-beaver">02</span>
                            <div class="space-y-1">
                                <h4 class="text-lg font-bold text-brand-taupe">Rabat</h4>
                                <p class="text-[11px] font-bold text-brand-ebony uppercase tracking-wider">Creative &amp; GovTech</p>
                            </div>
                            <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                Placements in design agencies, governmental tech units, and biotechnology organizations.
                            </p>
                            <div class="text-[10px] font-bold text-brand-taupe">
                                32+ Active Partners
                            </div>
                        </div>

                        <!-- Marrakech Hub -->
                        <div class="bg-white p-6 rounded-2xl border border-brand-bone/60 shadow-sm hover:border-brand-beaver/55 transition duration-200 space-y-4">
                            <span class="text-xs font-bold text-brand-beaver">03</span>
                            <div class="space-y-1">
                                <h4 class="text-lg font-bold text-brand-taupe">Marrakech</h4>
                                <p class="text-[11px] font-bold text-brand-ebony uppercase tracking-wider">Creative &amp; Nomad Tech</p>
                            </div>
                            <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                Match opportunities with boutique studios, product laboratories, and global remote agencies.
                            </p>
                            <div class="text-[10px] font-bold text-brand-taupe">
                                20+ Active Partners
                            </div>
                        </div>

                        <!-- Tangier Hub -->
                        <div class="bg-white p-6 rounded-2xl border border-brand-bone/60 shadow-sm hover:border-brand-beaver/55 transition duration-200 space-y-4">
                            <span class="text-xs font-bold text-brand-beaver">04</span>
                            <div class="space-y-1">
                                <h4 class="text-lg font-bold text-brand-taupe">Tangier</h4>
                                <p class="text-[11px] font-bold text-brand-ebony uppercase tracking-wider">Logistics &amp; Industry</p>
                            </div>
                            <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                                Opportunities in advanced logistics companies, smart supply factories, and marine tech.
                            </p>
                            <div class="text-[10px] font-bold text-brand-taupe">
                                15+ Active Partners
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Platform FAQ Accordions Section -->
                <div class="w-full max-w-4xl mt-32 md:mt-48 space-y-12 animate-fade-up">
                    <div class="text-center space-y-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Q&amp;A Directory</span>
                        <h2 class="text-3xl font-extrabold text-brand-taupe">Frequently Asked Questions</h2>
                        <p class="text-xs text-brand-reseda max-w-md mx-auto font-medium">
                            Clear and straightforward answers concerning direct applications, matching timelines, and student support.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <!-- FAQ 1 -->
                        <div class="border-b border-brand-bone/70 pb-4">
                            <button onclick="toggleFaq(1)" class="w-full flex items-center justify-between text-left py-3 focus:outline-none">
                                <span class="text-base font-bold text-brand-taupe">Is InternHub open to all university students?</span>
                                <span id="faq-arrow-1" class="text-sm font-bold text-brand-reseda transition duration-150">+</span>
                            </button>
                            <div id="faq-answer-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                <p class="text-xs text-brand-reseda leading-relaxed font-medium pt-2">
                                    Yes. Any student enrolled in a Moroccan higher education institution can register, build a secure verified profile, and apply directly to active partner openings.
                                </p>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="border-b border-brand-bone/70 pb-4">
                            <button onclick="toggleFaq(2)" class="w-full flex items-center justify-between text-left py-3 focus:outline-none">
                                <span class="text-base font-bold text-brand-taupe">Are all internship postings on the platform paid?</span>
                                <span id="faq-arrow-2" class="text-sm font-bold text-brand-reseda transition duration-150">+</span>
                            </button>
                            <div id="faq-answer-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                <p class="text-xs text-brand-reseda leading-relaxed font-medium pt-2">
                                    Stipend values depend entirely on the posting partner. InternHub mandates that compensation is transparently disclosed on all active cards so students can make informed decisions.
                                </p>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="border-b border-brand-bone/70 pb-4">
                            <button onclick="toggleFaq(3)" class="w-full flex items-center justify-between text-left py-3 focus:outline-none">
                                <span class="text-base font-bold text-brand-taupe">How long does the matchmaking process take?</span>
                                <span id="faq-arrow-3" class="text-sm font-bold text-brand-reseda transition duration-150">+</span>
                            </button>
                            <div id="faq-answer-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                <p class="text-xs text-brand-reseda leading-relaxed font-medium pt-2">
                                    Submissions are routed directly to company coordinators instantly. Most partner companies complete resume analysis and contact applicants within 7 to 10 working days.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Premium Editorial Footer -->
            <footer class="w-full border-t border-brand-bone/60 bg-white/40 pt-16 pb-12 mt-32 relative z-10">
                <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-12 pb-12">
                    <!-- Brand Column -->
                    <div class="md:col-span-4 space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('logo.png') }}" alt="InternHub Logo" class="h-8 w-auto object-contain">
                            <span class="font-extrabold text-lg tracking-tight text-brand-taupe">InternHub</span>
                        </div>
                        <p class="text-xs text-brand-reseda leading-relaxed font-medium">
                            The premier direct internship placement application connecting Moroccan university students with modern corporate partners.
                        </p>
                        
                        <!-- Mini Newsletter Signup Form -->
                        <div class="space-y-2 pt-2">
                            <p class="text-[10px] font-extrabold uppercase tracking-widest text-brand-beaver">Weekly Openings</p>
                            <div class="flex gap-2">
                                <input type="email" placeholder="Email address" class="px-3 py-2 text-xs rounded-xl bg-white border border-brand-bone/70 focus:outline-none focus:border-brand-ebony focus:ring-0 w-full text-brand-taupe font-medium placeholder-brand-beaver/50">
                                <button class="px-4 py-2 text-xs font-bold bg-brand-ebony hover:bg-brand-reseda text-white rounded-xl transition duration-150">Join</button>
                            </div>
                        </div>
                    </div>

                    <!-- Platform Column -->
                    <div class="md:col-span-2 space-y-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Platform</p>
                        <ul class="space-y-2 text-xs font-semibold text-brand-reseda">
                            <li><a href="#open-opportunities" class="hover:text-brand-taupe transition">Browse Opportunities</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-brand-taupe transition">Join Network</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-brand-taupe transition">Portal Access</a></li>
                        </ul>
                    </div>

                    <!-- Company Column -->
                    <div class="md:col-span-2 space-y-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Companies</p>
                        <ul class="space-y-2 text-xs font-semibold text-brand-reseda">
                            <li><a href="{{ route('register', ['role' => 'company']) }}" class="hover:text-brand-taupe transition">Partner Register</a></li>
                            <li><a href="#" class="hover:text-brand-taupe transition">Talent Search</a></li>
                            <li><a href="#" class="hover:text-brand-taupe transition">Case Studies</a></li>
                        </ul>
                    </div>

                    <!-- Hubs Column -->
                    <div class="md:col-span-2 space-y-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Morocco Hubs</p>
                        <ul class="space-y-2 text-xs font-semibold text-brand-reseda">
                            <li><a href="#" class="hover:text-brand-taupe transition">Casablanca</a></li>
                            <li><a href="#" class="hover:text-brand-taupe transition">Rabat</a></li>
                            <li><a href="#" class="hover:text-brand-taupe transition">Marrakech</a></li>
                        </ul>
                    </div>

                    <!-- Legal Column -->
                    <div class="md:col-span-2 space-y-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-beaver">Legal</p>
                        <ul class="space-y-2 text-xs font-semibold text-brand-reseda">
                            <li><a href="#" class="hover:text-brand-taupe transition">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-brand-taupe transition">Terms of Service</a></li>
                            <li><a href="https://github.com" target="_blank" class="hover:text-brand-taupe transition">GitHub Source</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Copyright row -->
                <div class="max-w-7xl mx-auto px-6 border-t border-brand-bone/50 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] font-bold text-brand-beaver">
                    <p>&copy; {{ date('Y') }} InternHub. Coordinated directly in Morocco hubs. All rights reserved.</p>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-brand-taupe transition">Casablanca</a>
                        <span class="text-brand-bone/70">&middot;</span>
                        <a href="#" class="hover:text-brand-taupe transition">Rabat</a>
                        <span class="text-brand-bone/70">&middot;</span>
                        <a href="#" class="hover:text-brand-taupe transition">Marrakech</a>
                    </div>
                </div>
            </footer>
        </div>

        <!-- FAQ Toggle Script -->
        <script>
            function toggleFaq(id) {
                const answer = document.getElementById('faq-answer-' + id);
                const arrow = document.getElementById('faq-arrow-' + id);
                if (!answer || !arrow) return;

                if (answer.style.maxHeight && answer.style.maxHeight !== '0px') {
                    answer.style.maxHeight = '0px';
                    arrow.textContent = '+';
                } else {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    arrow.textContent = '-';
                }
            }
        </script>

        <!-- Dynamic Opportunity Filtering Script -->
        <script>
            function filterOpportunities(category) {
                const cards = document.querySelectorAll('.op-card');
                const tabs = ['all', 'tech', 'creative', 'marketing'];
                
                // Toggle Tab Styling
                tabs.forEach(tab => {
                    const el = document.getElementById('tab-' + tab);
                    if (!el) return;
                    if (tab === category) {
                        el.className = "px-5 py-2.5 rounded-full text-xs font-bold border border-brand-ebony bg-brand-ebony text-white transition duration-150 shadow-sm";
                    } else {
                        el.className = "px-5 py-2.5 rounded-full text-xs font-bold border border-brand-bone/70 bg-white/45 text-brand-taupe hover:border-brand-beaver transition duration-150";
                    }
                });

                // Apply opacity transition to grid layout
                const grid = document.getElementById('opportunities-grid');
                if (!grid) return;
                grid.style.opacity = 0.3;
                
                setTimeout(() => {
                    cards.forEach(card => {
                        if (category === 'all') {
                            card.classList.remove('hidden');
                        } else {
                            if (card.classList.contains(category)) {
                                card.classList.remove('hidden');
                            } else {
                                card.classList.add('hidden');
                            }
                        }
                    });
                    grid.style.opacity = 1;
                }, 180);
            }
        </script>

        <!-- Interactive Moroccan Placement Radar System Script -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('placementRadarCanvas');
                if (!canvas) return;

                const ctx = canvas.getContext('2d');
                let width = canvas.offsetWidth;
                let height = canvas.offsetHeight;
                
                // Adjust for HDPI screens
                const dpr = window.devicePixelRatio || 1;
                canvas.width = width * dpr;
                canvas.height = height * dpr;
                ctx.scale(dpr, dpr);

                // Candidates list (Moroccan names & schools)
                const candidates = [
                    { name: 'Soufiane B.', type: 'student', school: '1337', x: width * 0.2, y: height * 0.3, vx: 0.5, vy: -0.3, size: 4, pulse: 0, lastMatch: 0 },
                    { name: 'Yasmine K.', type: 'student', school: 'ENCG', x: width * 0.7, y: height * 0.2, vx: -0.3, vy: 0.4, size: 4, pulse: 0, lastMatch: 0 },
                    { name: 'Anis M.', type: 'student', school: 'EMSI', x: width * 0.4, y: height * 0.8, vx: 0.4, vy: -0.5, size: 4, pulse: 0, lastMatch: 0 },
                    { name: 'Kenza T.', type: 'student', school: 'EHTP', x: width * 0.8, y: height * 0.7, vx: -0.4, vy: -0.3, size: 4, pulse: 0, lastMatch: 0 },
                    { name: 'Mehdi A.', type: 'student', school: 'AUI', x: width * 0.1, y: height * 0.6, vx: 0.3, vy: 0.3, size: 4, pulse: 0, lastMatch: 0 }
                ];

                // Companies list
                const companies = [
                    { name: 'OCP Group', type: 'company', industry: 'Tech', x: width * 0.5, y: height * 0.5, vx: -0.2, vy: 0.2, size: 6, pulse: 0, lastMatch: 0 },
                    { name: 'Oracle Maroc', type: 'company', industry: 'Cloud', x: width * 0.15, y: height * 0.15, vx: 0.2, vy: -0.15, size: 6, pulse: 0, lastMatch: 0 },
                    { name: 'BMCE Bank', type: 'company', industry: 'Finance', x: width * 0.85, y: height * 0.15, vx: -0.15, vy: 0.2, size: 6, pulse: 0, lastMatch: 0 },
                    { name: 'Inwi Tech', type: 'company', industry: 'Telecom', x: width * 0.3, y: height * 0.75, vx: 0.3, vy: -0.2, size: 6, pulse: 0, lastMatch: 0 }
                ];

                const nodes = [...candidates, ...companies];
                let radarAngle = 0;
                const statusEl = document.getElementById('radarMatchStatus');

                function updateAndDraw() {
                    const curWidth = canvas.offsetWidth;
                    const curHeight = canvas.offsetHeight;
                    
                    // Respond to dynamic window resizing or flex modifications
                    if (curWidth !== width || curHeight !== height) {
                        width = curWidth;
                        height = curHeight;
                        canvas.width = width * dpr;
                        canvas.height = height * dpr;
                        ctx.scale(dpr, dpr);
                    }

                    ctx.clearRect(0, 0, width, height);

                    // centerX / centerY of radar scanning
                    const centerX = width / 2;
                    const centerY = height / 2;
                    const maxRadius = Math.min(width, height) * 0.45;

                    // 1. Draw Radar background grids (Premium luxury aesthetic)
                    ctx.strokeStyle = 'rgba(220, 209, 195, 0.4)';
                    ctx.lineWidth = 1;
                    
                    // Concentric circles
                    for (let r = maxRadius / 3; r <= maxRadius; r += maxRadius / 3) {
                        ctx.beginPath();
                        ctx.arc(centerX, centerY, r, 0, Math.PI * 2);
                        ctx.stroke();
                    }

                    // Axial lines
                    ctx.beginPath();
                    ctx.moveTo(centerX - maxRadius, centerY);
                    ctx.lineTo(centerX + maxRadius, centerY);
                    ctx.moveTo(centerX, centerY - maxRadius);
                    ctx.lineTo(centerX, centerY + maxRadius);
                    ctx.stroke();

                    // 2. Draw sweeping radar glow line
                    radarAngle += 0.008;
                    ctx.beginPath();
                    ctx.moveTo(centerX, centerY);
                    ctx.arc(centerX, centerY, maxRadius, radarAngle - 0.25, radarAngle);
                    ctx.closePath();
                    
                    const radarGrad = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, maxRadius);
                    radarGrad.addColorStop(0, 'rgba(107, 116, 96, 0.12)');
                    radarGrad.addColorStop(1, 'rgba(107, 116, 96, 0)');
                    ctx.fillStyle = radarGrad;
                    ctx.fill();

                    // Sweep line edge
                    ctx.strokeStyle = 'rgba(107, 116, 96, 0.15)';
                    ctx.beginPath();
                    ctx.moveTo(centerX, centerY);
                    ctx.lineTo(centerX + Math.cos(radarAngle) * maxRadius, centerY + Math.sin(radarAngle) * maxRadius);
                    ctx.stroke();

                    // 3. Update & render entity nodes
                    nodes.forEach(node => {
                        node.x += node.vx;
                        node.y += node.vy;

                        // Bounded inside the radar circle boundary
                        const dx = node.x - centerX;
                        const dy = node.y - centerY;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist > maxRadius - 15) {
                            const angle = Math.atan2(dy, dx);
                            node.vx = -Math.cos(angle) * Math.abs(node.vx);
                            node.vy = -Math.sin(angle) * Math.abs(node.vy);
                            node.x = centerX + Math.cos(angle) * (maxRadius - 16);
                            node.y = centerY + Math.sin(angle) * (maxRadius - 16);
                        }

                        // Entity pulse ring
                        if (node.pulse > 0) {
                            ctx.beginPath();
                            ctx.arc(node.x, node.y, node.size + (15 - node.pulse), 0, Math.PI * 2);
                            ctx.strokeStyle = `rgba(178, 151, 132, ${node.pulse / 15})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                            node.pulse -= 0.3;
                        }

                        // Entity dot
                        ctx.beginPath();
                        ctx.arc(node.x, node.y, node.size, 0, Math.PI * 2);
                        ctx.fillStyle = node.type === 'student' ? '#4F5743' : '#483C32';
                        ctx.fill();

                        // Premium outline
                        ctx.strokeStyle = '#ffffff';
                        ctx.lineWidth = 1.5;
                        ctx.stroke();

                        // Elegant Label typography
                        ctx.fillStyle = '#483C32';
                        ctx.font = 'bold 8.5px Outfit, sans-serif';
                        ctx.fillText(node.name, node.x + node.size + 4, node.y + 3);
                    });

                    // 4. Calculate connections & placements matches
                    for (let i = 0; i < candidates.length; i++) {
                        const s = candidates[i];
                        for (let j = 0; j < companies.length; j++) {
                            const c = companies[j];
                            const dx = s.x - c.x;
                            const dy = s.y - c.y;
                            const dist = Math.sqrt(dx * dx + dy * dy);

                            if (dist < 75) {
                                // Draw glowing constellation matching lines
                                const alpha = (75 - dist) / 75;
                                ctx.strokeStyle = `rgba(178, 151, 132, ${alpha * 0.6})`;
                                ctx.lineWidth = 1.2;
                                ctx.beginPath();
                                ctx.moveTo(s.x, s.y);
                                ctx.lineTo(c.x, c.y);
                                ctx.stroke();

                                // Close match event
                                if (dist < 16 && (!s.lastMatch || Date.now() - s.lastMatch > 6000)) {
                                    s.lastMatch = Date.now();
                                    s.pulse = 15;
                                    c.pulse = 15;
                                    
                                    // Deflect paths gently
                                    s.vx = -s.vx;
                                    s.vy = -s.vy;
                                    c.vx = -c.vx;
                                    c.vy = -c.vy;

                                    // Display direct match feedback
                                    if (statusEl) {
                                        statusEl.style.opacity = '0';
                                        setTimeout(() => {
                                            const stipends = ['+4,500 MAD/mo', '+6,000 MAD/mo', '+3,500 MAD/mo', '+5,000 MAD/mo'];
                                            const stipend = stipends[Math.floor(Math.random() * stipends.length)];
                                            statusEl.innerHTML = `Placement matched: <span class="text-brand-ebony font-extrabold">${s.name}</span> (${s.school}) &rarr; <span class="text-brand-taupe font-bold">${c.name}</span> <span class="bg-[#E5ECE7] text-brand-ebony text-[9px] px-2 py-0.5 rounded-full font-bold ml-1">${stipend}</span>`;
                                            statusEl.style.opacity = '1';
                                        }, 150);
                                    }
                                }
                            }
                        }
                    }

                    requestAnimationFrame(updateAndDraw);
                }

                // Run radar
                requestAnimationFrame(updateAndDraw);
            });
        </script>
    </body>
</html>
