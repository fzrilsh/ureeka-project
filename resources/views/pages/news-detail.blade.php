<x-layouts.app>
    <section class="pt-28 pb-16 bg-ureeka-purple-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-ureeka-orange/10 via-transparent to-transparent opacity-70">
        </div>

        <div class="max-w-4xl mx-auto px-6 relative z-10">
            <nav class="flex items-center gap-2 text-slate-400 text-sm mb-8 font-medium">
                <a href="/" class="hover:text-white transition-colors">Home</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="{{ route('news.index') }}" class="hover:text-white transition-colors">News</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-ureeka-orange truncate">{{ $article->category->title ?? 'General' }}</span>
            </nav>

            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-8 leading-tight">
                {{ $article->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-6 border-t border-white/10 pt-8">
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-3">
                        @foreach ($article->authors as $author)
                            <img src="{{ $author->photo_path ? Storage::url($author->photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($author->name) }}"
                                alt="{{ $author->name }}"
                                class="w-10 h-10 rounded-full border-2 border-ureeka-purple-950 object-cover"
                                title="{{ $author->name }}">
                        @endforeach
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white text-sm font-bold">
                            {{ $article->authors->pluck('name')->join(', ', ' & ') }}
                        </span>
                    </div>
                </div>

                <div class="h-8 w-px bg-white/10 hidden md:block"></div>

                <div class="flex flex-col">
                    <span class="text-slate-400 text-xs tracking-wider uppercase">Published</span>
                    <span class="text-white text-sm font-bold">{{ $article->created_at->format('d F Y') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-16 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16">
                <div class="lg:w-2/3">
                    @if ($article->thumbnail_path)
                        <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
                            <img src="{{ Storage::url($article->thumbnail_path) }}" alt="{{ $article->title }}"
                                class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <article
                        class="prose prose-lg prose-slate max-w-none 
                        prose-headings:text-ureeka-purple-900 prose-headings:font-bold
                        prose-p:text-slate-600 prose-p:leading-relaxed
                        prose-strong:text-ureeka-purple-900
                        prose-a:text-ureeka-orange prose-a:no-underline hover:prose-a:underline
                        prose-img:rounded-2xl prose-img:shadow-lg">

                        {!! $article->content !!}
                    </article>

                    <div class="mt-16 pt-8 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-slate-400 text-sm font-bold uppercase tracking-widest">Share Article</span>
                        <div class="flex items-center gap-4">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->title) }}"
                                target="_blank" rel="noopener noreferrer" aria-label="Share on X"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-ureeka-orange hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                                target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-ureeka-orange hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                </svg>
                            </a>
                            <button type="button" data-copy-link aria-label="Copy article link"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-ureeka-orange hover:text-white transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/3">
                    <div class="sticky top-32 space-y-12">
                        <div>
                            <h3 class="text-xl font-bold text-ureeka-purple-900 mb-6 flex items-center gap-3">
                                <span class="w-1.5 h-6 bg-ureeka-orange rounded-full"></span> Related Articles
                            </h3>
                            <div class="space-y-6">
                                @forelse($relatedNews as $related)
                                    <a href="{{ route('news.show', $related->slug) }}" class="group flex gap-4">
                                        <div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-md">
                                            <img src="{{ $related->thumbnail_path ? Storage::url($related->thumbnail_path) : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=200&q=80' }}"
                                                alt="{{ $related->title }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="flex flex-col justify-center">
                                            <h4
                                                class="text-slate-800 font-bold leading-tight group-hover:text-ureeka-orange transition-colors line-clamp-2">
                                                {{ $related->title }}
                                            </h4>
                                            <span
                                                class="text-slate-400 text-xs mt-2">{{ $related->created_at->format('d M Y') }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-slate-400 text-sm italic">No related articles yet.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-ureeka-purple-900 rounded-3xl p-8 relative overflow-hidden shadow-xl">
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-ureeka-orange/10 rounded-full blur-2xl">
                            </div>
                            <h3 class="text-white font-bold text-xl mb-4 relative z-10">Interested in Joining?</h3>
                            <p class="text-slate-300 text-sm mb-6 relative z-10 leading-relaxed">
                                Follow UREEKA updates and recruitment announcements on Instagram.
                            </p>
                            <a href="https://instagram.com/ureeka_binus" target="_blank" rel="noopener noreferrer"
                                class="inline-block w-full py-3 bg-ureeka-orange text-white text-center font-bold rounded-xl hover:bg-[#e66200] transition-colors relative z-10">
                                Follow @ureeka_binus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
