<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('group')" :folder="$t('People')" />

            <div class="mr-5">
                <a href="https://youtu.be/6INN7HVZqKY" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>

        <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

        <div v-else>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="serverParams.totalRows"
                :rows="groups"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :select-options="{
                    enabled: true,
                    clearSelectionText: '',
                }"
                @on-selected-rows-change="selectionChanged"
                :search-options="{ enabled: true, placeholder: $t('Search_this_table'), }"
                :pagination-options="{
                    enabled: true,
                    mode: 'records',
                    nextLabel: 'next',
                    prevLabel: 'prev',
                }"
                styleClass="table-hover tableOne vgt-table">
                <div slot="selected-row-actions">
                    <button class="btn btn-danger" @click="delete_by_selected()" 
                    v-if=" currentUserPermissions && currentUserPermissions.includes( 'delete_group')" > {{ $t("Del") }} </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="createGroup()"
                        size="sm"
                        variant="btn btn-primary btn-icon m-1"
                        v-if="currentUserPermissions && currentUserPermissions.includes('add_group')"
                    > <i class="i-Add"></i> {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a @click="Update_Group(props.row)"
                            v-if="currentUserPermissions && currentUserPermissions.includes('edit_group')" 
                            title="Edit"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                        > <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a v-if=" currentUserPermissions && currentUserPermissions.includes( 'delete_group')"
                            @click="Remove_Group(props.row.id)"
                            v-b-tooltip.hover
                            title="Delete"
                            class="cursor-pointer" >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>
            </vue-good-table>
        </div>

        <!-- Add & Edit Group -->
        <GroupForm
            :group="group"
            :editmode="editmode"
            @submit="handleGroupSubmit"
        />
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import GroupForm from "./GroupForm.vue";

export default {
    metaInfo: {
        title: "Users",
    },
    components: {
        GroupForm,
    },
    data() {
        return {
            columns: [
                {
                    label: this.$t("name"),
                    field: "name",
                    sortable: true,
                },
                {
                    label: this.$t("Actions"),
                    field: "actions",
                    width: "100px",
                },
            ],
            editmode: false,
            group: {
                name: "",
            },
            selectedIds: [],
        };
    },

    computed: {
        ...mapGetters("groups", ["groups", "isLoading", "serverParams"]),
        ...mapGetters(["currentUserPermissions"]),
    },

    methods: {
        ...mapActions("groups", ["fetchGroups", "addGroup", "editGroup", "deleteGroup", "updateServerParams","deleteGroupBySelection"]),

        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        createGroup() {
            this.editmode = false;
            this.group = { name: "" };
            this.$bvModal.show("groupFormModel");
        },

        Update_Group(updatedGroup) {
            this.editmode = true;
            this.group = { ...updatedGroup };
            this.$bvModal.show("groupFormModel");
        },

        async handleGroupSubmit({ id, name, editmode }) {
            try {
                if (editmode) {
                    await this.editGroup({ id, name });
                    this.makeToast("success", this.$t("Group Updated Successfull"),this.$t("Success"));
                } else {
                    await this.addGroup({ name });
                    this.makeToast("success", this.$t("Group Addedd Successfull"),this.$t("Success"));
                }
                this.$bvModal.hide("groupFormModel");
            } catch (error) {
                console.error("Error handling group submission:", error);
                this.makeToast("danger", this.$t("Please_fill_the_form_correctly"), this.$t("Failed"));
            }
        },

        Remove_Group(id) {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                    
                    this.deleteGroup(id).then(() => {
                            
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.GroupDeleted"));
                            this.fetchGroups();
                        })
                        .catch(() => {
                            
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Group already linked with other operation");
                        });
                }
            });
        },

        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateServerParams({ page: currentPage });
                this.fetchGroups();
            }
        },

        onPerPageChange({ currentPerPage }) {
            if (this.serverParams.perPage !== currentPerPage) {
                this.updateServerParams({ perPage: currentPerPage, page: 1 });
                this.fetchGroups();
            }
        },

        onSearch(value) {
            this.updateServerParams({ search: value.searchTerm });
            this.fetchGroups();
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //---- Delete groups by selection
        delete_by_selected() {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                   
                    this.deleteGroupBySelection(this.selectedIds).then(() => {
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.GroupDeleted"));
                            this.fetchGroups();
                        })
                        .catch(() => {
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Group already linked with other operation");
                        });
                }
            });
        },
    },

    created() {
        this.fetchGroups();
    },
};
</script>
