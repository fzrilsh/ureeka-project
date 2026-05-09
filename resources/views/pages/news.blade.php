<x-layouts.app>
    <section class="pt-32 pb-28 bg-ureeka-purple-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-ureeka-orange/20 via-transparent to-transparent opacity-70">
        </div>
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-ureeka-purple-700/30 via-transparent to-transparent opacity-50">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">
                UREEKA <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-ureeka-orange to-[#e66200]">Insights</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Temukan berita terbaru, wawasan teknologi, dan dokumentasi perjalanan luar biasa dari tim UREEKA.
            </p>
        </div>
    </section>

    <section class="relative z-20 -mt-12 max-w-7xl mx-auto px-6">
        <form action="{{ route('news.index') }}" method="GET"
            class="bg-white rounded-2xl shadow-2xl p-4 md:p-6 border border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-1/2 lg:w-2/3">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" onchange="this.form.submit()"
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange transition-all font-medium text-slate-700 placeholder-slate-400"
                    placeholder="Cari artikel...">
            </div>

            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative w-full md:w-auto">
                    <select name="category" onchange="this.form.submit()"
                        class="w-full md:min-w-[200px] px-4 py-3 pr-10 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-ureeka-orange appearance-none cursor-pointer font-medium text-slate-600 transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}"
                                {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->title }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>
                </div>

                @if (request()->hasAny(['search', 'category']))
                    <a href="{{ route('news.index') }}"
                        class="text-sm font-bold text-slate-400 hover:text-ureeka-orange transition-colors shrink-0 flex items-center">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="pt-16 pb-24 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-[minmax(250px,_auto)]">
                @forelse($news as $item)
                    @php
                        $author = $item->authors->first();
                        $categoryName = $item->category ? $item->category->title : 'General';
                        $thumbnail = $item->thumbnail_path
                            ? Storage::url($item->thumbnail_path)
                            : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80';
                        $detailUrl = route('news.show', $item->slug);
                    @endphp

                    @if ($loop->index === 0)
                        <a href="{{ $detailUrl }}"
                            class="md:col-span-2 lg:col-span-2 md:row-span-2 group relative rounded-3xl overflow-hidden shadow-xl shadow-slate-200/50 cursor-pointer block">
                            <div class="absolute inset-0 bg-slate-900">
                                <img src="{{ $thumbnail }}" alt="{{ $item->title }}"
                                    class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-700 ease-in-out">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-ureeka-purple-950 via-ureeka-purple-950/60 to-transparent">
                                </div>
                            </div>

                            <div class="relative h-full flex flex-col justify-end p-8 lg:p-10 z-10">
                                <div class="flex items-center gap-3 mb-4">
                                    <span
                                        class="px-3 py-1 bg-ureeka-orange text-white text-xs font-bold uppercase tracking-wider rounded-full">Highlight</span>
                                    <span
                                        class="text-slate-300 text-xs font-bold uppercase tracking-wider border border-white/20 px-3 py-1 rounded-full">
                                        {{ $categoryName }}
                                    </span>
                                </div>
                                <h2
                                    class="text-3xl lg:text-4xl font-bold text-white mb-4 leading-tight group-hover:text-ureeka-orange transition-colors">
                                    {{ $item->title }}
                                </h2>
                                <p class="text-slate-300 line-clamp-2 mb-6">
                                    {{ Str::limit(strip_tags($item->content), 120) }}
                                </p>
                                <div class="flex items-center justify-between">
                                    @if ($author)
                                        <div class="flex items-center gap-3">
                                            @if ($author->photo_path)
                                                <img src="{{ Storage::url($author->photo_path) }}"
                                                    class="w-10 h-10 rounded-full border-2 border-white/20 object-cover"
                                                    alt="{{ $author->name }}">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($author->name) }}&background=random"
                                                    class="w-10 h-10 rounded-full border-2 border-white/20"
                                                    alt="{{ $author->name }}">
                                            @endif
                                            <div class="flex flex-col">
                                                <span class="text-white text-sm font-bold">{{ $author->name }}</span>
                                                <span
                                                    class="text-slate-400 text-xs">{{ $item->created_at->format('d F Y') }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @elseif($loop->index === 1)
                        <a href="{{ $detailUrl }}"
                            class="md:col-span-2 lg:col-span-2 row-span-1 bg-white rounded-3xl overflow-hidden shadow-lg shadow-slate-200/50 border border-slate-100 flex flex-col sm:flex-row group cursor-pointer transition-all hover:shadow-xl hover:-translate-y-1">
                            <div class="sm:w-2/5 h-48 sm:h-full overflow-hidden">
                                <img src="{{ $thumbnail }}" alt="{{ $item->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                            </div>
                            <div class="sm:w-3/5 p-6 flex flex-col justify-center">
                                <span
                                    class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider rounded-full w-max mb-3">
                                    {{ $categoryName }}
                                </span>
                                <h3
                                    class="text-xl font-bold text-ureeka-purple-900 mb-2 group-hover:text-ureeka-orange transition-colors line-clamp-2">
                                    {{ $item->title }}
                                </h3>
                                <p class="text-slate-500 text-sm line-clamp-2 mb-4">
                                    {{ Str::limit(strip_tags($item->content), 90) }}
                                </p>
                                <span
                                    class="text-slate-400 text-xs font-medium mt-auto">{{ $item->created_at->format('d F Y') }}</span>
                            </div>
                        </a>
                    @else
                        <a href="{{ $detailUrl }}"
                            class="md:col-span-1 lg:col-span-1 row-span-1 bg-white rounded-3xl overflow-hidden shadow-lg shadow-slate-200/50 border border-slate-100 flex flex-col group cursor-pointer transition-all hover:shadow-xl hover:-translate-y-1 relative">
                            <div class="h-40 overflow-hidden relative">
                                <img src="{{ $thumbnail }}" alt="{{ $item->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                <span
                                    class="absolute top-4 left-4 px-2 py-1 bg-white/90 backdrop-blur text-ureeka-purple-900 text-[10px] font-bold uppercase tracking-wider rounded-md shadow-sm">
                                    {{ $categoryName }}
                                </span>
                            </div>
                            <div class="p-5 flex flex-col flex-1">
                                <h3
                                    class="text-lg font-bold text-ureeka-purple-900 mb-2 group-hover:text-ureeka-orange transition-colors line-clamp-2">
                                    {{ $item->title }}
                                </h3>
                                <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-100">
                                    <span
                                        class="text-slate-400 text-xs font-medium">{{ $item->created_at->format('d F Y') }}</span>
                                    <span
                                        class="text-ureeka-orange text-xs font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                                        Baca
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endif

                @empty
                    <div
                        class="md:col-span-2 lg:col-span-4 text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20a2 2 0 012 2v10a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-ureeka-purple-900 mb-2">Belum Ada Artikel</h3>
                        <p class="text-slate-500">Coba ubah filter kategori atau kata kunci pencarianmu.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $news->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
