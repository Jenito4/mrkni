import domReady from '@roots/sage/client/dom-ready';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, Thumbs } from 'swiper/modules';
import {initTabs} from './components/tabs';
import {initGallery} from "./components/gallery";
import {initFancyboxOnGallery} from "./components/fancyboxCommon";
import {initSearch} from "./components/search";
import AOS from 'aos';
import {hideMakler} from "./common/singleNemovitost";
import {utils} from "./common/utils";
import {
  initHamburger,
  setMenuScrollClass,
  initSubmenuMobile,
} from './components/menu.js';

import 'fslightbox';

utils();

/**
 * Application entrypoint
 */
domReady(async () => {
  // application code
  setMenuScrollClass();
  initHamburger();
  initSubmenuMobile();
  initSearch();

  const elements = document.querySelectorAll('#main > section:not(.wwp_funcalc):not(.wwp_makleri)');
  const headings = document.querySelectorAll('h2');
  const columnsText = document.querySelectorAll('.wp-block-column p');
  const columnButton = document.querySelectorAll('.wp-block-column .wp-block-buttons');
  const classFadeUp = document.querySelectorAll('.fade-up');
  const card = document.querySelectorAll('.wwp_card:not([data-aos])');
  const cardWider = document.querySelectorAll('.wwp_cardWider:not([data-aos])');

  if (columnsText) {
    columnsText.forEach(function (el) {
      el.setAttribute('data-aos', 'fade-up');
    });
  }

  if (columnButton) {
    columnButton.forEach(function (el) {
      el.setAttribute('data-aos', 'fade-up');
    });
  }

  if (classFadeUp) {
    classFadeUp.forEach(function (el) {
      el.setAttribute('data-aos', 'fade-up');
    });
  }

  if (headings) {
    headings.forEach(function (el) {
      el.setAttribute('data-aos', 'fade-up');
    });
  }

  if (card) {
    card.forEach(function (el) {
      el.setAttribute('data-aos', 'flip-down');
      el.setAttribute('data-aos-duration', '1000')
    });
  }

  if (cardWider) {
    cardWider.forEach(function (el) {
      el.setAttribute('data-aos', 'flip-down');
      el.setAttribute('data-aos-duration', '1000');
    });
  }

  AOS.init({
    //disable: window.innerWidth < 768,
    duration: 800,
    once: true,
  });

  initTabs();
  initFancyboxOnGallery();

  window.swiper = Swiper;
  window.swiper.use([Navigation, Pagination, Autoplay, Thumbs]);

  initGallery();

  hideMakler();

  document.addEventListener('DOMContentLoaded', function () {
    const btnCalculate = document.getElementById('btnCalculate');
    const estateTextSpan = document.querySelector('.estate__aboutItemText.price p');
    const principalInput = document.getElementById('principal');
    const propertyPriceInput = document.getElementById('propertyPrice');

    if (estateTextSpan && propertyPriceInput) {
      const numericTextMatch = estateTextSpan.textContent.match(/[\d\s]+/);
      if (numericTextMatch) {
        const numericValue = parseInt(numericTextMatch[0].replace(/\s+/g, ''), 10);
        propertyPriceInput.value = formatNumberWithSpaces(numericValue) + ' Kč';
      }
    }

    if (btnCalculate) {
      btnCalculate.addEventListener('click', function () {
        const principalValue = parseFloat(principalInput.value.replace(/\s+/g, '').replace(',', '.')) || 0;
        const annualInterestRate = parseFloat(document.getElementById('interestRate').value.replace(',', '.')) || 0;
        const years = parseInt(document.getElementById('years').value, 10) || 0;

        if (principalValue > 0 && annualInterestRate > 0 && years > 0) {
          const monthlyPayment = calculateMortgage(principalValue, annualInterestRate, years);

          document.getElementById('monthlyPayment').innerText =
            formatNumberWithSpaces(monthlyPayment.toFixed(2).replace('.', ',')) + ' KČ';
        } else {
          alert('Prosím, vyplňte všechny hodnoty správně.');
        }
      });
    }

    function calculateMortgage(principal, annualInterestRate, years) {
      const monthlyInterestRate = annualInterestRate / 100 / 12;
      const totalPayments = years * 12;
      return (principal * monthlyInterestRate * Math.pow(1 + monthlyInterestRate, totalPayments)) /
        (Math.pow(1 + monthlyInterestRate, totalPayments) - 1);
    }
    function formatNumberWithSpaces(num) {
      return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }
  });

  document.addEventListener( 'wpcf7mailsent', function( event ) {
    window.location.href = "/potvrzeni";
  }, false );

});

/**
 * @see {@link https://webpack.js.org/api/hot-module-replacement/}
 */
import.meta.webpackHot?.accept(console.error);
