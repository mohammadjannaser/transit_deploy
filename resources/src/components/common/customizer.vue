<template>
  <div>
    <div class="customizer" :class="{ open: isOpen }">
      <div class="handle" @click="isOpen = !isOpen">
        <i class="i-Gear spin"></i>
      </div>

      <vue-perfect-scrollbar :settings="{ suppressScrollX: true, wheelPropagation: false }"
        class="customizer-body ps rtl-ps-none">


        <div class v-if="getThemeMode.layout != 'vertical-sidebar' && getThemeMode.layout != 'vertical-sidebar-two'">
          <div class="card-header" id="headingOne">
            <p class="mb-0">RTL</p>
          </div>

          <div class="card-body">
            <label class="checkbox checkbox-primary">
              <input type="checkbox" id="rtl-checkbox" @change="changeThemeRtl" />
              <span>Enable RTL</span>
              <span class="checkmark"></span>
            </label>
          </div>
        </div>

        <div class>
          <div class="card-header">
            <p class="mb-0">Dark Mode</p>
          </div>

          <div class="card-body">
            <label class="switch switch-primary mr-3 mt-2" v-b-popover.hover.left="'Dark Mode'">
              <input type="checkbox" @click="changeThemeMode" />
              <span class="slider"></span>
            </label>
          </div>
        </div>

        <div class>
          <div class="card-header">
            <p class="mb-0">Language</p>
          </div>

          <div class="card-body">
            <div class="menu-icon-language">
              <a @click="SetLocal('en')">
                <i title="en" class="flag-icon flag-icon-squared flag-icon-gb"></i> English
              </a>
              <a @click="SetLocal('fa')">
                <i title="af" class="flag-icon flag-icon-squared flag-icon-af"></i> Dari
              </a>
              <a @click="SetLocal('pa')">
                <i title="af" class="flag-icon flag-icon-squared flag-icon-af"></i> pashto
              </a>
             

            </div>
          </div>
        </div>
      </vue-perfect-scrollbar>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
  data() {
    return {
      currencies: [],
      selectedCurrency: {
        toCurrency: ''
      },
      rate: '',                  // Input field for rate
      isOpen: false,
      langs: [
        "en",
        'fa',
        "fr",
        "pa",
        "ar",
        "de",
        "es",
        "it",
        "Ind",
        "thai",
        "tr_ch",
        "sm_ch",
        "tur",
        "ru",
        "hn",
        "vn",
        "kr",
        "ba",
        "br",
      ],

    };
  },

  computed: {
    ...mapGetters(["getThemeMode", "getcompactLeftSideBarBgColor"]),
  },

  methods: {
    ...mapActions([
      "changeThemeRtl",
      "changeThemeLayout",
      "changeThemeMode",
      "changecompactLeftSideBarBgColor",
    ]),

    SetLocal(locale) {
      this.$i18n.locale = locale;
      this.$store.dispatch("language/setLanguage", locale);
      Fire.$emit("ChangeLanguage");
    },

    // ------------------------get currency start here----------------------------------------
    getCurrency() {
      axios.get('getCurrencyCustomizer')
        .then(response => {
          this.currencies = response.data.currencies;



        }).catch(error => {
          this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
        })
    },


    async SubmitCurrencyForm() {
      // console.log(this.currencies);
      // const success = await this.$refs.currencyForm.validate();

      // if (!success) {
      //   this.makeToast(
      //     "danger",
      //     this.$t("Please_fill_the_form_correctly"),
      //     this.$t("Failed")
      //   );
      // } else {
        this.createCurrencyChanger();

      // }
    },

    createCurrencyChanger() {
      axios.post('createCurrencyChanger', {
        currencies: this.currencies,
      })
        .then(response => {
          this.makeToast("success", this.$t("Success"), this.$t("Currency_changed"));
          // window.location.reload();
      
        }).catch(error => {
          this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
        })
    }


    ,
    //---- Validation State Form
    getValidationState(validationContext) {
      return validationContext.errors.length === 0 ? null : false;
    },
    //------ Toast
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },

    // clear current rate
    clearCurrentRate() {
      axios.get('clearCurrentRate').then(response => {

        this.makeToast("success", this.$t("Success"), this.$t("Rate_cleared"));

      }).catch(error => {




      })

    },

  },
  created: function () {
    this.getCurrency()

  }
};
</script>

<style lang="scss" scoped></style>