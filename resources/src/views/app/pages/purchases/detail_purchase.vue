<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('PurchaseDetail')"
                :folder="$t('ListPurchases')"
            />

            <div class="mr-5">
                <a
                    href="https://www.youtube.com/watch?v=pyB9KjN2VUA"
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
                <b-col md="12" class="mb-2">
                    <router-link
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Purchases_edit') &&
                            purchase.purchase_has_return == 'no'
                        "
                        title="Edit"
                        class="btn btn-success btn-icon ripple btn-sm"
                        :to="{
                            name: 'edit_purchase',
                            params: { id: $route.params.id },
                        }"
                    >
                        <i class="i-Edit"></i>
                        <span>{{ $t("EditPurchase") }}</span>
                    </router-link>
                 
                    <!-- <button
                        @click="Print_Purchase_PDF()"
                        class="btn btn-primary btn-icon ripple btn-sm"
                    >
                        <i class="i-File-TXT"></i> PDF
                    </button> -->
                    <!-- <button
                        @click="print()"
                        class="btn btn-warning btn-icon ripple btn-sm"
                    >
                        <i class="i-Billing"></i>
                        {{ $t("print") }}
                    </button> -->
                    <button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes(
                                'Purchases_delete'
                            ) &&
                            purchase.purchase_has_return == 'no'
                        "
                        @click="Delete_Purchase()"
                        class="btn btn-danger btn-icon ripple btn-sm"
                    >
                        <i class="i-Close-Window"></i>
                        {{ $t("Del") }}
                    </button>
                </b-col>
            </b-row>
            <div class="invoice mt-5" id="print_Invoice">
                <div class="invoice-print">
                    <b-row class="justify-content-md-center">
                        <h4 class="font-weight-bold">
                            {{ $t("PurchaseDetail") }} : {{ purchase.Ref }}
                        </h4>
                    </b-row>
                    <hr />
                    <b-row class="mt-5">
                        <b-col lg="4" md="4" sm="12" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Stakeholder_Info_Provider") }}
                            </h5>
                            <div>{{ purchase.supplier_name }}</div>
                            <div>{{ purchase.supplier_email }}</div>
                            <div>{{ purchase.supplier_phone }}</div>
                            <div>{{ purchase.supplier_adr }}</div>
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
                                {{ $t("Purchase_Info") }}
                            </h5>
                            <div>
                                {{ $t("Reference") }} : {{ purchase.Ref }}
                            </div>
                            <div>
                                {{ $t("Status") }} :
                                <span
                                    v-if="purchase.statut == 'received'"
                                    class="badge badge-outline-success"
                                    >{{ $t("Received") }}</span
                                >
                                <span
                                    v-else-if="purchase.statut == 'pending'"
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
                                {{ $t("warehouse") }} : {{ purchase.warehouse }}
                            </div>

                            <div>
                                <span>{{ $t("CustomBillNumber") }} :</span>
                                <span class="badge badge-outline-info">{{
                                    purchase.customBillNumber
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

                                            <th scope="col" v-for="( value, key  ) in unique_product_identifiers" >
                                                {{ value.value }}
                                            </th>
                                            <th
                                                scope="col"
                                                v-if="company.is_expiryDate_set"
                                            >
                                                {{ $t("Exp Date") }}
                                            </th>
                                            <th
                                                scope="col"
                                                v-if="
                                                    company.is_manufactureDate_set
                                                "
                                            >
                                                {{ $t("Manufacture Date") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Net_Unit_Cost") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Total_Cost") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Quantity") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Discount") }}
                                            </th>
                                            <!-- <th scope="col">{{$t('Tax')}}</th> -->
                                            <th scope="col">
                                                {{ $t("SubTotal") }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(detail, index) in details">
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
                                            <td
                                                v-if="
                                                    parseInt(
                                                        company.is_expiryDate_set
                                                    )
                                                "
                                            >
                                                <spanu
                                                    v-if="
                                                        parseInt(
                                                            detail.is_expiryDate_set
                                                        )
                                                    "
                                                    >{{ detail.expiry_date }}
                                                </spanu>
                                                <span
                                                    v-else
                                                    scope="col"
                                                    class="badge badge-success"
                                                >
                                                    {{
                                                        $t(
                                                            "Expiry Date not Set"
                                                        )
                                                    }}
                                                </span>
                                            </td>

                                            <td
                                                v-if="
                                                    parseInt(
                                                        company.is_manufactureDate_set
                                                    )
                                                "
                                            >
                                                <span
                                                    v-if="
                                                        parseInt(
                                                            detail.is_manufactureDate_set
                                                        )
                                                    "
                                                    >{{
                                                        detail.manufacture_date
                                                    }}
                                                </span>
                                                <span
                                                    v-else
                                                    scope="col"
                                                    class="badge badge-success"
                                                >
                                                    {{
                                                        $t(
                                                            "Manufacuter Date not Set"
                                                        )
                                                    }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ detail.currency }}
                                                {{
                                                    formatNumber(
                                                        detail.Net_cost,
                                                        3
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                {{ detail.currency }}
                                                {{
                                                    formatNumber(
                                                        detail.total_cost,
                                                        2
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    formatNumber(
                                                        detail.quantity,
                                                        2
                                                    )
                                                }}
                                                {{ detail.unit_purchase }}
                                            </td>
                                            <td>
                                                {{ detail.discount_symbol }}
                                                {{
                                                    formatNumber(
                                                        detail.DiscountNet,
                                                        2
                                                    )
                                                }}
                                            </td>
                                            <!-- <td>{{detail.currency}} {{formatNumber(detail.taxe,2)}}</td> -->
                                            <td>
                                                {{ detail.currency }}
                                                {{ detail.total.toFixed(2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </b-col>
                        <!-- detail.total.toFixed(2) -->
                        <div class="offset-md-9 col-md-3 mt-4">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    <tr>
                                        <td class="bold">
                                            {{ $t("OrderTax") }}
                                        </td>
                                        <td>
                                            <span
                                                >{{ purchase.currency }}
                                                {{ purchase.TaxNet }} ({{
                                                    formatNumber(
                                                        purchase.tax_rate,
                                                        2
                                                    )
                                                }}
                                                %)</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="bold">
                                            {{ $t("Discount") }}
                                        </td>
                                        <td>
                                            {{ purchase.discount_symbol }}
                                            {{ purchase.discount }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="bold">
                                            {{ $t("Shipping") }}
                                        </td>
                                        <td>
                                            {{ purchase.currency }}
                                            {{ purchase.shipping }}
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
                                                >{{ purchase.currency }}
                                                {{ purchase.GrandTotal }}</span
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </b-row>
                    <hr v-show="purchase.note" />
                    <b-row class="mt-4">
                        <b-col md="12">
                            <p>{{ purchase.note }}</p>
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
        title: "Detail Purchase",
    },

    data() {
        return {
            isLoading: true,
            purchase: {},
            details: [],
            variants: [],
            company: {},
            unique_product_identifiers: [],
        
        };
    },

    methods: {
        //----------------------------------- print Purchase -------------------------\\
        Print_Purchase_PDF() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;
            axios
                .get(`purchase_pdf/${id}`, {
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
                        "purchase_" + this.purchase.Ref + ".pdf"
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

        //------------------------------ Print -------------------------\\
        print() {
            this.$htmlToPaper("print_Invoice");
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

        //----------------------------------- Get Details Purchase ------------------------------\\
        Get_Details() {
            let id = this.$route.params.id;
            axios
                .get(`purchases/${id}`)
                .then((response) => {
                    console.log(response.data);
                    this.purchase = response.data.data.purchase;
                    this.details = response.data.data.details;
                    this.company = response.data.company;
                    this.unique_product_identifiers = Object.entries( response.data.unique_product_identifiers ).map(([key, value]) => ({ key, value }));
                    this.isLoading = false;
                    console.log("detials", this.details);
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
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

        //------- Remove Purchase

        Delete_Purchase() {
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
                        .delete("purchases/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PurchaseDeleted"),
                                "success"
                            );
                            this.$router.push({ name: "index_purchases" });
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
