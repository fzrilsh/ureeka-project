<x-layouts.app>
    <section class="pt-32 pb-28 bg-ureeka-purple-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-ureeka-orange/20 via-transparent to-transparent opacity-70">
        </div>
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-ureeka-yellow/10 via-transparent to-transparent opacity-50">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">
                Meet Our <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-ureeka-orange to-[#e66200]">Members</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Explore UREEKA divisions, team leads, and active student developers building projects and competing together.
            </p>
        </div>
    </section>

    <section class="relative z-20 -mt-12 max-w-7xl mx-auto px-6">
        <form action="{{ route('members.index') }}" method="GET"
            class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-4 md:p-6 border border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-1/2 lg:w-2/3">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" onchange="this.form.submit()"
                    aria-label="Search members by name or role"
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange transition-all font-medium text-slate-700 placeholder-slate-400"
                    placeholder="Search by member name or role...">
            </div>

            <div class="flex gap-3 w-full md:w-auto items-center">
                <div class="relative w-full md:w-auto">
                    <select name="division" onchange="this.form.submit()" aria-label="Filter by division"
                        class="w-full md:min-w-[220px] px-4 py-3 pr-10 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange appearance-none cursor-pointer font-medium text-slate-600 transition-all">
                        <option value="">All Divisions</option>
                        @foreach ($allDivisions as $divOption)
                            <option value="{{ $divOption->id }}"
                                {{ request('division') === $divOption->id ? 'selected' : '' }}>
                                {{ $divOption->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                @if (request()->hasAny(['search', 'division']))
                    <a href="{{ route('members.index') }}"
                        class="text-sm font-bold text-slate-500 hover:text-ureeka-orange transition-colors shrink-0">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="pt-14 pb-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 space-y-16">
            @forelse ($divisions as $division)
                @php
                    $leaders = $division->members->where('is_leader', true);
                    $staff = $division->members->where('is_leader', false);
                @endphp

                <div>
                    <div class="flex items-center gap-3 mb-8">
                        <span class="w-2 h-7 bg-ureeka-orange rounded-full"></span>
                        <h2 class="text-2xl md:text-3xl font-bold text-ureeka-purple-900">{{ $division->name }}</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach ($leaders->concat($staff) as $member)
                            @php
                                $profileUrl = !empty($member->social_links)
                                    ? collect($member->social_links)->first()
                                    : null;
                            @endphp
                            <div
                                class="bg-white rounded-3xl p-5 border {{ $member->is_leader ? 'border-ureeka-yellow' : 'border-slate-100' }} shadow-lg shadow-slate-200/50 flex flex-col">
                                <div class="w-full aspect-[3/4] bg-slate-100 rounded-2xl mb-4 overflow-hidden relative">
                                    @if ($member->photo_path)
                                        <img src="{{ Storage::url($member->photo_path) }}" alt="{{ $member->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=200762&color=faba01&size=400"
                                            alt="{{ $member->name }}" class="w-full h-full object-cover">
                                    @endif

                                    @if ($member->is_leader)
                                        <span
                                            class="absolute top-3 left-3 px-3 py-1 bg-ureeka-yellow text-ureeka-purple-900 text-xs font-extrabold uppercase tracking-wider rounded-full shadow-sm">
                                            Leader
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-ureeka-purple-900 leading-snug">
                                    {{ $member->name }}
                                </h3>
                                <p class="text-sm font-semibold text-ureeka-orange mb-3">
                                    {{ $member->role }}
                                </p>

                                @if ($member->bio)
                                    <p class="text-sm text-slate-600 line-clamp-2 mb-4">
                                        {{ $member->bio }}
                                    </p>
                                @endif

                                @if ($profileUrl)
                                    <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="mt-auto inline-flex items-center gap-1.5 text-sm font-bold text-ureeka-purple-900 hover:text-ureeka-orange transition-colors">
                                        View Profile
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-ureeka-purple-900 mb-2">No members found</h3>
                    <p class="text-slate-500">Try adjusting your search keywords or division filter.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.app>
