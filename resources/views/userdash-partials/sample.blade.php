{{-- resources/views/userdash-partials/sample.blade.php --}}
<turbo-frame id="sampling-panel">
{{-- 
     @vite([
    'resources/css/userdashboard-css/sharedstyles.css',
    // 'resources/js/userdashboard-js/sampling-panel.js',
]) --}}

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="samplingSearch" placeholder="Search by product name or ID">
    </div>
</div>

@if($samplingProducts->isEmpty())
    <div class="empty-state">
        <h4>No sampling orders yet!</h4>
        <p>Once an invoice is paid, the product moves here.</p>
    </div>
@else
    <div class="product-grid" id="sampling-grid">
        @foreach($samplingProducts as $product)
            @include('userdash-partials.sample-card', ['product' => $product])
        @endforeach
    </div>
@endif

@include('userdash-partials.tracking-modal', ['modalPrefix' => 'sampling'])

</turbo-frame>