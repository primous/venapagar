@php
    $xml = fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_COMPAT, 'UTF-8');
@endphp
{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
    <channel>
        <title>{!! $xml('VenaPagar — Catálogo de productos'.($universe ? ' ('.$universe->label().')' : '')) !!}</title>
        <link>{!! $xml(url('/')) !!}</link>
        <description>{!! $xml('Catálogo oficial de productos de VENAPAGAR S.Coop. con envío gratuito en España.') !!}</description>
@foreach ($items as $item)
        <item>
            <g:id>{!! $xml($item['id']) !!}</g:id>
            <g:title>{!! $xml($item['title']) !!}</g:title>
            <g:description>{!! $xml($item['description']) !!}</g:description>
            <g:link>{!! $xml($item['link']) !!}</g:link>
            <g:image_link>{!! $xml($item['image_link']) !!}</g:image_link>
@foreach ($item['additional_images'] as $extraImg)
            <g:additional_image_link>{!! $xml($extraImg) !!}</g:additional_image_link>
@endforeach
            <g:availability>{!! $xml($item['availability']) !!}</g:availability>
            <g:price>{!! $xml($item['price']) !!}</g:price>
            <g:condition>{!! $xml($item['condition']) !!}</g:condition>
            <g:brand>{!! $xml($item['brand']) !!}</g:brand>
            <g:mpn>{!! $xml($item['mpn']) !!}</g:mpn>
            <g:identifier_exists>false</g:identifier_exists>
            <g:product_type>{!! $xml($item['product_type']) !!}</g:product_type>
            <g:google_product_category>{!! $xml($item['google_product_category']) !!}</g:google_product_category>
            <g:custom_label_0>{!! $xml($item['universe']) !!}</g:custom_label_0>
            <g:shipping>
                <g:country>ES</g:country>
                <g:price>0.00 EUR</g:price>
            </g:shipping>
@if ($item['shipping_weight'])
            <g:shipping_weight>{!! $xml($item['shipping_weight']) !!}</g:shipping_weight>
@endif
        </item>
@endforeach
    </channel>
</rss>
