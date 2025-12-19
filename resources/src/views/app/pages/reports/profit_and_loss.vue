<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('ProfitandLoss')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/XKtVntuu430" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <b-row v-if="!isLoading">
            <b-col md="12">
                <b-card
                    no-body
                    class="card mb-30"
                    header-bg-variant="transparent "
                >
                    <br />
                    <div class="d-flex mb-2 ml-3">
                        <!-- warehouse -->
                        <div>
                            <v-select
                                style="min-width: 300px"
                                @input="Selected_Warehouse"
                                v-model="Filter_warehouse"
                                :reduce="(label) => label.value"
                                :placeholder="$t('All_Warehouses')"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </div>

                        <div class="ml-3" v-if="!isLoading && dateFormat === CONSTANTS.GREGORIAN">
                            <date-range-picker
                                v-model="dateRange"
                                :startDate="startDate"
                                :endDate="endDate"
                                :ranges="ranges"
                                @update="Submit_filter_dateRange"
                                :locale-data="locale"
                                format="YYYY-MM-DD"
                            >
                                <template
                                    v-slot:input="picker"
                                    style="min-width: 350px"
                                >


                                    {{ picker.startDate.toJSON().slice(0, 10) }}
                                    -
                                    {{ picker.endDate.toJSON().slice(0, 10) }}
                                </template>
                            </date-range-picker>
                            <!-- Hijri-Shamsi Date Picker -->
                            
                        </div>
                        <div class="ml-3" v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI">

                            <shamsi-date-picker
                                mode="range"
                                v-model="persianDate"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                                @submit="submitPersianDateRange"
                            />
                        </div>
                    </div>
                    <br />
                    <b-tabs
                        active-nav-item-class="nav nav-tabs"
                        content-class="mt-3"
                    >
                        <!-- general_reports Table -->
                        <b-tab
                            :title="$t('general_reports')"
                            @click="generalReport"
                        >
                            <b-row v-if="!isLoading">
                                <b-col md="12" class="mb-4 text-right">
                                    <b-button
                                        @click="Download_PDF()"
                                        size="sm"
                                        class="mb-4"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                    <b-row>
                                        <!-- /.Total Sales -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        <span class="bold"
                                                            >({{
                                                                infos.sales
                                                                    ? infos
                                                                          .sales
                                                                          .totRecord
                                                                    : 0
                                                            }})</span
                                                        >
                                                        {{ $t("Sales") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.sales
                                                                    ? infos
                                                                          .sales
                                                                          .sum
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                infos.sumSalesInDifferentCurrencies
                                                                    ? infos.sumSalesInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                        <!-- /.col -->

                                        <!-- /.col -->
                                        <!-- /.Total Returns Sales -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        <span class="bold"
                                                            >({{
                                                                infos.returns_sales
                                                                    ? infos
                                                                          .returns_sales
                                                                          .totRecord
                                                                    : 0
                                                            }})</span
                                                        >
                                                        {{ $t("SalesReturn") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.returns_sales
                                                                    ? infos
                                                                          .returns_sales
                                                                          .sum
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                infos.sumSaleReturnsInDifferentCurrencies
                                                                    ? infos.sumSaleReturnsInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                        <!-- /.col -->

                                        <!-- /.net sale -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{ $t("Net_Sale") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.total_revenue
                                                                    ? infos.total_revenue
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>

                                                <div class="card-footer">
                                                    <p>
                                                        (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    infos.sales
                                                                        ? infos
                                                                              .sales
                                                                              .sum
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Sales") }}) - (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    infos.returns_sales
                                                                        ? infos
                                                                              .returns_sales
                                                                              .sum
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("SalesReturn") }})
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>

                                        <!-- /.Total Purchases -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        <span class="bold"
                                                            >({{
                                                                infos.purchases
                                                                    ? infos
                                                                          .purchases
                                                                          .totRecord
                                                                    : 0
                                                            }})</span
                                                        >
                                                        {{ $t("Purchases") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.purchases
                                                                    ? infos
                                                                          .purchases
                                                                          .sum
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                infos.sumPurchaseInDifferentCurrencies
                                                                    ? infos.sumPurchaseInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                        <!-- /.Total Returns Purchases -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        <span class="bold"
                                                            >({{
                                                                infos.returns_purchases
                                                                    ? infos
                                                                          .returns_purchases
                                                                          .totRecord
                                                                    : 0
                                                            }})</span
                                                        >
                                                        {{
                                                            $t(
                                                                "PurchasesReturn"
                                                            )
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.returns_purchases
                                                                    ? infos
                                                                          .returns_purchases
                                                                          .sum
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                infos.sumPurchaseReturnsInDifferentCurrencies
                                                                    ? infos.sumPurchaseReturnsInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>

                                        <!-- /.net purchase -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{ $t("Net_Purchase") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                infos.net_purchase
                                                                    ? infos.net_purchase
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>

                                                <div class="card-footer">
                                                    <p>
                                                        (
                                                        <span class="bold">
                                                            {{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    infos.purchases
                                                                        ? infos
                                                                              .purchases
                                                                              .sum
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Purchases") }}) -
                                                        (
                                                        <span class="bold">
                                                            {{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    infos.returns_purchases
                                                                        ? infos
                                                                              .returns_purchases
                                                                              .sum
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}
                                                        </span>
                                                        {{
                                                            $t(
                                                                "PurchasesReturn"
                                                            )
                                                        }})
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>

                                       

                                        <!-- /.Expense -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        <span class="bold">{{
                                                            $t("Expenses")
                                                        }}</span>
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber( infos.expenses ? infos.expenses.sum : 0, 2 )
                                                        }}
                                                    </p>
                                                </div>
                                              
                                            </div>
                                        </b-col>

                                       
                                    </b-row>
                                </b-col>
                            </b-row>
                        </b-tab>

                         <!-- asset Table -->
                         <b-tab :title="$t('Asset')" @click="assetCallFun">
                            <b-row v-if="!isLoading">
                                <b-col md="12" class="mt-4">
                                    <b-row>
                                        <!-- /.Cash Net -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{ $t("TotalCash") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                assets.totalCashAmount
                                                                    ? assets.totalCashAmount
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                assets.cashWithDifferentCurrency
                                                                    ? assets.cashWithDifferentCurrency
                                                                    : ""
                                                            }}</span
                                                        >
                                                       
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                      
                                        <!-- /.Total product cost -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{
                                                            $t(
                                                                "TotalPayableAmount"
                                                            )
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                assets.payable_amount
                                                                    ? assets.payable_amount
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                assets.totalPayableInDifferentCurrencies
                                                                    ? assets.totalPayableInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                        <!-- /.col -->

                                        <!-- /.col -->

                                        <!-- /.Total product cost -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{
                                                            $t(
                                                                "TotalReceivableAmount"
                                                            )
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                assets.receivable_amount
                                                                    ? assets.receivable_amount
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        <span class="bold">
                                                            {{
                                                                assets.totalRecievableAmountInDifferentCurrencies
                                                                    ? assets.totalRecievableAmountInDifferentCurrencies
                                                                    : "0 USD"
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                        <!-- /.col -->

                                        <!-- /.col -->
                                        <!-- /.Total product cost -->
                                        <b-col md="6" sm="12">
                                            <div
                                                class="card card-icon text-center"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{
                                                            $t(
                                                                "TotalProductCost"
                                                            )
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                assets.total_product_cost
                                                                    ? assets.total_product_cost
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                
                                            </div>
                                        </b-col>
                                        <!-- /.col -->

                                        <!-- /.Total product cost -->
                                        <b-col md="6" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{ $t("TotalAsset") }}
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                            formatNumber(
                                                                assets.total_asset
                                                                    ? assets.total_asset
                                                                    : 0,
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    assets.total_product_cost
                                                                        ? assets.total_product_cost
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t(
                                                                "Totalproductcosts"
                                                            )
                                                        }}
                                                        -
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    assets.payable_amount
                                                                        ? assets.payable_amount
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t(
                                                                "TotalPayableAmount"
                                                            )
                                                        }}

                                                        +
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    assets.receivable_amount
                                                                        ? assets.receivable_amount
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t(
                                                                "TotalReceivableAmount"
                                                            )
                                                        }}) +
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    assets.totalCashAmount
                                                                        ? assets.totalCashAmount
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t(
                                                                "TotalCashAmount"
                                                            )
                                                        }})
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-col>
                            </b-row>
                        </b-tab>

                        <!-- profit Table -->
                        <b-tab :title="$t('Profit')" @click="profitCallFun">
                            <b-row v-if="!isLoading">
                                <b-col md="12" class="mt-4">
                                    <b-row>

                                        <!-- /.Profit Using averge METHOD -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i class="i-Data-Upload" ></i>
                                                    <p class="text-muted mt-2 mb-2" >
                                                        {{ $t("ProfitNet") }} (Using Average Cost)
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{ profits.profit_average_cost }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber( profits.sales ? profits.sales : 0, 2 )
                                                            }}</span
                                                        >
                                                        {{ $t("Sales") }})

                                                         - (
                                                            <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    profits.total_average_cost
                                                                        ? profits.total_average_cost
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t("Product_Cost")
                                                        }})
                                                        - (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    profits.purchases_shiping
                                                                        ? profits.purchases_shiping
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Shipping") }})
                                                         -(

                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    profits.expenses
                                                                        ? profits.expenses
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Expenses") }}
                                                        )
                                                         -(

                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    profits.salaries
                                                                        ? profits.salaries
                                                                        : 0,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Salary") }}
                                                        )
                                                    </p>
                                                </div>

                                                
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-col>
                            </b-row>
                        </b-tab>
                        <!-- profit  moving average cost Table -->
                        <b-tab :title="$t('Profit_moving_avg_cost')" @click="profitMovingAVGCallFun">
                            <b-row v-if="!isLoading">
                                <b-col md="12" class="mt-4">
                                    <b-row>

                                        <!-- /.Profit Using averge METHOD -->
                                        <b-col md="4" sm="12">
                                            <div
                                                class="card card-icon text-center mb-30"
                                            >
                                                <div class="card-body">
                                                    <i
                                                        class="i-Data-Upload"
                                                    ></i>
                                                    <p
                                                        class="text-muted mt-2 mb-2"
                                                    >
                                                        {{ $t("ProfitNet") }}
                                                        (Using Moving Average Cost)
                                                    </p>
                                                    <p
                                                        class="text-primary text-24 line-height-1 m-0"
                                                    >
                                                        {{ currency }}
                                                        {{
                                                           
                                                                profitsMovingAVG
                                                                  
                                                        }}
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p>
                                                        (
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    total_sales,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Sales") }})

                                                         - (
                                                            <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                   total_cost,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{
                                                            $t("Product_Cost")
                                                        }})
                                                       
                                                        -(
                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    total_expenses,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Expenses") }}
                                                        )
                                                         -(

                                                        <span class="bold"
                                                            >{{ currency }}
                                                            {{
                                                                formatNumber(
                                                                    total_salary,
                                                                    2
                                                                )
                                                            }}</span
                                                        >
                                                        {{ $t("Salary") }}
                                                        )
                                                    </p>
                                                </div>
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-col>
                            </b-row>
                        </b-tab>
                    </b-tabs>
                </b-card>
            </b-col>
        </b-row>
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapActions, mapGetters } from "vuex";
import DateRangePicker from "vue2-daterange-picker";
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Profit & Loss",
    },
    components: { DateRangePicker },
    data() {
        const today = new Date();
        const startOfToday = new Date(today.setHours(0, 0, 0, 0));
        const endOfToday = new Date(today.setHours(23, 59, 59, 999));
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            persianDate:[new Date().toJSON().slice(0,10),new Date().toJSON().slice(0,10)],
            isLoading: true,
            currency: "",
            infos: [],
            assets: [],
            profits: [],
            profitsMovingAVG: 0,
            total_salary: 0,
            total_cost: 0,
            total_expenses: 0,
            total_sales: 0,
            today_mode: true,
            Filter_warehouse: "",
            Filter_warehouse_profit: "",

            generalReportTab: true,
            profitCallTab: false,
            profitMovingAVGCallTab: false,
            assetCallTab: false,
            ranges: {
          Today: [today, today],
          "Today": [startOfToday, endOfToday], // Start and end of today
          "This Month": [
            new Date(today.getFullYear(), today.getMonth(), 1),
            new Date(today.getFullYear(), today.getMonth() + 1, 0),
          ],
          "This Year": [
            new Date(today.getFullYear(), 0, 1),
            new Date(today.getFullYear(), 11, 31),
          ],
          "All Year": [
            new Date(1970, 0, 1), // Start of the time range
            new Date(2026, 11, 31), // End of the time range
          ],
        },

            warehouses: [],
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
        ...mapGetters(["currentUser","dateFormat"]),
        
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        Download_PDF() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .post(
                    `general_report_pdf?to=${this.endDate}&from=${this.startDate}`,
                    {
                        data: this.infos, // Send the selected IDs in the request body
                    },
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
                    link.setAttribute("download", "report-Profit-and-loss.pdf");
                    document.body.appendChild(link);
                    link.click();

                    // Complete the progress bar animation.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch((error) => {
                    console.error("Error generating the PDF:", error);

                    // Complete the progress bar animation in case of error.
                    setTimeout(() => NProgress.done(), 500);
                });
        },

        assetCall() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/asset_call?to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&warehouse_id=" +
                        this.Filter_warehouse
                        
                )
                .then((response) => {
                    this.assets = response.data.data;
                    // this.warehouses = response.data.warehouses;
                    // // Complete the animation of theprogress bar.
                    // this.currency = response.data.currency;
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },

        generalReport() {
            this.assetCallTab = false;
            this.profitCallTab = false;
            this.profitMovingAVGCallTab = false;

            if (this.generalReportTab !== true) {
                this.ProfitAndLoss();
            }

            this.generalReportTab = true;
        },

        profitCallFun() {
            this.generalReportTab = false;
            this.profitMovingAVGCallTab = false;
            this.assetCallTab = false;

            if (this.profitCallTab !== true) {
                this.profitCall();
            }

            this.profitCallTab = true;
        },
        profitMovingAVGCallFun() {
            this.generalReportTab = false;
            this.assetCallTab = false;
            this.profitCallTab = false;

            if (this.profitMovingAVGCallTab !== true) {
                this.profitMovingAVGCall();
            }

            this.profitMovingAVGCallTab = true;
        },

        assetCallFun() {
            this.generalReportTab = false;
            this.profitCallTab = false;

            if (this.assetCallTab !== true) {
                this.assetCall();
            }

            this.assetCallTab = true;
        },

        profitCall() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/profit_call?to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&warehouse_id=" +
                        this.Filter_warehouse
                )
                .then((response) => {
                    this.profits = response.data.data;
               
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },
        profitMovingAVGCall() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/profit_moving_avg_cost?to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&warehouse_id=" +
                        this.Filter_warehouse
                )
                .then((response) => {
                    this.profitsMovingAVG = response.data.total_profit;
                    this.total_sales = response.data.total_sales;
                    this.total_cost = response.data.total_cost;
                    this.total_salary = response.data.total_salary;
                    this.total_expenses = response.data.total_expenses;
                  
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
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

        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            if(self.dateFormat===CONSTANTS.GREGORIAN){
                self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
                self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            }else{
                self.startDate=self.persianDate[0];
                self.end=self.persianDate[1];
            }
            if (this.generalReportTab) {
                self.ProfitAndLoss();
            }
            if (this.profitCallTab) {
                self.profitCall();
            }
            if (this.assetCallTab) {
                self.assetCall();
            }
            if (this.profitMovingAVGCallTab) {
                self.profitMovingAVGCall();
            }
        },
        submitPersianDateRange(){
            this.Submit_filter_dateRange()
        },
        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

             
                self.startDate = new Date().toJSON().slice(0, 10);
                //  today.getFullYear();
                self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = new Date().toJSON().slice(0, 10);
                // today.getFullYear();
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },

        //----------------------------- Profit And Loss-------------------\\
        ProfitAndLoss() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/profit_and_loss?to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&warehouse_id=" +
                        this.Filter_warehouse
                )
                .then((response) => {
                    console.log(response.data.data);
                    this.infos = response.data.data;
                    this.warehouses = response.data.warehouses;
                    // Complete the animation of theprogress bar.
                    this.currency = response.data.currency;
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },
        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            // this.isLoading = true;
            if (value === null) {
                this.Filter_warehouse = "";
            }

            if (this.generalReportTab) {
                this.ProfitAndLoss();
            }
            if (this.profitCallTab) {
                this.profitCall();
            }
            if (this.assetCallTab) {
                this.assetCall();
            }
       
        },
     
    }, //end Methods

    //-----------------------------Autoload function-------------------\\

    created: function () {
        this.ProfitAndLoss();
    },
};
</script>
