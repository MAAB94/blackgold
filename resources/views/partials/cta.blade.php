<section class="cta">
    <div class="container cta__inner">
        <div>
            <h2>{{ $heading }}</h2>
            <p>{{ $text }}</p>
        </div>
        <div class="cta__actions">
            <a href="{{ $primaryUrl ?? route('home').'#request-manpower' }}" class="btn btn--dark">{{ $primaryLabel ?? 'Request Manpower' }}</a>
            <a href="https://wa.me/{{ $site['contacts']['pakistan']['whatsapp'] }}?text={{ rawurlencode($waText ?? $site['whatsapp_message']) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="whatsapp"/> WhatsApp us</a>
        </div>
    </div>
</section>
