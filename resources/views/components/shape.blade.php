@props([
    'color' => 'indigo-500',
    'size' => '72',
    'position' => 'top-20 right-20',
    'opacity' => '30',
])

<div
    class="absolute {{ $position }} w-{{ $size }} h-{{ $size }} bg-{{ $color }} rounded-full opacity-{{ $opacity }} blur-3xl">
</div>
