<div class="hypoCalc__container">
  <div class="hypoCalc__left">
    <div class="hypoCalc__title">
      <?= __('Hypoteční kalkulačka', 'sage') ?>
    </div>
    <div class="hypoCalc__line">
      <div class="hypoCalc__inputWrapper">
        <label for="propertyPrice"><?= __('Cena nemovitosti (Kč)', 'sage') ?></label>
        <div class="hypoCalc__input">
          <div>
            <input id="propertyPrice" type="text" placeholder="Zadejte cenu nemovitosti" />
          </div>
        </div>
      </div>
      <div class="hypoCalc__inputWrapper">
        <label for="principal"><?= __('Výše úvěru (Kč)', 'sage') ?></label>
        <div class="hypoCalc__input">
          <div>
            <input id="principal" type="text" placeholder="Zadejte částku" />
          </div>
        </div>
      </div>
      <div class="hypoCalc__inputWrapper">
        <label for="interestRate"><?= __('Roční úroková sazba (%)', 'sage') ?></label>
        <div class="hypoCalc__input">
          <div>
            <input id="interestRate" type="text" placeholder="Zadejte úrok" />
          </div>
        </div>
      </div>
      <div class="hypoCalc__inputWrapper">
        <label for="years"><?= __('Doba splácení (roky)', 'sage') ?></label>
        <div class="hypoCalc__input">
          <div>
            <input id="years" type="text" placeholder="Zadejte počet let" />
          </div>
        </div>
      </div>
    </div>

    <div class="hypoCalc__line_ hypoCalc__result">
      <p class="hypoCalc__resultLabel"><?= __('Výsledná měsíční splátka', 'sage') ?></p>
      <span id="monthlyPayment" class="hypoCalc__resultValue"><em>Zadejte hodnoty</em></span>
    </div>

    <div class="hypoCalc__line hypoCalc__button-container">
      <div class="hypoCalc__inputWrapper hypoCalc__inputWrapperBtn">
        <button id="btnCalculate" class="btn--blue" name="submitForm">Vypočítat splátku</button>
      </div>
    </div>
  </div>
</div>