<x-layouts.app>
    <section class="py-16 bg-ureeka-purple-900 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-ureeka-orange/10 via-transparent to-transparent opacity-70">
        </div>

        <div class="max-w-4xl mx-auto px-6 relative z-10">
            <nav class="flex item s-center gap-2 text-slate-400 text-sm mb-8 font-medium">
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
                        <span class="text-slate-400 text-xs tracking-wider uppercase">Punggawa UREEKA</span>
                    </div>
                </div>

                <div class="h-8 w-px bg-white/10 hidden md:block"></div>

                <div class="flex flex-col">
                    <span class="text-slate-400 text-xs tracking-wider uppercase">Diterbitkan</span>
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
                        <span class="text-slate-400 text-sm font-bold uppercase tracking-widest">Bagikan Artikel</span>
                        <div class="flex items-center gap-4">
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-ureeka-orange hover:text-white transition-all">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-ureeka-orange hover:text-white transition-all">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-ureeka-orange hover:text-white transition-all">
                                <i class="fa-solid fa-link"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/3">
                    <div class="sticky top-32 space-y-12">
                        <div>
                            <h3 class="text-xl font-bold text-ureeka-purple-900 mb-6 flex items-center gap-3">
                                <span class="w-1.5 h-6 bg-ureeka-orange rounded-full"></span> Artikel Terkait
                            </h3>
                            <div class="space-y-6">
                                @forelse($relatedNews as $related)
                                    <a href="{{ route('news.show', $related->slug) }}" class="group flex gap-4">
                                        <div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-md">
                                            <img src="{{ $related->thumbnail_path ? Storage::url($related->thumbnail_path) : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=200&q=80' }}"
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
                                    <p class="text-slate-400 text-sm italic">Belum ada artikel terkait.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-ureeka-purple-900 rounded-3xl p-8 relative overflow-hidden shadow-xl">
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-ureeka-orange/10 rounded-full blur-2xl">
                            </div>
                            <h3 class="text-white font-bold text-xl mb-4 relative z-10">Ingin Bergabung?</h3>
                            <p class="text-slate-300 text-sm mb-6 relative z-10 leading-relaxed">
                                Jadilah bagian dari inovasi teknologi selanjutnya bersama tim UREEKA.
                            </p>
                            <a href="#"
                                class="inline-block w-full py-3 bg-ureeka-orange text-white text-center font-bold rounded-xl hover:bg-[#e66200] transition-colors relative z-10">
                                Open Recruitment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
