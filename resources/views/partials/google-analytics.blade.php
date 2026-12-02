@php
    $measurementId = config('services.google_analytics.measurement_id');
    $adsId = config('services.google_ads.id');
@endphp
@production
@if(filled($measurementId))
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($measurementId) }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json($measurementId));
    @if(filled($adsId))
    gtag('config', @json($adsId));
    @endif
</script>
@endif
@endproduction
