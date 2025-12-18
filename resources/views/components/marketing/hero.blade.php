<section
    x-cloak
    x-data="{}"
    x-init="
        () => {
            if (reducedMotion) return
            gsap.timeline()
                .fromTo(
                    $refs.title,
                    {
                        autoAlpha: 0,
                        x: -30,
                    },
                    {
                        autoAlpha: 1,
                        x: 0,
                        duration: 0.7,
                        ease: 'circ.out',
                    },
                )
                .fromTo(
                    $refs.message,
                    {
                        autoAlpha: 0,
                        x: 10,
                    },
                    {
                        autoAlpha: 1,
                        x: 0,
                        duration: 0.7,
                        ease: 'circ.out',
                    },
                    '<',
                )
        }
    "
    class="mx-auto w-full max-w-6xl px-10 pt-20"
>
    {{-- Header --}}
    <div class="flex items-center justify-center text-center">
        <div>
            {{-- Title --}}
            <div
                class="text-5xl font-black"
                x-ref="title"
            >
             Next Level Marketing
            </div>
            {{-- Message --}}
            <div
                x-ref="message"
                class="max-w-xl pt-5 text-lg font-medium text-dolphin"
            >
                Discover the limitless possibilities with our expert marketing strategies and solutions designed to elevate your brand.
            </div>
        </div>
    </div>

 <div class="flex items-center justify-center text-center">
                      <img
                x-ref="communitylightbulbs"
                src="{{ Vite::asset('resources/images/nds/bg.jpg') }}"
                alt="Hands holding light bulbs"
                class="block w-full max-h-10 object-contain"
                style="max-height: 120rem; max-width: 120rem; margin-top: 4rem; border-radius: 10px;"
            />
 </div>
</section>
