@props([
    'href' => '#',
    'text' => 'Descubre más',
    'type' => 'link', // 'link' o 'button'
])

@if ($type === 'button')
    <button {{ $attributes->merge([
        'class' => 'bg-orange-300 hover:bg-orange-200 font-semibold py-4 px-6 rounded-full inline-block uppercase transition duration-300 transform hover:scale-95 focus:scale-90 focus:ring-2 ring-orange-300 ring-offset-2 text-stone-800'
    ]) }}>
        {{ $text }}
    </button>
@else
    <a href="{{ $href }}" {{ $attributes->merge([
        'class' => 'bg-orange-300 hover:bg-orange-200 font-semibold py-4 px-6 rounded-full inline-block uppercase transition duration-300 transform hover:scale-95 focus:scale-90 focus:ring-2 ring-orange-300 ring-offset-2 text-stone-800'
    ]) }}>
        {{ $text }}
    </a>
@endif