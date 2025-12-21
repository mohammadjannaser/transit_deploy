import axios from "axios";
import NProgress from "nprogress";
import Vue from "vue";
import Vuex from "vuex";


Vue.use(Vuex);

const state = {
    transits: [],
    stations: [],
    journeyLogs: [],
    total_items: null,
    total_completed: null,
    total_pending: null,

    transit: {
        id : "",
        start_date: "",
        estimated_arrival_date: "",
        arrival_date: "",
        importer: "",
        exporter: "",
        serial_number: "",
        track_number: "",
        invoice_number: "",
        quantity: 1,
        description: "",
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
    transits: (state) => state.transits,
    transit: (state) => state.transit,
    totalRows: (state) => state.serverParams.totalRows,
    serverParams: (state) => state.serverParams,
    isLoading: (state) => state.isLoading,
    total_items : (state) => state.total_items,
    total_completed : (state) => state.total_completed,
    total_pending : (state) => state.total_pending,
    stations : (state) => state.stations,
    journeyLogs: (state) => state.journeyLogs,
};

const pickTransitPayload = (raw) => {
  const src = raw && raw.transit ? raw.transit : raw;

  return {
    start_date: src.start_date ?? null,
    estimated_arrival_date: src.estimated_arrival_date ?? null,
    arrival_date: src.arrival_date ?? null,
    importer : src.importer ?? null,
    exporter : src.exporter ?? null,
    serial_number: src.serial_number ?? null,
    track_number: src.track_number ?? null,
    invoice_number: src.invoice_number ?? null,
    quantity: src.quantity ?? 1,
    status: src.status ?? "pending",
    description: src.description ?? null,
    stations: src.stations ?? [],
  };
};



const actions = {
    async fetchTransits({ commit, state }) {
       
        NProgress.start();
        NProgress.set(0.1);

        try {
            const response = await axios.get(`transit?paginate=1&page=${state.serverParams.page}&
                search=${state.serverParams.search}
                &per_page=${state.serverParams.perPage}
                &start_date=${state.serverParams.columnFilters.start_date ?? ""}
                &arrival_date=${state.serverParams.columnFilters.arrival_date ?? ""}
                &status=${state.serverParams.columnFilters.status ?? ""}
                `);


            console.log(response.data);
        
            commit("SET_TRANSITS", response.data.data);
            commit("SET_TOTAL_ITEMS", response.data.total_items);
            commit("SET_TOTAL_COMPLETED", response.data.total_completed);
            commit("SET_TOTAL_PENDING", response.data.total_pending);
            commit("SET_TOTAL_ROWS", response.data.meta.total);
            commit("SET_STATIONS", response.data.stations);

        } catch (error) {
            console.error("Error fetching transits:", error);
        } finally {
            NProgress.done();
            commit("SET_LOADING", false);
        }
    },

    async addTransit({ dispatch }, transit) {

        try {
            NProgress.start();
            NProgress.set(0.1);
       
            await axios.post("transit", transit);
            dispatch("fetchTransits");
            return Promise.resolve();
        } catch (error) {
            console.error("Error adding transit:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async editTransit({ dispatch }, transit) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            console.log("Editing transit:", transit);
            await axios.put(`transit/${transit.id}`, transit);
            dispatch("fetchTransits");
            return Promise.resolve();
        } catch (error) {
            console.error("Error editing transit:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async deleteTransit({ dispatch }, transitId) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.delete(`transit/${transitId}`);
            dispatch("fetchTransits");

        } catch (error) {
            console.error("Error deleting transit:", error);
        } finally {
            NProgress.done();
        }
    },

    async fetchJourneyLogs({ commit, state }) {
       
        NProgress.start();
        NProgress.set(0.1);
        commit("SET_LOADING", true);

        try {
            const response = await axios.get(`journeyLog?paginate=1&page=${state.serverParams.page}&
                search=${state.serverParams.search}
                &per_page=${state.serverParams.perPage}
                &status=${state.serverParams.columnFilters.status ?? ""}
                &transit_id=${state.transit.id ?? ""}
                `);


            console.log(response.data);
        
            commit("SET_JOURNEY_LOGS", response.data.data);

        } catch (error) {
            console.error("Error fetching transits:", error);
        } finally {
            NProgress.done();
            commit("SET_LOADING", false);
        }
    },

    
    async addJourneyLog({ dispatch }, journeyLog) {

        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.post("journeyLog", journeyLog);
            dispatch("fetchJourneyLogs");
            return Promise.resolve();
        } catch (error) {
            console.error("Error adding transit:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async editJourneyLog({ dispatch }, journeyLog) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.put(`journeyLog/${journeyLog.id}`, journeyLog);
            dispatch("fetchJourneyLogs");
            return Promise.resolve();
        } catch (error) {
            console.error("Error editing journeyLog:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async deletejourneyLog({ commit }, id) {
        try {
            await axios.delete(`journeyLog/${id}`);
            commit("REMOVE_JOURNEY_LOG", id);
            return Promise.resolve();
        } catch (error) {
            return Promise.reject(error);
        }
    },

    async deleteTransitBySelection({ dispatch }, transitIds) {
        try {
            await axios.post("transit/delete_by_selection", { selectedIds: transitIds});
            dispatch("fetchTransits");
            return Promise.resolve();
        } catch (error) {
            console.error("Error deleting transit:", error);
        } finally {
            NProgress.done();
        }
    },


    // Add this action
    fetchTransitDetails: async (context, transitId) => {
        try {
            const response = await axios.get(`transit/${transitId}`);
            return response;
        } catch (error) {
            throw error;
        }
    },

    // Also add this action to fetch journey logs separately if needed
    fetchJourneyLogsForTransit: async (context, transitId) => {
        try {
            const response = await axios.get(`printTransit/${transitId}`);
            return response;
        } catch (error) {
            throw error;
        }
    },

    updateServerParams({ commit }, newParams) {
        commit("UPDATE_SERVER_PARAMS", newParams);
    },

    async setTransit({ commit }, transit) {
        commit("SET_TRANSIT", transit);
    },

    async clearJourneyLog({ commit }) {
        commit("SET_JOURNEY_LOGS", []);
    },



};

const mutations = {

    SET_TOTAL_ITEMS(state, total_items) {
        state.total_items = total_items;
    },
    SET_TOTAL_COMPLETED(state, total_completed) {
        state.total_completed = total_completed;
    },
    SET_TOTAL_PENDING(state, total_pending) {
        state.total_pending = total_pending;
    },

    SET_TRANSITS(state, transits) {
        state.transits = transits;
    },
    
    SET_JOURNEY_LOGS(state, journeyLogs) {
        state.journeyLogs = journeyLogs;
    },

    SET_TRANSIT(state, transit) {
        state.transit = transit;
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

    SET_STATIONS(state, stations) {
        state.stations = stations;
    },
    REMOVE_JOURNEY_LOG(state, id) {
        state.journeyLogs = state.journeyLogs.filter(
            log => log.id !== id
        );
    }
};

export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations,
};