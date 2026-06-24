<div class="estate" data-aos="fade-up">
  <a href="{!! $url !!}" class="estate__header">
    <div class="estate__body estate__body-top">
      <div class="estate__title">
        <h3>{!! $title !!}</h3>
      </div>
    </div>

    <div class="estate__image-wrapper">
    <?php if($image): ?>
      {!! wp_get_attachment_image($image, 'large', false, ['class' => 'estate__image']) !!}
    <?php else: ?>
      <div class="estate__image"></div>
    <?php endif; ?>

    <?php if($type): ?>
    <div class="estate__type estate__type--{!! remove_accents($type) !!}">{!!  $type  !!}</div>
    <?php endif; ?>
    </div>


    <div class="estate__body">
      <div class="estate__details">
        <div class="estate__detail-container">
          <?php if($location): ?>
          {!! $location !!}
          <?php endif; ?>
        </div>

        <?php if($price): ?>
        <div class="estate__disposition estate__price-container">
          <div class="estate__text">
            {!! $price !!}
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </a>
</div>
