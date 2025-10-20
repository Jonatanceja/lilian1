<nav 
    x-data="{ mobileMenuIsOpen: false }" 
    x-on:click.away="mobileMenuIsOpen = false" 
    class="flex items-center justify-between px-6 py-4" 
    aria-label="Lilian Castell"
>
    <!-- Brand Logo -->
    <a href="#" class="text-2xl font-bold text-neutral-900">
        <span>Lilian Castell</span>
        <!-- <img src="./your-logo.svg" alt="brand logo" class="w-10" /> -->
    </a>

    <!-- Desktop Menu -->
    <ul class="items-center gap-4 flex">
        <li><a href="{{ $page->instagram }}" class="text-3xl text-stone-900 transition-colors duration-200 hover:text-orange-300" aria-current="Instagram" target="_blank"><i class="lni lni-instagram"></i></a></li>
        <li><a href="{{ $page->youtube }}" class="text-3xl text-stone-900 transition-colors duration-200 hover:text-orange-300" aria-current="Youtube" target="_blank"><i class="lni lni-youtube"></i></a></li>
        <li><a href="{{ $page->tiktok }}" class="text-3xl text-stone-900 transition-colors duration-200 hover:text-orange-300" aria-current="Tiktok" target="_blank"><i class="lni lni-tiktok"></i></a></li>
    </ul>
</nav>
