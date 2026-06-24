
@extends('layouts.app')

@section('content')
{{--  @include('partials.page-header')--}}

  <div class="estate__single">
    @include('partials.estateNew.intro')

    <div class="estate__bg">
      @if($video)
        <div class="wwContainer" data-aos="fade-up">
          @include('partials.estateNew.video')
        </div>
      @endif

      @include('partials.estateNew.about')


    @include('partials.content-page')

      <div class="wwContainer" data-aos="fade-up">
        @include('partials.estateNew.gallery')
      </div>

    @if($tour3d['text'] !== false)
      <div class="wwContainer" data-aos="fade-up">
        @include('partials.estateNew.3d')
      </div>
    @endif

    @include('partials.estateNew.map')

    </div>

    @include('partials.estateNew.files')

  </div>

  <div class="estate__makler--mobile">
    @include('partials.estateNew.makler')
  </div>

@if($status === 'active' && $type === 'prodej')
  <div class="wwContainerGrey">
    <div class="wwContainer" data-aos="fade-up">
      <div class="estate__hypo">
        <h2 class="text-center"><?= __('Financování', 'sage') ?></h2>
        <p class="text-center">
            <?= __('Hledáte způsob, jak financovat koupi nové nemovitosti? Vyzkoušejte naši hypoteční kalkulačku, která vám poskytne orientační představu. S podrobnou nabídkou a odborným poradenstvím vám poté pomůže náš makléř.', 'sage') ?>
        </p>
      </div>

     <div class="estate__hypoCalc">
       @include('components.hypoCalc.hypoCalc')
     </div>
    </div>
  </div>
@endif

<div id="estate-makler__bar" class="estate__makler-container">
  <div class="estate__makler" data-aos="fade-up">
    <?= wp_get_attachment_image($makler['acf']['imageHead']['ID'], 'height', ['loading' => 'eager']) ?>

    <div class="estate__maklerData">
      <div class="estate__maklerAbout">
        <p class="estate__maklerQuestion">{{ __('Zaujala vás tato nemovitost?', 'sage') }}</p>
        <div class="estate__maklerNotNiceText"><span>{!! __('Na starost ji má', 'sage') !!}</span> <a href="{!! $makler['url'] !!}"><h3>{!! $makler['name'] !!}</h3></a></div>
        {{--  <img src="{!! $makler['acf']['imageHalf']['ID'] !!}" alt="{!! $makler['acf']['imageHalf']['ID'] !!}">--}}
        <div class="estate__maklerDetails">
          <a href="tel:{!! $makler['acf']['phone'] !!}">@svg(phone) <span>{!! $makler['acf']['phone'] !!}</span></a>
          <a class="estate__maklerEmail" href="mailto:{!! $makler['acf']['email'] !!}">@svg(email) <span>{!! $makler['acf']['email'] !!}</span></a>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="estate__contactForm">
  <div class="estate__contactForm-wrap" data-aos="fade-up">
    <h2>Máte zájem nebo dotaz</h2>
    <p>Zaujala Vás nemovitost nebo se chcete dozvědět víc, napište nám.</p>
    <?php echo do_shortcode('[contact-form-7 id="7e954fc" title="Nemovitost makler"]'); ?>
  </div>
</div>


@include('partials.estateNew.makler')

@endsection
