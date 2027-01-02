@php
    $num = sprintf('%02d', $n);
    $waUrl = 'https://wa.me/'.$site['contacts']['pakistan']['whatsapp'].'?text='.rawurlencode('Hello Black Gold Consultants, I would like to discuss your '.$s['title'].' service.');
    $hasImage = !empty($s['image']) && file_exists(public_path($s['image']));
@endphp
<article class="svc @if($flip) svc--flip @endif" id="{{ $s['id'] }}">
    <div class="svc__media @unless($hasImage) svc__media--icon @endunless" @if($hasImage) style="background-image: url('{{ asset($s['image']) }}')" @endif>
        @unless($hasImage)
            <span class="svc__bigicon" aria-hidden="true"><x-icon :name="$s['icon']"/></span>
        @endunless
        <span class="svc__label"><x-icon :name="$s['icon']"/> {{ $s['label'] }}</span>
    </div>
    <div class="svc__body">
        <p class="svc__tag"><span>{{ $num }}</span> {{ $tag }}</p>
        <h3 class="svc__title">{{ $s['title'] }}</h3>
        <p class="svc__hook">{{ $s['hook'] }}</p>
        <p class="svc__text">{{ $s['text'] }}</p>
        <ul class="svc__chips">
            @foreach($s['points'] as $p)
                <li><x-icon name="check"/> <span>{{ $p }}</span></li>
            @endforeach
        </ul>
        <div class="svc__outcome">
            <strong>Outcome</strong>
            <span>{{ $s['outcome'] }}</span>
        </div>
        <div class="svc__actions">
            <a href="{{ $waUrl }}" class="btn btn--gold btn--sm" target="_blank" rel="noopener">{{ $s['cta_discuss'] ?? 'Discuss this service' }} <x-icon name="arrow"/></a>
            @if(!empty($s['manpower']))
                <a href="{{ route('home') }}#request-manpower" class="btn btn--outline btn--sm">{{ $s['cta_label'] ?? 'Request this manpower' }}</a>
            @endif
            @isset($s['link'])
                <a href="{{ route($s['link']['route']) }}{{ $s['link']['anchor'] ?? '' }}" class="btn btn--outline btn--sm">{{ $s['link']['label'] }}</a>
            @endisset
        </div>
    </div>
    @if(!empty($s['details']))
        <div class="svc-detail @if(count($s['details']) > 3) svc-detail--many @endif" style="--tabs: {{ count($s['details']) }}" data-svc-tabs>
            <div class="svc-detail__tabs" role="tablist" aria-label="{{ $s['title'] }} scope">
                @foreach($s['details'] as $ti => $d)
                    <button type="button" role="tab" id="{{ $s['id'] }}-tab-{{ $ti }}" aria-controls="{{ $s['id'] }}-panel-{{ $ti }}" aria-selected="{{ $ti === 0 ? 'true' : 'false' }}">
                        <span class="svc-detail__ticon"><x-icon :name="$d['icon']"/></span>
                        <span class="svc-detail__tlabel">{{ $d['tab'] }}<small>{{ $d['sub'] ?? collect($d['groups'])->sum(fn ($g) => count($g['items'])).' services' }}</small></span>
                    </button>
                @endforeach
            </div>
            @foreach($s['details'] as $ti => $d)
                <div class="svc-detail__panel" role="tabpanel" id="{{ $s['id'] }}-panel-{{ $ti }}" aria-labelledby="{{ $s['id'] }}-tab-{{ $ti }}" @if($ti !== 0) hidden @endif>
                    <p class="svc-detail__intro">{{ $d['intro'] }}</p>
                    @foreach($d['groups'] as $g)
                        <div class="svc-detail__group">
                            <h4>{{ $g['title'] }} <span>{{ count($g['items']) }}</span></h4>
                            @if($g['style'] === 'badges')
                                <ul class="svc-badges">
                                    @foreach($g['items'] as [$code, $name])
                                        <li><strong>{{ $code }}</strong><small>{{ $name }}</small></li>
                                    @endforeach
                                </ul>
                            @elseif($g['style'] === 'defs')
                                <dl class="svc-defs">
                                    @foreach($g['items'] as [$term, $desc])
                                        <div><dt>{{ $term }}</dt><dd>{!! preg_replace('/([\w.+-]+@[\w-]+\.[\w.]*\w)/', '<a href="mailto:$1">$1</a>', e($desc)) !!}</dd></div>
                                    @endforeach
                                </dl>
                            @elseif($g['style'] === 'chips')
                                <ul class="svc-pills">
                                    @foreach($g['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="svc-detail__list">
                                    @foreach($g['items'] as $item)
                                        <li><x-icon name="check"/> <span>{{ $item }}</span></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
</article>
