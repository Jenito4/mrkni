<div class="makler__makler">
   <?= wp_get_attachment_image($imageId, 'height', ['loading' => 'eager']) ?>

  <div class="makler__maklerData">
    <div class="makler__maklerAbout">
      <h3>{!! get_the_title() !!}</h3>
      <div class="makler_button">
        <a href="{!! $bookingUrl !!}" target="_blank" class="btn--darkBlueInverted">Domluvte si schůzku</a>
      </div>
    </div>
  </div>
</div>

<div class="makler__prewhite"></div>


