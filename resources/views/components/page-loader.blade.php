{{-- Shown while the next page loads (after a short delay, so fast pages don't flash). See resources/js/app.js. --}}
<div data-page-loader class="page-loader" role="status" aria-live="polite" hidden>
    <div class="page-loader-card">
        <img src="{{ asset('images/ukm-crest.png') }}" alt="" width="56" height="56" class="page-loader-crest">
        <span class="text-sm font-semibold text-zinc-800">Digital LogBook<span class="text-ukm-gold">+</span></span>
        <span class="page-loader-bar" aria-hidden="true"><span></span></span>
        <span class="sr-only">Loading</span>
    </div>
</div>
