<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

class PanelBrand
{
    public static function logoHtml(string $subtitle = ''): HtmlString
    {
        $sub = $subtitle !== ''
            ? '<span class="dn-brand-sub">'.e($subtitle).'</span>'
            : '';

        return new HtmlString(
            '<span class="dn-brand">'
            .'<span class="dn-brand-mark">D%</span>'
            .'<span class="dn-brand-copy">'
            .'<span class="dn-brand-name">Descuento<span>Nic</span></span>'
            .$sub
            .'</span></span>'
        );
    }
}
