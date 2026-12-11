@php
    $names = $countries->mapWithKeys(fn ($c) => [$c->iso2 => $c->t('name')])->all();
    $svg = \App\Support\WorldMap::svg($names, ['land' => '#4A3D2C', 'hi' => '#E3C277', 'pin' => '#F2D57E', 'ring' => '#F2D57E'], __(':count ülkeye ihracat haritası', ['count' => count($names)]));
@endphp
<div class="map-frame">{!! $svg !!}</div>
