{{-- Lingkaran inisial nama. --}}
@props(['name', 'size' => 'w-10 h-10 text-sm'])
<div {{ $attributes->merge(['class' => "{$size} shrink-0 rounded-full bg-hot/20 text-red-300 font-bold flex items-center justify-center uppercase"]) }} aria-hidden="true">
    {{ \Illuminate\Support\Str::substr($name, 0, 1) }}
</div>
