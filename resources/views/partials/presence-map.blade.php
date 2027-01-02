{{--
    Animated world map of Black Gold's presence.
    Data: config('blackgold.presence') for pins, config('bg-map') for country shapes.
    Coordinates are equirectangular: x = longitude, y = -latitude.
--}}
@php
    $places = $site['presence'];
    $art = config('bg-map');
    $hq = collect($places)->firstWhere('type', 'hq');
    $hx = $hq['lon']; $hy = -$hq['lat'];
    $types = [
        'hq' => 'Head office',
        'office' => 'Office',
        'core' => 'Field presence & project delivery',
        'field' => 'Industry associates',
        'partner' => 'Alliance partners',
    ];
    $labelPos = [
        't' => ['dx' => 0, 'dy' => -4.2, 'anchor' => 'middle'],
        'b' => ['dx' => 0, 'dy' => 6.6, 'anchor' => 'middle'],
        'l' => ['dx' => -3.4, 'dy' => 1.4, 'anchor' => 'end'],
        'r' => ['dx' => 3.4, 'dy' => 1.4, 'anchor' => 'start'],
    ];
    $f = fn ($n) => rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    $uid = $mapId ?? 'geo';
@endphp

<div class="geo" data-geo>
    <div class="geo__stage">
        <svg class="geo__svg" viewBox="-135 -76 300 116" data-geo-svg role="img" aria-labelledby="{{ $uid }}-title" preserveAspectRatio="xMidYMid meet">
            <title id="{{ $uid }}-title">Map of Black Gold Consultants' global presence</title>
            <defs>
                <radialGradient id="{{ $uid }}-glow">
                    <stop offset="0" stop-color="#e2c25a" stop-opacity=".55"/>
                    <stop offset="1" stop-color="#e2c25a" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="{{ $uid }}-arc" x1="0" x2="1">
                    <stop offset="0" stop-color="#e2c25a" stop-opacity=".25"/>
                    <stop offset="1" stop-color="#e2c25a"/>
                </linearGradient>
            </defs>

            {{-- latitude guides --}}
            <g class="geo__grid" aria-hidden="true">
                @foreach([-60, -30, 0, 30] as $gy)
                    <line x1="-180" x2="180" y1="{{ $gy }}" y2="{{ $gy }}"/>
                @endforeach
            </g>

            <image class="geo__land" href="{{ asset('images/map/world-dots.svg') }}" x="-180" y="-80" width="360" height="140" aria-hidden="true"/>

            {{-- countries --}}
            @foreach($places as $p)
                @isset($art[$p['code']])
                    <g class="geo__country geo__country--{{ $p['type'] }}" data-geo-key="{{ $p['code'] }}" aria-hidden="true">
                        <path class="geo__shape" d="{{ $art[$p['code']]['shape'] }}"/>
                        <path class="geo__cdots" d="{{ $art[$p['code']]['dots'] }}"/>
                    </g>
                @endisset
            @endforeach

            {{-- HQ glow --}}
            <circle class="geo__halo" cx="{{ $f($hx) }}" cy="{{ $f($hy) }}" r="16" fill="url(#{{ $uid }}-glow)" aria-hidden="true"/>

            {{-- routes from head office --}}
            <g class="geo__routes" aria-hidden="true">
                @foreach($places as $i => $p)
                    @continue($p['type'] === 'hq')
                    @php
                        $x = $p['lon']; $y = -$p['lat'];
                        $mx = ($hx + $x) / 2; $my = ($hy + $y) / 2;
                        $dx = $x - $hx; $dy = $y - $hy; $len = sqrt($dx * $dx + $dy * $dy);
                        $nx = $dy / $len; $ny = -$dx / $len;   // normal
                        if ($ny > 0) { $nx = -$nx; $ny = -$ny; } // always bow upwards (north)
                        $bow = $len * 0.28;
                        $d = 'M'.$f($hx).' '.$f($hy).' Q'.$f($mx + $nx * $bow).' '.$f($my + $ny * $bow).' '.$f($x).' '.$f($y);
                    @endphp
                    <g class="geo__route geo__route--{{ $p['type'] }}" data-geo-key="{{ $p['code'] }}" style="--d: {{ 0.35 + $loop->index * 0.22 }}s">
                        <path id="{{ $uid }}-r-{{ $p['code'] }}" class="geo__arc" d="{{ $d }}" pathLength="1" stroke="url(#{{ $uid }}-arc)"/>
                        <path class="geo__flow" d="{{ $d }}" pathLength="1"/>
                        <circle class="geo__spark" r="1">
                            <animateMotion dur="{{ 2.6 + ($loop->index % 3) * 0.5 }}s" begin="{{ $loop->index * 0.45 }}s" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines=".45 0 .55 1">
                                <mpath href="#{{ $uid }}-r-{{ $p['code'] }}"/>
                            </animateMotion>
                        </circle>
                    </g>
                @endforeach
            </g>

            {{-- pins --}}
            @foreach($places as $p)
                @php $lp = $labelPos[$p['label']] ?? $labelPos['t']; @endphp
                <g class="geo__pin geo__pin--{{ $p['type'] }}" data-geo-key="{{ $p['code'] }}" transform="translate({{ $f($p['lon']) }} {{ $f(-$p['lat']) }})" style="--d: {{ 0.2 + $loop->index * 0.18 }}s" tabindex="0" role="button" aria-label="{{ $p['country'] }}: {{ $p['role'] }}">
                    <circle class="geo__ring" r="1.7"/>
                    <circle class="geo__ring geo__ring--late" r="1.7"/>
                    <circle class="geo__dot" r="{{ $p['type'] === 'hq' ? 1.9 : 1.35 }}"/>
                    <text class="geo__label" x="{{ $lp['dx'] }}" y="{{ $lp['dy'] }}" text-anchor="{{ $lp['anchor'] }}">{{ $p['country'] }}</text>
                </g>
            @endforeach
        </svg>

        <ul class="geo__legend" aria-label="Map legend">
            @foreach($types as $key => $label)
                <li class="geo__legend-item geo__legend-item--{{ $key }}"><i aria-hidden="true"></i>{{ $label }}</li>
            @endforeach
        </ul>
    </div>

    <ul class="geo__list" role="list">
        @foreach($places as $p)
            <li>
                <button type="button" class="geo__item geo__item--{{ $p['type'] }}" data-geo-key="{{ $p['code'] }}" style="--d: {{ 0.15 + $loop->index * 0.08 }}s">
                    <x-flag :code="$p['code']" :country="$p['country']"/>
                    <span class="geo__item-body">
                        <strong>{{ $p['country'] }}@if($p['city'])<small>{{ $p['city'] }}</small>@endif</strong>
                        <span class="geo__item-role">{{ $p['role'] }}</span>
                        <span class="geo__item-text">{{ $p['text'] }}</span>
                    </span>
                </button>
            </li>
        @endforeach
    </ul>
</div>
