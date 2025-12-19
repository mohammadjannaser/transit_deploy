<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('Expense_Lists')" :folder="$t('CashFlow')" />

<div class="mr-5">
                <a href="https://youtu.be/TsbEmVuw4wo" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-else>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="rows"
                :group-options="{
                    enabled: true,
                    headerPosition: 'bottom', // or 'top'
                }"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    enabled: true,
                    placeholder: $t('Search_this_table'),
                }"
                :select-options="{
                    enabled: true,
                    clearSelectionText: '',
                }"
                @on-selected-rows-change="selectionChanged"
                :pagination-options="{
                    enabled: true,
                    mode: 'records',
                    nextLabel: 'next',
                    prevLabel: 'prev',
                }"
                styleClass="tableOne table-hover vgt-table"
            >
                <div slot="selected-row-actions">
                    <button
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        variant="outline-info ripple m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
                    <b-button
                        @click="expensePDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="expenses"
                        :columns="columns"
                        :file-name="'Expenses'"
                        :file-type="'xlsx'"
                        :sheet-name="'Expenses'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('expense_add')
                        "
                        to="/app/Expense/store"
                    >
                        <span class="ul-btn__icon">
                            <i class="i-Add"></i>
                        </span>
                        <span class="ul-btn__text ml-1">{{ $t("Add") }}</span>
                    </router-link>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a  @click="Print_Statement(props.row)" style="cursor: pointer;"
                            title="Print"
                            v-b-tooltip.hover >
                            <i class="i-Printer text-25 text-info"></i>
                        </a>
                        
                        <router-link
                            v-if="
                                currentUserPermissions &&
                                currentUserPermissions.includes('expense_edit')
                            "
                            title="Edit"
                            v-b-tooltip.hover
                            :to="'/app/Expense/edit/' + props.row.id"
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </router-link>
                        <a
                            title="Delete"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                            v-if="
                                currentUserPermissions &&
                                currentUserPermissions.includes(
                                    'expense_delete'
                                )
                            "
                            @click="Remove_Expense(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>

                <template slot="table-footer">
                    <tr>
                        <td colspan="3" class="text-right font-weight-bold">
                            {{ $t("Total") }}
                        </td>
                        <td class="text-left font-weight-bold">
                            {{ this.total_expenses }}
                        </td>
                    </tr>
                </template>

            </vue-good-table>
        </div>

        <!-- Multiple Filters -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="Filter_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="Filter_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Reference  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Reference')">
                            <b-form-input
                                label="Reference"
                                :placeholder="$t('Reference')"
                                v-model="Filter_Ref"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- warehouse  -->
                    <b-col md="12">
                        <b-form-group :label="$t('warehouse')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                v-model="Filter_warehouse"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Expense_Category  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Expense_Category')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Category')"
                                v-model="Filter_category"
                                :options="
                                    expense_Category.map(
                                        (expense_Category) => ({
                                            label: expense_Category.name,
                                            value: expense_Category.id,
                                        })
                                    )
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Expenses(serverParams.page)"
                            variant="primary m-1"
                            size="sm"
                            block
                        >
                            <i class="i-Filter-2"></i>
                            {{ $t("Filter") }}
                        </b-button>
                    </b-col>
                    <b-col md="6" sm="12">
                        <b-button
                            @click="Reset_Filter()"
                            variant="danger m-1"
                            size="sm"
                            block
                        >
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>

        <!-- Print Expense Bill -->

        <ExpenseBill
            :expense="printExpense"
            @print-pos="print_pos"
        />

    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import "jspdf-autotable";
import ExpenseBill from "../people/ExpenseBill.vue";
import { generatePDF } from "../../../../utils/pdfGenerator.js";
import * as CONSTANTS from './../../../../store/constants.js';

export default {
    components : {
        ExpenseBill,
    },

    metaInfo: {
        title: "Expense",
    },
    data() {
        return {
            isLoading: true,
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            totalRows: "",

        
            rows : [
                {
                    formatedDate : this.$t("Total"),
                    children: [],
                }
            ],
            total_expenses : "",
            
            search: "",
            limit: "10",
            Filter_date: "",
            Filter_Ref: "",
            Filter_warehouse: "",
            Filter_category: "",
            expenses: [],
            warehouses: [],
            expense_Category: [],
            printExpense: {},
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
                {
                    label: this.$t("date"),
                    field: "formatedDate",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Categorie"),
                    field: "category_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                
                {
                    label: this.$t("Amount"),
                    field: "amount_with_code",
                    headerField: this.totalExpenses,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                
                {
                    label: this.$t("Details"),
                    field: "details",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    html: true,
                    tdClass: "text-right",
                    thClass: "text-right",
                    sortable: false,
                },
            ];
        },

        headerTitles() {
            return [
                { [this.$t("Total")]: this.total_expenses }
              
            ];
        },
    },

    methods: {

        totalExpenses(rowObj) {
            return this.total_expenses;
        },

   
        expensePDF() {

            generatePDF({
                columns: this.columns,
                rows: this.expenses,    
                vm : this,
                title : this.$t("Expense_Lists"),
                headerTitles : this.headerTitles,
            });
        },

        print_pos() {
            console.log('called print pos');
            const invoiceElement = document.getElementById("payment_bill_modal_content");

            if (!invoiceElement) {
                console.error("Element with ID 'payment_bill_modal_content' not found. Ensure the modal is open.");
                return;
            }

            const divContents = invoiceElement.innerHTML;
            const a = window.open("", "", "height=500, width=500");
            a.document.write('<link rel="stylesheet" href="/css/payment_invoice.css"><html>');
            a.document.write("<body>");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },

        Print_Statement(expense)
        {
            this.printExpense = expense;
            setTimeout(() => { this.$bvModal.show("payment_bill_modal");}, 500);
            setTimeout(() => this.print_pos(), 1000);
        },

        //------ update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Expenses(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Expenses(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //------ Event Sort Change
        onSortChange(params) {
            let field = "";
            if (params[0].field == "warehouse_name") {
                field = "warehouse_id";
            } else if (params[0].field == "category_name") {
                field = "expense_category_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Expenses(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Expenses(this.serverParams.page);
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_date = "";
            this.Filter_Ref = "";
            this.Filter_warehouse = "";
            this.Filter_category = "";
            this.Get_Expenses(this.serverParams.page);
        },

        // Simply replaces null values with strings=''
        setToStrings() {
            if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_category === null) {
                this.Filter_category = "";
            }
        },

        //------------------------------------------------ Get All Expense -------------------------------\\
        Get_Expenses(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "expenses?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&date=" +
                        this.Filter_date +
                        "&expense_category_id=" +
                        this.Filter_category +
                        "&SortField=" +
                        this.serverParams.sort.field +
                        "&SortType=" +
                        this.serverParams.sort.type +
                        "&search=" +
                        this.search +
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                    this.expenses = response.data.data;
                    
                    this.rows[0].children = response.data.data;

                    this.expense_Category = response.data.Expenses_category;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
                    this.total_expenses = response.data.total_expenses;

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

        //------------------------------- Remove Expense -------------------------\\

        Remove_Expense(id) {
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
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .delete("expenses/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Expense_Deleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Expense");
                        })
                        .catch(() => {
                            // Complete the animation of theprogress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },

        //---- Delete Expense by selection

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
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .post("expenses_delete_by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Expense_Deleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Expense");
                        })
                        .catch(() => {
                            // Complete the animation of theprogress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
    },

    //----------------------------- Created function-------------------
    created: function () {
        this.Get_Expenses(1);

        Fire.$on("Delete_Expense", () => {
            setTimeout(() => {
                // Complete the animation of theprogress bar.
                NProgress.done();
                this.Get_Expenses(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
