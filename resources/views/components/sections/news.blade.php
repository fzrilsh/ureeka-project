@props(['latestNews', 'popularNews'])

@if ($latestNews->isNotEmpty())
    <section id="news" class="py-24 relative bg-slate-50 overflow-hidden">
        <div
            class="absolute inset-0 bg-[repeating-linear-gradient(to_bottom,transparent,transparent_80px,#f1f5f9_80px,#f1f5f9_160px)]">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <div class="mb-16">
                <div
                    class="news-badge opacity-0 bg-gradient-to-r from-ureeka-orange to-[#e66200] text-white font-extrabold text-2xl md:text-3xl px-10 py-3 rounded-xl shadow-[0_8px_30px_rgb(255,109,0,0.2)] inline-block uppercase tracking-widest">
                    News
                </div>
            </div>

            <div class="mb-20">
                <h3
                    class="news-latest-header opacity-0 text-2xl font-bold text-ureeka-purple-900 mb-8 flex items-center gap-3">
                    <span class="w-2 h-6 bg-ureeka-yellow rounded-full"></span> Latest Updates
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($latestNews as $news)
                        <a href="{{ route('news.show', $news->slug) }}"
                            class="news-latest-card opacity-0 bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer flex flex-col h-full block">

                            <div class="h-48 bg-slate-200 w-full relative overflow-hidden">
                                @if ($news->thumbnail_path)
                                    <img src="{{ asset('storage/' . $news->thumbnail_path) }}" alt="{{ $news->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif

                                <div
                                    class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-ureeka-purple-900 text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wide shadow-sm">
                                    {{ $news->category ? $news->category->title : 'Update' }}
                                </div>
                            </div>

                            <div class="p-6 flex flex-col flex-grow relative bg-white z-10">
                                <h4
                                    class="text-xl font-bold text-ureeka-purple-900 mb-3 group-hover:text-ureeka-orange transition-colors line-clamp-2">
                                    {{ $news->title }}
                                </h4>
                                <div
                                    class="mt-auto pt-4 flex items-center justify-between text-sm text-slate-500 border-t border-slate-100">
                                    <span class="font-medium">
                                        By
                                        {{ $news->authors->first() ? explode(' ', $news->authors->first()->name)[0] : 'Admin' }}
                                    </span>
                                    <span>{{ $news->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($popularNews->isNotEmpty())
                <div class="mb-16">
                    <h3
                        class="news-popular-header opacity-0 text-2xl font-bold text-ureeka-purple-900 mb-8 flex items-center gap-3">
                        <span class="w-2 h-6 bg-ureeka-orange rounded-full"></span> Most Popular
                    </h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        @foreach ($popularNews as $news)
                            <a href="{{ route('news.show', $news->slug) }}"
                                class="news-popular-card opacity-0 bg-white rounded-2xl overflow-hidden shadow-lg border border-slate-100 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer flex flex-col sm:flex-row block">

                                <div class="w-full sm:w-2/5 h-48 sm:h-auto bg-slate-200 relative overflow-hidden">
                                    @if ($news->thumbnail_path)
                                        <img src="{{ asset('storage/' . $news->thumbnail_path) }}"
                                            alt="{{ $news->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @endif
                                </div>

                                <div class="p-6 sm:p-8 flex flex-col justify-center w-full sm:w-3/5 bg-white z-10">
                                    <div
                                        class="text-ureeka-orange text-xs font-extrabold uppercase tracking-widest mb-2">
                                        {{ $news->category ? $news->category->title : 'Article' }}
                                    </div>
                                    <h4
                                        class="text-xl md:text-2xl font-bold text-ureeka-purple-900 mb-4 group-hover:text-ureeka-orange transition-colors line-clamp-2">
                                        {{ $news->title }}
                                    </h4>
                                    <div
                                        class="flex items-center justify-between text-sm text-slate-500 mt-auto font-medium">
                                        <span>{{ $news->authors->first() ? explode(' ', $news->authors->first()->name)[0] : 'Admin' }}</span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                                <path fill-rule="evenodd"
                                                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ rand(1, 9) }}.{{ rand(1, 9) }}K Views
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="text-center pt-8">
                <a href="{{ route('news.index') }}"
                    class="news-btn opacity-0 inline-flex items-center justify-center gap-2 px-8 py-4 bg-white border-2 border-ureeka-purple-900 text-ureeka-purple-900 hover:bg-ureeka-purple-900 hover:text-white rounded-full font-bold text-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    See All Stories
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endif
