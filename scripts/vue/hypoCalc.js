import { createApp } from 'vue';
import Slider from '@vueform/slider'
import vSelect from 'vue-select'

const HypoCalc = {
  components: {
    Slider,
    vSelect,
  },
  data() {
    return {
      'housePrice': '2000000',
      'loan': '1500000',
      'time': 30,
      'fixation': '5 let',
      'contactMe': false,
      'formSent': false,
      'estateId': false,
      'email': '',
      'emailMissing': false,
    }
  },
  mounted () {
    const cookie = this.getCookie('hypoFormSent');

    if (cookie === '1') {
      this.formSent = true;
    }

    this.estateId = document.querySelector('#hypoCalc').getAttribute('data-post-id');
  },
  computed: {
    result() {
      const interest = window.hypoCalcOptions[this.fixation];
      const housePrice = this.replaceNonNumericValues(this.housePrice);
      const loan = this.replaceNonNumericValues(this.loan);

      return parseInt(this.pmt(parseFloat(interest) / 100 / 12, this.time * 12, - (housePrice * ((loan / (housePrice / 100)) / 100 )), 0, 0)).toLocaleString('cs-CZ') + ' Kč';
    },
    housePriceFormatted()
    {
      return parseInt(this.housePrice).toLocaleString('cs-CZ');
    },
    loanPriceFormatted()
    {
      return parseInt(this.loan).toLocaleString('cs-CZ');
    },
  },
  methods: {
    pmt(rate_per_period, number_of_payments, present_value, future_value, type) {
      if (rate_per_period !== 0.0) {
        // Interest rate exists
        var q = Math.pow(1 + rate_per_period, number_of_payments);
        return -(rate_per_period * (future_value + (q * present_value))) / ((-1 + q) * (1 + rate_per_period * (type)));

      } else if (number_of_payments !== 0.0) {
        // No interest rate, but number of payments exists
        return -(future_value + present_value) / number_of_payments;
      }

      return 0;
    },


    changeHousePrice(event) {
      const value = event.target.value;
      this.setHousePrice(value);
    },
    changeLoanPrice(event) {
      const value = event.target.value;
      this.setLoanPrice(value);
    },


    setHousePrice(price) {
      price = this.replaceNonNumericValues(price);

      if (price <= 0) {
        price = 0;
      }

      if (this.loan > price) {
        this.loan = price;
      }

      if (price === this.housePrice) {
        this.$forceUpdate();
      }

      this.housePrice = price;
    },
    setLoanPrice(price) {
      price = this.replaceNonNumericValues(price);

      if (price <= 0) {
        price = 0;
      }

      if (this.housePrice < price) {
        this.housePrice = price;
      }

      if (price === this.loan) {
        this.$forceUpdate();
      }

      this.loan = price;
    },


    addHousePrice() {
      let price = this.replaceNonNumericValues(this.housePrice) + 100000;

      if (price <= 0) {
        price = 0;
      }

      this.setHousePrice(price);
    },
    lowerHousePrice() {
      let price = this.replaceNonNumericValues(this.housePrice) - 100000;

      if (price <= 0) {
        price = 0;
      }

      this.setHousePrice(price);
    },
    addLoanPrice() {
      let price = this.replaceNonNumericValues(this.loan) + 100000;

      if (price <= 0) {
        price = 0;
      }

      this.setLoanPrice(price);
    },
    lowerLoanPrice() {
      let price = this.replaceNonNumericValues(this.loan) - 100000;

      if (price <= 0) {
        price = 0;
      }

      this.setLoanPrice(price);
    },
    replaceNonNumericValues(string) {
      string = string.toString();

      return parseInt(string.replace(/[^\d.-]/g, ''));
    },
    submitForm() {
      if(!this.formSent) {
        if (!this.validateEmail(this.email)) {
          this.emailMissing = true;
        } else {
          this.formSent = true;
          this.setCookie('hypoFormSent', 1, 1);

          var request = new XMLHttpRequest();

          request.open('POST', document.location.origin + '?hypocalc=true', true);

          request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded;');
          request.onload = function () {
            if (this.status >= 200 && this.status < 400) {
              // If successful
            } else {
              // If fail
            }
          };
          request.onerror = function () {
            // Connection error
          };
          request.send('email=' + this.email + '&contact=' + this.contactMe + '&estate=' + this.estateId);
        }
      }

        // Send request to api to save to db
    },
    setCookie(cname, cvalue, exdays) {
      const d = new Date();
      d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
      let expires = "expires=" + d.toUTCString();
      document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
    },
    getCookie(cname) {
      let name = cname + "=";
      let decodedCookie = decodeURIComponent(document.cookie);
      let ca = decodedCookie.split(';');
      for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') {
          c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
          return c.substring(name.length, c.length);
        }
      }
      return "";
    },
    validateEmail(email) {
      if (email !== '') {
        return email.match(/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/);
      } else {
        return false;
      }
    },
  },
};

let app = createApp(HypoCalc);
export default app;
