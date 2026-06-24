@php
  global $wp;
@endphp

<div class="filterEstate">
  <div class="filterEstate__links">
    <a href="{!! home_url( $wp->request ) !!}" class="{!! !$type ? 'active' : '' !!}">Vše</a>
    <a href="{!! home_url( $wp->request ) !!}?type=prodej" class="{!! ($type === 'prodej' || $type === 'prodáno') ? 'active' : '' !!}">Prodej</a>
    <a href="{!! home_url( $wp->request ) !!}?type=pronajem" class="{!! ($type === 'pronájem' || $type === 'pronajem' || $type === 'pronajato') ? 'active' : '' !!}">Pronájem</a>
  </div>
</div>
