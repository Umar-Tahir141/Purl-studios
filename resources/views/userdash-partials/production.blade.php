{{-- resources/views/userdash-partials/production.blade.php --}}
<turbo-frame id="production-panel">
      {{-- @vite([
    'resources/css/userdashboard-css/sharedstyles.css',
    // 'resources/js/userdashboard-js/production-panel.js',
]) --}}

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="productionSearch" placeholder="Search by product name or ID">
    </div>
</div>

@if($productionProducts->isEmpty())
    <div class="empty-state">
        <h4>No products in production yet.</h4>
    </div>
@else
    <div class="product-grid" id="production-grid">
        @foreach($productionProducts as $product)
            @include('userdash-partials.production-card', ['product' => $product])
        @endforeach
    </div>
@endif

@include('userdash-partials.tracking-modal', ['modalPrefix' => 'production'])
@include('userdash-partials.procurement-shared-styles')

</turbo-frame>