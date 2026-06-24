<div id="modal" class="modal">
  <div class="modal__wrapper">
    <div class="modal__backdrop" onclick="window.modalForm.close(1);"></div>
    <div class="modal__container">
      <div class="modal__header">
        <button
          type="button"
          class="js-modal--close"
          onclick="window.modalForm.close(30)"
        >
          <svg height="512" viewBox="0 0 512 512" width="512" xmlns="http://www.w3.org/2000/svg">
            <g>
              <path d="m25 512a25 25 0 0 1 -17.68-42.68l462-462a25 25 0 0 1 35.36 35.36l-462 462a24.93 24.93 0 0 1 -17.68 7.32z"/>
              <path d="m487 512a24.93 24.93 0 0 1 -17.68-7.32l-462-462a25 25 0 0 1 35.36-35.36l462 462a25 25 0 0 1 -17.68 42.68z"/>
            </g>
          </svg>
        </button>
      </div>
      <div class="modal__content js-modal__content">
        <h3>{{ $title }}</h3>
        <span>{!! $text  !!}</span>

        <form
          method="post"
          target="_self" action="https://app.smartemailing.cz/public/web-forms-v2/display-form/229404-6mysvv77xrz1vgsv5rqwfy4yvtbzzv8iqcqxhchabakdyqrqpjz9xj6jidbe9n2ggc2us5v3soyyurtcaf4z6mqsokkspt2tlqw0" id="se20-webform-229404-6mysvv77xrz1vgsv5rqwfy4yvtbzzv8iqcqxhchabakdyqrqpjz9xj6jidbe9n2ggc2us5v3soyyurtcaf4z6mqsokkspt2tlqw0">
          <ul>
            <li>
              <label for="frm-webFormHtmlRenderer-webFormForm-fields-df_emailaddress">{{ $formText }}</label>
              <input type="text" name="fields[df_emailaddress]" data-emailaddress="1" id="frm-webFormHtmlRenderer-webFormForm-fields-df_emailaddress" placeholder="{{ $emailPlaceholder }}" required>
            </li>
          </ul>
          <input type="submit" name="_submit" value="Mám zájem" onclick="window.modalForm.close(100)">
          <input type="hidden" name="referrer" id="se-ref-field-id" value=""><input type="hidden" name="sessionid" id="se-sessionid-field" value=""><input type="hidden" name="sessionUid" id="se-sessionUid-field" value=""><input type="hidden" name="_do" value="webFormHtmlRenderer-webFormForm-submit"></form>
      </div>
    </div>
  </div>
</div>
