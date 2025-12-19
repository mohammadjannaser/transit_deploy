<template>
    <!-- Added By Javeed Mohammadi 2024 -8-20 -->
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Roznamacha')" :folder="$t('Reports')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/-R0TgjayG_Y"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-if="!isLoading">
            <div class="d-flex justify-content-end mb-3">
                <b-button variant="outline-info ripple m-1" v-b-toggle.sidebar-right >
                    <i class="i-Filter-2"></i>
                    {{ $t("Filter") }}
                </b-button>
                <b-button
                    @click="PDF()"
                    size="sm"
                    variant="outline-success ripple m-1"
                >
                    <i class="i-File-Copy"></i> PDF
                </b-button>
            </div>
            <b-row v-if="!isLoading">
                <!-- ICON BG -->

                <b-col lg="4" md="6" sm="12">
                    <b-card  class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Add-Cart"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0"> {{ $t("Purchases") }}  </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ today_total_purchases  ? today_total_purchases : 0  }}
                            </p>
                        </div>
                    </b-card>
                </b-col>

                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Full-Cart"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("Sales") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ today_total_sales ? today_total_sales : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>

          
                <b-col lg="4" md="6" sm="12">
                    <b-card  class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Receipt"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">  {{ $t("Expenses") }} </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ today_total_expenses   ? today_total_expenses  : 0    }}
                            </p>
                        </div>
                    </b-card>
                </b-col>
                
                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Wallet"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("PaymentsPurchases") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ toal_purchase_payments ? toal_purchase_payments : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>

                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Wallet"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("PaymentsSales") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ total_sale_payments ? total_sale_payments : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>


                <b-col lg="4" md="6" sm="12">
                    <b-card
                        class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                    >
                        <i class="i-Money-Bag"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("Today_Profit") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ today_profit ? today_profit : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>

                <b-col lg="4" md="6" sm="12">
                    <b-card
                        class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                    >
                        <i class="i-Wallet"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("TotalPaid") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ total_payment_send ? total_payment_send : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>



                <b-col lg="4" md="6" sm="12">
                    <b-card
                        class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                    >
                        <i class="i-Wallet"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("totalReceived") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ total_payment_received ? total_payment_received : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>
                
                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"  >
                        <i class="i-Wallet"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0">
                                {{ $t("TodayDakhl") }}
                            </p>
                            <p class="text-primary text-24 line-height-1 mb-2">
                                {{ today_dakhl ? today_dakhl : 0 }}
                            </p>
                        </div>
                    </b-card>
                </b-col>


            </b-row>

            <b-row v-if="!isLoading"> </b-row>
            <b-row v-if="!isLoading"> </b-row>


             <!-- Today Payments -->
             <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("Payments") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="payments_columns"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_payments"
                            >
                                <template slot="table-row" slot-scope="props">
                                   
                                    <div v-if="props.column.field == 'Ref'" >
                                        <router-link :to=" '/app/sales/detail/' + props.row.id "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                        <br />
                                        
                                    </div>

                                  
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>


            <!-- Today Sales -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("Sales") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_sales"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_sales"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/sales/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                        <br />
                                        <small
                                            v-if="
                                                props.row.sale_has_return ==
                                                'yes'
                                            "
                                            ><i
                                                class="text-15 text-danger i-Back"
                                            ></i
                                        ></small>
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Sales Return -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("SalesReturn") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_sale_returns"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_sale_returns"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'received'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Received") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/sale_return/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Purchases -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("Purchases") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_purchases"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_purchases"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'received'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Received") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/purchases/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                        <br />
                                        <small
                                            v-if="
                                                props.row.purchase_has_return ==
                                                'yes'
                                            "
                                            ><i
                                                class="text-15 text-danger i-Back"
                                            ></i
                                        ></small>
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Purchase Return -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("PurchasesReturn") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_purchase_returns"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_purchase_returns"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/purchase_return/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>

            <!-- Today Expenses -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("Expenses") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_expenses"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_expenses"
                            >
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Money Account Transfer -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("moneyTransfer") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_money_account_transfers"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_money_account_transfers"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Transfers -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("StockTransfers") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_transfers"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_transfers"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            <!-- Today Adjustment -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("StockAdjustement") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_adjustments"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_adjustments"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>
            
            <!-- Today Quotation -->
            <b-row>
                <div class="col-md-12">
                    <div class="card mb-30">
                        <div class="card-body p-0">
                            <h5 class="card-title border-bottom p-3 mb-2">
                                {{ $t("Quotations") }}
                            </h5>

                            <vue-good-table
                                v-if="!loading"
                                :columns="columns_today_quotations"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="today_quotations"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </div>
                    </div>
                </div>
            </b-row>

            <!-- Multiple filters -->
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
                            <validation-provider
                                name="date"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date')">
                                    <b-form-input
                                        v-if="dateFormat === CONSTANTS.GREGORIAN"
                                        aria-describedby="date-feedback"
                                        type="date"
                                        v-model="Filter_Date"
                                    ></b-form-input>
                                    <shamsi-date-picker
                                        v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                        mode="single"
                                        :column="1"
                                        v-model="Filter_Date"
                                        :styles="styles"
                                        locale="fa"
                                        :locale-config="localeConfigs"
                                    />
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="12">
                            <b-form-group :label="$t('warehouse')">
                                <v-select
                                    v-model="Filter_warehouse"
                                    :reduce="(label) => label.value"
                                    :placeholder="$t('Choose_Warehouse')"
                                    :options="
                                        warehouses.map((warehouses) => ({
                                            label: warehouses.name,
                                            value: warehouses.id,
                                        }))
                                    "
                                />
                            </b-form-group>
                        </b-col>
                        <b-col md="6" sm="12">
                            <b-button
                                @click="Get_Roznamacha_Data()"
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
        </div>
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import jsPDF from "jspdf";
import "jspdf-autotable";
import * as CONSTANTS from './../../../../store/constants.js';;
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { localeConfigs,styles } from "../localeConfigs.js";
export default {
    metaInfo: {
        title: "Roznamacha",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            totalRows: "",
            Filter_Date: new Date().toISOString().slice(0, 10),
            warehouses: [],
            Filter_warehouse: "",
            today_totals1: [],
            today_totals2: [],
            today_totals3: [],
            today_totals4: [],

            today_total_sales: "",
            today_total_sale_returns: "",
            today_total_purchases: "",
            today_total_purchase_returns: "",
            today_total_sale_payments: "",
            today_total_sale__return_payments: "",
            today_total_purchase_payments: "",
            today_total_purchase_return_payments: "",
            today_total_expenses: "",
            today_total_customer_payment_sents: "",
            today_total_customer_payment_recieveds: "",
            today_total_supplier_payment_sents: "",
            today_total_supplier_payment_recieveds: "",
            today_total_loan_people_payment_sents: "",
            total_sale_payments : "",
            toal_purchase_payments: "",
            total_payment_send: "",
            total_payment_received: "",
            today_total_loan_people_payment_recieveds: "",
            today_total_owner_pickups: "",
            today_total_transfers: "",
            today_dakhl: "",
            today_profit: "",

            today_sales: [],
            today_payments: [],
            today_sale_returns: [],
            today_purchases: [],
            today_purchase_returns: [],
            today_sale_payments: [],
            today_sale_return_payments: [],
            today_purchase_payments: [],
            today_purchase_return_payments: [],
            today_expenses: [],
            today_money_account_transfers: [],
            today_transfers: [],
            today_adjustments: [],
            today_quotations: [],
        };
    },

    computed: {
        ...mapGetters(["currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },

        payments_columns() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("moneyAccount"),
                    field: "money_account_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
               
                {
                    label: this.$t("type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("debit_or_credit"),
                    field: "debit_or_credit",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("amount"),
                    field: "amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                
                {
                    label: this.$t("Notes"),
                    field: "description",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
            ];
        },
    

        columns_today_sales() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",

                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    // sortable: false,
                },
            ];
        },
        columns_today_sale_returns() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_today_purchases() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_today_purchase_returns() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",

                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },

        columns_today_expenses() {
            return [
                {
                    label: this.$t("category"),
                    field: "category_name",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("amount"),
                    field: "amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_money_account_transfers() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Account"),
                    field: "from_money_account_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Account"),
                    field: "to_money_account_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Amount"),
                    field: "from_money_amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Amount"),
                    field: "to_money_amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },

        columns_today_transfers() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Warehouse"),
                    field: "from_warehouse",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Warehouse"),
                    field: "to_warehouse",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Items"),
                    field: "items",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Statut"),
                    field: "statut",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_today_adjustments() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Warehouse"),
                    field: "warehouse_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Items"),
                    field: "items",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_today_quotations() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("customer"),
                    field: "customer_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",

                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
    },

    methods: {
        PDF() {
            var self = this;
            const pdf = new jsPDF(
                this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                    ? { orientation: "portrait", lang: "fa", direction: "rtl" }
                    : { orientation: "portrait", lang: "en", direction: "ltr" }
            );

            // Add custom fonts to the VFS
            pdf.addFileToVFS("BNAZANIN-normal.ttf", font);
            pdf.addFont("BNAZANIN-normal.ttf", "BNAZANIN", "normal");

            pdf.addFileToVFS("Calibri Regular-normal.ttf", fontt);
            pdf.addFont(
                "Calibri Regular-normal.ttf",
                "Calibri Regular",
                "normal"
            );
            let columns_today_total1 = [
                {
                    label: this.$t("Sales"),
                    field: "today_total_sales",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Purchases"),
                    field: "today_total_purchases",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Today_Expenses"),
                    field: "today_total_expenses",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Today_Profit"),
                    field: "today_profit",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
            let columns_today_sales = [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            let columns_today_sale_returns = [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            let columns_today_purchases = [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            let columns_today_purchase_returns = [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            let columns_today_expenses = [
                {
                    label: this.$t("category"),
                    field: "category_name",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("amount"),
                    field: "amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
            let columns_money_account_transfers = [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Account"),
                    field: "from_money_account_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Account"),
                    field: "to_money_account_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Amount"),
                    field: "from_money_amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Amount"),
                    field: "to_money_amount",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            let columns_today_transfers = [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From_Warehouse"),
                    field: "from_warehouse",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("To_Warehouse"),
                    field: "to_warehouse",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Items"),
                    field: "items",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Statut"),
                    field: "statut",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
            let columns_today_adjustments = [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Warehouse"),
                    field: "warehouse_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Items"),
                    field: "items",
                    // type: "decimal",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
            let columns_today_quotations = [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("customer"),
                    field: "customer_name",
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",

                    tdClass: "gull-border-none text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];

            // Detect if a string contains Persian characters
            const isPersian = (text) => /[\u0600-\u06FF]/.test(text);

            // Helper function to generate a table with custom fonts
            const generateTable = (columns, data, startY) => {
                pdf.autoTable({
                    head: [
                        columns.map((col) => {
                            const headerContent = this.$t(col.label);
                            let headerFont = "Calibri";

                            if (isPersian(headerContent)) {
                                headerFont = "BNAZANIN";
                            }

                            return {
                                content: headerContent, // Translate the header labels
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
                    body: data.map((row) =>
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
                                    halign: isPersian(content)
                                        ? "right"
                                        : "left", // Align based on language
                                },
                            };
                        })
                    ),
                    startY: startY, // Starting Y position of the table
                    styles: { font: "Calibri" }, // Default font for the table
                    margin: {
                        left:
                            this.$i18n.locale === "fa" ||
                            this.$i18n.locale === "pa"
                                ? 5
                                : 5,
                    }, // Adjust margin for RTL
                    theme: "grid",
                });
            };

            // Define the columns and data for each table
            const tables = [
                {
                    columns: columns_today_total1,
                    data: self.today_totals1,
                    title: this.$t("Today_Total"),
                },

                {
                    columns: columns_today_sales,
                    data: self.today_sales,
                    title: this.$t("Sales"),
                },
                {
                    columns: columns_today_purchases,
                    data: self.today_purchases,
                    title: this.$t("Purchases"),
                },
                {
                    columns: columns_today_sale_returns,
                    data: self.today_sale_returns,
                    title: this.$t("SalesReturn"),
                },
                {
                    columns: columns_today_purchase_returns,
                    data: self.today_purchase_returns,
                    title: this.$t("PurchasesReturn"),
                },

                {
                    columns: columns_today_expenses,
                    data: self.today_expenses,
                    title: this.$t("Expenses"),
                },
                {
                    columns: columns_money_account_transfers,
                    data: self.today_money_account_transfers,
                    title: this.$t("moneyTransfer"),
                },
                {
                    columns: columns_today_transfers,
                    data: self.today_transfers,
                    title: this.$t("StockTransfers"),
                },
                {
                    columns: columns_today_adjustments,
                    data: self.today_adjustments,
                    title: this.$t("StockAdjustement"),
                },
                {
                    columns: columns_today_quotations,
                    data: self.today_quotations,
                    title: this.$t("Quotations"),
                },
            ];

            let startY = 20; // Starting Y position on the page
            tables.forEach((table) => {
                // Check if the table has data before proceeding
                if (!table.data || table.data.length === 0) {
                    return; // Skip this table if data is empty or undefined
                }
                // Check if the title contains Persian characters
                const isTitlePersian = isPersian(table.title);

                // Set the correct font and direction based on the title's content
                if (isTitlePersian) {
                    pdf.setFont("BNAZANIN", "normal");
                    pdf.text(
                        table.title,
                        pdf.internal.pageSize.width - 14,
                        startY,
                        { align: "right" }
                    ); // Right-align for Persian
                } else {
                    pdf.setFont("Calibri Regular", "normal");
                    pdf.text(table.title, 5, startY, { align: "left" }); // Left-align for English
                }

                // Set the font size for the title
                pdf.setFontSize(14);

                // Move the Y position down before generating the table
                startY += 5; // Adjust as needed to create space between the title and the table

                // Generate the table
                generateTable(table.columns, table.data, startY);

                // Update the Y position for the next table
                startY = pdf.lastAutoTable.finalY + 20; // Leave some space between tables
            });

            pdf.save("Roznamacha_report.pdf");
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_warehouse = "";
            this.Filter_Date = new Date().toISOString().slice(0, 10);
        },
        //----------------------------- Get_top_Customers-------------------\\
        Get_Roznamacha_Data() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "roznamcha?warehouse_id=" +
                        this.Filter_warehouse +
                        "&date=" +
                        this.Filter_Date
                )
                .then((response) => {
                    // this.today_sales = response.data.today_sales;
                    this.today_payments = response.data.today_payments;
                    this.today_sales = response.data.today_sales;

                    this.today_sale_returns = response.data.today_sale_returns;
                    this.today_purchases = response.data.today_purchases;
                    this.today_purchase_returns = response.data.today_purchase_returns;

                    this.today_expenses = response.data.today_expenses;
                    this.today_money_account_transfers = response.data.today_money_account_transfers;

                    // this.today_owner_pickups =
                    //     response.data.today_owner_pickups;
                    this.today_transfers = response.data.today_transfers;
                    this.today_adjustments = response.data.today_adjustments;
                    this.today_quotations = response.data.today_quotations;
                    // total varibles
                    this.today_totals1 = [
                        {
                            today_total_sales: response.data.today_total_sales,
                            today_total_purchases:
                                response.data.today_total_purchases,
                            today_total_expenses:
                                response.data.today_total_expenses,
                            today_profit: response.data.today_profit,
                        },
                    ];

                    // this.today_totals.push(response.data.today_total_sales)
                    this.today_total_sales = response.data.today_total_sales;
                    this.today_total_sale_returns =  response.data.today_total_sale_returns;
                    this.today_total_purchases = response.data.today_total_purchases;
                    this.today_total_purchase_returns = response.data.today_total_purchase_returns;

                    this.today_total_expenses =  response.data.today_total_expenses;

                    this.today_total_loan_people_payment_sents =  response.data.today_total_loan_people_payment_sents;
                    this.today_total_loan_people_payment_recieveds = response.data.today_total_loan_people_payment_recieveds;

                    this.total_sale_payments = response.data.total_sale_payments;
                    this.toal_purchase_payments= response.data.toal_purchase_payments;
                    this.total_payment_send= response.data.total_payment_send;
                    this.total_payment_received= response.data.total_payment_received;

                    this.today_total_owner_pickups = response.data.today_total_owner_pickups;
                    this.today_total_transfers = response.data.today_total_transfers;
                    this.today_dakhl = response.data.today_dakhl;
                    this.today_profit = response.data.today_profit;

                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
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
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_Roznamacha_Data(1);
    },
};
</script>
