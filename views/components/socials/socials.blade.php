<div class="header__socials">
    <?php if($facebook): ?>
    <a class="header__socials--facebook" href="<?= $facebook ?>" target="_blank">
      <svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb-white"></use></svg>
    </a>
    <?php endif; ?>

    <?php if($instagram): ?>
    <a class="header__socials--instagram" href="<?= $instagram ?>" target="_blank">
      <svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#instagram-white"></use></svg>
    </a>
    <?php endif; ?>

    <?php if($youtube): ?>
    <a class="header__socials--youtube" href="<?= $youtube ?>" target="_blank">
      <svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#youtube-white"></use></svg>
    </a>
    <?php endif; ?>

    <?php if($spotify): ?>
    <a class="header__socials--spotify" href="<?= $spotify ?>" target="_blank">
      <svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#spotify-white"></use></svg>
    </a>
    <?php endif; ?>

    <?php if($linkedin): ?>
    <a class="header__socials--linkedin" href="<?= $linkedin ?>" target="_blank">
      <svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#linkedin-white"></use></svg>
    </a>
    <?php endif; ?>

    <?php if($tiktok): ?>
    <a class="header__socials--tiktok" href="<?= $tiktok ?>" target="_blank">
      <svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#tiktok-white"></use></svg>
    </a>
     <?php endif; ?>

     <?php if($messenger): ?>
  <a class="header__socials--messenger" href="<?= $messenger ?>" target="_blank">
    <svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#messenger-white"></use></svg>
  </a>
  <?php endif; ?>

</div>
