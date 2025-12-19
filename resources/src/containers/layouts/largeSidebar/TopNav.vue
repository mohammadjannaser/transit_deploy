<template>
    <div class="main-header">
        <div class="logo">
            <router-link to="/app/dashboard">
                <img
                    :src="'/images/' + currentUser.logo"
                    alt
                    width="60"
                    height="60"
                />
            </router-link>
        </div>

        <div @click="sideBarToggle" class="menu-toggle">
            <div></div>
            <div></div>
            <div></div>
        </div>

        <div style="margin: auto"></div>

        <div class="header-part-right">
           
            <router-link
                
                class="btn btn-outline-primary tn-sm btn-rounded"
                to="/app/pos"
            >
                <span class="ul-btn__text ml-1">Screen</span>
            </router-link>
            <!-- User avatar dropdown -->
            <!-- Full screen toggle -->
            <i
                class="i-Full-Screen header-icon d-none d-sm-inline-block"
                @click="handleFullScreen"
            ></i>

            <!-- Grid menu Dropdown -->

            <div class="dropdown">
                <b-dropdown
                    id="dropdown"
                    text="Dropdown Button"
                    class="m-md-2 d-none d-md-block"
                    toggle-class="text-decoration-none"
                    no-caret
                    variant="link"
                >
                    <template slot="button-content">
                        <i
                            class="i-Globe text-muted header-icon"
                            role="button"
                            id="dropdownMenuButton"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        ></i>
                    </template>
                    <vue-perfect-scrollbar
                        :settings="{
                            suppressScrollX: true,
                            wheelPropagation: false,
                        }"
                        ref="myData"
                        class="dropdown-menu-right rtl-ps-none notification-dropdown ps scroll"
                    >
                        <div class="menu-icon-grid">
                            <a @click="SetLocal('en')">
                                <i
                                    title="en"
                                    class="flag-icon flag-icon-squared flag-icon-gb"
                                ></i>
                                English
                            </a>
                            <a @click="SetLocal('fa')">
                                <i
                                    title="af"
                                    class="flag-icon flag-icon-squared flag-icon-af"
                                ></i>
                                Dari
                            </a>
                            <a @click="SetLocal('pa')">
                                <i
                                    title="af"
                                    class="flag-icon flag-icon-squared flag-icon-af"
                                ></i>
                                Pashto
                            </a>
                            
                        </div>
                    </vue-perfect-scrollbar>
                </b-dropdown>
            </div>

            
            <!-- User avatar dropdown -->
            <div class="dropdown">
                <b-dropdown
                    id="dropdown-1"
                    text="Dropdown Button"
                    class="m-md-2 user col align-self-end d-md-block"
                    toggle-class="text-decoration-none"
                    no-caret
                    variant="link"
                >
                    <template slot="button-content">
                        <img
                            :src="'/images/avatar/' + currentUser.avatar"
                            id="userDropdown"
                            alt
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        />
                    </template>

                    <div
                        class="dropdown-menu-right"
                        aria-labelledby="userDropdown"
                    >
                        <div class="dropdown-header">
                            <i class="i-Lock-User mr-1"></i>
                            <span>{{ currentUser.username }}</span>
                        </div>
                        <router-link to="/app/profile" class="dropdown-item">{{
                            $t("profil")
                        }}</router-link>
                        <router-link
                            v-if="
                                currentUserPermissions &&
                                currentUserPermissions.includes(
                                    'setting_system'
                                )
                            "
                            to="/app/settings/System_settings"
                            class="dropdown-item"
                            >{{ $t("Settings") }}</router-link
                        >
                        <a
                            class="dropdown-item"
                            href="#"
                            @click.prevent="logoutUser"
                            >{{ $t("logout") }}</a
                        >
                    </div>
                </b-dropdown>
            </div>
        </div>
    
    </div>
</template>
<script>
import Util from "./../../../utils";
import NProgress from "nprogress";

// import Sidebar from "./Sidebar";
import { isMobile } from "mobile-device-detect";
import { mapGetters, mapActions } from "vuex";
import { mixin as clickaway } from "vue-clickaway";
import FlagIcon from "vue-flag-icon";
import {localeConfigs,styles} from "../../../../src/views/app/pages/localeConfigs"
import * as CONSTANTS from './../../../store/constants.js';;
export default {
    mixins: [clickaway],
    components: {
        FlagIcon,
    },

    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            persianDate:"",
            isLoading: true,
            SubmitProcessing: false,
            currency: "",
            warehouses: [],

            currencies: [],
            moneyAccounts: [],

            acountId: 0,
            toAccountRate: 0,
            moneyAccount: {},
            clients: {},
            account_id: "",
            people_id: "",

            fromAccount: {
                id: "",
                amount: "",
                rate: "",
                currency: "",
            },
            accountTwo: {
                id: "",
                amount: "",
                currency: "",
                rate: "",
            },
            account: {
                id: "",
                name: "",
                amount: "",
                // code: "",
                // currency_id: "",
            },
            deposit: {
                amount: "",
                people_id: "",
                stakeholderAccount:"",
                moneyAccount:"",
                account_id: "",
                customer_account_id: "",
                type: "",
                currency_id: "",
                debit_or_credit: "",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            },
            expense_Category: [],
            customerAccounts: [],
            accounts: [],
            currencies: [],
            SupplierAccount: {},
            accountCode: "",
            accountAmount: "",
            accountId: "",
            client_id: "",
            accountAllAmount: "",
            due: 0,
            expense: {
                date: new Date().toISOString().slice(0, 10),
                warehouse_id: "",
                category_id: "",
                details: "",
                amount: "",
                money_account_id : ""
            },
            selectedCurrency: { label: "", value: "" },

            langs: ["en", "fa", "pa"],

            isDisplay: true,
            isStyle: true,
            isSearchOpen: false,
            isMouseOnMegaMenu: true,
            isMegaMenuOpen: false,
            is_Load: false,
        };
    },

    computed: {
        ...mapGetters([
            "currentUser",
            "getSideBarToggleProperties",
            "currentUserPermissions",
            "notifs_alert",
            "expiry_alert",
            "transferNotification",
            "dateFormat"
        ]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        ...mapActions([
            "changeSecondarySidebarProperties",
            "changeSidebarProperties",
            "changeThemeMode",
            "logout",
        ]),
        
        handleChangeCurrency(index) 
        {
            this.moneyAccount = this.moneyAccounts[ this.moneyAccounts.findIndex((i) => i.id === index) ];
            this.currency = this.moneyAccount.code;
            this.expense.money_account_id = this.moneyAccount.id;
        },

        SelectAccount(index) 
        {
            this.account = this.accounts[this.accounts.findIndex((i) => i.id === index)];
            this.deposit.stakeholderAccount=this.account;
            console.log(this.account);
        },

        SelectPayment(index) 
        {
            this.moneyAccount =  this.moneyAccounts[  this.moneyAccounts.findIndex((i) => i.id === index)  ];
            this.currency = this.moneyAccount.code;
            this.deposit.currency_id = this.moneyAccount.currency_id;
            this.deposit.account_id = this.moneyAccount.id;
            this.deposit.moneyAccount=this.moneyAccount;
            console.log(this.moneyAccount);
        },

        //----------------------------------------------------- Add Payment to Purchase -------------------------------\\
        New_Deposit() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            this.reset_deposit_form();
            this.EditPaiementMode = false;
            // added
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Deposite_Withdraw");
            }, 500);
        },
        reset_deposit_form() {
            this.deposit = {
                amount: "",
                people_id: "",
                provider_id: "",
                account_id: "",
                customer_account_id: "",
                type: "deposit",
                currency_id: "",
                debit_or_credit: "",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            };
        },
        //---------------------------------------- Create Payment --------------------------------------\\
        Creaet_Deposit() {
            this.paymentProcessing = true;
            console.log(this.deposit.debit_or_credit);

            // Simplify setting the type based on the debit_or_credit value
            this.deposit.type =
                this.deposit.debit_or_credit.value === "PayMoney"
                    ? "PaymentSent"
                    : "PaymentReceived";

            // Create the payload with the value of debit_or_credit only
            const payload = {
                ...this.deposit,
                debit_or_credit: this.deposit.debit_or_credit.value,
                moneyAccount:this.deposit.moneyAccount,
                stakeholderAccount:this.deposit.stakeholderAccount,
            };

            NProgress.start();
            NProgress.set(0.1);

            axios
                .post("peopleStatements", payload)
                .then((response) => {
                    this.paymentProcessing = false;
                    this.$bvModal.hide("Deposite_Withdraw");
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleDeposit"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.paymentProcessing = false;
                    NProgress.done();
                });
                NProgress.done();
        },
        //------ Validate Form Submit_Depsit
        Submit_Depsit() {
            this.$refs.Deposite_Withdraw.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.Creaet_Deposit();
                }
            });
        },
        //---------- keyup paid Amount

        Verified_DepositAmount() {
            if (isNaN(this.deposit.amount)) {
                this.deposit.amount = 0;
            }
        },
        //------------- Submit Validation Create & Edit Customer
        Submit_Expense() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.$refs.Create_Expense.validate().then((success) => {
                if (!success) {
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Expense();
                }
            });
        },
        //---------------------------------------- Create new Customer -------------------------------\\
        Create_Expense() {
            this.SubmitProcessing = true;
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("expenses", {
                    expense: this.expense,
                    account: this.account,
                })
                .then((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.SubmitProcessing = false;
                    this.$bvModal.hide("New_Expense");

                    this.makeToast(
                        "success",
                        this.$t("Successfully_Created"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },
        //------------------------------ New Model (create Customer) -------------------------------\\
        New_Expense() {
            // this.reset_form_expense();
            this.$bvModal.show("New_Expense");
        },
        //-------------------------------- reset Form -------------------------------\\
        reset_form_expense() {
            this.expense = {
                warehouse_id: "",
                category_id: "",
                details: "",
                amount: "",
            };
        },

      

        logoutUser() {
            this.$store.dispatch("logout");
        },

        SetLocal(locale) {
            this.$i18n.locale = locale;
            this.$store.dispatch("language/setLanguage", locale);
            Fire.$emit("ChangeLanguage");
        },

        handleFullScreen() {
            Util.toggleFullScreen();
        },
        logoutUser() {
            this.logout();
        },

        closeMegaMenu() {
            this.isMegaMenuOpen = false;
        },
        toggleMegaMenu() {
            this.isMegaMenuOpen = !this.isMegaMenuOpen;
        },
        toggleSearch() {
            this.isSearchOpen = !this.isSearchOpen;
        },

        sideBarToggle(el) {
            if (
                this.getSideBarToggleProperties.isSideNavOpen &&
                this.getSideBarToggleProperties.isSecondarySideNavOpen &&
                isMobile
            ) {
                this.changeSidebarProperties();
                this.changeSecondarySidebarProperties();
            } else if (
                this.getSideBarToggleProperties.isSideNavOpen &&
                this.getSideBarToggleProperties.isSecondarySideNavOpen
            ) {
                this.changeSecondarySidebarProperties();
            } else if (this.getSideBarToggleProperties.isSideNavOpen) {
                this.changeSidebarProperties();
            } else if (
                !this.getSideBarToggleProperties.isSideNavOpen &&
                !this.getSideBarToggleProperties.isSecondarySideNavOpen &&
                !this.getSideBarToggleProperties.isActiveSecondarySideNav
            ) {
                this.changeSidebarProperties();
            } else if (
                !this.getSideBarToggleProperties.isSideNavOpen &&
                !this.getSideBarToggleProperties.isSecondarySideNavOpen
            ) {
                this.changeSidebarProperties();
                this.changeSecondarySidebarProperties();
            }
        },
        //------ Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        handleChange() {
            this.changeCurrentCurrency();
        },
        changeCurrentCurrency() {
            axios
                .post("changeCurrentCurrency ", {
                    currentCurrency: this.selectedCurrency,
                })
                .then((response) => {
                    this.getCurrency();
                    this.makeToast(
                        "success",
                        this.$t("Success"),
                        this.$t("Currency_changed")
                    );
                    window.location.reload();
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },
        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Customer(value) {
            this.Get_Account();
            this.deposit.provider_id = this.deposit.people_id;

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },
        //------------------------------ Show Reports -------------------------\\

        Get_Account() {
            axios
                .get("specificPeopleAccounts/" + this.deposit.people_id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.customerAccounts = response.data.data;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },
        FetchExpense() {
            axios
                .get("expenses/create")
                .then((response) => {
                    console.log(response.data , 'expense create');
                    this.currency = response.data.currency;
                    this.moneyAccounts = response.data.money_accounts;
                    // this.currencies = response.data.currencies;
                    this.expense_Category = response.data.Expenses_category;
                    this.warehouses = response.data.warehouses;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
        FetchPeople() {
            axios
                .get("allPeople")
                .then((response) => {
                    console.log(response.data);
                    this.clients = response.data;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },


        // money transfer start here
 //------------- Submit Validation Create & Edit Currency
 Submit_MoneyTransfer() {
            this.$refs.create_money_transfer.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                        this.Create_moneyTransfer();
                   
                }
            });
        },


        Create_moneyTransfer() {
            this.SubmitProcessing = true;
            axios
                .post("moneyTransfers", {
                    fromAccount: this.fromAccount,
                    toAccount: this.accountTwo,
                    notes: this.notes,
                    date: this.date,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_MoneyTransfer");

                    this.makeToast(
                        "success",
                        this.$t("Create Money Transfer"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.SubmitProcessing = false;

                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        handleChangefromAccount(account) {
            const MoneyAccountId = account;
            let newAccount = this.moneyAccounts.filter(
                (account) => account.id === MoneyAccountId
            );
            this.fromAccount.currency = newAccount[0].currency;
            this.fromAccount.rate = newAccount[0].rate;
            console.log(this.fromAccount , 'fromAccount' , this.moneyAccounts);
        },

        handleChangeAccountTwo(account) {
            const MoneyAccountId = account;
            let newAccount = this.moneyAccounts.filter(
                (account) => account.id === MoneyAccountId
            );
            this.accountTwo.currency = newAccount[0].currency;
            this.accountTwo.rate = newAccount[0].rate;
            console.log(this.actountTwo, 'toAccount');
        },

        transferAmount(amount, sourceCurrencyRate, destinationCurrencyRate) {
            console.log(amount, sourceCurrencyRate, destinationCurrencyRate);
            // If source and destination currencies are the same or both rates are 1
            if (
                sourceCurrencyRate === destinationCurrencyRate ||
                (sourceCurrencyRate === 1 && destinationCurrencyRate === 1)
            ) {
                this.accountTwo.amount = amount;
            } // If source currency is base currency but destination currency isn't

            if (sourceCurrencyRate === 1) {
                this.accountTwo.amount = amount * destinationCurrencyRate;
            } // If destination currency is base currency but source currency isn't

            if (destinationCurrencyRate === 1) {
                this.accountTwo.amount = amount / sourceCurrencyRate;
            } // If source and destination currencies are different

            const amountInBase = amount / sourceCurrencyRate;
            this.accountTwo.amount = amountInBase * destinationCurrencyRate;
        },

        New_MoneyTransfer() {
            this.reset_Form_money();
            this.editmode = false;
            this.$bvModal.show("New_MoneyTransfer");
        },

        reset_Form_money() {
            (this.fromAccount = {
                id: "",
                amount: "",
                currency: "",
            }),
                (this.accountTwo = {
                    id: "",
                    amount: "",
                    currency: "",
                }),
                (this.notes = ""),
                (this.date = new Date().toISOString().slice(0, 10));
        },
        // money transfer end here

        Get_MoneyAccount(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    // "money_accounts")
                    "money_accounts"
                )
                .then((response) => {
                    console.log(response.data.money_accounts);
                    this.moneyAccounts = response.data.money_accounts;
                    this.currencies = response.data.currencies;
                    let filteredCurrency = response.data.currencies.filter(
                        (item) => item.current_currency == true
                    )[0];

                    this.selectedCurrency.label = filteredCurrency.name;
                    this.selectedCurrency.value = filteredCurrency.id;

                    // console.log(this.moneyAccounts);
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

          // ------------------------get currency start here----------------------------------------
        //   getCurrency() {
        //     axios
        //         .get("getCurrency")
        //         .then((response) => {
        //             this.currencies = response.data.currencies;
        //             let filteredCurrency = response.data.currencies.filter(
        //                 (item) => item.current_currency == true
        //             )[0];

        //             this.selectedCurrency.label = filteredCurrency.name;
        //             this.selectedCurrency.value = filteredCurrency.id;

        //             // console.log(this.selectedCurrency);
        //         })
        //         .catch((error) => {
        //             this.makeToast(
        //                 "danger",
        //                 this.$t("InvalidData"),
        //                 this.$t("Failed")
        //             );
        //         });
        // },
    },
    created: function () {
        // Fire.$on("Creaet_Deposit", () => {
        //     setTimeout(() => {
        //         NProgress.done();
        //         this.$bvModal.hide("Deposite_Withdraw");
        //     }, 800);
        // });
        Fire.$on("Event_MoneyTransfer", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_MoneyTransfer");
            }, 500);
        });

        // this.getCurrency();
        this.FetchExpense();
        this.FetchPeople();
        this.Get_MoneyAccount();
    },
};
</script>
