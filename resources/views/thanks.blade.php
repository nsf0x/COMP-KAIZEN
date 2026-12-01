@extends('layouts.app')

@section('title', 'Terima Kasih')
@section('meta_title', 'Terima Kasih | Kaizen Kreasi Indonesia')
@section('meta_description', 'Terima kasih telah menghubungi Kaizen Kreasi Indonesia.')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<main class="container py-5 text-center">
    <div class="mx-auto py-4" style="max-width:680px;">
        <i class="bi bi-check-circle-fill text-success display-3" aria-hidden="true"></i>
        <h1 class="section-title mt-3">Terima kasih telah menghubungi kami</h1>
        <p class="text-muted">
            Pesan Anda sudah kami terima. Tim kami akan menghubungi Anda melalui WhatsApp.
            {{ config('company.hours.whatsapp') }}
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="https://wa.me/{{ config('company.whatsapp') }}" class="btn btn-success rounded-pill px-4" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-4">Beranda</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary rounded-pill px-4">Produk</a>
        </div>
    </div>
</main>
@endsection

@push('scripts')
@if($trackConversion && filled(config('services.google_ads.id')) && filled(config('services.google_ads.labels.form')))
<script>
    if (typeof window.gtag === 'function') {
        window.gtag('event', 'conversion', {
            send_to: @json(config('services.google_ads.id').'/'.config('services.google_ads.labels.form')),
            page_source: window.location.pathname,
            transport_type: 'beacon',
            event_timeout: 1000
        });
    }
</script>
@endif
@endpush
