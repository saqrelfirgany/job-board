@props(['activePage' => false])

@php
    $activeClasses = 'bg-gray-900 text-white';
    $defaultClasses = 'text-gray-300 hover:bg-white/5 hover:text-white';
@endphp

<a class="rounded-md px-3 py-2 text-sm font-medium {{  $activePage ? $activeClasses : $defaultClasses}}" {{ $attributes }}>

    {{ $slot }}

</a>