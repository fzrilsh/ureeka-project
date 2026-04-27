@props(['partners'])

@if ($partners->isNotEmpty())
    @php
        $repeatedPartners = collect();

        while ($repeatedPartners->count() < 12) {
            $repeatedPartners = $repeatedPartners->concat($partners);
        }

        $marqueeItems = $repeatedPartners->concat($repeatedPartners);
    @endphp

    <section id="partners-ribbon"
        class="py-4 md:py-6 relative bg-ureeka-purple-900 overflow-hidden border-y border-white/5">

        <div class="w-full overflow-hidden hover-pause relative flex items-center">

            <div
                class="absolute inset-y-0 left-0 w-12 md:w-24 bg-gradient-to-r from-ureeka-purple-900 to-transparent z-10 pointer-events-none">
            </div>
            <div
                class="absolute inset-y-0 right-0 w-12 md:w-24 bg-gradient-to-l from-ureeka-purple-900 to-transparent z-10 pointer-events-none">
            </div>

            <div class="animate-marquee gap-8 md:gap-12 flex items-center w-max">
                @foreach ($marqueeItems as $partner)
                    <div class="flex items-center justify-center shrink-0 group cursor-pointer" title="{{ $partner->name }}">

                        <img src="{{ asset('storage/' . $partner->logo_path) }}" alt="{{ $partner->name }}"
                            class="h-8 md:h-10 w-auto object-contain grayscale opacity-50 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-300">

                        <span
                            class="w-1.5 h-1.5 rounded-full bg-ureeka-orange/50 ml-8 md:ml-12 group-hover:bg-ureeka-orange transition-colors duration-300"></span>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endif
