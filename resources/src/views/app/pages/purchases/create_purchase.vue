<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('AddPurchase')"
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

        <validation-observer ref="create_purchase" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Purchase">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                        
                            <b-row>
                                <!-- date  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                               
                                    <validation-provider
                                        name="date"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('date') + ' ' + '*'"
                                        >
                                        
                                            <b-form-input
                                                v-if="dateFormat === CONSTANTS.GREGORIAN"
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="date-feedback"
                                                type="date"
                                                v-model="purchase.date"
                                            ></b-form-input>

                                            <!-- Hijri-Shamsi Date Picker -->
                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="purchase.date"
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
                                <!-- Supplier -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Stakeholder"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label=" $t('Stakeholder_provider') + ' ' + '*'"
                                        >
                                            <v-select :class="{ 'is-invalid': !!errors.length, }"
                                                class="pr-5"
                                                id="supplier_select_id"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="purchase.supplier_id"
                                                @input="Selected_Customer"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t(
                                                        'Choose_Stakeholder_provider'
                                                    )
                                                "
                                                :options="
                                                    suppliers.map(
                                                        (suppliers) => ({
                                                            label: suppliers.name,
                                                            value: suppliers.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-input-group-append
                                                style="
                                                    position: absolute;
                                                    right: 0;
                                                    top: 0;
                                                "
                                            >
                                                <b-button
                                                    variant="primary"
                                                    @click="New_Provider()"
                                                >
                                                    <span>
                                                        <i
                                                            class="i-Add-User"
                                                        ></i>
                                                    </span>
                                                </b-button>
                                            </b-input-group-append>
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- warehouse -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="warehouse"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('warehouse') + ' ' + '*'"
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                :disabled="details.length > 0"
                                                @input="Selected_Warehouse"
                                                v-model="purchase.warehouse_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Warehouse')
                                                "
                                                :options="
                                                    warehouses.map(
                                                        (warehouses) => ({
                                                            label: warehouses.name,
                                                            value: warehouses.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                               
                                <!-- Product -->
                                <b-col md="12" class="mb-5">
                                    <h6>{{ $t("ProductName") }}</h6>

                                    <div id="autocomplete" class="autocomplete">
                                        <input
                                            :placeholder=" $t( 'Scan_Search_Product_by_Code_Name' ) "
                                            @input=" (e) => (search_input = e.target.value) "
                                            @keyup="search(search_input)"
                                            @focus="handleFocus"
                                            @blur="handleBlur"
                                            ref="product_autocomplete"
                                            class="autocomplete-input"
                                        />
                                        <ul class="autocomplete-result-list" v-show="focused" >
                                            <li
                                                class="autocomplete-result"
                                                v-for="product_fil in product_filter"
                                                @mousedown=" SearchProduct(product_fil) "
                                            >
                                                {{
                                                    getResultValue(product_fil)
                                                }}
                                            </li>
                                        </ul>
                                    </div>
                                </b-col>

                                <!-- Order products  -->
                                <b-col md="12">
                                    <h5>{{ $t("order_products") }} *</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="bg-gray-300">
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        {{ $t("ProductName") }}
                                                    </th>

                                                    <th scope="col" v-if="is_expiryDate" > {{ $t("ExpireDate") }}</th>
                                                    <th scope="col" v-if="is_manufactureDate">  {{$t("Manufacture Date")}}</th>
                                                    <th scope="col" v-if="setting.is_batch_no_set == 1">{{ $t("BatchNo") }} </th>

                                                    <th scope="col"> {{ $t("Net_Unit_Cost") }} </th>
                                                    <th scope="col"> {{ $t("Total_Cost") }} </th>
                                                    <th scope="col"> {{ $t("Price") }} </th>
                                                    <th scope="col">  {{ $t("Current_stock") }} </th>
                                                    <th scope="col"> {{ $t("Qty") }} </th>
                                                    <th scope="col"> {{ $t("Discount") }}  </th>
                                                 
                                                    <th scope="col"> {{ $t("SubTotal") }} </th>
                                                    <th v-show=" !is_manufactureDate && is_unique_product_identifier_set " scope="col"  >
                                                        {{ $t( "Identifiers/Serial No"  ) }}
                                                    </th>

                                                    <th scope="col" class="text-center" >
                                                        <i class="fa fa-trash" ></i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="details.length <= 0">
                                                    <td colspan="11">
                                                        {{
                                                            $t(
                                                                "NodataAvailable"
                                                            )
                                                        }}
                                                    </td>
                                                </tr>

                                                <tr v-for="( detail, index ) in details" >
                                                    <td> {{ detail.detail_id }} </td>
                                                    <td>
                                                        <span>{{ detail.code }}</span> <br />
                                                        <span class="badge badge-success" v-b-tooltip.hover :title="detail.location">
                                                        {{ detail.name }}
                                                        </span>
                                                    </td>

                                                    <!-- locale="en,fa" -->

                                                    <td v-if="is_expiryDate">
                                                        
                                                        <span v-if="detail.is_expire_date == 1" style="display: flex;">
                                                            <input 
                                                                class="input-group-text bv-no-focus-ring mb-3" 
                                                                type="date"
                                                                style=" padding: 0.4em; "
                                                                v-model="detail.expiry_date"
                                                            />
                                                        </span>
                                                        <span v-else> <span class="badge badge-success" >NA</span> </span>
                                                      
                                                        <!-- </span> -->
                                                    </td>
                                                    <td v-if="is_manufactureDate" >
                                                     
                                                        <span v-if="detail.is_manufacture_date == 1" style="display: flex; ">
                                                            <input
                                                                class="input-group-text bv-no-focus-ring mb-3"
                                                                type="date"
                                                                style="padding: 0.4em;"
                                                                v-model="detail.manufacture_date" />
                                                        </span>
                                                        <span v-else> <span class="badge badge-success" >NA</span> </span>
                                                    </td>

                                                    <td v-if="setting.is_batch_no_set == 1">
                                                        <span v-if="detail.is_batch_no_set == 1"  style="display: flex; ">
                                                            
                                                            <input
                                                                class="bv-no-focus-ring mb-2"
                                                                type="text"
                                                                style="padding: 0.4em; width: 80px; "
                                                                v-model="detail.batch_no"
                                                            />
                                                        </span>
                                                        <span v-else> <span class="badge badge-success" >NA</span></span>
                                                        <!-- </span> -->
                                                    </td>

                                                    <td>
                                                        <fieldset class="form-group" id="__BVID__175" style="width: 140px" >
                                                            <div tabindex="-1" role="group" class="bv-no-focus-ring" >
                                                                <div role="group" class="input-group mb-1" >
                                                                    <div class="input-group-prepend" >
                                                                        <button
                                                                            type="button"
                                                                            class="input-group-text bv-no-focus-ring"
                                                                            style="
                                                                                cursor: pointer;
                                                                                background-color: #8b5cf6;
                                                                                color: #ffffff;
                                                                                font-weight: 500;
                                                                            "
                                                                            @click="swapCurrency( detail.currentIndex, index  ) "
                                                                        >
                                                                            {{ currencies[ detail .currentIndex ] .code }}
                                                                        </button>
                                                                    </div>
                                                                    <input  v-model.number="detail.Net_cost"
                                                                        @keyup="inputPurchase"
                                                                        @blur="checkTotalCost"
                                                                        type="text"
                                                                        placeholder="Amount"
                                                                        class="form-control"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <td>
                                                        <b-form-group style=" display: flex; align-items: center; width: 140px; ">
                                                            <b-input-group :append="currencies[detail.currentIndex ].code" >
                                                                <b-form-input
                                                                    aria-describedby="Discount-feedback"
                                                                    label="Total Cost"
                                                                    v-model.number="detail.total_cost"
                                                                    @blur="checkTotalCost"
                                                                ></b-form-input>
                                                            </b-input-group>
                                                        </b-form-group>
                                                    </td>

                                                    <td>
                                                        <fieldset class="form-group"  style="width: 120px" >
                                                            <div tabindex="-1" role="group" class="bv-no-focus-ring" >
                                                                <div role="group" class="input-group mb-1" >
                                                                    <div class="input-group-prepend" >
                                                                        <button
                                                                            type="button"
                                                                            class="input-group-text bv-no-focus-ring"
                                                                            style="
                                                                                cursor: pointer;
                                                                                background-color: #8b5cf6;
                                                                                color: #ffffff;
                                                                                font-weight: 500;
                                                                            "
                                                                            @click="swapPriceCurrency(detail.currentIndexPrice, index)"
                                                                        >
                                                                            {{ currencies[detail.currentIndexPrice].code }}
                                                                        </button>
                                                                    </div>
                                                                    <input  v-model.number="detail.price"
                                                                        @keyup="inputPurchase"
                                                                        type="text"
                                                                        placeholder="Amount"
                                                                        class="form-control"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <td>
                                                        <span class="badge badge-outline-warning" >
                                                            {{ detail.stock }}
                                                            {{ detail.unitPurchase }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="quantity">
                                                            <b-input-group>
                                                                <b-input-group-prepend>
                                                                    <span
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="decrement( detail, detail.detail_id )">-</span
                                                                    >
                                                                </b-input-group-prepend>
                                                                <input
                                                                    class="form-control"
                                                                    @keyup="
                                                                        Verified_Qty(
                                                                            detail,
                                                                            detail.detail_id
                                                                        )
                                                                    "
                                                                    :min="0.0"
                                                                    v-model.number="
                                                                        detail.quantity
                                                                    "
                                                                />
                                                                <b-input-group-append>
                                                                    <span
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            increment(
                                                                                detail,
                                                                                detail.detail_id
                                                                            )
                                                                        "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>
                                                        <span
                                                            v-if="
                                                                is_unique_product_identifier_set
                                                            "
                                                        >
                                                            <span
                                                                class="badge badge-success"
                                                                v-if="
                                                                    detail.is_unique_product_identifier_set &&
                                                                    detail.identifiers &&
                                                                    detail.quantity !==
                                                                        detail
                                                                            .identifiers
                                                                            .length
                                                                "
                                                                >{{
                                                                    detail
                                                                        .identifiers
                                                                        .length
                                                                }}

                                                                {{
                                                                    $t(
                                                                        "Identifiers_Selected"
                                                                    )
                                                                }}
                                                            </span>
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <b-form-group
                                                            style="
                                                                display: flex;
                                                                align-items: center;
                                                                width: 140px;
                                                            "
                                                        >
                                                            <b-input-group>
                                                                <b-form-input
                                                                    aria-describedby="Discount-feedback"
                                                                    label="Discount"
                                                                    v-model.number="
                                                                        detail.DiscountNet
                                                                    "
                                                                    @keyup="
                                                                        inputDiscount
                                                                    "
                                                                ></b-form-input>
                                                                <b-input-group-append>
                                                                    <b-button
                                                                        variant="light"
                                                                        @click="
                                                                            toggleDiscountDetail(
                                                                                detail.detail_id
                                                                            )
                                                                        "
                                                                        class="symbol-button"
                                                                    >
                                                                        {{
                                                                            detail.discountSymbolDetail
                                                                        }}
                                                                    </b-button>
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </b-form-group>
                                                    </td>

                                                    <td>
                                                        {{ currencies[ detail.currentIndex].code }}
                                                        {{ parseFloat( detail.subtotal ).toFixed(2) }}
                                                    </td>
                                                    <td
                                                        v-if="
                                                            is_unique_product_identifier_set
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                detail.is_unique_product_identifier_set
                                                            "
                                                        >
                                                            <button
                                                                style="
                                                                    background-color: #8b5cf6;
                                                                "
                                                                @click="
                                                                    Modal_Updat_Detail(
                                                                        detail
                                                                    )
                                                                "
                                                                class="btn btn-info btn-icon m-1"
                                                                type="button"
                                                            >
                                                                <span
                                                                    class="link-icon me-3"
                                                                    ><i
                                                                        class="i-RSS"
                                                                        style="
                                                                            color: white;
                                                                        "
                                                                    ></i
                                                                ></span>
                                                            </button>
                                                        </span>

                                                        <span
                                                            v-if="
                                                                !detail.is_unique_product_identifier_set &&
                                                                is_unique_product_identifier_set &&
                                                                !is_manufactureDate
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            Identifier Not Set
                                                            to Product
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <i
                                                            @click="
                                                                delete_Product_Detail(
                                                                    detail
                                                                )
                                                            "
                                                            class="i-Close-Window text-25 text-danger"
                                                        ></i>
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
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            currencies[
                                                                totalCurrencyId
                                                            ]?.code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                purchase.discountNet
                                                            ).toFixed(2)
                                                        }}
                                                        <span
                                                            v-if="
                                                                discountSymbol ===
                                                                '%'
                                                            "
                                                        >
                                                            ({{

                                                                    purchase.discount,

                                                            }}
                                                            %)
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Shipping") }}
                                                </td>
                                                <td>
                                                    <!-- {{ currentUser.currency }} -->
                                                    {{
                                                        currencies[
                                                            totalCurrencyId
                                                        ]?.code
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            purchase.shipping
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Balance") }}
                                                </td>
                                                <td>
                                                    {{ balance }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        >{{ $t("Total") }}</span
                                                    >
                                                </td>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.5em;
                                                        "
                                                    >
                                                    

                                                        <button
                                                            type="button"
                                                            class="input-group-text bv-no-focus-ring"
                                                            @click="
                                                                changeTheGeneralCurrency(
                                                                    totalCurrencyId
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                                background-color: #8b5cf6;
                                                                color: #ffffff;
                                                                font-weight: 500;
                                                            "
                                                        >
                                                            {{ currencies[ totalCurrencyId ]?.code }}
                                                        </button>
                                                        {{
                                                            parseFloat(
                                                                GrandTotal
                                                            ).toFixed(2)
                                                        }}</span
                                                    >
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Discount -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Discount"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Discount')">
                                            <b-input-group>
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Discount-feedback"
                                                    label="Discount"
                                                    v-model.number="
                                                        purchase.discount
                                                    "
                                                    @keyup="keyup_Discount()"
                                                ></b-form-input>
                                                <b-input-group-append>
                                                    <b-button
                                                        variant="light"
                                                        @click="toggleDiscount"
                                                        class="symbol-button"
                                                    >
                                                        {{ discountSymbol }}
                                                    </b-button>
                                                </b-input-group-append>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="Discount-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Shipping  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Shipping"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Shipping')">
                                            <b-input-group
                                                :append="
                                                    currencies[totalCurrencyId]
                                                        ?.code
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Shipping-feedback"
                                                    label="Shipping"
                                                    v-model.number="
                                                        purchase.shipping
                                                    "
                                                    @keyup="keyup_Shipping()"
                                                ></b-form-input>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="Shipping-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- customer bill number -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="
                                                    purchase.customeBillNumber
                                                "
                                            ></b-form-input>
                                        </b-input-group>
                                    </b-form-group>
                                </b-col>
                                <!-- Status  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Status"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Status') + ' ' + '*'"
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="purchase.statut"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: $t('Received'),
                                                        value: 'received',
                                                    },
                                                    {
                                                        label: $t('Pending'),
                                                        value: 'pending',
                                                    },
                                                    {
                                                        label: $t('Ordered'),
                                                        value: 'ordered',
                                                    },
                                                ]"
                                            ></v-select>

                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <b-col md="4">
                                    <validation-provider name="PaymentStatus">
                                        <b-form-group
                                            :label="$t('PaymentStatus')"
                                        >
                                            <v-select
                                                @input="Selected_PaymentStatus"
                                                :reduce="(label) => label.value"
                                                v-model="payment.status"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: $t('Paid'),
                                                        value: 'paid',
                                                    },
                                                    {
                                                        label: $t('Pending'),
                                                        value: 'pending',
                                                    },
                                                ]"
                                            ></v-select>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <b-col
                                    md="4"
                                    v-if="payment.status != 'pending'"
                                >
                                    <validation-provider
                                        name="Payment Field"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="{ valid, errors }"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('MoneyAccount') +
                                                ' ( ' +
                                                (moneyAccount?.amount ?? 0) +
                                                ' )'
                                            "
                                            class="mb-0"
                                        >
                                            <div
                                                class="d-flex g align-items-center"
                                            >
                                                <!-- Input for Amount -->
                                                <b-form-input
                                                    v-model.number="
                                                        payment.amount
                                                    "
                                                    :placeholder="
                                                        $t('Enter_Amount')
                                                    "
                                                    @keyup="
                                                        Verified_paidAmount(
                                                            payment.amount
                                                        )
                                                    "
                                                    :state="
                                                        errors.length
                                                            ? false
                                                            : valid
                                                            ? true
                                                            : null
                                                    "
                                                    class="flex-grow-1 payment-input"
                                                ></b-form-input>

                                                <!-- Dropdown for Money Account -->
                                                <v-select
                                                    :class="{
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    v-model="payment.account_id"
                                                    :options="
                                                        moneyAccounts.map(
                                                            (account) => ({
                                                                label: account.name,
                                                                value: account.id,
                                                            })
                                                        )
                                                    "
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Choose_Account')
                                                    "
                                                    @input="SelectPayment"
                                                    class="payment-dropdown flex-shrink-1"
                                                ></v-select>
                                            </div>

                                            <!-- Validation Feedback -->
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col
                                    md="4"
                                    v-if="
                                        payment.status !== 'pending' &&
                                        due < payment.amount
                                    "
                                >
                                    <validation-provider
                                        name="Payment Field"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="{ valid, errors }"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('ReturnAmount') +
                                                ' ( ' +
                                                (exchangeMoneyAccount?.amount ??
                                                    0) +
                                                ' )'
                                            "
                                            class="mb-0"
                                        >
                                            <div
                                                class="d-flex g align-items-center"
                                            >
                                                <!-- Input for Amount -->
                                                <b-form-input
                                                    v-model.number="
                                                        fromCurrencyAmmount
                                                    "
                                                    :placeholder="
                                                        $t('Enter Amount')
                                                    "
                                                    :state="
                                                        errors.length
                                                            ? false
                                                            : valid
                                                            ? true
                                                            : null
                                                    "
                                                    class="flex-grow-1 payment-input"
                                                ></b-form-input>

                                                <!-- Dropdown for Money Account -->

                                                <v-select
                                                    :class="{
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    v-model="
                                                        payment.exchangeMoneyAccount_id
                                                    "
                                                    :options="
                                                        exchangeMoneyAccounts.map(
                                                            (account) => ({
                                                                label: account.name,
                                                                value: account.id,
                                                            })
                                                        )
                                                    "
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Select Account')
                                                    "
                                                    @input="
                                                        SelectPaymentExchange
                                                    "
                                                    class="payment-dropdown flex-shrink-1"
                                                ></v-select>
                                            </div>

                                            <!-- Validation Feedback -->
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col md="12">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="purchase.notes"
                                            rows="4"
                                            class="form-control"
                                            :placeholder="$t('Afewwords')"
                                        ></textarea>
                                    </b-form-group>
                                </b-col>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-button
                                            variant="primary"
                                            @click="Submit_Purchase"
                                            :disabled="SubmitProcessing"
                                            >{{ $t("submit") }}</b-button
                                        >
                                        <div
                                            v-once
                                            class="typo__p"
                                            v-if="SubmitProcessing"
                                        >
                                            <div
                                                class="spinner sm spinner-primary mt-3"
                                            ></div>
                                        </div>
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>

        <!-- Show Modal Update Detail Product -->
        <validation-observer ref="Update_Detail_purchase">
            <b-modal
                hide-footer
                size="lg"
                id="form_Update_Detail"
                :title="detail.name"
            >
                <b-form @submit.prevent="submit_Update_Detail">
                    <b-row>
                        <b-col
                            md="12 mb-1"
                            v-show="detail.is_unique_product_identifier_set"
                        >
                            <div
                                v-for="(item, index) in identifiers"
                                :key="index"
                            >
                                <b-row class="px-3">
                                    <!-- Name -->
                                    <b-col
                                        v-for="(
                                            identifier, key
                                        ) in unique_product_identifiers"
                                        :key="key"
                                        md="10"
                                    >
                                        <validation-provider
                                            name="Name"
                                            :rules="{
                                                required: true,
                                                min: 3,
                                                max: 55,
                                            }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="`${$t(
                                                    unique_product_identifiers[
                                                        key
                                                    ]
                                                )} *`"
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Name-feedback"
                                                    label="Name"
                                                    :placeholder="`${$t(
                                                        'Enter'
                                                    )} ${$t(
                                                        unique_product_identifiers[
                                                            key
                                                        ]
                                                    )}`"
                                                    v-model="item[key]"
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Name-feedback"
                                                >
                                                    {{
                                                        validationContext
                                                            .errors[0]
                                                    }}
                                                </b-form-invalid-feedback>
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- Delete Button -->
                                    <b-col
                                        md="1"
                                        class="d-flex justify-content-center align-items-center"
                                    >
                                        <i
                                            @click="deleteIdentifiers(index)"
                                            class="i-Close-Window text-25 text-danger"
                                        ></i>
                                    </b-col>
                                </b-row>
                            </div>
                        </b-col>

                        <b-col
                            md="12 mb-1"
                            class="px-3"
                            v-show="detail.is_unique_product_identifier_set"
                        >
                            <!-- v-show="detail.is_shasi" -->
                            <p
                                class="d-flex align-items-center gap-1"
                                @click="addIdentifiers"
                            >
                                <i class="i-Add text-25 mr-1"></i>
                                <span>{{ $t("add_identifier") }}</span>
                            </p>
                        </b-col>

                        <b-col md="12">
                            <b-form-group>
                                <b-button
                                    variant="primary"
                                    type="submit"
                                    :disabled="Submit_Processing_detail"
                                    >{{ $t("submit") }}</b-button
                                >
                                <div
                                    v-once
                                    class="typo__p"
                                    v-if="Submit_Processing_detail"
                                >
                                    <div
                                        class="spinner sm spinner-primary mt-3"
                                    ></div>
                                </div>
                            </b-form-group>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <!-- Add & Edit Provider -->
        <validation-observer ref="Create_Provider">
            <b-modal
                hide-footer
                size="lg"
                id="New_Provider"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Provider">
                    <b-row>
                        <!-- Provider Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name Provider"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        v-model="provider.name"
                                        :placeholder="$t('Stakeholder')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Provider Email -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    label="email"
                                    v-model="provider.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider Phone -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="provider.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider Country -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="provider.country"
                                    :placeholder="$t('Country')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider City -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="provider.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider company_name -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Company')">
                                <b-form-input
                                    label="company_name"
                                    v-model="provider.company_name"
                                    :placeholder="$t('company_name')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- provider kata number -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('kata_number')">
                                <b-form-input
                                    label="Kata Number"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.kata_number"
                                    :placeholder="$t('kata_number')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- providerTazkiraNumber -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('TazkiraNumber')">
                                <b-form-input
                                    label="TazkiraNumber"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.TazkiraNumber"
                                    :placeholder="$t('TazkiraNumber')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider previousAddress -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('previousAddress')">
                                <b-form-input
                                    label="previousAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.previous_address"
                                    :placeholder="$t('previousAddress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider address -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('CurrentAddress')">
                                <b-form-input
                                    label="CurrentAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.address"
                                    :placeholder="$t('CurrentAddress')"
                                ></b-form-input>
                            </b-form-group>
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
        <validation-observer ref="create_account">
            <b-modal hide-footer size="lg" id="New_Account" :title="$t('Add')">
                <b-form @submit.prevent="Submit_MoneyAccount">
                    <b-row>
                        <!--  MoneyAccount  name-->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="account name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('AccountName') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :placeholder="$t('Enter_Account_name')"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="account.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Currency"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('currency') + ' ' + '*'"
                                >
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        :placeholder="$t('Choose_Currency')"
                                        v-model="account.currency"
                                        :options="
                                            currencies.map((currency) => ({
                                                label: currency.name,
                                                value: currency.id,
                                            }))
                                        "
                                        :reduce="(currency) => currency.value"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        @input="handleChangeCurrency"
                                        aria-describedby="currency-feedback"
                                    ></v-select>
                                    <b-form-invalid-feedback
                                        id="currency-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true, max: 8 }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group
                                    :label="$t('Initial_Amount') + ' ' + '*'"
                                >
                                    <b-input-group
                                        :append="
                                            currencies[currentCurrencyIndex]
                                                ? currencies[
                                                      currentCurrencyIndex
                                                  ].code
                                                : account.currency
                                        "
                                    >
                                        <b-form-input
                                            :placeholder="$t('Enter_Amount')"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="amount-feedback"
                                            label="Amount"
                                            v-model="account.amount"
                                        ></b-form-input>
                                    </b-input-group>
                                    <b-form-invalid-feedback
                                        id="Rate-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- v-model="" -->
                        <!-- class="mr-2" -->
                        <b-col
                            v-show="account.amount > 0"
                            lg="6"
                            md="6"
                            sm="12"
                        >
                            <validation-provider
                                name="Payment Type"
                                :rules="
                                    account.amount > 0
                                        ? { required: true }
                                        : { required: false }
                                "
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('PayType') + ' *'"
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
                                        v-model="account.debit_or_credit"
                                        :options="[
                                            {
                                                label: $t('Pay_Money'),
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: $t('Receive_Money'),
                                                value: 'ReceiveMoney',
                                            },
                                        ]"
                                        :placeholder="$t('Choose_payment_type')"
                                    />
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
import DatePicker from "vue-persian-datetime-picker";
import jMoment from "moment-jalaali";
import { localeConfigs, styles } from "../localeConfigs";
import VueTagsInput from "@johmun/vue-tags-input";
import { mapActions, mapGetters } from "vuex";

import NProgress from "nprogress";
import * as CONSTANTS from './../../../../store/constants.js';


export default {
    metaInfo: {
        title: "Create Purchase",
    },

    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
            currencies: [],
            expireDate: [],
            date: "",
            is_expiryDate: false,
            is_manufactureDate: false,
            detailExpirationDates: {},
            focused: false,
            date: null,
            tag: "",
            search_input: "",
            product_filter: [],
            timer: null,
            is_batch_no_set: false,
            is_unique_product_identifier_set: false,
            identifiers: [],
            unique_product_identifiers: [],

            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            suppliers: [],
            provider: {
                id: "",
                name: "",
                code: "",
                type: "supplier",
                phone: "",
                email: "",
                company_name: "",
                country: "",
                city: "",
                address: "",
                kata_number: "",
                tazkiraNo: "",
                previous_address: "",
            },
            products: [],
            details: [],
            discountSymbol: "%",
            discountSymbolDetail: "%",

            // -----------------------------------------
            moneyAccounts: [],
            moneyAccount: {},
            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            payment: {
                status: "pending",
                Reglement: "Cash",
                amount: "",
                received_amount: "",
                account_id: "",
            },
            account: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },
            currentCurrencyIndex: 0,
            accounts: [],
            balance: "",
            accountCode: "",
            accountAmount: "",
            accountId: "",
            accountAllAmount: "",
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            rateCurrency: 0,
            currId: 0,
            generalCurrencyRate: 1,

            // -----------------------------------------

            units: [],
            detail: {
                quantity: "",
                discount: "",
                Unit_cost: "",
                total_cost: "",
                discount_Method: "",
                tax_percent: "",
                tax_method: "",
                currentLocale: "en",
                expiry_date: "",
                manufacture_date: "",
                location: "",
                batch_no: "",
                //  jMoment(),
                //    ProductExpiryDate: jMoment(),
            },
            purchases: [],
            purchase: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "received",
                notes: "",
                supplier_id: "",
                warehouse_id: "",
                tax_rate: 0,
                TaxNet: 0,
                customeBillNumber: "",
                shipping: 0,
                discount: 0,
                discountNet: 0,
            },
            // cuurentLocale:"en",
            total: 0,
            GrandTotal: 0,
            totalCurrencyId: 0,
            generalCurrencyId: 1,

            product: {
                id: "",
                code: "",
                brand: "",
                stock: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discountSymbolDetail: "%",
                discount_Method: "",
                name: "",
                unitPurchase: "",
                purchase_unit_id: "",
                fix_stock: "",
                fix_cost: "",
                Net_cost: "",
                Unit_cost: "",
                Total_cost: "",
                subtotal: "",
                total_cost: "",
                price: "",
                currentIndexPrice: "",
                price_currency_id: 1,

                product_id: "",
                detail_id: "",
                taxe: "",
                currentIndex: "",
            
                tax_percent: "",
            
                tax_method: "",
                product_variant_id: "",
                type_product: "",
                is_unique_product_identifier_set: "",
                identifiers: [],
                is_expire_date: "",
                is_manufacture_date: "",
                is_batch_no_set : "",
                currency_id: 1,
                expiry_date: "",
                manufacture_date : "",
                batch_no : "",
            },
        };
    },
    computed: {
        ...mapGetters(["currentUser", "dateFormat","setting"]),
        
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        handleChangeCurrency() {
            // [this.account.currentCurrencyIndex]
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency
            );
            this.currentCurrencyIndex = index;
            // Now 'index' contains the index of the currency, or -1 if not found
        },
        //------------- Submit Validation Create & Edit Currency
        Submit_MoneyAccount() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Account();
                }
            });
        },
        //------------------------------ Modal (create Currency) -------------------------------\\
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        //----------------------------------Create new currency ----------------\\
        async Create_Account() {
            this.SubmitProcessing = true;
            try {
                const response = await axios.post("peopleAccounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency,
                    debit_or_credit:
                        this.account.amount > 0
                            ? this.account.debit_or_credit.value
                            : null,
                    people_id: this.purchase.supplier_id,
                });

                this.SubmitProcessing = false;

                // Emit event to notify other components
                Fire.$emit("Event_Acount");

                // Fetch updated account data
                this.Get_Account();

                // Show success toast
                this.makeToast(
                    "success",
                    this.$t("Create.TitleAccount"),
                    this.$t("Success")
                );
            } catch (error) {
                this.SubmitProcessing = false;

                // Check for 403 error
                if (error.response && error.response.status === 403) {
                    // Show specific message for 403 error
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                } else {
                    // Show generic error message for other errors
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                }

                // Optional: Log the error for debugging
                console.error("Error creating account:", error);
            }
        },
        //--------------------------- reset Form ----------------\\
        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },

        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                    this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];

            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.amount - this.due)) /
                this.firstMoneyAccountCurrencyRate;
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id = this.exchangeMoneyAccount.id;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;
            this.currency = this.moneyAccount.code;

            this.payment.amount =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.generalCurrencyRate;
            this.due =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.generalCurrencyRate;

            console.log(this.moneyAccount);
            console.log("ori", this.payment.origin_payment);
            console.log(" payment.amount", this.payment.amount);
            console.log(" this.due", this.due);

            if (this.due == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
            }
        },

        Selected_PaymentStatus(value) {
            if (value == "paid") {
                console.log(this.payment, value);
                var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                this.payment.amount = payment_amount;
                // this.payment.received_amount = payment_amount
            } else {
                this.payment.amount = 0;
                this.payment.received_amount = 0;
            }
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.amount - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }
            if (this.due == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
            }
        },

        toggleDiscount() {
            // Toggle between '%' and 'AFG'
            this.discountSymbol =
                this.discountSymbol === "%"
                    ? `${this.currencies[this.totalCurrencyId]?.code}`
                    : "%";
            this.Calcul_Total();
        },
        toggleDiscountDetail(detail_id) {
            const detailIndex = this.details.findIndex((detail) => detail.detail_id === detail_id);
            if (detailIndex !== -1) {
                const detail = this.details[detailIndex];
                detail.discountSymbolDetail = detail.discountSymbolDetail === "%"
                ? `${this.currencies[detail.currentIndex]?.code}`
                : "%";
        this.details = [...this.details];
      }
      this.Calcul_Total();
    },
        addIdentifiers() {
            this.identifiers.push({});
        },
        // Remove a record from the array
        deleteIdentifiers(index) {
            this.identifiers.splice(index, 1);
        },
        inputDiscount() {
            // console.log(this.details[index].subtotal, this.details[index].discount,this.details[index].quantity)
            // this.details[index].subtotal = this.details[index].subtotal - (this.details[index].DiscountNet * this.details[index].quantity);
            this.Calcul_Total();
        },
        changeTheGeneralCurrency(previousCurrencyId) {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;

            this.purchase.TaxNet =
                (this.purchase.TaxNet /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;
            this.purchase.shipping =
                (this.purchase.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;

            this.generalCurrencyId = this.currencies[this.totalCurrencyId].id;
            this.generalCurrencyRate =
                this.currencies[this.totalCurrencyId].rate;
            this.Calcul_Total();
            if (this.payment.status == "paid") {
                console.log(this.payment);
                var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                // this.payment.origin_payment=payment_amount;
                this.payment.amount = payment_amount;
            }
        },

        swapCurrency(previousCurrencyId, i) {
            this.details[i].currentIndex = (this.details[i].currentIndex + 1) % this.currencies.length;
      

            this.details[i].currency_id = this.currencies[this.details[i].currentIndex].id;

            this.details[i].Net_cost = (this.details[i].Net_cost / this.currencies[previousCurrencyId].rate) * 
                this.currencies[this.details[i].currentIndex].rate;

            this.details[i].total_cost = (this.details[i].total_cost / this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndex].rate;

    
            this.Update_Detail();
        },

        swapPriceCurrency(previousCurrencyId, i) {
            
            this.details[i].currentIndexPrice = (this.details[i].currentIndexPrice + 1) % this.currencies.length;
        
            this.details[i].price_currency_id = this.currencies[this.details[i].currentIndexPrice].id;

            this.details[i].price = (this.details[i].price / this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndexPrice].rate;

            this.Update_Detail();
        },

        handleDateChange(i) {
            if (this.details[i].currentLocale == "en") {
                this.details[i].ProductExpiryDate = jMoment(
                    this.details[i].expiry_date,
                    "jYYYY/jM/jD"
                ).format("YYYY/MM/DD");
                this.details[i].expiry_date = "";
            } else {
                this.details[i].ProductExpiryDate = this.details[i].expiry_date;
            }
        },

        changeLocale() {
            for (let i = 0; i < this.details; i++) {
                if (this.details[i].currentLocale == "en") {
                    this.details[i].currentLocale = "fa";
                    this.product.currentLocale = "fa";
                } else {
                    this.details[i].currentLocale = "en";
                    this.product.currentLocale = "en";
                }
            }
            this.Update_Detail();
            // this.handleDateChange()
        },
        inputPurchase() {
            // console.log(this.details);
            this.Update_Detail();
        },
        checkTotalCost() {
            for (var i = 0; i < this.details.length; i++) {
                const totalCost = this.details[i].total_cost;
                const netCost = this.details[i].Net_cost;
                const isValid = /^\d*\.?\d*$/.test(totalCost);
                const isValidNetCost = /^\d*\.?\d*$/.test(netCost);

                if (!isValid) {
                    this.details[i].total_cost = "0";
                }
                if (!isValidNetCost) {
                    this.details[i].Net_cost = "0";
                }

                if (this.details[i].total_cost < this.details[i].Net_cost) {
                    this.details[i].total_cost = this.details[i].Net_cost;
                    this.makeToast(
                        "warning",
                        this.$t(
                            `total cost for item ${this.details[i].name} cannot be less than net cost.`
                        ),
                        this.$t("Failed")
                    );
                }
            }
        },

        //--- Submit Validate Create Purchase
        Submit_Purchase() {
            this.$refs.create_purchase.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Purchase();
                }
            });
        },
        //---Submit Validation Update Detail
        submit_Update_Detail() {
            this.$refs.Update_Detail_purchase.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.detail.identifiers = this.identifiers;

                    console.log("submit updagte detail");
                    this.Update_Detail();
                }
            });
        },

        showNotifDuplicate() {
            this.makeToast(
                "warning",
                this.$t("VariantDuplicate"),
                this.$t("Warning")
            );
        },
        //---Validate State Fields
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //---------------------- get_units ------------------------------\\
        get_units(value) {
            axios
                .get("get_units?id=" + value)
                .then(({ data }) => (this.units = data));
        },

        //------ Show Modal Update Detail Product
        Modal_Updat_Detail(detail) {
            NProgress.start();
            NProgress.set(0.1);
            this.detail = {};

            this.identifiers = [];
            this.tag = "";
            this.detail.name = detail.name;
            this.get_units(detail.product_id);
            this.detail.detail_id = detail.detail_id;
            this.detail.purchase_unit_id = detail.purchase_unit_id;
            this.detail.Unit_cost = detail.Unit_cost;
            this.detail.tax_method = detail.tax_method;
            this.detail.fix_cost = detail.fix_cost;
            this.detail.fix_stock = detail.fix_stock;
            this.detail.stock = detail.stock;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.tax_percent = detail.tax_percent;
            this.detail.is_unique_product_identifier_set =
                detail.is_unique_product_identifier_set;
            this.identifiers = detail.identifiers;

            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        //------ Submit Update Detail Product

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    this.details[i].identifiers = this.detail.identifiers;
                    this.$forceUpdate();
                }
            }
            this.Calcul_Total();

            setTimeout(() => {
                NProgress.done();
                this.Submit_Processing_detail = false;
                this.$bvModal.hide("form_Update_Detail");
            }, 1000);
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        // Search Products
        search() {
            if (this.timer) {
                clearTimeout(this.timer);
                this.timer = null;
            }

            if (this.search_input.length < 1) {
                return (this.product_filter = []);
            }
            if ( this.purchase.warehouse_id != "" && this.purchase.warehouse_id != null ) {
                this.timer = setTimeout(() => {
                    const product_filter = this.products.filter(
                        (product) =>
                            product.code === this.search_input ||
                            product.barcode.includes(this.search_input)
                    );
                    if (product_filter.length === 1) {
                        this.SearchProduct(product_filter[0]);
                    } else {
                        this.product_filter = this.products.filter(
                            (product) => {
                                return (
                                    product.name
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        ) ||
                                    product.brand
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        ) ||
                                    product.code
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        ) ||
                                    product.barcode
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        )
                                );
                            }
                        );
                    }
                }, 800);
            } else {
                this.makeToast(
                    "warning",
                    this.$t("SelectWarehouse"),
                    this.$t("Warning")
                );
            }
        },

        // get Result Value Search Products

        getResultValue(result) {

            const brandDisplay = result.brand ? `(${result.brand})` : "";
            const displayCategory = result.category ? `(${result.category})` : "";
            return `${result.code} (${result.name}) ${brandDisplay} ${displayCategory} (${result.qte})`;

        },

        // Submit Search Products

        SearchProduct(result) {
            this.product = {};
            console.log(result);
            if (this.details.length > 0 && this.details.some((detail) => detail.code === result.code)) {
                this.makeToast( "warning", this.$t("AlreadyAdd"), this.$t("Warning"));
            } else {

                this.product  = result;
                this.product.code = result.code;
                this.product.quantity = 1;
                this.product.stock = result.qte_purchase;
                this.product.fix_stock = result.qte;
                this.product.product_variant_id = result.product_variant_id;

                console.log(this.product);

                this.Get_Product_Details(result.id);
            }

            this.search_input = "";
            this.$refs.product_autocomplete.value = "";
            this.product_filter = [];
        },

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            this.search_input = "";
            this.product_filter = [];
            this.Get_Products_By_Warehouse(value);
        },

        //------------------------------------ Get Products By Warehouse -------------------------\\

        Get_Products_By_Warehouse(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "get_Products_by_warehouse/" +
                        id +
                        "?stock=" +
                        0 +
                        "&isPurchase=" +
                        true
                )
                .then((response) => {
                    this.products = response.data.data;
                    NProgress.done();
                })
                .catch((error) => {});
        },

        //----------------------------------------- Add product -------------------------\\
        add_product() {
            if (this.details.length > 0) {
                // this.Last_Detail_id();
                this.product.detail_id = this.details.length + 1;
            } else if (this.details.length === 0) {
                this.product.detail_id = 1;
            }
            
            this.details.unshift(this.product);

            if (this.product.is_unique_product_identifier_set) {
                this.Modal_Updat_Detail(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    this.details[i].quantity++;
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    // if (detail.quantity - 1 > 0) {
                    this.details[i].quantity--;
                    // }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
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

        //-----------------------------------------Calcul Total ------------------------------\\
        Calcul_Total() {
            this.total = 0;

            for (var i = 0; i < this.details.length; i++) {
                var tax = this.details[i].taxe * this.details[i].quantity;

                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * (this.details[i].Net_cost + tax)
                );
                //!detail discount
                let detailDiscount = this.details[i].DiscountNet;
                if (this.details[i].discountSymbolDetail === "%") {
                    detailDiscount = parseFloat(
                        (this.details[i].subtotal *
                            this.details[i].DiscountNet) /
                            100
                    );
                }
                this.details[i].subtotal = parseFloat(
                    this.details[i].subtotal -
                        // this.details[i].DiscountNet * this.details[i].quantity
                        detailDiscount
                );
                //!end discount
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndex]
                                .rate) *
                            this.currencies[this.totalCurrencyId].rate
                );
            }

            if (this.discountSymbol === "%") {
                this.purchase.discountNet = parseFloat(
                    (this.total * this.purchase.discount) / 100
                );
            } else {
                this.purchase.discountNet = this.purchase.discount;
            }

            const total_without_discount = parseFloat(
                this.total - this.purchase.discountNet
            );
            this.purchase.TaxNet = parseFloat(
                (total_without_discount * this.purchase.tax_rate) / 100
            );
            this.GrandTotal = parseFloat(
                total_without_discount +
                    this.purchase.TaxNet +
                    this.purchase.shipping
            );

            this.payment.origin_payment = this.GrandTotal;
            this.due = this.GrandTotal;

            var grand_total = parseFloat(this.GrandTotal).toFixed(2);
            this.GrandTotal = parseFloat(grand_total);

            this.moneyAccount =
                this.moneyAccounts.find(
                    (account) => account.currency_id === this.generalCurrencyId
                ) || {};
            this.payment.account_id = this.moneyAccount["id"];
            this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                (account) => account.currency_id === this.generalCurrencyId
            );
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.exchangeMoneyAccount.rate = this.exchangeMoneyAccount.rate;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

            if (this.payment.status == "paid") {
                this.payment.amount = this.GrandTotal;
            }
        },

        //-----------------------------------Delete Detail Product ------------------------------\\
        delete_Product_Detail(product) {
            
            this.details = this.details.filter((item) => item.code !== product.code);
            this.details.map((item, index) => {
                item.detail_id = this.details.length - index;
                return item;
            });
            this.Calcul_Total();
        },

        //---------- keyup OrderTax
        keyup_OrderTax() {
            if (isNaN(this.purchase.tax_rate)) {
                this.purchase.tax_rate = 0;
            } else if (this.purchase.tax_rate == "") {
                this.purchase.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.purchase.discount)) {
                this.purchase.discount = 0;
            } else if (this.purchase.discount == "") {
                this.purchase.discount = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.purchase.shipping)) {
                this.purchase.shipping = 0;
            } else if (this.purchase.shipping == "") {
                this.purchase.shipping = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //-----------------------------------Verified Form Validation ------------------------------\\
        verifiedForm() {
            if (this.details.length <= 0) {
                this.makeToast(
                    "warning",
                    this.$t("AddProductToList"),
                    this.$t("Warning")
                );
                return false;
            } else {
                var count = 0;
                for (var i = 0; i < this.details.length; i++) {
                    if (
                        this.details[i].quantity == "" ||
                        this.details[i].quantity === 0
                    ) {
                        count += 1;
                    }
                }

                if (count > 0) {
                    this.makeToast(
                        "warning",
                        this.$t("AddQuantity"),
                        this.$t("Warning")
                    );
                    return false;
                } else {
                    return true;
                }
            }
        },

        //--------------------------------- Create Purchase -------------------------\\
        Create_Purchase() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.

                // this.Update_Detail

                NProgress.start();
                NProgress.set(0.1);
                axios
                    .post("purchases", {
                        date: this.purchase.date,
                        people_id: this.purchase.supplier_id,
                        warehouse_id: this.purchase.warehouse_id,
                        statut: this.purchase.statut,
                        notes: this.purchase.notes,
                        customeBillNumber: this.purchase.customeBillNumber,
                        tax_rate: this.purchase.tax_rate ? this.purchase.tax_rate  : 0,
                        TaxNet: this.purchase.TaxNet ? this.purchase.TaxNet : 0,
                        discount: this.purchase.discount ? this.purchase.discount  : 0,
                        discount_symbol: this.discountSymbol,
                        discountNet: this.purchase.discountNet ? this.purchase.discountNet : 0,
                        shipping: this.purchase.shipping ? this.purchase.shipping  : 0,
                        generalCurrencyId: this.generalCurrencyId,
                        account: this.moneyAccount,
                        statement_amount: this.accountAmount,
                        payment: this.payment,
                        exchangeMoneyAccount_id: this.fromCurrencyAmmount > 0 ? this.exchangeMoneyAccount.id  : null,
                        exchangeAmount: this.fromCurrencyAmmount > 0  ? this.fromCurrencyAmmount  : 0,
                        amount: parseFloat(this.payment.amount).toFixed(2),
                        GrandTotal: this.GrandTotal,
                        details: this.details,
                    })
                    .then((response) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();

                        this.makeToast(
                            "success",
                            this.$t("Create.TitlePurchase"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({ name: "index_purchases" });
                    })
                    .catch((error) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                        this.SubmitProcessing = false;
                    });
            }
        },

        //-------------------------------- Get Last Detail Id -------------------------\\
        Last_Detail_id() {
            this.product.detail_id = 0;
            var len = this.details.length;
            this.product.detail_id = this.details[len - 1].detail_id + 1;
        },

        //---------------------------------Get Product Details ------------------------\\

        Get_Product_Details(product_id, discountSymbolDetail = "%") {
            axios
                .get( `products/${product_id}?variant_id=${ this.product.product_variant_id != null ? this.product.product_variant_id : ""}`)
                .then((response) => {
                    console.log(response.data, "get_product_details");
                
                    this.product.discount = 0;
                   
                

                    this.product.DiscountNet = 0;
                    this.product.discountSymbolDetail = discountSymbolDetail;
                    this.product.discount_Method = "2";
                    this.product.product_id = response.data.id;
                    this.product.name = response.data.name;

                    this.product.Net_cost = response.data.Net_cost;
                    this.product.Unit_cost = response.data.Unit_cost;
                    this.product.total_cost = response.data.Net_cost;
                    this.product.currentIndex = response.data.currentIndex;

                    this.product.price = response.data.price;
                    this.product.currentIndexPrice = response.data.currentIndexPrice;
                    this.product.price_currency_id = response.data.price_currency_id;
                   
                    this.product.taxe = response.data.tax_cost;
                    this.product.tax_method = response.data.tax_method;
                    this.product.tax_percent = response.data.tax_percent;
                    this.product.unitPurchase = response.data.unitPurchase;
                    this.product.fix_cost = response.data.fix_cost;
                    this.product.purchase_unit_id = response.data.purchase_unit_id;
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;
                    this.product.tag = "";
                    this.product.identifiers = [];
                    this.product.currentLocale = response.data.currentLocale;
                    this.product.currency_id = response.data.currency_id;
                    this.product.type_product = response.data.type_product;

                    this.product.is_batch_no_set = response.data.is_batch_no_set;
                    this.product.is_expire_date = response.data.is_expire_date;
                    this.product.is_manufacture_date = response.data.is_manufacture_date;

                    this.product.manufacture_date = response.data.manufacture_date;
                    this.product.expiry_date = response.data.expiry_date;
                    this.product.batch_no = response.data.batch_no;

                    this.add_product();
                    this.Calcul_Total();
                });
        },
        //------------- Submit Validation Create & Edit Provider
        Submit_Provider() {
            this.$refs.Create_Provider.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Provider();
                    }
                }
            });
        },

        //---------------------------- Create Provider  -----------------------\\
        Create_Provider() {
            axios
                .post("people", {
                    name: this.provider.name,
                    type: "supplier",
                    email: this.provider.email,
                    phone: this.provider.phone,
                    company_name: this.provider.company_name,
                    country: this.provider.country,
                    city: this.provider.city,
                    address: this.provider.address,
                    kata_number: this.provider.kata_number,
                    tazkiraNo: this.provider.TazkiraNumber,
                    previous_address: this.provider.previous_address,
                })
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleSupplier"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Provider");
                    this.suppliers.push(response.data.people);
                    let lastSupplier =
                        this.suppliers[this.suppliers.length - 1];
                    this.purchase.supplier_id = lastSupplier["id"];
                    this.Get_Account();
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },

        //--------------------------------- Reset Form -----------------------\\
        reset_Form() {
            this.provider = {
                id: "",
                name: "",
                phone: "",
                email: "",
                country: "",
                company_name: "",
                city: "",
                address: "",
            };
        },
        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Customer(value) {
            this.Get_Account();

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },
        //------------------------------ Show Reports -------------------------\\
        Get_Account() {
            axios
                .get("specificPeopleAccounts/" + this.purchase.supplier_id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.balance = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },

        //---------------------------------------Get Elements Purchase ------------------------------\\
        GetElements() {
            axios
                .get("purchases/create")
                .then((response) => {
                    console.log(response.data, "createpurchase");
                    this.currencies = response.data.currenices;

                    this.generalCurrencyId = response.data.currency_id;
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });
                    this.suppliers = response.data.suppliers;
                    this.purchase.supplier_id = this.suppliers[0]["id"];

                    this.warehouses = response.data.warehouses;
                    this.isLoading = false;
                    this.purchase.warehouse_id = response.data.defaultWarehouse;
                    this.is_expiryDate = parseInt(response.data.is_expiryDate_set);
                    this.is_manufactureDate = parseInt( response.data.is_manufactureDate_set);
                    this.is_batch_no_set = parseInt(response.data.is_batch_no_set);

                    if (response.data.defaultWarehouse != "") {
                        this.Get_Products_By_Warehouse(
                            response.data.defaultWarehouse
                        );
                    }
                    this.is_unique_product_identifier_set = parseInt(
                        response.data.is_unique_product_identifier_set
                    );
                    this.unique_product_identifiers =
                        response.data.unique_product_identifiers;
                    this.Get_Account();
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
        //------------------------------ Show Modal (create Provider) -------------------------------\\
        New_Provider() {
            this.reset_Form();
            this.editmode = false;

            this.$bvModal.show("New_Provider");
        },
    },

    //-----------------------------  Created function-------------------
    created() {
        this.GetElements();
        Fire.$on("Event_Acount", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_Account");
            }, 500);
        });
        jMoment.updateLocale("fa", {
            jMonths: [
                "حمل",
                "ثور",
                "جوزا",
                "سرطان",
                "اسد",
                "سنبله",
                "میزان",
                "عقرب",
                "قوس",
                "جدی",
                "دلو",
                "حوت",
            ],
            jMonthsShort: [
                "حمل",
                "ثور",
                "جوزا",
                "سرطان",
                "اسد",
                "سنبله",
                "میزان",
                "عقرب",
                "قوس",
                "جدی",
                "دلو",
                "حوت",
            ],
        });

        // this.changeLocale();
    },
    components: { DatePicker, VueTagsInput },
};
</script>

<style>
/* #supplier_select_id{
    text-align: left !important;

} */
.symbol-button {
    background-color: #e9ecef; /* Match the input field background */
    color: #495057; /* Match text color */
    height: 100%; /* Ensure full height */
    padding: 0 10px; /* Adjust padding */
    font-size: 1rem; /* Match font size */
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
