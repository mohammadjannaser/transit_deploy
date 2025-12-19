<template>
    <div class="main-content">
        <breadcumb :page="$t('detail_rent')" :folder="$t('AllRents')" />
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
                            currentUserPermissions.includes('Quotations_edit')
                        "
                        title="Edit"
                        class="btn-sm btn btn-success ripple btn-icon m-1"
                        :to="{
                            name: 'edit_rent',
                            params: { id: $route.params.id },
                        }"
                    >
                        <i class="i-Edit"></i>
                        <span>{{ $t("edit_rent") }}</span>
                    </router-link>
                    <router-link
                        v-if="
                            rent.statut &&
                            currentUserPermissions &&
                            currentUserPermissions.includes('Quotations_edit')
                        "
                        title="Create"
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        :to="{
                            name: 'change_to_sale',
                            params: { id: $route.params.id },
                        }"
                    >
                        <i class="i-Add"></i>
                        <span>{{ $t("CreateSale") }}</span>
                    </router-link>
                    <button
                        @click="Rent_Email()"
                        class="btn-sm btn btn-info ripple btn-icon m-1"
                    >
                        <i class="i-Envelope-2"></i>
                        {{ $t("Email") }}
                    </button>
                    <button
                        @click="Rent_SMS()"
                        class="btn btn-secondary btn-icon ripple btn-sm"
                    >
                        <i class="i-Speach-Bubble"></i>
                        SMS
                    </button>

                    <button
                        @click="print()"
                        class="btn-sm btn btn-warning ripple btn-icon m-1"
                    >
                        <i class="i-Billing"></i>
                        {{ $t("print") }}
                    </button>
                    <button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Quotations_delete')
                        "
                        @click="Remove_Rent()"
                        class="btn btn-danger btn-icon icon-left btn-sm m-1"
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
                            {{ $t("detail_rent") }} : {{ rent.Ref }}
                        </h4>
                    </b-row>
                    <hr />
                    <b-row class="mt-5">
                        <b-col md="4" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Customer_Info") }}
                            </h5>
                            <div>{{ rent.client.name }}</div>
                            <div>{{ rent.client.email }}</div>
                            <div>{{ rent.client.phone }}</div>
                            <div>{{ rent.client.adress }}</div>
                        </b-col>
                        <b-col md="4" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Company_Info") }}
                            </h5>
                            <div>{{ company.CompanyName }}</div>
                            <div>{{ company.email }}</div>
                            <div>{{ company.CompanyPhone }}</div>
                            <div>{{ company.CompanyAdress }}</div>
                        </b-col>
                        <b-col md="4" class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ $t("Rent_Info") }}
                            </h5>
                            <div>{{ $t("Reference") }} : {{ rent.Ref }}</div>
                            <div>
                                {{ $t("Status") }} :
                                <span
                                    v-if="rent.statut == 'sent'"
                                    class="badge badge-outline-success"
                                    >{{ $t("Sent") }}</span
                                >
                                <span
                                    v-else
                                    class="badge badge-outline-warning"
                                    >{{ $t("Pending") }}</span
                                >
                            </div>
                            <div>{{ $t("date") }} : {{ rent.date }}</div>
                            <div>
                                {{ $t("warehouse") }} : {{ rent.warehouse }}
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
                                                {{ $t("Net_Unit_Price") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Quantity") }}
                                            </th>
                                            <th scope="col">
                                                {{ $t("Rent_Amount") }}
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
                                                <p
                                                    v-show="
                                                        detail.is_imei &&
                                                        detail.imei_number !==
                                                            null
                                                    "
                                                >
                                                    {{ $t("IMEI_SN") }} :
                                                    {{ detail.imei_number }}
                                                </p>
                                            </td>
                                            <td>
                                                {{ detail.currency_code }}
                                                {{ detail.Net_price }}
                                            </td>
                                            <td>
                                                {{ detail.quantity }}
                                                {{ detail.unitSale }}
                                            </td>

                                            <td>
                                                {{ detail.currency_code }}
                                                {{ detail.rent_amount }}
                                            </td>

                                            <td>
                                                {{ detail.currency_code }}
                                                {{ detail.subtotal }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </b-col>
                        <div class="offset-md-9 col-md-3 mt-4">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    <tr v-if="rent.customeBillNumber">
                                        <td class="bold">
                                            {{ $t("CustomBillNumber") }}
                                        </td>
                                        <td>
                                            <span>
                                                {{ rent.customeBillNumber }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="bold">
                                            {{ $t("Pre_Paid_Amount") }}
                                        </td>
                                        <td>
                                            <span>
                                                {{
                                                    rent.pre_paid_with_currency
                                                }}
                                            </span>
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
                                                >{{ rent.currency }}
                                                {{ rent.grand_total }}</span
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </b-row>
                    <hr v-show="rent.discription" />
                    <b-row class="mt-4">
                        <b-col md="12">
                            <p>{{ rent.discription }}</p>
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
        title: "Detail Quotation",
    },

    data() {
        return {
            isLoading: true,
            rent: {},
            details: [],
            variants: [],
            company: {},
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Quote_Ref: "",
            },
        };
    },

    methods: {
        //------------------------------ Print -------------------------\\
        print() {
            this.$htmlToPaper("print_Invoice");
        },

        //----------------------------------- Print Quotation -------------------------\\
        Rent_PDF() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;

            axios
                .get(`Rent_PDF/${id}`, {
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
                        "Rent_" + this.rent.Ref + ".pdf"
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

        //----------------------------------- Get Details Product ------------------------------\\
        Get_Details() {
            let id = this.$route.params.id;
            axios
                .get(`rents/${id}`)
                .then((response) => {
                    this.rent = response.data.rents;
                    this.details = response.data.details;
                    this.company = response.data.company;
                    this.isLoading = false;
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

        //------------------------------------ Form Send Quotation in Email -------------------------\\
        Rent_Email() {
            this.email.to = this.rent.client_email;
            this.email.Quote_Ref = this.rent.Ref;
            this.email.client_name = this.rent.client_name;
            this.SendEmail();
        },
        SendEmail() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;
            axios
                .post("quotations_send_email", {
                    id: id,
                    to: this.email.to,
                    client_name: this.email.client_name,
                    Ref: this.email.Quote_Ref,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send.TitleEmail"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("SMTPIncorrect"),
                        this.$t("Failed")
                    );
                });
        },

        //---------SMS notification

        Rent_SMS() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;
            axios
                .post("quotations_send_sms", {
                    id: id,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send_SMS"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("sms_config_invalid"),
                        this.$t("Failed")
                    );
                });
        },

        //-------------------------------------------- Delete Quotation -------------------------\\
        Remove_Rent() {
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
                        .delete("rents/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.RentDeleted"),
                                "success"
                            );
                            this.$router.push({ name: "index_rent" });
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
