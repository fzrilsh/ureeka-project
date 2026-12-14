<x-layouts.app>
    <div class="ribbon-top"></div>

    <x-sections.hero />

    <x-sections.partners :partners="$partners" />

    <x-sections.about />

    <x-sections.vision-mission />

    <x-sections.news :latestNews="$latestNews" :popularNews="$popularNews" />

    <x-sections.members :divisions="$divisions" />

    <x-sections.achievements :achievements="$achievements" />
</x-layouts.app>
