<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Nokta matris dünya haritası (Natural Earth 1:110m, kamu malı veri, resources/data/worldmap.json).
 * İhracat ülkelerinin noktaları vurgulanır, her ülkeye bir işaret konur.
 */
class WorldMap
{
    /**
     * @param  array<string,string>  $countries  iso2 => görünen ad
     * @param  array{land:string,hi:string,pin:string,ring:string}  $colors
     */
    public static function svg(array $countries, array $colors, string $label): string
    {
        $key = 'worldmap:'.md5(json_encode([$countries, $colors, $label]));

        return Cache::rememberForever($key, function () use ($countries, $colors, $label) {
            $map = json_decode(file_get_contents(resource_path('data/worldmap.json')), true);
            $active = array_map('strtoupper', array_keys($countries));
            $base = $hi = '';
            foreach ($map['dots'] as $iso => $dots) {
                $isHi = in_array($iso, $active, true);
                foreach ($dots as [$x, $y]) {
                    $seg = 'M'.$x.' '.$y.'h0';
                    $isHi ? $hi .= $seg : $base .= $seg;
                }
            }
            $pins = '';
            foreach ($countries as $iso => $name) {
                $p = $map['labels'][strtoupper($iso)] ?? null;
                if (! $p) {
                    continue;
                }
                $pins .= sprintf(
                    '<g class="pin"><title>%s</title><circle cx="%s" cy="%s" r="2.4" fill="%s" opacity=".28"/><circle cx="%s" cy="%s" r="1.1" fill="%s"/></g>',
                    e($name), $p[0], $p[1], $colors['ring'], $p[0], $p[1], $colors['pin']
                );
            }
            $w = $map['w'];
            $h = $map['h'];

            return '<svg class="worldmap" viewBox="0 0 '.$w.' '.$h.'" role="img" aria-label="'.e($label).'" xmlns="http://www.w3.org/2000/svg">'
                .'<path d="'.$base.'" stroke="'.$colors['land'].'" stroke-width=".62" stroke-linecap="round" fill="none"/>'
                .'<path d="'.$hi.'" stroke="'.$colors['hi'].'" stroke-width=".72" stroke-linecap="round" fill="none"/>'
                .$pins.'</svg>';
        });
    }
}
