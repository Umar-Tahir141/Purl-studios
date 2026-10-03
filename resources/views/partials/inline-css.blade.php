{{-- Prints built stylesheets inside a <style> tag so they cost no
     render-blocking request. Usage: @include('partials.inline-css',
     ['entries' => ['resources/css/x.css']]). Falls back to the normal
     @vite links during `npm run dev`, or if the build manifest or any
     file is missing, so the worst case is the old behaviour. --}}
@php
    $__icEntries = array_values((array) ($entries ?? []));
    $__icCss = null;
    try {
        $__icManifest = public_path('build/manifest.json');
        if ($__icEntries && ! is_file(public_path('hot')) && is_file($__icManifest)) {
            $__icMap = json_decode((string) file_get_contents($__icManifest), true) ?: [];
            $__icBuf = '';
            foreach ($__icEntries as $__icEntry) {
                $__icFile = $__icMap[$__icEntry]['file'] ?? null;
                $__icPath = $__icFile ? public_path('build/' . $__icFile) : null;
                $__icPart = ($__icPath && is_file($__icPath)) ? file_get_contents($__icPath) : false;
                if ($__icPart === false || $__icPart === '' || stripos($__icPart, '</style') !== false) {
                    $__icBuf = null;
                    break;
                }
                $__icBuf .= $__icPart . "\n";
            }
            $__icCss = $__icBuf ?: null;
        }
    } catch (\Throwable $__icError) {
        $__icCss = null;
    }
@endphp
@if ($__icCss)
<style>{!! $__icCss !!}</style>
@else
@vite($__icEntries)
@endif
