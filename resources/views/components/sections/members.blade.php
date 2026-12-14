@props(['divisions'])

<section id="members" class="py-24 relative bg-ureeka-purple-900 overflow-hidden">
    <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-ureeka-purple-700/50 via-transparent to-transparent opacity-60">
    </div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <div class="team-header opacity-0 text-center mb-20">
            <div
                class="bg-gradient-to-r from-ureeka-orange to-[#e66200] text-white font-extrabold text-2xl md:text-3xl px-10 py-3 rounded-xl shadow-[0_8px_30px_rgb(255,109,0,0.3)] inline-block uppercase tracking-widest mb-4">
                Meet Our Team
            </div>
            <p class="text-gray-300 max-w-2xl mx-auto mt-4 text-lg">
                The unsung heroes driving innovation and community building at UREEKA.
            </p>
        </div>

        @if ($divisions->isNotEmpty())
            <div class="space-y-24">
                @foreach ($divisions as $division)
                    @php
                        $leaders = $division->members->where('is_leader', true);
                        $staff = $division->members->where('is_leader', false);
                    @endphp

                    <div class="division-wrapper flex flex-col items-center">

                        <h3
                            class="division-title opacity-0 text-2xl md:text-3xl font-bold text-ureeka-yellow mb-10 text-center relative inline-block z-10">
                            {{ $division->name }}
                            <div
                                class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-12 h-1 bg-white rounded-full">
                            </div>
                        </h3>

                        <div class="flex flex-col items-center w-full relative">

                            @if ($leaders->count() > 0)
                                <div class="flex flex-wrap justify-center gap-6 lg:gap-8 w-full z-10 mb-8">
                                    @foreach ($leaders as $leader)
                                        @php
                                            $leaderLink = !empty($leader->social_links)
                                                ? collect($leader->social_links)->first()
                                                : null;
                                        @endphp
                                        <div
                                            class="leader-card opacity-0 w-48 md:w-52 xl:w-56 bg-white/10 backdrop-blur-md border-2 border-ureeka-yellow/50 rounded-2xl p-4 shadow-2xl hover:-translate-y-2 hover:border-ureeka-yellow transition-all duration-300 group">
                                            <div class="w-8 h-2 bg-slate-300/30 rounded-full mx-auto mb-4"></div>

                                            <div
                                                class="w-full aspect-[3/4] bg-white/5 rounded-xl mb-5 relative overflow-hidden">
                                                @if ($leader->photo_path)
                                                    <img src="{{ asset('storage/' . $leader->photo_path) }}"
                                                        alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center text-white/20 bg-slate-300/10">
                                                        <svg class="w-10 h-10" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5"
                                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                @endif

                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-ureeka-purple-900/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                                    @if ($leaderLink)
                                                        <a href="{{ $leaderLink }}" target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="bg-ureeka-yellow text-ureeka-purple-900 text-xs font-bold px-4 py-2 rounded-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 hover:scale-105">
                                                            View Profile
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="text-center pb-2">
                                                <h4 class="text-lg font-bold text-white mb-1 leading-tight group-hover:text-ureeka-yellow transition-colors line-clamp-1"
                                                    title="{{ $leader->name }}">
                                                    {{ $leader->name }}
                                                </h4>
                                                <p class="text-xs font-bold text-ureeka-yellow uppercase tracking-wider line-clamp-1"
                                                    title="{{ $leader->role }}">
                                                    {{ $leader->role }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($leaders->count() > 0 && $staff->count() > 0)
                                <div class="connector-line opacity-0 origin-top w-px h-8 bg-white/20 mb-8"></div>
                            @endif

                            @if ($staff->count() > 0)
                                <div
                                    class="flex flex-wrap justify-center gap-4 sm:gap-6 lg:gap-8 w-full max-w-full z-10">
                                    @foreach ($staff as $member)
                                        @php
                                            $staffLink = !empty($member->social_links)
                                                ? collect($member->social_links)->first()
                                                : null;
                                        @endphp
                                        <div
                                            class="staff-card opacity-0 w-44 sm:w-48 md:w-52 xl:w-56 bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-4 shadow-xl hover:-translate-y-2 hover:border-ureeka-orange/50 transition-all duration-300 group">
                                            <div class="w-8 h-2 bg-slate-300/20 rounded-full mx-auto mb-4"></div>

                                            <div
                                                class="w-full aspect-[3/4] bg-white/5 rounded-xl mb-5 relative overflow-hidden">
                                                @if ($member->photo_path)
                                                    <img src="{{ asset('storage/' . $member->photo_path) }}"
                                                        alt="{{ $member->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center text-white/20 bg-slate-300/5">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5"
                                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                @endif

                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-ureeka-purple-900/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                                    @if ($staffLink)
                                                        <a href="{{ $staffLink }}" target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="bg-ureeka-orange text-white text-[10px] sm:text-xs font-bold px-3 py-1.5 sm:px-4 sm:py-2 rounded-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 hover:scale-105">
                                                            View Profile
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="text-center pb-2">
                                                <h4 class="text-base sm:text-lg font-bold text-white mb-1 leading-tight group-hover:text-ureeka-yellow transition-colors line-clamp-1"
                                                    title="{{ $member->name }}">
                                                    {{ $member->name }}
                                                </h4>
                                                <p class="text-[10px] sm:text-xs font-medium text-ureeka-orange uppercase tracking-wider line-clamp-1"
                                                    title="{{ $member->role }}">
                                                    {{ $member->role }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 px-6 rounded-3xl bg-white/5 border border-white/10 max-w-xl mx-auto">
                <p class="text-slate-300 font-medium">No active members listed yet.</p>
            </div>
        @endif

    </div>
</section>