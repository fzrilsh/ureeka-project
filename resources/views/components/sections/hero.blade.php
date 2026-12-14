<section id="hero-section"
    class="relative bg-gradient-to-b from-ureeka-purple-900 to-ureeka-purple-800 text-white min-h-[85vh] flex flex-col items-center justify-center overflow-hidden">
    <div
        class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-ureeka-purple-700 via-transparent to-transparent">
    </div>

    <div class="relative z-10 text-center px-4 mt-10">
        <h1
            class="hero-title opacity-0 text-7xl md:text-9xl font-extrabold text-ureeka-yellow tracking-tighter drop-shadow-2xl mb-2">
            UREEKA
        </h1>
        <h2 class="hero-subtitle opacity-0 text-3xl md:text-5xl font-bold mb-6">Code The Future, Together.</h2>
        <p class="hero-desc opacity-0 text-lg md:text-xl font-light text-gray-300 max-w-2xl mx-auto">
            Empowering the next generation of tech leaders. Join a dynamic community of developers dedicated to
            building real-world solutions and pushing the boundaries of software development.
        </p>
    </div>

    <div id="hero-nav"
        class="relative z-10 mt-20 flex flex-wrap items-center justify-center gap-6 md:gap-12 text-sm md:text-base font-medium w-full max-w-4xl px-4 pb-10">
        <a href="{{ route('news.index') }}"
            class="hero-stat opacity-0 text-center rounded-3xl bg-transparent px-5 py-1 transition duration-300 hover:-translate-y-1 hover:text-ureeka-yellow ease-in-out cursor-pointer">
            News
        </a>
        <div class="hero-stat opacity-0 hidden md:block w-px h-8 bg-ureeka-purple-700/80"></div>
        <a href="{{ route('members.index') }}"
            class="hero-stat opacity-0 text-center rounded-3xl bg-transparent px-5 py-1 transition duration-300 hover:-translate-y-1 hover:text-ureeka-yellow ease-in-out cursor-pointer">
            Members
        </a>
        <div class="hero-stat opacity-0 hidden md:block w-px h-8 bg-ureeka-purple-700/80"></div>
        <a href="{{ route('achievements.index') }}"
            class="hero-stat opacity-0 text-center rounded-3xl bg-transparent px-5 py-1 transition duration-300 hover:-translate-y-1 hover:text-ureeka-yellow ease-in-out cursor-pointer">
            Achievements
        </a>
    </div>
</section>
