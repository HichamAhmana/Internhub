<x-app-layout>
    <div class="py-12 bg-[#FBF9F6] min-h-screen print:bg-white print:py-0">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 print:px-0">
            <!-- Breadcrumbs (Hidden on print) -->
            <div class="mb-8 flex items-center justify-between text-xs font-semibold text-brand-beaver uppercase tracking-widest print:hidden">
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-taupe transition">Dashboard</a>
                    <span>&rarr;</span>
                    <span class="text-brand-taupe">Internship Agreement #{{ $convention->id }}</span>
                </div>
                
                <button 
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-brand-beaver/50 bg-white hover:bg-brand-bone/10 text-brand-taupe transition font-bold shadow-sm"
                >
                    🖨️ Print / Save PDF
                </button>
            </div>

            <!-- Main Flex Layout: Left side is legal document, right side is status panel (Hidden on print) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Legal Agreement Sheet (A4 Styled Card) -->
                <div class="lg:col-span-8 bg-white border border-brand-bone/70 shadow-lg rounded-3xl p-8 md:p-12 print:border-none print:shadow-none print:rounded-none print:p-0">
                    <div class="text-center space-y-3 pb-8 border-b border-brand-bone/45">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-beaver">Kingdom of Morocco</span>
                        <h1 class="text-3xl font-extrabold tracking-tight text-brand-taupe print:text-2xl">CONVENTION DE STAGE</h1>
                        <p class="text-xs text-brand-reseda font-semibold tracking-wider">TRI-PARTY ACADEMIC INTERNSHIP AGREEMENT</p>
                    </div>

                    <!-- Intro Section -->
                    <div class="py-8 space-y-4 text-xs md:text-sm text-brand-taupe leading-relaxed font-medium">
                        <p class="font-bold text-center">ENTRE LES SOUSSIGNÉS :</p>
                        
                        <div class="space-y-4 pt-2">
                            <!-- Party 1 -->
                            <p>
                                <strong>1. L'Établissement d'Enseignement :</strong> <span class="text-brand-ebony font-bold">{{ $convention->university_name }}</span>, 
                                représenté par <span class="font-bold">{{ $convention->university_representative }}</span>, ci-après désigné "L'Établissement".
                            </p>
                            <!-- Party 2 -->
                            <p>
                                <strong>2. L'Entreprise d'Accueil :</strong> <span class="text-brand-ebony font-bold">{{ $application->internship->company_name }}</span>, 
                                située à <span class="font-bold">{{ $application->internship->location }}</span>, représentée par le Responsable Recrutement de l'Espace d'Ecosystème, 
                                ci-après désignée "L'Entreprise".
                            </p>
                            <!-- Party 3 -->
                            <p>
                                <strong>3. Le Stagiaire (Étudiant) :</strong> <span class="text-brand-ebony font-bold">{{ $application->user->name }}</span>, 
                                inscrit au sein de l'établissement, ci-après désigné "Le Stagiaire".
                            </p>
                        </div>

                        <p class="pt-4 italic text-center font-bold">Il a été convenu et arrêté ce qui suit :</p>

                        <!-- Article 1 -->
                        <div class="space-y-2 pt-4">
                            <h3 class="font-bold text-brand-ebony border-b border-brand-bone/35 pb-1">Article 1 : Objet de la Convention</h3>
                            <p class="text-brand-reseda text-[11px] md:text-xs">
                                La présente convention a pour objet de définir les conditions dans lesquelles le Stagiaire effectue son stage au sein de l'Entreprise, dans le cadre de sa formation académique obligatoire d'excellence. Le stage a pour but de valider les compétences théoriques par une immersion concrète dans les flux opérationnels de l'Entreprise.
                            </p>
                        </div>

                        <!-- Article 2 -->
                        <div class="space-y-2 pt-4">
                            <h3 class="font-bold text-brand-ebony border-b border-brand-bone/35 pb-1">Article 2 : Durée et Organisation</h3>
                            <p class="text-brand-reseda text-[11px] md:text-xs">
                                Le stage débutera le <strong>{{ $convention->start_date->format('d/m/Y') }}</strong> et se terminera le <strong>{{ $convention->end_date->format('d/m/Y') }}</strong>. 
                                La durée totale équivaut à la période obligatoire prescrite pour l'année universitaire en cours. 
                                Les horaires de travail seront calqués sur les règlements de service de l'Entreprise d'accueil.
                            </p>
                        </div>

                        <!-- Article 3 -->
                        <div class="space-y-2 pt-4">
                            <h3 class="font-bold text-brand-ebony border-b border-brand-bone/35 pb-1">Article 3 : Gratification / Stipend</h3>
                            <p class="text-brand-reseda text-[11px] md:text-xs">
                                Conformément aux engagements de direct placement de la plateforme InternHub, l'Entreprise s'engage à allouer au Stagiaire une gratification mensuelle nette fixée à <strong>{{ number_format($convention->stipend_amount) }} MAD / mois</strong>. 
                                Cette allocation sera versée à la fin de chaque période mensuelle échue.
                            </p>
                        </div>

                        <!-- Article 4 -->
                        <div class="space-y-2 pt-4">
                            <h3 class="font-bold text-brand-ebony border-b border-brand-bone/35 pb-1">Article 4 : Responsabilité Civile et Assurances</h3>
                            <p class="text-brand-reseda text-[11px] md:text-xs">
                                Le Stagiaire est couvert en matière de responsabilité civile scolaire par la police souscrite par l'Établissement. 
                                @if($convention->insurance_policy_number)
                                    Numéro de police déclaré pour ce stage : <strong>{{ $convention->insurance_policy_number }}</strong>.
                                @else
                                    Le Stagiaire s'engage à fournir une attestation d'assurance responsabilité civile individuelle avant le démarrage effectif.
                                @endif
                            </p>
                        </div>

                        <!-- Article 5 : Rapports et Encadrement -->
                        <div class="space-y-2 pt-4">
                            <h3 class="font-bold text-brand-ebony border-b border-brand-bone/35 pb-1">Article 5 : Tutorat Académique</h3>
                            <p class="text-brand-reseda text-[11px] md:text-xs">
                                Le Stagiaire sera encadré au sein de l'Établissement par son tuteur désigné, <strong>{{ $convention->academic_tutor_name }}</strong> ({{ $convention->academic_tutor_email }}). 
                                À la fin de la période, un rapport de stage validé par l'Entreprise devra être soumis à l'Établissement pour finalisation des crédits d'obtention de diplôme.
                            </p>
                        </div>
                    </div>

                    <!-- Signature Blocks -->
                    <div class="mt-12 pt-8 border-t-2 border-dashed border-brand-bone/60 grid grid-cols-3 gap-4 text-center text-xs text-brand-taupe font-bold">
                        <!-- Sign 1: Student -->
                        <div class="space-y-3 p-4 bg-[#FCFAF7] rounded-2xl border border-brand-bone/45 relative overflow-hidden min-h-[140px] flex flex-col justify-between">
                            <p class="text-[9px] uppercase tracking-widest text-brand-beaver">Le Stagiaire</p>
                            @if($convention->student_signed_at)
                                <div class="space-y-1">
                                    <p class="font-serif italic text-base text-brand-ebony tracking-wide">Digital Signature</p>
                                    <p class="text-[8px] text-green-700 font-extrabold uppercase tracking-widest bg-green-50 px-2 py-0.5 rounded-full border border-green-200">✓ Secured InternHub ID</p>
                                </div>
                                <p class="text-[8px] text-brand-reseda">{{ $convention->student_signed_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-[10px] text-red-500 animate-pulse uppercase tracking-wider">Unsigned</p>
                            @endif
                        </div>

                        <!-- Sign 2: Company -->
                        <div class="space-y-3 p-4 bg-[#FCFAF7] rounded-2xl border border-brand-bone/45 relative overflow-hidden min-h-[140px] flex flex-col justify-between">
                            <p class="text-[9px] uppercase tracking-widest text-brand-beaver">L'Entreprise d'Accueil</p>
                            @if($convention->company_signed_at)
                                <div class="space-y-1">
                                    <p class="font-serif italic text-base text-brand-taupe tracking-wider">Authorized Stamp</p>
                                    <p class="text-[8px] text-green-700 font-extrabold uppercase tracking-widest bg-green-50 px-2 py-0.5 rounded-full border border-green-200">✓ Sealed Corporate</p>
                                </div>
                                <p class="text-[8px] text-brand-reseda">{{ $convention->company_signed_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-[10px] text-red-500 uppercase tracking-wider font-extrabold">Pending Sign-off</p>
                            @endif
                        </div>

                        <!-- Sign 3: School -->
                        <div class="space-y-3 p-4 bg-[#FCFAF7] rounded-2xl border border-brand-bone/45 relative overflow-hidden min-h-[140px] flex flex-col justify-between">
                            <p class="text-[9px] uppercase tracking-widest text-brand-beaver">L'Établissement</p>
                            @if($convention->university_signed_at)
                                <div class="space-y-1 flex-1 flex flex-col justify-center items-center">
                                    <div class="h-10 w-10 rounded-full border border-brand-ebony/35 text-[8px] font-extrabold flex items-center justify-center text-brand-ebony uppercase tracking-widest text-center leading-none p-1 rotate-12 bg-white shadow-sm border-dashed">
                                        ACADEMIC DEAN APPROVED
                                    </div>
                                    <p class="text-[8px] text-green-700 font-extrabold uppercase tracking-widest bg-green-50 px-2 py-0.5 rounded-full border border-green-200 mt-1">✓ Admin Sealed</p>
                                </div>
                                <p class="text-[8px] text-brand-reseda">{{ $convention->university_signed_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-[10px] text-red-500 uppercase tracking-wider font-extrabold">Pending Dean Seal</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Dashboard Action Panel (Hidden on print) -->
                <div class="lg:col-span-4 space-y-6 print:hidden">
                    
                    <!-- Signature Tracker Card -->
                    <div class="bg-white border border-brand-bone/60 shadow-sm rounded-3xl p-6">
                        <h3 class="text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-4 pb-2 border-b border-brand-bone/45">
                            Agreement Tracker
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Candidate -->
                            <div class="flex items-center gap-3">
                                <div class="h-6 w-6 rounded-full flex items-center justify-center text-xs {{ $convention->student_signed_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $convention->student_signed_at ? '✓' : '✗' }}
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-taupe">Candidate Signature</p>
                                    <p class="text-[10px] text-brand-reseda font-semibold">{{ $convention->student_signed_at ? 'Signed & Confirmed' : 'Awaiting drafting' }}</p>
                                </div>
                            </div>
                            
                            <!-- Company -->
                            <div class="flex items-center gap-3">
                                <div class="h-6 w-6 rounded-full flex items-center justify-center text-xs {{ $convention->company_signed_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $convention->company_signed_at ? '✓' : '⏳' }}
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-taupe">Enterprise Seal</p>
                                    <p class="text-[10px] text-brand-reseda font-semibold">{{ $convention->company_signed_at ? 'Signed & Stamped' : 'Awaiting host sign-off' }}</p>
                                </div>
                            </div>

                            <!-- University -->
                            <div class="flex items-center gap-3">
                                <div class="h-6 w-6 rounded-full flex items-center justify-center text-xs {{ $convention->university_signed_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $convention->university_signed_at ? '✓' : '⏳' }}
                                </div>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-bold text-brand-taupe">Academic Dean Seal</p>
                                    <p class="text-[10px] text-brand-reseda font-semibold">{{ $convention->university_signed_at ? 'Fully Approved' : 'Awaiting academic approval' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Action Actions -->
                    <div class="bg-white border border-brand-bone/60 shadow-sm rounded-3xl p-6 space-y-4">
                        <h3 class="text-xs font-extrabold uppercase tracking-widest text-brand-taupe pb-2 border-b border-brand-bone/45">
                            Agreement Authority Actions
                        </h3>

                        <!-- 1. If Company Recruiter is active and hasn't signed -->
                        @if(auth()->id() === $application->internship->user_id && !$convention->company_signed_at)
                            <form action="{{ route('conventions.sign', [$convention, 'company']) }}" method="POST">
                                @csrf
                                <button 
                                    type="submit" 
                                    class="w-full py-3 rounded-xl bg-brand-ebony hover:bg-brand-reseda text-xs font-extrabold uppercase tracking-widest text-white shadow transition"
                                >
                                    ✍️ Sign & Stamp Agreement
                                </button>
                            </form>
                        @endif

                        <!-- 2. Administrative University simulation click for demo -->
                        @if(!$convention->university_signed_at)
                            <form action="{{ route('conventions.sign', [$convention, 'university']) }}" method="POST">
                                @csrf
                                <button 
                                    type="submit" 
                                    class="w-full py-3 rounded-xl border border-brand-beaver/50 bg-[#FCFAF7] hover:bg-brand-bone/10 text-xs font-extrabold uppercase tracking-widest text-brand-taupe shadow-sm transition"
                                >
                                    🏫 Simulate University Dean Seal
                                </button>
                            </form>
                        @else
                            <div class="p-3 bg-green-50 rounded-2xl border border-green-200 text-center">
                                <p class="text-xs font-bold text-green-800">✓ Agreement Fully Authorized</p>
                                <p class="text-[10px] text-green-700 font-medium mt-0.5">Ready for print and distribution.</p>
                            </div>
                        @endif

                        <button 
                            onclick="window.print()"
                            class="w-full py-3 rounded-xl border border-brand-bone/80 bg-white hover:bg-[#FAF8F5] text-xs font-extrabold uppercase tracking-widest text-brand-taupe shadow-sm transition"
                        >
                            🖨️ Download PDF / Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
