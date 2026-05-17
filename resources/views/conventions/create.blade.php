<x-app-layout>
    <div class="py-12 bg-[#FBF9F6] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <div class="mb-8 flex items-center gap-2 text-xs font-semibold text-brand-beaver uppercase tracking-widest">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-taupe transition">Dashboard</a>
                <span>&rarr;</span>
                <span class="text-brand-taupe">New Internship Agreement</span>
            </div>

            <!-- Page Title Card -->
            <div class="bg-white rounded-3xl border border-brand-bone/60 shadow-sm p-8 mb-8">
                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-2xl bg-brand-bone/45 text-brand-taupe flex items-center justify-center text-xl shrink-0">
                        📄
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-brand-taupe tracking-tight">Draft Convention de Stage</h2>
                        <p class="text-xs text-brand-reseda mt-1.5 leading-relaxed font-medium">
                            Create the official tri-party internship agreement between yourself, **{{ $application->internship->company_name }}**, and your university. All details are legally binding.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="bg-white rounded-3xl border border-brand-bone/60 shadow-sm p-8">
                <form action="{{ route('conventions.store', $application) }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Section: Academic Details -->
                    <div>
                        <h3 class="text-sm font-bold text-brand-taupe uppercase tracking-widest border-b border-brand-bone/45 pb-2 mb-4">
                            1. Academic Institution Details
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="university_name" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    University / School Name
                                </label>
                                <select 
                                    name="university_name" 
                                    id="university_name" 
                                    required 
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                    <option value="">Select your institution...</option>
                                    <option value="1337 Coding School" {{ old('university_name') == '1337 Coding School' ? 'selected' : '' }}>1337 Coding School</option>
                                    <option value="ENCG Casablanca" {{ old('university_name') == 'ENCG Casablanca' ? 'selected' : '' }}>ENCG Casablanca</option>
                                    <option value="EMSI Rabat" {{ old('university_name') == 'EMSI Rabat' ? 'selected' : '' }}>EMSI Rabat</option>
                                    <option value="EHTP Casablanca" {{ old('university_name') == 'EHTP Casablanca' ? 'selected' : '' }}>EHTP Casablanca</option>
                                    <option value="Al Akhawayn University (AUI)" {{ old('university_name') == 'Al Akhawayn University (AUI)' ? 'selected' : '' }}>Al Akhawayn University (AUI)</option>
                                    <option value="UM6P Ben Guerir" {{ old('university_name') == 'UM6P Ben Guerir' ? 'selected' : '' }}>UM6P Ben Guerir</option>
                                    <option value="Other Institution" {{ old('university_name') == 'Other Institution' ? 'selected' : '' }}>Other...</option>
                                </select>
                                @error('university_name')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="university_representative" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    School Representative (e.g. Dean / Director)
                                </label>
                                <input 
                                    type="text" 
                                    name="university_representative" 
                                    id="university_representative" 
                                    value="{{ old('university_representative', 'Director of Academic Affairs') }}" 
                                    required 
                                    placeholder="e.g. Dr. Rachid Youssoufi"
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('university_representative')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Academic Advisor Details -->
                    <div class="pt-4">
                        <h3 class="text-sm font-bold text-brand-taupe uppercase tracking-widest border-b border-brand-bone/45 pb-2 mb-4">
                            2. Academic Advisor / Tutor
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="academic_tutor_name" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Advisor Full Name
                                </label>
                                <input 
                                    type="text" 
                                    name="academic_tutor_name" 
                                    id="academic_tutor_name" 
                                    value="{{ old('academic_tutor_name') }}" 
                                    required 
                                    placeholder="e.g. Prof. Amina Belkhayat"
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('academic_tutor_name')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="academic_tutor_email" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Advisor Email Address
                                </label>
                                <input 
                                    type="email" 
                                    name="academic_tutor_email" 
                                    id="academic_tutor_email" 
                                    value="{{ old('academic_tutor_email') }}" 
                                    required 
                                    placeholder="e.g. a.belkhayat@school.ma"
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('academic_tutor_email')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Internship Duration & Stipend -->
                    <div class="pt-4">
                        <h3 class="text-sm font-bold text-brand-taupe uppercase tracking-widest border-b border-brand-bone/45 pb-2 mb-4">
                            3. Timeline & Remuneration
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="start_date" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Internship Start Date
                                </label>
                                <input 
                                    type="date" 
                                    name="start_date" 
                                    id="start_date" 
                                    value="{{ old('start_date', now()->addDays(7)->format('Y-m-d')) }}" 
                                    required 
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('start_date')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Internship End Date
                                </label>
                                <input 
                                    type="date" 
                                    name="end_date" 
                                    id="end_date" 
                                    value="{{ old('end_date', now()->addMonths(3)->addDays(7)->format('Y-m-d')) }}" 
                                    required 
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('end_date')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="stipend_amount" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Agreed Stipend (MAD / month)
                                </label>
                                <input 
                                    type="number" 
                                    name="stipend_amount" 
                                    id="stipend_amount" 
                                    value="{{ old('stipend_amount', $application->internship->salary) }}" 
                                    placeholder="e.g. 4000"
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                <p class="text-[10px] text-brand-reseda mt-1.5 font-medium">Default pre-filled from opportunity posting listing.</p>
                                @error('stipend_amount')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="insurance_policy_number" class="block text-xs font-extrabold uppercase tracking-widest text-brand-taupe mb-2">
                                    Civil Liability Insurance Policy # (Optional)
                                </label>
                                <input 
                                    type="text" 
                                    name="insurance_policy_number" 
                                    id="insurance_policy_number" 
                                    value="{{ old('insurance_policy_number') }}" 
                                    placeholder="e.g. Wafa Assurance - #9834710A"
                                    class="w-full rounded-xl border-brand-bone/80 bg-[#FCFAF7] text-brand-taupe text-sm focus:border-brand-beaver focus:ring-brand-beaver font-medium"
                                >
                                @error('insurance_policy_number')
                                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="pt-6 flex justify-end gap-4 border-t border-brand-bone/45">
                        <a 
                            href="{{ route('dashboard') }}" 
                            class="px-5 py-2.5 rounded-xl border border-brand-bone/80 text-xs font-extrabold uppercase tracking-widest text-brand-taupe hover:bg-[#FAF8F5] transition"
                        >
                            Cancel
                        </a>
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-brand-ebony hover:bg-brand-reseda text-xs font-extrabold uppercase tracking-widest text-white shadow-md hover:shadow-lg transition"
                        >
                            Draft & Sign Agreement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
