import axios from "axios";
import NProgress from "nprogress";
import Vue from "vue";
import Vuex from "vuex";


Vue.use(Vuex);

const state = {
    groups: [],
    group: {
        id : "",
        name: "",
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
    groups: (state) => state.groups,
    group: (state) => state.group,
    serverParams: (state) => state.serverParams,
    isLoading: (state) => state.isLoading,
};

const actions = {
    async fetchGroups({ commit, state }) {
       
        NProgress.start();
        NProgress.set(0.1);

        try {
            const response = await axios.get(`group?paginate=1&page=${state.serverParams.page}&search=${state.serverParams.search}&per_page=${state.serverParams.perPage}`
            );
            commit("SET_GROUPS", response.data.data);
            commit("SET_TOTAL_ROWS", response.data.meta.total);
        } catch (error) {
            console.error("Error fetching groups:", error);
        } finally {
            NProgress.done();
            commit("SET_LOADING", false);
        }
    },

    async addGroup({ dispatch }, group) {

        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.post("group", group);
            dispatch("fetchGroups");
        } catch (error) {
            console.error("Error adding group:", error);
        }
        finally {
            NProgress.done();
        }
    },

    async editGroup({ dispatch }, group) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.put(`group/${group.id}`, group);
            dispatch("fetchGroups");
            return Promise.resolve();
        } catch (error) {
            console.error("Error editing group:", error);
            return Promise.reject(error);
        } finally {
            NProgress.done();
        }
    },

    async deleteGroup({ dispatch }, groupId) {
        try {
            NProgress.start();
            NProgress.set(0.1);
            await axios.delete(`group/${groupId}`);
            dispatch("fetchGroups");

        } catch (error) {
            console.error("Error deleting group:", error);
        } finally {
            NProgress.done();
        }

    },

    async deleteGroupBySelection({ dispatch }, groupIds) {
        try {
            await axios.post("group/delete_by_selection", { selectedIds: groupIds})
            dispatch("fetchGroups");
            return Promise.resolve();
        } catch (error) {
            console.error("Error deleting group:", error);
        } finally {
            NProgress.done();
        }
    },

    updateServerParams({ commit }, newParams) {
        commit("UPDATE_SERVER_PARAMS", newParams);
    },


};

const mutations = {
    SET_GROUPS(state, groups) {
        state.groups = groups;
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