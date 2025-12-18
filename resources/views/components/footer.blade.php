<footer
    x-cloak
    x-data="{}"
    class="mx-auto w-full max-w-screen-xl space-y-24 px-5 pt-24"
>
  


   

    <div
        x-data="{}"
        x-ref="footer"
        x-init="
            () => {
                if (reducedMotion) return
                gsap.timeline({
                    scrollTrigger: {
                        trigger: $refs.footer,
                        start: 'top bottom',
                    },
                }).fromTo(
                    $refs.footer,
                    {
                        autoAlpha: 0,
                        y: 20,
                    },
                    {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.7,
                        ease: 'circ.out',
                    },
                )
            }
        "
        class="py-10"
    >

         <img
            x-ref="phone"
            src="{{ Vite::asset('resources/images/nds/silk.png') }}"
            alt="Phone"
            class="block w-full"
            style="border: 1px solid transparent; border-radius: 50px;opacity: 0.8;"
        />

        <div class="flex flex-col lg:flex-row items-start gap-10 lg:gap-20">
            <div class="flex-shrink-0">
                <a
                    href="/"
                    class="block p-2 transition duration-300 will-change-transform hover:scale-105 motion-reduce:transition-none"
                >
                    <div class="text-black">
                    <img
            x-ref="phone"
            src="{{ Vite::asset('resources/images/nds/nds420.svg') }}"
            alt="Phone"
            class="block w-full"
            style="border: 1px solid transparent; border-radius: 50px;opacity: 0.9;"
        />

                </div>
            </a>
            </div>
            <div class="flex-1 text bold" style="padding: 20px;">
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-x-40 gap-y-0 pt-0">
           
                <div
                    class="flex flex-col items-start gap-0 text-sm font-medium"
                >
                  <a
                        href="{{ route('articles') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                  Our Locations
                    </a>

                    <a
                        href="{{ route('articles') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                      Meet Our Team
                    </a>

                </div>
                <div
                    class="flex flex-col items-start gap-0 text-sm font-medium"
                >
                    <a
                        href="{{ route('home') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                        Link 1
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                        Link 2
                    </a>
                </div>

                <div
                    class="flex flex-col items-start gap-0 text-sm font-medium"
                >
                    <a
                        href="{{ route('home') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                         🇹🇭 Thailand
                    </a>

                     <a
                        href="{{ route('home') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                       🇸🇪 Sweden
                    </a>

                </div>
                <div
                    class="flex flex-col items-start gap-0 text-sm font-medium"
                >
         

                    <a
                        href="{{ route('consulting') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                      🇵🇭 Philippines
                    </a>

                    <a
                        href="{{ route('articles') }}"
                        class="p-2 whitespace-nowrap transition duration-300 will-change-transform hover:translate-x-1 hover:text-black motion-reduce:transition-none motion-reduce:hover:transform-none"
                    >
                
                    
                    🇱🇦 Laos DPRK 
                       
                    </a>
        
                </div>


                </div>
            </div>
        </div>
        <div
            class="mt-7 flex flex-wrap items-start justify-between gap-10 border-t border-slate-200 pt-5"
        >
            <div class="text-sm font-medium text-hurricane/50">
                &copy; {{ date('Y') }} Nordic Digital Solutions Co Ltd. All rights reserved. รักตลอดไป
            </div>
            <div class="flex flex-wrap items-center gap-3.5 text-hurricane">
 
                <a
                    target="_blank"
                    href="https://nordicdigitalthailand.com/"
                    class="grid h-[2.6rem] w-[2.6rem] place-items-center rounded-xl bg-merino transition duration-300 hover:text-black motion-reduce:transition-none"
                >
            
                </a>
                <a
                    target="_blank"
                    href="https://nordicdigitalthailand.com/"
                    class="grid h-[2.6rem] w-[2.6rem] place-items-center rounded-xl bg-merino transition duration-300 hover:text-black motion-reduce:transition-none"
                >
                <a
                    target="_blank"
                    href="https://nordicdigitalthailand.com/"
                    class="grid h-[2.6rem] w-[2.6rem] place-items-center rounded-xl bg-merino transition duration-300 hover:text-black motion-reduce:transition-none"
                >
            
                </a>
                <a
                    target="_blank"
                    href="https://nordicdigitalthailand.com/"
                    class="grid h-[2.6rem] w-[2.6rem] place-items-center rounded-xl bg-merino transition duration-300 hover:text-black motion-reduce:transition-none"
                >
                </a>
            </div>
        </div>
    </div>
</footer>
