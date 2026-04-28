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
                Competitions <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-ureeka-orange to-[#e66200]">& Track
                    Records</span>
            </h1>
            <p id="counter" class="text-lg md:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Explore various prestigious competitions and see the footsteps of UREEKA members who have achieved
                success on the national and international stage.
            </p>
        </div>
    </section>

    <section class="relative z-20 -mt-12 max-w-7xl mx-auto px-6">
        <form action="{{ route('achievements.index') }}" method="GET"
            class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-4 md:p-6 border border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">

            <div class="relative w-full md:w-1/2 lg:w-2/3">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" onchange="this.form.submit()"
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange focus:border-transparent transition-all font-medium text-slate-700"
                    placeholder="Search for competition or awardee name...">
            </div>

            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative w-full md:w-auto">
                    <select name="level" onchange="this.form.submit()"
                        class="w-full md:min-w-[160px] px-4 py-3 pr-10 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange appearance-none cursor-pointer font-medium text-slate-600 transition-all">
                        <option value="">All Levels</option>
                        <option value="international" {{ request('level') == 'international' ? 'selected' : '' }}>
                            International</option>
                        <option value="national" {{ request('level') == 'national' ? 'selected' : '' }}>National
                        </option>
                        <option value="regional" {{ request('level') == 'regional' ? 'selected' : '' }}>Regional
                        </option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>
                </div>

                <div class="relative w-full md:w-auto">
                    <select name="year" onchange="this.form.submit()"
                        class="w-full md:min-w-[120px] px-4 py-3 pr-10 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange appearance-none cursor-pointer font-medium text-slate-600 transition-all">
                        <option value="">Year</option>
                        @foreach ($availableYears as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            @if (request()->hasAny(['search', 'level', 'year']))
                <a href="{{ route('achievements.index') }}"
                    class="text-sm font-bold text-slate-400 hover:text-ureeka-orange transition-colors shrink-0">Reset</a>
            @endif
        </form>
    </section>

    <section class="pt-12 pb-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 space-y-12">

            @forelse($achievements as $achievement)
                @php
                    $levelColors = [
                        'international' => 'bg-blue-50 text-blue-600 border-blue-100',
                        'national' => 'bg-red-50 text-red-600 border-red-100',
                        'regional' => 'bg-green-50 text-green-600 border-green-100',
                        'local' => 'bg-slate-100 text-slate-600 border-slate-200',
                    ];
                    $badgeStyle = $levelColors[$achievement->level] ?? $levelColors['national'];
                @endphp

                <div
                    class="flex flex-col lg:flex-row bg-white rounded-3xl overflow-hidden shadow-xl shadow-slate-200/50 border border-slate-100 group transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">

                    <div class="lg:w-[60%] p-8 lg:p-10 flex flex-col justify-center relative overflow-hidden">
                        <div class="flex flex-wrap items-center gap-3 mb-5 relative z-10">
                            <span
                                class="px-3 py-1 {{ $badgeStyle }} text-xs font-bold uppercase tracking-wider rounded-full border">
                                {{ ucfirst($achievement->level) }} Level
                            </span>
                            <span class="text-sm font-medium text-slate-400">
                                Organized by {{ $achievement->organizer ?? 'UREEKA' }}
                            </span>
                        </div>

                        <h3
                            class="text-2xl md:text-3xl font-bold text-ureeka-purple-900 mb-4 group-hover:text-ureeka-orange transition-colors relative z-10">
                            {{ $achievement->title }}
                        </h3>

                        <p class="text-slate-600 mb-8 leading-relaxed line-clamp-3 relative z-10">
                            {{ $achievement->description }}
                        </p>

                        @if ($achievement->event_url)
                            <div class="mt-auto relative z-10">
                                <a href="{{ $achievement->event_url }}" target="_blank"
                                    class="inline-flex items-center gap-2 text-ureeka-orange font-bold hover:text-[#e66200] transition-colors">
                                    Know well this competition
                                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>

                    <div
                        class="lg:w-[40%] p-8 lg:p-10 bg-ureeka-purple-900 relative overflow-hidden flex flex-col justify-center">
                        <div class="absolute -right-10 -top-10 w-48 h-48 bg-ureeka-yellow/10 rounded-full blur-2xl">
                        </div>
                        <div class="absolute -left-10 -bottom-10 w-48 h-48 bg-ureeka-orange/10 rounded-full blur-2xl">
                        </div>

                        <div class="relative z-10">
                            <p
                                class="text-white/60 text-xs font-bold uppercase tracking-widest mb-6 flex items-center gap-2">
                                <span class="w-8 h-px bg-white/20"></span> Our Track Record
                            </p>

                            <div class="flex items-start gap-4 mb-8">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-ureeka-yellow to-yellow-600 flex items-center justify-center shrink-0 shadow-lg shadow-yellow-500/30">
                                    <svg class="w-6 h-6 text-ureeka-purple-950" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xl md:text-2xl font-bold text-white mb-1 leading-tight">
                                        {{ $achievement->performance }}</h4>
                                    <p class="text-ureeka-yellow font-medium text-sm">
                                        {{ $achievement->category ?? 'General' }} •
                                        {{ \Carbon\Carbon::parse($achievement->date)->format('Y') }}
                                    </p>
                                </div>
                            </div>

                            @if ($achievement->members->count() > 0)
                                <div class="border-t border-white/10 pt-5">
                                    <p class="text-white/40 text-[10px] uppercase tracking-wider mb-3">Awardee(s)</p>
                                    <div class="flex flex-col gap-3">
                                        @foreach ($achievement->members as $member)
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-slate-300 border-2 border-white/20 overflow-hidden shrink-0">
                                                    @if ($member->profile_photo_path)
                                                        <img src="{{ Storage::url($member->profile_photo_path) }}"
                                                            alt="{{ $member->name }}"
                                                            class="w-full h-full object-cover">
                                                    @else
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random"
                                                            alt="{{ $member->name }}"
                                                            class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-white font-bold text-sm">{{ $member->name }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-ureeka-purple-900 mb-2">No achievements found</h3>
                    <p class="text-slate-500">Try using different search keywords or filters.</p>
                </div>
            @endforelse

            <div class="mt-12">
                {{ $achievements->links() }}
            </div>

        </div>
    </section>

    <x-slot:scripts>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const navbar = document.getElementById('navbar');
                const counter = document.getElementById('counter');
                if (!navbar || !counter) return;

                window.addEventListener('scroll', () => {
                    if (window.scrollY > counter.offsetTop) {
                        navbar.classList.remove('-translate-y-full');
                        navbar.classList.add('translate-y-0');
                    } else {
                        navbar.classList.add('-translate-y-full');
                        navbar.classList.remove('translate-y-0');
                    }
                });

                const links = [...document.querySelectorAll('#navbar a')].filter(e => e.href.includes('#'))
                links.forEach(element => {
                    const target = element.href.split('#')[1]
                    if (target) {
                        element.onclick = function(event) {
                            event.preventDefault()
                            location.href = `/#${target}`
                        }
                    }
                });
            });
        </script>
    </x-slot:scripts>
</x-layouts.app>
