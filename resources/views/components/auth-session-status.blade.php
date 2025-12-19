@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-400 bg-green-900/20 border border-green-500/20 rounded-xl p-4']) }}>
        {{ $status }}
    </div>
@endif
