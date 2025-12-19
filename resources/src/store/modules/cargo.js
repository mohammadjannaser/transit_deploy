import axios from "axios";
import NProgress from "nprogress";
import Vue from "vue";
import Vuex from "vuex";


Vue.use(Vuex);

const state = {
    cargos: [],
    suppliers: [],
    units : [],
    total_items: null,
    total_received: null,
    total_pending: null,
    people_cargos: [],

    cargo: {
        id : "",
        supplier_id: "",
        cargo_id: "",
        send_date: "",
        builti_number: "",
        qty: "",
        unit_id: "",
        description: "",
        received_date: "",
        status: "",
    },

    serverParams: {
        columnFilters: {},
        sort: {
            field: "id",
            type: "desc",
        },
        page: 1,
        perPage: 10,
        search: "",
        totalRows: 0,
    },
    isLoading: true,
};

const getters = {
    cargos: (state) => state.cargos,
    cargo: (state) => state.cargo,
    suppliers: (state) => state.suppliers,
    units: (state) => state.units,
    people_cargos: (state) => state.people_cargos,
    totalRows: (state) => state.serverParams.totalRows,
    serverParams: (state) => state.serverParams,
    isLoading: (state) => state.isLoading,
    total_items : (state) => state.total_items,
    total_received : (state) => state.total_received,
    total_pending : (state) => state.total_pending,
};

const pickCargoPayload = (raw) => {
  const src = raw && raw.cargo ? raw.cargo : raw;
  
  return {
    send_date: src.send_date ?? null,
    supplier_id: src.supplier_id ?? null,
    cargo_id: src.cargo_id ?? null,
    builti_number: src.builti_number ?? null,
    quantity: src.quantity ?? null,
    unit_id: src.unit_id ?? null,
    status: src.status ?? "pending",
    received_date: src.received_date ?? null,
    description: src.description ?? null,
    user_id: src.user_id ?? null,
  };
};



const actions = {
    async fetchCargos({ commit, state }) {
       
        NProgress.start();
        NProgress.set(0.1);

        try {
            const response = await axios.get(`cargo?paginate=1&page=${state.serverParams.page}&
                search=${state.serverParams.search}
                &per_page=${state.serverParams.perPage}
                &send_date=${state.serverParams.columnFilters.send_date ?? ""}
                &received_date=${state.serverParams.columnFilters.received_date ?? ""}
                &supplier_id=${state.serverParams.columnFilters.supplier_id ?? ""}
                &cargo_id=${state.serverParams.columnFilters.cargo_id ?? ""}
                &status=${state.serverParams.columnFilters.status ?? ""}
                
                `);


            console.log(response.data);
            commit("SET_SUPPLIERS", response.data.suppliers);
            commit("SET_UNITS", response.data.units);
            commit("SET_PEOPLE_CARGOS", response.data.people_cargos);
            commit("SET_CARGOS", response.data.data);

            commit("SET_TOTAL_ITEMS", response.data.total_items);
            commit("SET_TOTAL_RECEIVED", response.data.total_received);
            commit("SET_TOTAL_PENDING", response.data.total_pending);

            commit("SET_TOTAL_ROWS", response.data.meta.total);

        } catch (error) {
            console.error("Error fetching groups:", error);
        } finally {
            NProgress.done();
            commit("SET_LOADING", false);
        }
    },

    async addCargo({ dispatch }, cargo) {

        try {
            NProgress.start();
            NProgress.set(0.1);
       
            const payload = pickCargoPayload(cargo);
         
            await axios.post("cargo", cargo);
            dispatch("fetchCargos");
            return Promise.resolve();
        } catch (error) {
            console.error("Error adding cargo:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async editCargo({ dispatch }, cargo) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            console.log("Editing cargo:", cargo);
            await axios.put(`cargo/${cargo.id}`, cargo);
            dispatch("fetchCargos");
            return Promise.resolve();
        } catch (error) {
            console.error("Error editing cargo:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async deleteCargo({ dispatch }, cargoId) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.delete(`cargo/${cargoId}`);
            dispatch("fetchCargos");

        } catch (error) {
            console.error("Error deleting cargo:", error);
        } finally {
            NProgress.done();
        }

    },

    async deleteCargoBySelection({ dispatch }, cargoIds) {
        try {
            await axios.post("cargo/delete_by_selection", { selectedIds: cargoIds});
            dispatch("fetchCargos");
            return Promise.resolve();
        } catch (error) {
            console.error("Error deleting cargo:", error);
        } finally {
            NProgress.done();
        }
    },

    updateServerParams({ commit }, newParams) {
        commit("UPDATE_SERVER_PARAMS", newParams);
    },


};

const mutations = {

    SET_TOTAL_ITEMS(state, total_items) {
        state.total_items = total_items;
    },
    SET_TOTAL_RECEIVED(state, total_received) {
        state.total_received = total_received;
    },
    SET_TOTAL_PENDING(state, total_pending) {
        state.total_pending = total_pending;
    },

    SET_CARGOS(state, cargos) {
        state.cargos = cargos;
    },
    SET_SUPPLIERS(state, suppliers) {
        state.suppliers = suppliers;
    },
    SET_UNITS(state, units) {
        state.units = units;
    },
    SET_PEOPLE_CARGOS(state, people_cargos) {
        state.people_cargos = people_cargos;
    },
    SET_CARGO(state, cargo) {
        state.cargo = cargo;
    },

    SET_TOTAL_ROWS(state, totalRows) {
        state.serverParams.totalRows = totalRows;
    },
    SET_LOADING(state, isLoading) {
        state.isLoading = isLoading;
    },
    UPDATE_SERVER_PARAMS(state, newParams) {
        state.serverParams = { ...state.serverParams, ...newParams };
    },
};

export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations,
};