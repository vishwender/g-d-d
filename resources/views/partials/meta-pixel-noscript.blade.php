@php
    $pixelId = trim((string) config('site.current.meta_pixel_id'));
@endphp
@if (preg_match('/^[0-9]{1,50}$/', $pixelId))
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id={{ $pixelId }}&ev=PageView&noscript=1"
/></noscript>
@endif
