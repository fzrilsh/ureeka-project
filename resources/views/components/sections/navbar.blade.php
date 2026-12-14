<nav id="navbar"
    class="fixed top-0 inset-x-0 bg-white/90 backdrop-blur-md px-6 py-4 z-50 border-b border-gray-100 shadow-sm transition-transform duration-300 -translate-y-full">
    <div class="max-w-7xl mx-auto">
        <div
            class="flex space-x-8 text-sm md:text-xl font-semibold text-ureeka-purple-900 flex flex-wrap md:gap-8 justify-center items-center">
            <a href="{{ route('home') }}#news" class="hover:text-ureeka-orange transition-colors duration-300">News</a>
            <div class="hidden md:block w-px h-6 bg-ureeka-purple-700/20"></div>
            <a href="{{ route('home') }}#members" class="hover:text-ureeka-orange transition-colors duration-300">Members</a>
            <div class="hidden md:block w-px h-6 bg-ureeka-purple-700/20"></div>
            <a href="{{ route('home') }}#achievements" class="hover:text-ureeka-orange transition-colors duration-300">Achievements</a>
        </div>
    </div>
</nav>
