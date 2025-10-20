@extends('_layouts.main')

@section('body')

@include('_partials.hero')
@include('_partials.intro')
@include('_partials.info')
@include('_partials.portfolio')
@include('_partials.join')
<section class="py-5 md:py-12 px-5">
    <div class="max-w-2xl mx-auto space-y-10 text-center relative z-20 gs_reveal">
        <h3 class="text-3xl md:text-4xl text-center uppercase text-stone-800">Preguntas Frecuentes</h3>
        <div class="gs_reveal">
            <div class="w-full divide-y divide-neutral-300 overflow-hidden rounded-md border border-neutral-300 bg-neutral-50/40 text-neutral-600">
                @foreach ($page->faq as $item)
                <div x-data="{ isExpanded: false }">
                    <button
                        id="controlsAccordionItemOne"
                        type="button"
                        class="flex w-full items-center justify-between gap-4 bg-neutral-50 p-4 text-left underline-offset-2 hover:bg-neutral-50/75 focus-visible:bg-neutral-50/75 focus-visible:underline focus-visible:outline-hidden cursor-pointer"
                        aria-controls="accordionItemOne"
                        x-on:click="isExpanded = !isExpanded"
                        x-bind:class="isExpanded ? 'text-onSurfaceStrong font-bold' : 'text-onSurface font-medium'"
                        x-bind:aria-expanded="isExpanded ? 'true' : 'false'"
                    >
                        {{ $item->question }}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true" x-bind:class="isExpanded ? 'rotate-180' : ''">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </button>

                    <div
                        x-cloak
                        x-show="isExpanded"
                        id="accordionItemOne"
                        role="region"
                        aria-labelledby="controlsAccordionItemOne"
                        x-collapse
                    >
                        <div class="p-4 text-sm sm:text-base text-pretty">
                            {{ $item->answer }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@include('_partials.cta')
@endsection
