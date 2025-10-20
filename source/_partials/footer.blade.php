<footer class="bg-stone-800 py-5 md:py-16 px-5 bg-blend-multiply bg-[url('/assets/images/texture.webp')] bg-fixed border-t border-stone-600">
    <ul class="items-center gap-4 flex justify-center">
        <li><a href="{{ $page->instagram }}" class="text-3xl text-orange-50 transition-colors duration-200 hover:text-orange-300" aria-current="Instagram" target="_blank"><i class="lni lni-instagram"></i></a></li>
        <li><a href="{{ $page->youtube }}" class="text-3xl text-orange-50 transition-colors duration-200 hover:text-orange-300" aria-current="Youtube" target="_blank"><i class="lni lni-youtube"></i></a></li>
        <li><a href="{{ $page->tiktok }}" class="text-3xl text-orange-50 transition-colors duration-200 hover:text-orange-300" aria-current="Tiktok" target="_blank"><i class="lni lni-tiktok"></i></a></li>
    </ul>
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-sm text-stone-300">© {{ date('Y') }} Lilian Castel</p>
    </div>
</footer>