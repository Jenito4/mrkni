<div class="estate__cardHeader">
  <?php if($image): ?>
    {!! wp_get_attachment_image($image, 'medium', false, ['class' => 'estate__cardImage']) !!}
  <?php else: ?>
{{--    <div class="estate__image"></div>--}}
  <?php endif; ?>

  <?php if($type): ?>
    <div class="estate__cardType estate__cardType--{!! remove_accents($type) !!}">{!!  $type  !!}</div>
  <?php endif; ?>

  <div class="estate__cardDetails">
    <?php if($disposition): ?>
      <div class="estate__cardDisposition">
        @svg({"icon": "bed", "width": "25px", "height": "25px"})

        <div class="estate__cardText">
          {!! $disposition !!}
        </div>
      </div>
    <?php endif; ?>

    <?php if($size): ?>
      <div class="estate__cardSize">
        @svg({"icon": "size", "width": "25px", "height": "25px"})

        <div class="estate__cardText">
          {!! $size !!}
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
