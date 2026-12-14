@props(['type' => 'button'])

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'px-8 py-2 bg-[#0095E6] font-semibold rounded-xl hover:bg-[#007DC2] cursor-pointer',
    ]) }}
>
    {{ $slot }}
</button>
