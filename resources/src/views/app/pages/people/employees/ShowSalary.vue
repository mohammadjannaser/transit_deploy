<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Show_Salary')" :folder="$t('Employees')" />

<div class="mr-5">
                <a href="https://youtu.be/JCb0E-dN87s" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <b-col md="12" class="text-center" v-if="!isLoading">
            <date-range-picker
                v-model="dateRange"
                :startDate="startDate"
                :endDate="endDate"
                @update="Submit_filter_dateRange"
                :locale-data="locale"
            >
                <template v-slot:input="picker" style="min-width: 350px">
                    {{ picker.startDate.toJSON().slice(0, 10) }} -
                    {{ picker.endDate.toJSON().slice(0, 10) }}
                </template>
            </date-range-picker>
        </b-col>
        <b-card class="wrapper" v-if="!isLoading">
            <vue-good-table
                mode="remote"
                :columns="columns"
                :group-options="{
                    enabled: true,
                    headerPosition: 'bottom',
                }"
                :totalRows="totalRows"
                :rows="rows"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                :pagination-options="{
                    enabled: true,
                    mode: 'records',
                    nextLabel: 'next',
                    prevLabel: 'prev',
                }"
                styleClass="table-hover tableOne vgt-table"
            >
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="export_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="salaries"
                        :columns="ExcelColumns"
                        :file-name="'ShowSalary_report'"
                        :file-type="'xlsx'"
                        :sheet-name="'ShowSalary_report'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                </div>
                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a
                            title="PDF"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                            @click="
                                Download_PDF(props.row, props.row.employee.id)
                            "
                        >
                            <i class="i-File-Copy text-25 text-success"></i>
                        </a>
                        <a
                            @click="Edit_Salary(props.row)"
                            title="Edit"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a
                            title="Delete"
                            v-b-tooltip.hover
                            @click="Remove_Salary(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>
            </vue-good-table>
        </b-card>
        <!-- Salary up modal -->
        <validation-observer ref="update_salary">
            <b-modal hide-footer size="lg" id="New_Salary" :title="$t('Edit')">
                <b-form @submit.prevent="Submit_Salary">
                    <b-row>
                        <!-- date  -->
                        <b-col md="6">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        type="date"
                                        v-model="salary.date"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Type"
                                :rules="{ required: true }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Type') + ' ' + '*'"
                                >
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        @input="SelectType"
                                        v-model="salary.type"
                                        :options="[
                                            {
                                                label: 'Fix Salary',
                                                value: 'Fix Salary',
                                            },
                                            {
                                                label: 'Commission',
                                                value: 'Commission',
                                            },
                                        ]"
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col
                            lg="6"
                            md="6"
                            sm="12"
                            v-if="type == 'Commission'"
                        >
                            <validation-provider
                                name="Amount"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Amount')">
                                    <b-input-group
                                        :append="salary.currencyCode"
                                    >
                                        <b-form-input
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="salary.amount"
                                            @keyup="
                                                Verified_Amount(salary.amount)
                                            "
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Amount-feedback"
                                        ></b-form-input>
                                    </b-input-group>

                                    <b-form-invalid-feedback
                                        id="Amount-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col
                            lg="6"
                            md="6"
                            sm="12"
                            v-if="type == 'Commission'"
                        >
                            <validation-provider
                                name="Percentage"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Percentage')">
                                    <b-input-group>
                                        <b-form-input
                                            label="Percentage"
                                            :placeholder="$t('Percentage')"
                                            v-model.number="salary.percentage"
                                            @keyup="
                                                Verified_Amount(
                                                    salary.percentage
                                                )
                                            "
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Amount-feedback"
                                        ></b-form-input>
                                    </b-input-group>

                                    <b-form-invalid-feedback
                                        id="Amount-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Salary"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Salary')">
                                    <b-input-group
                                        :append="salary.currencyCode"
                                    >
                                        <b-form-input
                                            label="Salary"
                                            :placeholder="$t('Salary')"
                                            v-model.number="salary.salary"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Amount-feedback"
                                        ></b-form-input>
                                    </b-input-group>

                                    <b-form-invalid-feedback
                                        id="Amount-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="6">
                            <validation-provider
                                name="Payment choice"
                                :rules="{
                                    required: !EditPaiementMode ? true : false,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="
                                        $t('moneyAccount') +
                                        ' ( ' +
                                        (moneyAccount?.amount ?? 0) +
                                        ' )'
                                    "
                                >
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditPaiementMode ? true : false
                                        "
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        @input="SelectPayment"
                                        v-model="salary.money_account"
                                        :options="
                                            moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    >
                                    </v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Details -->
                        <b-col md="12" sm="12">
                            <validation-provider
                                name="Details"
                                :rules="{ required: false }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Details')"
                                >
                                    <textarea
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        v-model="salary.notes"
                                        rows="4"
                                        class="form-control"
                                        :placeholder="$t('Afewwords')"
                                    ></textarea>
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="SubmitProcessing"
                                >{{ $t("submit") }}</b-button
                            >
                            <div v-once class="typo__p" v-if="SubmitProcessing">
                                <div
                                    class="spinner sm spinner-primary mt-3"
                                ></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import moment from "moment";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../../BNAZANIN-normal.js";
import fontt from "./../../Calibri Regular-normal.js";
export default {
    metaInfo: {
        title: "Show Salary",
    },
    components: { DateRangePicker },

    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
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
            calculatSalary: "",

            currencies: [],
            search: "",
            Filter_Name: "",
            Filter_Date: "",
            limit: "10",
            salaries: [],
            Owners: [],
            moneyAccounts: [],
            editmode: false,
            type: "",
            employeeCurrency: {},
            employeeSalary: 0,

            currentCurrencyIndex: 0,
            salary: {
                id: "",
                employee: "",
                type: "",
                amount: "",
                net_salary: "",
                salary: "",
                money_account: "",
                notes: "",
                date: new Date().toISOString().slice(0, 10), // Default to today's date
                currency: "",
                currencyCode: "",
            },
            rows: [
                {
                    type: this.$t("Total"),

                    children: [],
                },
            ],
            total_salary: 0,
            total_amount: 0,
            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            locale: {
                //separator between the two ranges apply
                Label: "Apply",
                cancelLabel: "Cancel",
                weekLabel: "W",
                customRangeLabel: "Custom Range",
                daysOfWeek: moment.weekdaysMin(),
                //array of days - see moment documenations for details
                monthNames: moment.monthsShort(), //array of month names - see moment documenations for details
                firstDay: 1, //ISO first day of week - see moment documenations for details
            },
        };
    },
    computed: {
        columns() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Employee"),
                    field: "employee_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Salary"),
                    field: "net_salary",
                    headerField: this.sumSalary,

                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Percentage"),
                    field: "percentage",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    headerField: this.sumAmount,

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
        ExcelColumns() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Employee"),
                    field: "employee_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Salary"),
                    field: "net_salary",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Percentage"),
                    field: "percentage",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },
    },

    methods: {
        sumSalary() {
            return this.total_salary;
        },
        sumAmount() {
            return this.total_amount;
        },
        //----------------------------------- Export PDF ------------------------------\\
        export_PDF() {
            var self = this;
            const pdf = new jsPDF(
                this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                    ? { orientation: "portrait", lang: "fa", direction: "rtl" }
                    : { orientation: "portrait", lang: "en", direction: "ltr" }
            );

            // Add custom fonts to the VFS
            pdf.addFileToVFS("BNAZANIN-normal.ttf", font); // Ensure 'font' contains the base64 encoded font string
            pdf.addFont("BNAZANIN-normal.ttf", "BNAZANIN", "normal");

            pdf.addFileToVFS("Calibri Regular-normal.ttf", fontt);
            pdf.addFont(
                "Calibri Regular-normal.ttf",
                "Calibri Regular",
                "normal"
            );

            // Define columns
            let columns = [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Employee"),
                    field: "employee_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Salary"),
                    field: "net_salary",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Percentage"),
                    field: "percentage",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];

            // If the language is Persian, reverse the order of the columns
            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                columns.reverse();
            }

            // Function to detect if a string contains Persian characters
            const isPersian = (text) => /[\u0600-\u06FF]/.test(text);

            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                // For Persian (RTL)
                pdf.setFont("BNAZANIN", "normal");
                pdf.setFontSize(16); // Set desired font size for Persian
                pdf.text(
                    this.$t("Show_Salary"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("Show_Salary"), 5, 10, { align: "left" }); // Align text to the left and position above the table
            }
            // Generate the table with the custom fonts and direction based on the language
            pdf.autoTable({
                head: [
                    columns.map((col) => {
                        const headerContent = this.$t(col.label);
                        let headerFont = "Calibri";

                        if (isPersian(headerContent)) {
                            headerFont = "BNAZANIN";
                        }

                        return {
                            content: headerContent,
                            styles: {
                                font: headerFont,
                                fontStyle: "bold", // Apply bold style
                                halign:
                                    this.$i18n.locale === "fa" ||
                                    this.$i18n.locale === "pa"
                                        ? "right"
                                        : "left", // Align based on language
                                fillColor: [255, 87, 34], // Orange background for headers
                                textColor: [255, 255, 255], // Black text color
                            },
                        };
                    }),
                ],
                body: self.salaries.map((row) =>
                    columns.map((col) => {
                        let content = row[col.field];
                        let font = "Calibri";

                        if (isPersian(content)) {
                            font = "BNAZANIN";
                        }

                        return {
                            content: content,
                            styles: {
                                font,
                                halign: isPersian(content) ? "right" : "left", // Align based on language
                            },
                        };
                    })
                ),
                margin: {
                    left:
                        this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                            ? 5
                            : 5,
                }, // Adjust margin for RTL
                theme: "grid",
            });

            // Save the PDF
            pdf.save("Show_Salary.pdf");
        },
        //--------------------------- Download_PDF-------------------------------\\
        Download_PDF(salary, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .post(
                    "employee_payslip_pdf/" + id,
                    { data: salary },
                    {
                        responseType: "blob", // important
                        headers: {
                            "Content-Type": "application/json",
                        },
                    }
                )
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute(
                        "download",
                        "report-" + "salary" + ".pdf"
                    );
                    document.body.appendChild(link);
                    link.click();
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Salary(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Salary(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event on SortChange
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Salary(this.serverParams.page);
        },

        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Salary(this.serverParams.page);
        },

        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
            self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            self.Get_Salary(1);
        },
        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

                // self.startDate = new Date().toJSON().slice(0, 10);
                // self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = new Date().toJSON().slice(0, 10);
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },
        //------------- Submit Validation Create & Edit Currency
        Submit_Salary() {
            this.$refs.update_salary.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Salary();
                }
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
        Verified_Amount() {
            // Ensure percentage and amount are numbers, default to 0 if they are not valid
            let percentage = parseFloat(this.salary.percentage) || 0;
            let amount = parseFloat(this.salary.amount) || 0;

            // Calculate percentage of the amount
            let percentageAmount = (percentage / 100) * amount;

            // Ensure employeeSalary is valid and then calculate the net salary
            this.calculatSalary =
                parseFloat(this.employeeSalary) + parseFloat(percentageAmount);
            this.salary.salary = this.calculatSalary;
            // Debugging logs
            console.log("Percentage:", percentage);
            console.log("Amount:", amount);
            console.log(" Salary:", this.salary.salary);
        },
        //------------------------------ Modal (Update Currency) -------------------------------\\
        Edit_Salary(row) {
            // this.reset_Form();
            this.salary = row;
            this.salary.money_account = row.money_account.id;
            this.salary.currencyCode = row.currency.code;
            this.salary.currency = row.currency.id;
            this.employeeCurrency = row.employee_currency;
            this.type = row.type;
            this.editmode = true;
            // Calculate percentage of the amount
            let percentageAmount = (row.percentage / 100) * row.amount;
            this.employeeSalary =
                parseFloat(row.salary) - parseFloat(percentageAmount);
            // this.salary.salary = this.employeeSalary;
            console.log("salary.salary", this.salary.salary);

            this.Verified_Amount();

            this.$bvModal.show("New_Salary");
        },

        SelectType(selected) {
            this.type = null;
            console.log("Selected Payment Type:", selected);
            this.salary.type = selected;
            this.type = selected;
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
            this.salary.currencyCode = this.moneyAccount.code;
            this.salary.currency = this.moneyAccount.currency_id;

            this.salary.salary =
                (this.calculatSalary * this.moneyAccount.rate) /
                parseFloat(this.employeeCurrency.rate);
        },

        //--------------------------Get ALL salaries ---------------------------\\

        Get_Salary(page) {
            let id = this.$route.params.id;
            this.get_data_loaded();

            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get(
                    `specificPayslipPayments/${id}?page=${page}&SortField=${this.serverParams.sort.field}&SortType=${this.serverParams.sort.type}&to=${this.endDate}&from=${this.startDate}&search=${this.search}&limit=${this.limit}`
                )
                .then((response) => {
                    console.log(response.data);
                    this.salaries = response.data.data;
                    this.rows[0].children = this.salaries;
                    this.total_salary = response.data.total_salary;
                    this.total_amount = response.data.total_amount;
                    this.totalRows = response.data.totalRows;
                    this.currentCurrencyIndex = 0;
                    this.moneyAccounts = response.data.moneyAccounts;

                    // Complete the animation of the progress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((response) => {
                    // Complete the animation of the progress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
        //----------------------------------Create OwnerPickup ----------------\\

        //---------------------------------- Update Currency ----------------\\
        Update_Salary() {
            this.SubmitProcessing = true;
            let id = this.$route.params.id;

            // console.log();
            axios
                .put("payslipPayments/" + this.salary.id, {
                    employee: id,
                    net_salary: this.salary.salary,
                    type: this.salary.type,
                    amount: this.salary.amount,
                    percentage: this.salary.percentage,
                    date: this.salary.date,
                    money_account: this.salary.money_account,
                    notes: this.salary.notes,
                    currency: this.salary.currency,
                    updateMode: this.editmode,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Salary");

                    this.makeToast(
                        "success",
                        this.$t("Update.TitleOwnerPickup"),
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

        //--------------------------- reset Form ----------------\\

        reset_Form() {
            this.salary = {
                id: "",
                employee: "",
                amount: "",
                type: "",
                // money_account: "",
                percentage: "",
                net_salary: "",
                notes: "",
                date: new Date().toISOString().slice(0, 10), // Default to today's date
                currency: "",
                currencyCode: "",
            };
        },

        //--------------------------- Remove Money Account----------------\\
        Remove_Salary(id) {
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
                    axios
                        .delete("payslipPayments/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleSalary"),
                                "success"
                            );

                            Fire.$emit("Delete_Salary");
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_Salary(1);

        Fire.$on("Event_Salary", () => {
            setTimeout(() => {
                this.Get_Salary(this.serverParams.page);
                this.$bvModal.hide("New_Salary");
            }, 500);
        });

        Fire.$on("Delete_Salary", () => {
            setTimeout(() => {
                this.Get_Salary(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
