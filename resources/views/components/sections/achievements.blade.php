@props(['achievements'])

@if ($achievements->isNotEmpty())
    <section id="achievements" class="py-24 relative bg-slate-50 overflow-hidden">
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-br from-ureeka-yellow/20 to-ureeka-orange/5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gradient-to-tr from-ureeka-purple-900/10 to-transparent rounded-full blur-3xl transform -translate-x-1/2 translate-y-1/2 pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div>
                    <div
                        class="achievements-title opacity-0 bg-gradient-to-r from-ureeka-orange to-[#e66200] text-white font-extrabold text-2xl md:text-3xl px-10 py-3 rounded-xl shadow-[0_8px_30px_rgb(255,109,0,0.2)] inline-block uppercase tracking-widest mb-4">
                        Achievements
                    </div>
                    <p class="achievements-desc opacity-0 text-slate-600 max-w-xl text-lg font-medium">
                        Showcasing the achievements and innovations of our community's finest talents.
                    </p>
                </div>

                <a
                    href="{{ route('achievements.index') }}"
                    class="achievements-btn opacity-0 shrink-0 text-ureeka-purple-900 font-bold hover:text-ureeka-orange transition-colors flex items-center gap-2 group">
                    View All Records
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($achievements as $achievement)
                    <div
                        class="achievement-card opacity-0 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group relative overflow-hidden flex flex-col h-full">

                        <div
                            class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-ureeka-yellow to-ureeka-orange">
                        </div>

                        <div class="grow">
                            <h3 class="text-2xl font-extrabold text-ureeka-purple-900 mb-2 leading-tight">
                                {{ $achievement->performance }}
                            </h3>
                            <p class="text-ureeka-orange font-semibold text-lg mb-1">
                                {{ $achievement->title }}
                            </p>
                            <p class="text-slate-500 text-sm font-medium mb-6">
                                {{ \Carbon\Carbon::parse($achievement->date)->format('F Y') }}
                            </p>
                        </div>

                        <div class="mt-auto pt-6 border-t border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Awardees</p>
                            <div class="flex flex-wrap gap-2">
                                @if ($achievement->members->isNotEmpty())
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($achievement->members as $member)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-lg bg-ureeka-purple-900/5 text-ureeka-purple-900 text-sm font-semibold border border-ureeka-purple-900/10">
                                                {{ $member->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">Tim UREEKA</span>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endif
