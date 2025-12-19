import Vue from "vue";
import Vuex from "vuex";
import axios from "axios";
import store from "../../store/index.js";
import { i18n } from "../../plugins/i18n";
import * as CONSTANTS from './../constants.js';
Vue.use(Vuex);


const state = {
    isAuthenticated: false,
    Permissions: null,
    user: {},
    setting : {},
    groups : [],
    currencies: [],
    moneyAccounts : [],
    loading: false,
    error: null,
    notifs: 0,
    expiry: 0,
    is_unique_product_identifier_set: 0,
    is_shasi_set: 0,
    is_expiry_sat: 0,
    transferNotification: 0,
    Default_Language: "en",
    dateFormat: CONSTANTS.GREGORIAN, // Default date format
    invoiceSettings: {},
    warehouses: [],
    products: [],
};

const getters = {
    isAuthenticated: (state) => state.isAuthenticated,
    dateFormat: (state) => state.dateFormat,
    currentUser: (state) => state.user,
    currentUserPermissions: (state) => state.Permissions,
    loading: (state) => state.loading,
    notifs_alert: (state) => state.notifs,
    expiry_alert: (state) => state.expiry,
    expiry_sat: (state) => state.is_expiry_sat,
    transferNotification: (state) => state.transferNotification,
    is_unique_product_identifier_set: (state) => state.is_unique_product_identifier_set,
    DefaultLanguage: (state) => state.Default_Language,
    error: (state) => state.error,
    setting : (state) => state.setting,
    groups : (state) => state.groups,
    currencies : (state) => state.currencies,
    moneyAccounts : (state) => state.moneyAccounts,
    invoiceSettings: (state) => state.invoiceSettings,
    warehouses: (state) => state.warehouses,
    products: (state) => state.products,
};

const mutations = {

    setSetting(state,date){
        state.setting = date;
    },
    setGroups(state,groups){
        state.groups = groups;
    },
    setCurrencies(state , currencies)
    {
        state.currencies = currencies;
    },
    setMoneyAccounts(state, moneyAccounts){
        state.moneyAccounts = moneyAccounts;
    },

    setLoading(state, data) {
        state.loading = data;
        state.error = null;
    },
    setError(state, data) {
        state.error = data;
        state.loggedInUser = null;
        state.loading = false;
    },
    clearError(state) {
        state.error = null;
    },

    setPermissions(state, Permissions) {
        state.Permissions = Permissions;
    },

    setDateFormat(state, format) {
        state.dateFormat = format;
    },

    setUser(state, user) {
        state.user = user;
    },

    SetDefaultLanguage(state, Language) {
        i18n.locale = Language;
        store.dispatch("language/setLanguage", Language);
        state.Default_Language = Language;
    },

    Notifs_alert(state, notifs) {
        state.notifs = notifs;
    },
    Expiry_alert(state, expiry) {
        state.expiry = expiry;
    },
    TransferNotification(state, transferNotification) {
        state.transferNotification = transferNotification;
    },
    Expiry_sat(state, is_expiry_sat) {
        state.is_expiry_sat = is_expiry_sat;
    },
    is_unique_product_identifier_set(state, is_unique_product_identifier_set) {
        state.is_unique_product_identifier_set = is_unique_product_identifier_set;
    },
    Shasi_set(state, is_shasi_set) {
        state.is_shasi_set = is_shasi_set;
    },

    setInvoiceSettings(state, invoiceSettings) {
        state.invoiceSettings = invoiceSettings;
    },
    setWarehouses(state, warehouses) {
        state.warehouses = warehouses;
    },
    setProducts(state, products){
        state.products = products;
    },


    logout(state) {
        state.user = null;
        state.Permissions = null;
        state.loggedInUser = null;
        state.loading = false;
        state.error = null;
    },
};

const actions = {
    async refreshUserPermissions(context) {
        await axios.get("get_user_auth").then((userAuth) => {
                
            console.log(userAuth.data);

                let Permissions = userAuth.data.permissions;
                let dateFormat = userAuth.data.dateFormat;
                let user = userAuth.data.user;
                let is_unique_product_identifier_set = userAuth.data.is_unique_product_identifier_set;
                let is_expiry_sat = userAuth.data.is_expiry_sat;
                let notifs = userAuth.data.notifs;
                let expiry = userAuth.data.count_soon_expire_products;
                let transferNotification = userAuth.data.count_transfers;
                let default_language = userAuth.data.user.default_language;


                
                context.commit("setSetting",userAuth.data.setting);
                context.commit("setGroups",userAuth.data.groups);
                context.commit("setCurrencies",userAuth.data.currencies);
                context.commit("setMoneyAccounts",userAuth.data.moneyAccounts);
                context.commit("setWarehouses",userAuth.data.warehouses);
                context.commit("setInvoiceSettings", userAuth.data.invoiceSettings);

                context.commit("setPermissions", Permissions);
                context.commit("setDateFormat", dateFormat);
                context.commit("setUser", user);
                context.commit("Notifs_alert", notifs);
                context.commit("Expiry_alert", expiry);
                context.commit("is_unique_product_identifier_set", is_unique_product_identifier_set);
                context.commit("Expiry_sat", is_expiry_sat);
                context.commit("TransferNotification", transferNotification);
                context.commit("SetDefaultLanguage", default_language);
                context.commit("setProducts",userAuth.data.products);
                
            })
            .catch(() => {
                context.commit("setPermissions", null);
                context.commit("setallmodules", null);
                context.commit("setUser", null);
                context.commit("Notifs_alert", null);
                context.commit("Expiry_alert", null);
                context.commit("is_unique_product_identifier_set", null);
   
                context.commit("Expiry_sat", null);
                context.commit("TransferNotification", null);
                context.commit("SetDefaultLanguage", "en");
            });
    },

    logout({ commit }) {
        axios({ method: "post", url: "/logout", baseURL: "" }).then(
            (userData) => {
                window.location.href = "/login";
            }
        );
    },
};

export default {
    state,
    getters,
    actions,
    mutations,
};
