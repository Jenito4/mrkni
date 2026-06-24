@php
  $acf = get_fields('options');
@endphp

<div class="footer__newsletter">
  <div class="footer__newsletterInner">
    <div class="footer__newsletter_left">
      <h3>Novinky z realitního světa do e-mailu</h3>
      <p>Sdílíme nové nabídky, zajímavosti z trhu i praktické rady při koupi nebo prodeji nemovitosti.
Přihlaste se k našemu newsletteru a nic důležitého vám neuteče.</p>

      <form
        method="post"
        action="https://mrkni.ecomailapp.cz/public/subscribe/2/2bb287d15897fe2f9d89c882af9a3a8b" class="newsletter-form">
        <div>
          <input 
              type="email" 
              name="email" 
              placeholder="Váš e-mail" 
              required
          >
          <input type="hidden" name="list" value="1">
          <input type="hidden" name="source" value="web">
        </div>
        <div>
            <button type="submit">
                Přihlásit se k odběru
            </button>
        </div>
      </form>
    </div>
    <div class="footer__newsletter_right">
      <img src="@asset('images/newsletter_team.png')" alt="newsletter" title="newsletter" />
    </div>
  </div>
</div>

<footer id="footer">
  <div class="footer__top">
    @php(dynamic_sidebar('sidebar-footer'))
  </div>
  <div class="footer__bottomContainer">
    <div class="footer__bottom">
      <span>
        {!! sprintf(__('© %s Mrkni s r.o., všechna práva vyhrazena', 'sage'), date('Y')) !!}
      </span>

      @if (has_nav_menu('footer_bottom'))
        {!! wp_nav_menu([
      'theme_location' => 'footer_bottom',
      'menu_class'     => 'footer_bottom_menu',
      'before'         => '',
      'after'          => '',
      'echo' => false
      ]) !!}
      @endif
    </div>
  </div>
</footer>
