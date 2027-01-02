@php
    $places = collect($site['presence']);
    $stats = [
        [$places->count(), 'Countries'],
        [$places->whereIn('type', ['hq', 'office'])->count(), 'Offices'],
        [$places->pluck('continent')->map(fn ($c) => match ($c) { 'Middle East', 'Central Asia' => 'Asia', 'Europe & Middle East' => 'Europe', default => $c })->unique()->count(), 'Continents'],
        [$places->where('type', 'partner')->count(), 'Alliance partners'],
    ];
@endphp
<dl class="geo-stats">
    @foreach($stats as [$n, $label])
        <div><dt>{{ $label }}</dt><dd data-count="{{ $n }}">{{ $n }}</dd></div>
    @endforeach
</dl>
