{{-- resources/views/userdash-partials/production-quote.blade.php --}}
<turbo-frame id="production-quote-panel">

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="productionQuoteSearch" placeholder="Search by product name or ID">
    </div>
</div>

@if($productionQuoteProducts->isEmpty())
    <div class="empty-state">
        <h4>No products awaiting a production quote.</h4>
    </div>
@else
    <div class="product-grid" id="production-quote-grid">
        @foreach($productionQuoteProducts as $product)
            @include('userdash-partials.production-quote-card', ['product' => $product])
        @endforeach
    </div>
@endif

@include('userdash-partials.procurement-shared-styles')

</turbo-frame>