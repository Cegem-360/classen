@php
    $heroBannerItems = [
        [
            'title' => 'Hihetetlen áron',
            'text' => 'CPL fóliás és dekor beltéri ajtók a készlet erejéig raktárról azonnal elérhetők',
            'img_url' => Vite::asset('resources/img/CPL-folias-es-dekor-belteri-ajtok-akcio-banner-2.webp'),
            'link_title' => 'Ajtók megtekintése',
            'url' => route('pages.CPL-folias-es-dekor-belteri-ajtok-akcio'),
        ],
        [
            'title' => 'Az ajtótokok felületkezeltek',
            'text' =>
                'Minden ajtótokunkat modern technológiával, tartós felületkezeléssel látjuk el, hogy hosszú távon megőrizze szépségét és ellenállóságát.',
            'img_url' => Vite::asset('resources/img/allithato-ajtokeret.webp'),
            'link_title' => 'Ajtótokok megtekintése',
            'url' => route('category.index'),
        ],
        [
            'title' => 'Elkészült az új katalógus',
            'text' =>
                'Fedezze fel legújabb termékeinket és inspirálódjon az új katalógusunkból! Letölthető vagy megtekinthető online.',
            'img_url' => Vite::asset('resources/img/katalogus-02.webp'),
            'link_title' => 'Katalógus letöltése',
            'url' => route('downloads'),
        ],
        [
            'title' => 'Raktárról azonnal elérhető ajtók',
            'text' => 'Válogasson raktáron lévő ajtóink közül, gyors szállítással és kedvező árakkal!',
            'img_url' => Vite::asset('resources/img/IMG_7478.webp'),
            'link_title' => 'Raktárról elérhető ajtók',
            'url' => route('category.show', ['category' => 'Raktári ajtók']),
        ],
    ];

    /* Ünnepi zárva tartás (2026.12.24. – 2027.01.03.) – első slide-ként 2027. január 4. végéig, utána magától eltűnik */
    if (now('Europe/Budapest')->lte(\Illuminate\Support\Carbon::parse('2027-01-04 23:59:59', 'Europe/Budapest'))) {
        array_unshift($heroBannerItems, [
            'title' => 'Ünnepi nyitvatartásunk',
            'text' =>
                '2026. december 24. és 2027. január 3. között zárva tartunk.<br><br>Utolsó munkanap: 2026. december 23.<br>Első munkanap: 2027. január 4.<br><br>Kellemes ünnepeket kívánunk!',
            'img_url' => Vite::asset('resources/img/karacsonyi-nyitvatartas-2026.webp'),
            'link_title' => 'Kapcsolat',
            'url' => route('kapcsolat'),
        ]);
    }
@endphp
<div
    class="mx-auto flex h-1/2 flex-wrap items-center grid! grid-cols-[1fr_3fr] sm:grid-cols-1 bg-gradient-to-b from-[#978f88] to-[#c4c0bd] text-white">

    <x-partials.closure-notice />

    <div class="relative h-[80vh] sm:h-fit">
        @foreach ($heroBannerItems as $index => $item)
            <div id="slide-{{ $index }}" class="py-24 hero-wrapper sm:py-6">
                <div class="hero-content">
                    <h2 class="px-6 mb-4 text-5xl font-bold hero-title">{{ $item['title'] }}</h2>
                    <hr class="relative h-1 mb-6 ml-6 border-0 hero-line w-96 bg-sarga">
                    <h3 class="px-6 text-lg font-bold hero-text">{!! $item['text'] !!}</h3>
                    <a class="hero-cta group mt-8 flex w-full items-center justify-between  bg-sarga px-6 py-2 text-lg font-bold text-black"
                        href="{{ $item['url'] }}" wire:navigate>
                        <span>{{ $item['link_title'] }}</span>
                        <x-svg.hero-btn-arrow />
                    </a>
                </div>
            </div>
        @endforeach
        <div class="absolute z-10 block hero-nav bottom-16 sm:hidden">
            <div class="flex items-center justify-around gap-16 px-6 py-2 mx-auto text-white w-fit">
                <div class="p-4 bg-white rounded-full cursor-pointer hero-swiper-button-prev"><x-svg.hero-nav-prev />
                </div>
                <div class="swiper-pagination hero-swiper-pagination"></div>
                <div class="p-4 bg-white rounded-full cursor-pointer hero-swiper-button-next"><x-svg.hero-nav-next />
                </div>
            </div>
        </div>
    </div>

    <div class="swiper hero-swiper relative h-[80vh] w-full sm:h-fit">
        <div class="swiper-wrapper">
            @foreach ($heroBannerItems as $item)
                <div class="swiper-slide">
                    <div class="hero-image h-[80vh] bg-cover bg-center sm:h-[100vh]"
                        style="background-position: 40% 50%; background-image: url('{{ $item['img_url'] }}');"></div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function animationSlide(slideItem) {
            const tl = gsap.timeline({
                id: "time",
                onStart: function() {}
            });

            const contentWrapper = document.querySelector(".hero-content");
            const heroLine = document.querySelector(".hero-line");
            const heroTitle = document.querySelector(".hero-content .hero-title");
            const heroContent = document.querySelector(".hero-content .hero-text");
            const heroCTA = document.querySelector(".hero-content .hero-cta");

            tl.set([heroTitle, heroContent, heroCTA], {
                    autoAlpha: 0,
                })
                .fromTo(contentWrapper, {
                    x: 10,
                    autoAlpha: 0
                }, {
                    x: 0,
                    autoAlpha: 1,
                    duration: 2,
                    ease: "power2.inOut"
                })
                .fromTo(
                    [heroTitle, heroContent, heroCTA], {
                        autoAlpha: 0,
                        y: 100
                    }, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 1.2,
                        ease: "power1.out",
                        stagger: 0.25
                    },
                    "-=1.2"
                )
                .fromTo(heroLine, {
                    scaleX: 0
                }, {
                    scaleX: "100%",
                    duration: 1.5,
                    ease: "power1.inOut",
                    transformOrigin: "right"
                }, "-=1.2")

            return tl;
        }
    </script>
</div>
