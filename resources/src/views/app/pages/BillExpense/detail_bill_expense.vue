<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('Bill_Expense_Detail')"
                :folder="$t('All_Bill_Expense')"
            />

<div class="mr-5">
                <a href="https://youtu.be/81KSwZ-fpyU"  target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <b-card v-if="!isLoading">
            <b-row>
                <b-col md="12" class="mb-5">
                    <router-link
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Sales_edit')
                        "
                        title="Edit"
                        class="btn btn-success btn-icon ripple btn-sm"
                        :to="{
                            name: 'edit_bill_expense',
                            params: { id: $route.params.id },
                        }"
                    >
                        <i class="i-Edit"></i>
                        <span>{{ $t("Edit") }}</span>
                    </router-link>
                    <button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Sales_delete')
                        "
                        @click="Delete_Sale()"
                        class="btn btn-danger btn-icon ripple btn-sm"
                    >
                        <i class="i-Close-Window"></i>
                        {{ $t("Del") }}
                    </button>
                </b-col>
            </b-row>
            <div class="invoice" id="print_Invoice">
                <div class="invoice-print">
                    <b-row class="justify-content-md-center">
                        <h4 class="font-weight-bold">
                            {{ $t("Bill_Expense_Detail") }} : {{ expense.Ref }}
                        </h4>
                    </b-row>
                    <hr />
                    <b-row class="mt-5">
                        <b-col lg="4" md="4" sm="12" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Stakeholder_Info") }}
                            </h5>
                            <div>{{ expense.expense_supplier.name }}</div>
                            <div>{{ expense.expense_supplier.phone }}</div>
                            <div>{{ expense.expense_supplier.address }}</div>
                        </b-col>
                        <b-col lg="4" md="4" sm="12" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Company_Info") }}
                            </h5>
                            <div>{{ company.CompanyName }}</div>
                            <div>{{ company.email }}</div>
                            <div>{{ company.CompanyPhone }}</div>
                            <div>{{ company.CompanyAdress }}</div>
                        </b-col>
                        <b-col lg="4" md="4" sm="12" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Invoice_Info") }}
                            </h5>
                            <div>{{ $t("Reference") }} : {{ expense.Ref }}</div>

                            <div>
                                {{ $t("warehouse") }} :
                                {{ expense.warehouse_name }}
                            </div>
                            <div>
                                {{ $t("Status") }} :
                                <span
                                    v-if="expense.status == 'received'"
                                    class="badge badge-outline-success"
                                    >{{ $t("Received") }}</span
                                >
                                <span
                                    v-else-if="expense.status == 'pending'"
                                    class="badge badge-outline-info"
                                    >{{ $t("Pending") }}</span
                                >
                                <span
                                    v-else
                                    class="badge badge-outline-warning"
                                    >{{ $t("Ordered") }}</span
                                >
                            </div>
                            <div>
                                <span>{{ $t("CustomBillNumber") }} :</span>
                                <span class="badge badge-outline-info">{{
                                    expense.custom_bill_number
                                }}</span>
                            </div>
                        </b-col>
                    </b-row>
                    <b-row class="mt-3">
                        <b-col md="12">
                            <h5 class="font-weight-bold">
                                {{ $t("Order_Summary") }}
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover table-md">
                                    <thead class="bg-gray-300">
                                        <tr>
                                            <th scope="col">
                                                {{ $t("ProductName") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Net_Unit_Cost") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Quantity") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("SubTotal") }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="detail in details">
                                            <td>
                                                <span>{{ detail.name }}</span>
                                            </td>
                                            <td>
                                                {{ expense.currency }}
                                                {{
                                                    formatNumber(detail.cost, 3)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    formatNumber(
                                                        detail.quantity,
                                                        2
                                                    )
                                                }}
                                                {{ detail.unit }}
                                            </td>
                                            <td>
                                                {{ expense.currency }}
                                                {{ detail.subtotal.toFixed(2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </b-col>
                        <div class="offset-md-9 col-md-3 mt-4">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold">{{
                                                $t("Total")
                                            }}</span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold"
                                                >{{ expense.currency }}
                                                {{ expense.grand_total }}</span
                                            >
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </b-row>
                    <hr v-show="expense.discription" />
                    <b-row class="mt-4">
                        <b-col md="12">
                            <p>
                                {{ $t("Note") }} :
                                {{ expense.discription }}
                            </p>
                        </b-col>
                    </b-row>
                </div>
            </div>
        </b-card>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";

export default {
    computed: mapGetters(["currentUserPermissions", "currentUser"]),
    metaInfo: {
        title: "Detail Expense",
    },

    data() {
        return {
            isLoading: true,
            expense: {},
            details: [],
            variants: [],
            company: {},
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Sale_Ref: "",
            },
        };
    },

    methods: {
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //------------------------------Formetted Numbers -------------------------\\
        formatNumber(number, dec) {
            const value = (
                typeof number === "string" ? number : number.toString()
            ).split(".");
            if (dec <= 0) return value[0];
            let formated = value[1] || "";
            if (formated.length > dec)
                return `${value[0]}.${formated.substr(0, dec)}`;
            while (formated.length < dec) formated += "0";
            return `${value[0]}.${formated}`;
        },

        //----------------------------------- Get Details expense ------------------------------\\
        Get_Details() {
            let id = this.$route.params.id;
            axios
                .get(`billableExpenses/${id}`)
                .then((response) => {
                    this.expense = response.data.data.expense;
                    this.details = response.data.data.details;
                    this.company = response.data.company;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

        //------------------------------------------ DELETE expense ------------------------------\\
        Delete_Sale() {
            let id = this.$route.params.id;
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
                        .delete("billableExpenses/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.ExpBillDeleted"),
                                "success"
                            );
                            this.$router.push({ name: "index_bill_expense" });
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
        this.Get_Details();
    },
};
</script>
