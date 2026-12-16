{{-- Kolom isian dengan label, keterangan, dan pesan error. Nilai awal ikut old() setelah validasi gagal. --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'prefix' => null, 'suffix' => null])
<div class="flex flex-col gap-1.5">
    <label for="f-{{ $name }}" class="text-sm font-medium text-zinc-200">{{ $label }}</label>
    <div class="flex items-stretch rounded-2xl border border-white/10 bg-zinc-950 focus-within:border-hot focus-within:ring-4 focus-within:ring-hot/15 transition">
        @if ($prefix)<span class="flex items-center pl-4 text-zinc-500 text-sm">{{ $prefix }}</span>@endif
        <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
            {{ $attributes->merge(['class' => 'w-full min-w-0 bg-transparent px-4 py-3 text-base text-white placeholder:text-zinc-600 focus:outline-none']) }}>
        @if ($suffix)<span class="flex items-center pr-4 text-zinc-500 text-sm">{{ $suffix }}</span>@endif
    </div>
    @if ($hint)<p class="text-xs text-zinc-500">{{ $hint }}</p>@endif
    @error($name)<p class="text-sm text-red-400">{{ $message }}</p>@enderror
</div>
