<nav id="navbar"
    class="fixed top-0 inset-x-0 bg-white/90 backdrop-blur-md px-6 py-4 z-50 border-b border-gray-100 shadow-sm transition-transform duration-300 {{ request()->routeIs('home') ? '-translate-y-full' : 'translate-y-0' }}">
    <div class="max-w-7xl mx-auto">
        <div
            class="flex flex-wrap gap-6 md:gap-8 text-sm md:text-lg font-semibold text-ureeka-purple-900 justify-center items-center">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'text-ureeka-orange' : 'hover:text-ureeka-orange' }} transition-colors duration-300">Home</a>
            <div class="hidden md:block w-px h-6 bg-ureeka-purple-700/20"></div>
            <a href="{{ route('news.index') }}"
                class="{{ request()->routeIs('news.*') ? 'text-ureeka-orange' : 'hover:text-ureeka-orange' }} transition-colors duration-300">News</a>
            <div class="hidden md:block w-px h-6 bg-ureeka-purple-700/20"></div>
            <a href="{{ route('members.index') }}"
                class="{{ request()->routeIs('members.*') ? 'text-ureeka-orange' : 'hover:text-ureeka-orange' }} transition-colors duration-300">Members</a>
            <div class="hidden md:block w-px h-6 bg-ureeka-purple-700/20"></div>
            <a href="{{ route('achievements.index') }}"
                class="{{ request()->routeIs('achievements.*') ? 'text-ureeka-orange' : 'hover:text-ureeka-orange' }} transition-colors duration-300">Achievements</a>
        </div>
    </div>
</nav>
