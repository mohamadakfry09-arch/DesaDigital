@props(['active', 'icon' => null])

@php
$classes = ($active ?? false)
            ? 'group flex items-center px-3 py-2 text-sm font-medium rounded-md bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300'
            : 'group flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-700 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700';

$iconClasses = ($active ?? false)
            ? 'flex-shrink-0 mr-3 h-5 w-5 text-indigo-700 dark:text-indigo-300'
            : 'flex-shrink-0 mr-3 h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-400 dark:group-hover:text-gray-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i data-lucide="{{ $icon }}" class="{{ $iconClasses }}"></i>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
