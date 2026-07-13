{{-- resources/views/userdash-partials/tracking-modal.blade.php --}}
@php
$prefix = $modalPrefix ?? 'tracking';
@endphp

<div class="modal-overlay" id="modal-{{ $prefix }}" style="display:none;">
    <div class="modal-box qr-modal-box">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Production Tracking</h3>
            <button class="qr-close-btn" onclick="closeTracking('{{ $prefix }}')">✕</button>
        </div>
        <div id="{{ $prefix }}-body"></div>
    </div>
</div>