@props(['active' => false])

<a  {{ $attributes }}
    class="block px-3 py-2 text-sm font-medium rounded-md {{ $active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}" aria-current="{{ $active ? 'page' : false }}">
    {{ $slot }}
</a>
