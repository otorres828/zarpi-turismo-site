@props(['withTime' => false, 'localModel' => null])

@php
    $model = $attributes->wire('model');
    $property = $model->value() ?? preg_replace('/^\$wire\./', '', $attributes->get('x-model', ''));
    $binding = $localModel ?? ('$wire.entangle('.json_encode($property).')'.($model->hasModifier('live') ? '.live' : ''));
@endphp

<input
    type="text"
    placeholder="{{ $withTime ? 'dd/mm/aaaa hh:mm' : 'dd/mm/aaaa' }}"
    autocomplete="off"
    x-data="crmFecha({ value: {{ $binding }}, withTime: @js($withTime) })"
    @if ($localModel)
        x-init="$watch('value', valor => {{ $localModel }} = valor); $watch(@js($localModel), valor => value = valor)"
    @endif
    {{ $attributes->whereDoesntStartWith('wire:model')->except(['type', 'value', 'x-model'])->merge(['class' => 'w-full h-12 rounded-xl border border-slate-200 px-4']) }}
/>
