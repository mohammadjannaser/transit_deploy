<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('SaleDetail')" :folder="$t('Sales')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/pFmRu-LWD1Y"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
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
                            currentUserPermissions.includes('Sales_edit') &&
                            sale.sale_has_return == 'no'
                        "
                        title="Edit"
                        class="btn btn-success btn-icon ripple btn-sm"
                        :to="{
                            name: 'edit_sale',
                            params: { id: $route.params.id },
                        }"
                    >
                        <i class="i-Edit"></i>
                        <span>{{ $t("EditSale") }}</span>
                    </router-link>

                    <button
                        @click="Sale_PDF()"
                        class="btn btn-primary btn-icon ripple btn-sm"
                    >
                        <i class="i-File-TXT"></i>
                        PDF
                    </button>
                    <button
                        @click="print()"
                        class="btn btn-warning btn-icon ripple btn-sm"
                    >
                        <i class="i-Billing"></i>
                        {{ $t("print") }}
                    </button>
                    <button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Sales_delete') &&
                            sale.sale_has_return == 'no'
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
                            {{ $t("SaleDetail") }} : {{ sale.Ref }}
                        </h4>
                    </b-row>
                    <hr />
                    <b-row class="mt-5">
                        <b-col lg="4" md="4" sm="12" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Stakeholder_Info_Customer") }}
                            </h5>
                            <div>{{ sale.client_name }}</div>
                            <div>{{ sale.client_email }}</div>
                            <div>{{ sale.client_phone }}</div>
                            <div>{{ sale.client_adr }}</div>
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
                            <div>{{ $t("Reference") }} : {{ sale.Ref }}</div>

                            <div>
                                {{ $t("warehouse") }} : {{ sale.warehouse }}
                            </div>
                            <div>
                                {{ $t("Status") }} :
                                <span
                                    v-if="sale.statut == 'completed'"
                                    class="badge badge-outline-success"
                                    >{{ $t("complete") }}</span
                                >
                                <span
                                    v-else-if="sale.statut == 'pending'"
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
                                    sale.customeBillNumber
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
                                            <th scope="col" v-for="( value, key ) in unique_product_identifiers" >
                                                {{ value.value }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Warehouses") }}
                                            </th>
                                           
                                            <th scope="col">
                                                {{ $t("Quantity") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("UnitPrice") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Discount") }}
                                            </th>

                                            <th v-for="item in label_other_label" scope="col" >
                                                {{ item }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("SubTotal") }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="detail in details">
                                            <td>
                                                <span
                                                    >{{ detail.code }} ({{
                                                        detail.name
                                                    }})</span
                                                >
                                            </td>

                                            <td v-for="(  header, key  ) in unique_product_identifiers"  :key="key" >
                                                <span v-for="( item, index  ) in detail.identifiers"  :key="index" >
                                                    [{{ item[header.key] || "" }}]
                                                    <br/>
                                                </span>
                                            </td>
                                            <td>
                                                <span>{{
                                                    detail.warehouse_name
                                                }}</span>
                                            </td>
                                          
                                            <td>
                                                <span  v-if="detail.type_product !== 'service'">
                                                    {{ formatNumber( detail.quantity, 2 ) }}
                                                    {{ detail.unit_sale }}
                                                </span>
                                                <span v-else> N/A </span>
                                            </td>
                                            <td>
                                                <span v-if=" detail.type_product !== 'service' " >
                                                    {{ detail.currency }}
                                                    {{ formatNumber( detail.price, 2 ) }}
                                                </span>

                                                <span v-else> N/A </span>
                                            </td>
                                            <td>
                                                <span v-if=" detail.type_product !== 'service'" >
                                                    {{ detail.discount_symbol }}
                                                    {{ formatNumber( detail.DiscountNet, 2 ) }}
                                                </span>

                                                <span v-else> N/A </span>
                                            </td>

                                            <td v-for="item in detail.others">
                                                {{ item.value }}
                                            </td>

                                          
                                            <td>
                                                {{ detail.currency }}
                                                {{ detail.total.toFixed(2) }}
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
                                        <td>{{ $t("Paid") }}</td>
                                        <td>
                                            {{ sale.currency }}
                                            {{ sale.paid_amount }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>{{ $t("Discount") }}</td>
                                        <td>
                                            {{ sale.currency }}
                                            {{ sale.discount.toFixed(2) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>{{ $t("Shipping") }}</td>
                                        <td>
                                            {{ sale.currency }}
                                            {{ sale.shipping.toFixed(2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold">{{
                                                $t("Total")
                                            }}</span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold"
                                                >{{ sale.currency }}
                                                {{ sale.GrandTotal }}</span
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </b-row>
                    <hr v-show="sale.note" />
                    <b-row class="mt-4">
                        <b-col md="12">
                            <p>{{ $t("sale_note") }} : {{ sale.note }}</p>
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
        title: "Detail Sale",
    },

    data() {
        return {
            isLoading: true,
            sale: {},
            details: [],
            label_other_label: [],
            variants: [],
            unique_product_identifiers: [],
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
        //----------------------------------- Invoice Sale PDF  -------------------------\\
        Sale_PDF() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;

            axios
                .get(`sale_pdf/${id}`, {
                    responseType: "blob", // important
                    headers: {
                        "Content-Type": "application/json",
                    },
                })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute(
                        "download",
                        "Sale_" + this.sale.Ref + ".pdf"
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
            if (number) {
                const value = (
                    typeof number === "string" ? number : number?.toString()
                ).split(".");
                if (dec <= 0) return value[0];
                let formated = value[1] || "";
                if (formated.length > dec)
                    return `${value[0]}.${formated.substr(0, dec)}`;
                while (formated.length < dec) formated += "0";
                return `${value[0]}.${formated}`;
            }
        },

        //------------------------------ Print -------------------------\\
        print() {
            this.$htmlToPaper("print_Invoice");
        },

        // //----------------------------------- Get Details Sale ------------------------------\\
        Get_Details() {
            let id = this.$route.params.id;
            axios
                .get(`sales/${id}`)
                .then((response) => {
                    console.log(response.data, "get details");
                    this.unique_product_identifiers = Object.entries(
                        response.data.unique_product_identifiers
                    ).map(([key, value]) => ({ key, value }));

                    this.label_other_label =
                        response.data.data.details.label_other_label;
                    this.sale = response.data.data.sale;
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

        //------------------------------------------ DELETE Sale ------------------------------\\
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
                        .delete("sales/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.SaleDeleted"),
                                "success"
                            );
                            this.$router.push({ name: "index_sales" });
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
