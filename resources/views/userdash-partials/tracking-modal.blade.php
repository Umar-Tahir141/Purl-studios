{{-- resources/views/userdash-partials/tracking-modal.blade.php --}}
@php
$prefix = $modalPrefix ?? 'tracking';
@endphp

<div class="modal-overlay" id="modal-{{ $prefix }}" style="display:none;">
    <div class="modal-box trk-modal-box">
        <button class="trk-close" onclick="closeTracking('{{ $prefix }}')" aria-label="Close">✕</button>
        <div id="{{ $prefix }}-body"></div>
    </div>
</div>
