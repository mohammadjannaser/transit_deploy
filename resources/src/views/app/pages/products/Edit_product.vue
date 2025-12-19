<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('EditProduct')" :folder="$t('Products')" />

<div class="mr-5">
                <a href="https://www.youtube.com/watch?v=OKeLdpXPTwE" target="_blank"  v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Edit_Product" v-if="!isLoading">
            <b-form
                @submit.prevent="Submit_Product"
                enctype="multipart/form-data"
            >
                <b-row>
                    <b-col md="8" class="mb-2">
                        <b-card>
                            <b-row>
                                <!-- Name -->
                                <b-col md="6">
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
                                            :label="
                                                $t('Name_product') + ' ' + '*'
                                            "
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="Name-feedback"
                                                label="Name"
                                                :placeholder="
                                                    $t('Enter_Name_Product')
                                                "
                                                v-model="product.name"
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

                                <!-- Code Product"-->
                                <b-col md="6">
                                    <validation-provider
                                        name="Code Product"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('CodeProduct') + ' ' + '*'
                                            "
                                        >
                                            <div class="input-group">
                                                <b-form-input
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
                                                    aria-describedby="CodeProduct-feedback"
                                                    v-model="product.code"
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="CodeProduct-feedback"
                                                    >{{
                                                        errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </div>
                                            <!-- <span>{{
                                                $t(
                                                    "Scan_your_barcode_and_select_the_correct_symbology_below"
                                                )
                                            }}</span> -->
                                            <b-alert
                                                show
                                                variant="danger"
                                                class="error mt-1"
                                                v-if="code_exist != ''"
                                                >{{ code_exist }}</b-alert
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Category -->
                                <b-col md="6">
                                    <validation-provider
                                        name="category"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Categorie') + ' ' + '*'"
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
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Category')
                                                "
                                                v-model="product.category_id"
                                                :options="
                                                    categories.map(
                                                        (categories) => ({
                                                            label: categories.name,
                                                            value: categories.id,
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

                                <!-- Brand  -->
                                <b-col md="6">
                                    <b-form-group :label="$t('Brand')">
                                        <v-select
                                            :placeholder="$t('Choose_Brand')"
                                            :reduce="(label) => label.value"
                                            v-model="product.brand_id"
                                            :options="
                                                brands.map((brands) => ({
                                                    label: brands.name,
                                                    value: brands.id,
                                                }))
                                            "
                                        />

                                        <!-- <b-input-group-append
                                            style="
                                                position: absolute;
                                                right: 0;
                                                top: 0;
                                            "
                                        >
                                            <b-button
                                                variant="primary"
                                                @click="New_Brand()"
                                            >
                                                <span>
                                                    <i
                                                        class="i-Add header-icon"
                                                    ></i>
                                                </span>
                                            </b-button>
                                        </b-input-group-append> -->
                                    </b-form-group>
                                </b-col>

                                
                                <b-col md="12">
                                    <b-form-group :label="$t('Description')">
                                        <textarea
                                            rows="4"
                                            class="form-control"
                                            :placeholder="$t('Afewwords')"
                                            v-model="product.note"
                                        ></textarea>
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card>

                        <b-card class="mb-2 mt-2">
                            <b-row>
                                <b-col md="6" >
                                    <validation-provider
                                        name="Product Type"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group

                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('ProductType') + ' ' + '*'
                                            "
                                        >
                                            <v-select
                                            :disabled="true"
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
                                                v-model="product.type_product"
                                                class="required"
                                                required
                                                @input="handleProductTypeChange"
                                                :placeholder="
                                                    $t('Choose_Unit_Product')
                                                "
                                                :reduce="
                                                    (option) => option.value
                                                "
                                                :options="[
                                                    {
                                                        label: 'Standard Product',
                                                        value: 'standard',
                                                    },
                                                    {
                                                        label: 'Variant Product',
                                                        value: 'variant',
                                                    },
                                                    {
                                                        label: 'Service Product',
                                                        value: 'service',
                                                    },
                                                ]"
                                                :value="{
                                                    label: 'Standard Product',
                                                    value: 'standard',
                                                }"
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- product cost new start here  -->

                                <b-col
                                    md="6"
                                    v-if="product.type_product == 'standard'"
                                >
                                    <validation-provider
                                        name="Product Cost"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('ProductCost') + ' ' + '*'
                                            "
                                        >
                                            <fieldset
                                                class="form-group"
                                                id="__BVID__175"
                                            >
                                                <div
                                                    tabindex="-1"
                                                    role="group"
                                                    class="bv-no-focus-ring"
                                                >
                                                    <div
                                                        role="group"
                                                        class="input-group mb-1"
                                                    >
                                                        <div
                                                            class="input-group-prepend"
                                                        >
                                                            <button
                                                                type="button"
                                                                class="input-group-text bv-no-focus-ring"
                                                                style="
                                                                    cursor: pointer;
                                                                    background-color: #8b5cf6;
                                                                    color: #ffffff;
                                                                    font-weight: 500;
                                                                "
                                                                @click="
                                                                    swapCurrency
                                                                "
                                                            >
                                                                {{
                                                                    currencies[
                                                                        currentIndexCost
                                                                    ].code
                                                                }}
                                                            </button>
                                                        </div>
                                                        <input
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="ProductCost-feedback"
                                                            label="Cost"
                                                            :placeholder="
                                                                $t(
                                                                    'Enter_Product_Cost'
                                                                )
                                                            "
                                                            v-model="
                                                                product.cost
                                                            "
                                                            type="text"
                                                            class="form-control"
                                                        />
                                                        <!-- placeholder="Enter_Product_Cost" -->
                                                    </div>
                                                </div>
                                            </fieldset>
                                            <b-form-invalid-feedback
                                                id="ProductCost-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- product cost new end here -->

                                <!-- product  price start here -->

                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'service'
                                    "
                                >
                                    <validation-provider
                                        name="Product Price"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('ProductPrice') + ' ' + '*'
                                            "
                                        >
                                            <fieldset
                                                class="form-group"
                                                id="__BVID__175"
                                            >
                                                <div
                                                    tabindex="-1"
                                                    role="group"
                                                    class="bv-no-focus-ring"
                                                >
                                                    <div
                                                        role="group"
                                                        class="input-group mb-1"
                                                    >
                                                        <div
                                                            class="input-group-prepend"
                                                        >
                                                            <button
                                                                type="button"
                                                                class="input-group-text bv-no-focus-ring"
                                                                style="
                                                                    cursor: pointer;
                                                                    background-color: #8b5cf6;
                                                                    color: #ffffff;
                                                                    font-weight: 500;
                                                                "
                                                                @click="
                                                                    swapCurrency1
                                                                "
                                                            >
                                                                {{
                                                                    currencies[
                                                                        currentIndexPrice
                                                                    ].code
                                                                }}
                                                            </button>
                                                        </div>
                                                        <input
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="ProductCost-feedback"
                                                            label="Cost"
                                                            :placeholder="
                                                                $t(
                                                                    'Enter_Product_Price'
                                                                )
                                                            "
                                                            v-model="
                                                                product.price
                                                            "
                                                            type="text"
                                                            class="form-control"
                                                        />
                                                        <!-- placeholder="Enter_Product_Price" -->
                                                    </div>
                                                </div>
                                            </fieldset>
                                            <b-form-invalid-feedback
                                                id="ProductCost-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- product price end here -->

                                <!-- Unit Product -->
                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'variant'
                                    "
                                >
                                <validation-provider name="Unit Product" :rules="{ required: true }">
                      <b-form-group slot-scope="{ valid, errors }" :label="$t('UnitProduct') + ' ' + '*'">
                        <v-select :class="{ 'is-invalid': !!errors.length }"
                          :state="errors[0] ? false : (valid ? true : null)" v-model="product.unit_id" class="required"
                          required @input="Selected_Unit" :placeholder="$t('Choose_Unit_Product')"
                          :reduce="label => label.value"
                          :options="units.map(units => ({ label: units.name, value: units.id }))"
                          :disabled="true" />
                        <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                      </b-form-group>
                    </validation-provider>
                                </b-col>

                                <!-- Unit Purchase -->
                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'variant'
                                    "
                                >
                                <validation-provider
                                      name="Unit Purchase"
                                      :rules="{ required: true }"
                                  >
                                      <b-form-group
                                          slot-scope="{ valid, errors }"
                                          :label="
                                              $t('UnitPurchase') + ' ' + '*'
                                          "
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
                                              v-model="
                                                  product.unit_purchase_id
                                              "
                                              :placeholder="
                                                  $t('Choose_Unit_Purchase')
                                              "
                                              :reduce="(label) => label.value"
                                              :options="
                                                  units_sub.map(
                                                      (units_sub) => ({
                                                          label: units_sub.name,
                                                          value: units_sub.id,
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
                                <!-- Unit Sale -->
                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'variant'
                                    "
                                >
                                <validation-provider name="Unit Sale" :rules="{ required: true }">
                      <b-form-group slot-scope="{ valid, errors }" :label="$t('UnitSale') + ' ' + '*'">
                        <v-select :class="{ 'is-invalid': !!errors.length }"
                          :state="errors[0] ? false : (valid ? true : null)" v-model="product.unit_sale_id"
                          :placeholder="$t('Choose_Unit_Sale')" :reduce="label => label.value"
                          :options="units_sub.map(units_sub => ({ label: units_sub.name, value: units_sub.id }))"
                          :disabled="true"
                           />
                        <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                      </b-form-group>
                    </validation-provider>


                                </b-col>

                                <!-- Generic name -->
                                <b-col
                                    md="6"
                                    v-if="
                                        is_expiryDate_set &&
                                        product.type_product == 'standard'
                                    "
                                >
                                    <validation-provider
                                        name="Generic Name"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Generic Name')"
                                        >
                                            <b-form-input
                                                aria-describedby="Name-feedback"
                                                label="Generic Name"
                                                :placeholder="
                                                    $t('Enter Generic Name')
                                                "
                                                v-model="product.generic_name"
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

                                <!-- Location  -->
                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'variant'
                                    "
                                >
                                    <validation-provider
                                        name="Location"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Location')">
                                            <b-form-input
                                                aria-describedby="Name-feedback"
                                                label="Location"
                                                :placeholder="
                                                    $t('Enter Location')
                                                "
                                                v-model="product.location"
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
                                <!-- Stock Alert -->
                                <b-col
                                    md="6"
                                    v-if="
                                        product.type_product == 'standard' ||
                                        product.type_product == 'variant'
                                    "
                                >
                                    <validation-provider
                                        name="Stock Alert"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('StockAlert')">
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="StockAlert-feedback"
                                                label="Stock alert"
                                                :placeholder="
                                                    $t('Enter_Stock_alert')
                                                "
                                                v-model="product.stock_alert"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="StockAlert-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- expiter Alert -->
                                <b-col
                                    md="6"
                                    v-if="
                                        is_expiryDate_set &&
                                        product.type_product == 'standard'
                                    "
                                >
                                    <validation-provider
                                        name="Expire Alert"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Expire Alert (Days)')"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="StockAlert-feedback"
                                                label="Expire Alert (Days)"
                                                :placeholder="
                                                    $t('Enter Expire Alert')
                                                "
                                                v-model="product.expire_alert"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="StockAlert-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col
                                    md="12"
                                    v-if="product.type_product == 'variant'"
                                >
                                    <div
                                        class="col-md-9 mb-3 mt-3"
                                        style="padding-left: 0px"
                                    >
                                        <div
                                            class="d-flex"
                                            style="padding-left: 0px"
                                        >
                                            <input
                                                placeholder="Enter the Variant"
                                                type="text"
                                                name="variant"
                                                class="form-control"
                                                v-model="variantName"
                                                style="height: 40px"
                                            />
                                            <a
                                                class="ms-3 btn btn-md btn-primary"
                                                @click="addVariants"
                                                style="
                                                    color: rgb(255, 255, 255);
                                                    margin-left: 10px;
                                                "
                                                >Create</a
                                            >
                                        </div>
                                    </div>
                                </b-col>

                                <div
                                    class="col-md-9"
                                    v-if="product.type_product == 'variant'"
                                >
                                    <div class="table-responsive">
                                        <table
                                            class="table table-hover table-sm"
                                        >
                                            <thead class="bg-gray-300">
                                                <tr>
                                                    <th scope="col">
                                                        Variant code
                                                    </th>
                                                    <th scope="col">
                                                        Variant Name
                                                    </th>
                                                    <th scope="col">
                                                        Variant cost
                                                    </th>
                                                    <th scope="col">
                                                        Variant price
                                                    </th>
                                                    <th scope="col"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!---->
                                              
                                                <tr
                                                    v-if="
                                                        variants.length > 0
                                                    "
                                                    v-for="(
                                                        item, index
                                                    ) in variants"
                                                    :key="index"
                                                >
                                                    <td>
                                                        <input
                                                            required="required"
                                                            v-model="item.code"
                                                            class="form-control"
                                                        />
                                                    </td>
                                                    <td>
                                                        <input
                                                            required="required"
                                                            v-model="item.text"
                                                            class="form-control"
                                                        />
                                                    </td>
                                                    <td>
                                                        <div
                                                            role="group"
                                                            class="input-group mb-1"
                                                        >
                                                            <div
                                                                class="input-group-prepend"
                                                            >
                                                                <button
                                                                    type="button"
                                                                    class="input-group-text bv-no-focus-ring"
                                                                    style="
                                                                        cursor: pointer;
                                                                        background-color: #8b5cf6;
                                                                        color: #ffffff;
                                                                        font-weight: 500;
                                                                    "
                                                                    @click="
                                                                        swapCurrencyCostVariant(
                                                                            index
                                                                        )
                                                                    "
                                                                >
                                                                    {{
                                                                        currencies[
                                                                            item
                                                                                .currentIndexCost
                                                                        ].code
                                                                    }}
                                                                </button>
                                                            </div>
                                                            <input
                                                                required="required"
                                                                v-model="
                                                                    item.cost
                                                                "
                                                                class="form-control"
                                                            />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div
                                                            role="group"
                                                            class="input-group mb-1"
                                                        >
                                                            <div
                                                                class="input-group-prepend"
                                                            >
                                                                <button
                                                                    type="button"
                                                                    class="input-group-text bv-no-focus-ring"
                                                                    style="
                                                                        cursor: pointer;
                                                                        background-color: #8b5cf6;
                                                                        color: #ffffff;
                                                                        font-weight: 500;
                                                                    "
                                                                    @click="
                                                                        swapCurrencyPriceVariant(
                                                                            index
                                                                        )
                                                                    "
                                                                >
                                                                    {{
                                                                        currencies[
                                                                            item
                                                                                .currentIndexPrice
                                                                        ].code
                                                                    }}
                                                                </button>
                                                            </div>
                                                            <input
                                                                required="required"
                                                                v-model="
                                                                    item.price
                                                                "
                                                                class="form-control"
                                                            />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a
                                                            title="Delete"
                                                            @click="
                                                                deleteVariants(
                                                                    index
                                                                )
                                                            "
                                                            class="btn btn-sm btn-danger"
                                                            style="
                                                                color: rgb(
                                                                    255,
                                                                    255,
                                                                    255
                                                                );
                                                            "
                                                        >
                                                            <i
                                                            style="color: white;"
                                                                class="i-Close-Window"
                                                            ></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr v-if="variants.length==0">
                                                    <td
                                                        colspan="5"
                                                        class="text-center"
                                                    >
                                                        No data available
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </b-row>
                        </b-card>

                        <b-card
                            class="mb-2 mt-2"
                            v-if="
                                is_expiryDate_set ||
                                is_manufactureDate_set ||
                                is_batch_no_set ||
                                is_unique_product_identifier_set
                            "
                        >
                            <b-row>
                                <!-- Expiry Date  start here -->
                                <b-col md="12" v-if="is_expiryDate_set">
                                    <ValidationProvider
                                        rules
                                        vid="expiryDate"
                                        v-slot="x"
                                    >
                                        <div class="form-check">
                                            <label
                                                class="checkbox checkbox-outline-primary"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="
                                                        product.is_expire_date
                                                    "
                                                />
                                                <h5>
                                                    {{
                                                        $t(
                                                            "Product_Has_Expiry_date"
                                                        )
                                                    }}
                                                </h5>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </ValidationProvider>

                                    <b-row>
                                        <b-col>
                                            <input
                                                v-if="product.is_expire_date"
                                                class="bv-no-focus-ring mb-3"
                                                type="date"
                                                style="padding: 0.4em"
                                                v-model="product.expiry_date"
                                            />
                                        </b-col>
                                        <b-col> </b-col>
                                    </b-row>
                                </b-col>
                                <!-- Manufacture  Date  start here -->
                                <b-col md="12" v-if="is_manufactureDate_set">
                                    <ValidationProvider
                                        rules
                                        vid="manufactureDate"
                                        v-slot="x"
                                    >
                                        <div class="form-check">
                                            <label
                                                class="checkbox checkbox-outline-primary"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="
                                                        product.is_manufacture_date
                                                    "
                                                />
                                                <h5>
                                                    {{
                                                        $t(
                                                            "Product_Has_Manufacture_date"
                                                        )
                                                    }}
                                                </h5>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </ValidationProvider>

                                    <b-row>
                                        <b-col>
                                            <input
                                                v-if="
                                                    product.is_manufacture_date
                                                "
                                                class="bv-no-focus-ring mb-3"
                                                type="date"
                                                style="padding: 0.4em"
                                                v-model="
                                                    product.manufacture_date
                                                "
                                            />
                                        </b-col>
                                        <b-col> </b-col>
                                    </b-row>
                                </b-col>

                                <!-- v-show="product.is_expiryDate_set" -->

                                <!-- Expiry Date end here -->
                                <!-- Batch No start here -->
                                <b-col md="12" v-if="is_batch_no_set">
                                    <ValidationProvider
                                        rules
                                        vid="expiryDate"
                                        v-slot="x"
                                    >
                                        <div class="form-check">
                                            <label
                                                class="checkbox checkbox-outline-primary"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="
                                                        product.is_batch_no_set
                                                    "
                                                />
                                                <h5>
                                                    {{
                                                        $t(
                                                            "Product_Has_Batch_No"
                                                        )
                                                    }}
                                                </h5>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </ValidationProvider>

                                    <b-row>
                                        <b-col>
                                            <input
                                                v-if="product.is_batch_no_set"
                                                class="bv-no-focus-ring mb-3"
                                                type="text"
                                                style="padding: 0.3em"
                                                v-model="product.batch_no"
                                            />
                                        </b-col>
                                        <b-col> </b-col>
                                    </b-row>

                                    <!-- <b-col md="6 mb-2" v-show="product.is_expiryDate_set">

                      <div style="display: flex;align-items: center; justify-content: center; width:100%;">




                        <date-picker v-model="dateModel" ref="datePickerCheck" :locale="product.currentLocale"
                        style="width:100%"   @change="handleDateChange"></date-picker>


                        <select v-model="product.currentLocale" @change="changeLocale" style="padding:.4em">

                          <option value="en"> Milade </option>

                          <option value="fa"> Hijre </option>

                        </select>

                      </div>

                  </b-col> -->
                                </b-col>

                                <!-- Batch No end here -->

                                <!-- Multiple Variants -->
                                <!-- <b-col md="12">
                                    <ValidationProvider
                                        rules
                                        vid="product"
                                        v-slot="x"
                                    >
                                        <div class="form-check">
                                            <label
                                                class="checkbox checkbox-outline-primary"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="product.is_variant"
                                                />
                                                <h5>
                                                    {{
                                                        $t(
                                                            "ProductHasMultiVariants"
                                                        )
                                                    }}
                                                </h5>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </ValidationProvider>
                                </b-col> -->

                                <!-- Product_Has_is_unique_product_identifier_set -->
                                <b-col
                                    md="12 mb-2"
                                    v-if="is_unique_product_identifier_set"
                                >
                                    <ValidationProvider
                                        rules
                                        vid="product"
                                        v-slot="x"
                                    >
                                        <div class="form-check">
                                            <label
                                                class="checkbox checkbox-outline-primary"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="
                                                        product.is_unique_product_identifier_set
                                                    "
                                                />
                                                <h5>
                                                    {{
                                                        $t(
                                                            "Product_Has_Unique_Product_Identifier"
                                                        )
                                                    }}
                                                </h5>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </ValidationProvider>
                                </b-col>
                            </b-row>
                        </b-card>

                        <!-- category popup start here -->

                        <validation-observer ref="Create_Category">
                            <b-modal
                                hide-footer
                                size="md"
                                id="New_Category"
                                :title="editmode ? $t('Edit') : $t('Add')"
                            >
                                <b-form @submit.prevent="Submit_Category">
                                    <b-row>
                                        <!-- Code category -->

                                  

                                        <!-- Name category -->
                                        <b-col md="12">
                                            <validation-provider
                                                name="Name category"
                                                :rules="{ required: true }"
                                                v-slot="validationContext"
                                            >
                                                <b-form-group
                                                    :label="
                                                        $t('Namecategorie') +
                                                        ' ' +
                                                        '*'
                                                    "
                                                >
                                                    <b-form-input
                                                        :placeholder="
                                                            $t(
                                                                'Enter_name_category'
                                                            )
                                                        "
                                                        :state="
                                                            getValidationState(
                                                                validationContext
                                                            )
                                                        "
                                                        aria-describedby="Name-feedback"
                                                        label="Name"
                                                        v-model="category.name"
                                                    ></b-form-input>
                                                    <b-form-invalid-feedback
                                                        id="Name-feedback"
                                                        >{{
                                                            validationContext
                                                                .errors[0]
                                                        }}</b-form-invalid-feedback
                                                    >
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
                                            <div
                                                v-once
                                                class="typo__p"
                                                v-if="SubmitProcessing"
                                            >
                                                <div
                                                    class="spinner sm spinner-primary mt-3"
                                                ></div>
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-form>
                            </b-modal>
                        </validation-observer>

                        <validation-observer ref="Create_brand">
                            <b-modal
                                hide-footer
                                size="md"
                                id="New_brand"
                                title="Add"
                            >
                                <b-form
                                    @submit.prevent="Submit_Brand"
                                    enctype="multipart/form-data"
                                >
                                    <b-row>
                                        <!-- Brand Name -->
                                        <b-col md="12">
                                            <validation-provider
                                                name="Brand Name"
                                                :rules="{
                                                    required: true,
                                                    min: 3,
                                                    max: 20,
                                                }"
                                                v-slot="validationContext"
                                            >
                                                <b-form-group
                                                    :label="
                                                        $t('BrandName') +
                                                        ' ' +
                                                        '*'
                                                    "
                                                >
                                                    <b-form-input
                                                        :placeholder="
                                                            $t(
                                                                'Enter_Name_Brand'
                                                            )
                                                        "
                                                        :state="
                                                            getValidationState(
                                                                validationContext
                                                            )
                                                        "
                                                        aria-describedby="Name-feedback"
                                                        label="Name"
                                                        v-model="brand.name"
                                                    ></b-form-input>
                                                    <b-form-invalid-feedback
                                                        id="Name-feedback"
                                                        >{{
                                                            validationContext
                                                                .errors[0]
                                                        }}</b-form-invalid-feedback
                                                    >
                                                </b-form-group>
                                            </validation-provider>
                                        </b-col>

                                        <!-- Brand Description -->
                                        <b-col md="12">
                                            <validation-provider
                                                name="Brand Description"
                                                :rules="{ max: 30 }"
                                                v-slot="validationContext"
                                            >
                                                <b-form-group
                                                    :label="
                                                        $t('BrandDescription')
                                                    "
                                                >
                                                    <b-form-textarea
                                                        rows="3"
                                                        :placeholder="
                                                            $t(
                                                                'Enter_Description_Brand'
                                                            )
                                                        "
                                                        :state="
                                                            getValidationState(
                                                                validationContext
                                                            )
                                                        "
                                                        aria-describedby="Description-feedback"
                                                        label="Description"
                                                        v-model="
                                                            brand.description
                                                        "
                                                    ></b-form-textarea>
                                                    <b-form-invalid-feedback
                                                        id="Description-feedback"
                                                        >{{
                                                            validationContext
                                                                .errors[0]
                                                        }}</b-form-invalid-feedback
                                                    >
                                                </b-form-group>
                                            </validation-provider>
                                        </b-col>

                                        <!-- -Brand Image -->
                                        <b-col md="12">
                                            <validation-provider
                                                name="Image"
                                                ref="Image"
                                                rules="mimes:image/*|size:200"
                                            >
                                                <b-form-group
                                                    slot-scope="{
                                                        validate,
                                                        valid,
                                                        errors,
                                                    }"
                                                    :label="$t('BrandImage')"
                                                >
                                                    <input
                                                        :state="
                                                            errors[0]
                                                                ? false
                                                                : valid
                                                                ? true
                                                                : null
                                                        "
                                                        :class="{
                                                            'is-invalid':
                                                                !!errors.length,
                                                        }"
                                                        @change="onFileSelected"
                                                        label="Choose Image"
                                                        type="file"
                                                    />
                                                    <b-form-invalid-feedback
                                                        id="Image-feedback"
                                                        >{{
                                                            errors[0]
                                                        }}</b-form-invalid-feedback
                                                    >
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
                                            <div
                                                v-once
                                                class="typo__p"
                                                v-if="SubmitProcessing"
                                            >
                                                <div
                                                    class="spinner sm spinner-primary mt-3"
                                                ></div>
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-form>
                            </b-modal>
                        </validation-observer>
                        <!-- category popup end here -->
                    </b-col>

                    <b-col md="4">
                        <!-- upload-multiple-image -->

                        <b-card>
                            <div class="card-header">
                                <h5>{{ $t("MultipleImage") }}</h5>
                            </div>

                            <div class="card-body">
                                <b-row class="form-group">
                                    <b-col md="12 mb-5">
                                        <div
                                            id="my-strictly-unique-vue-upload-multiple-image"
                                            class="d-flex justify-content-center"
                                        >
                                            <vue-upload-multiple-image
                                            @upload-success="uploadImageSuccess"
                                            @before-remove="beforeRemove"
                                            dragText="Drag & Drop Multiple
                                            images For product" dropText="Drag &
                                            Drop image" browseText="(or) Select"
                                            accept=image/gif,image/jpeg,image/png,image/bmp,image/jpg
                                            primaryText='success'
                                            markIsPrimaryText='success'
                                            popupText='have been successfully uploaded' 
                                            :data-images="images"
                                            idUpload="myIdUpload"
                                            :showEdit="false" />
                                        </div>
                                    </b-col>
                                </b-row>
                            </div>
                        </b-card>
                    </b-col>

                    <b-col md="12" class="mt-3">
                        <b-button
                            variant="primary"
                            type="submit"
                            :disabled="SubmitProcessing"
                            >{{ $t("submit") }}</b-button
                        >
                        <div v-once class="typo__p" v-if="SubmitProcessing">
                            <div class="spinner sm spinner-primary mt-3"></div>
                        </div>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>
        <validation-observer ref="Create_Category">
                            <b-modal
                                hide-footer
                                size="md"
                                id="New_Category"
                                :title="editmode ? $t('Edit') : $t('Add')"
                            >
                                <b-form @submit.prevent="Submit_Category">
                                    <b-row>
                                      
                                        <!-- Name category -->
                                        <b-col md="12">
                                            <validation-provider
                                                name="Name category"
                                                :rules="{ required: true }"
                                                v-slot="validationContext"
                                            >
                                                <b-form-group
                                                    :label="
                                                        $t('Namecategorie') +
                                                        ' ' +
                                                        '*'
                                                    "
                                                >
                                                    <b-form-input
                                                        :placeholder="
                                                            $t(
                                                                'Enter_name_category'
                                                            )
                                                        "
                                                        :state="
                                                            getValidationState(
                                                                validationContext
                                                            )
                                                        "
                                                        aria-describedby="Name-feedback"
                                                        label="Name"
                                                        v-model="category.name"
                                                    ></b-form-input>
                                                    <b-form-invalid-feedback
                                                        id="Name-feedback"
                                                        >{{
                                                            validationContext
                                                                .errors[0]
                                                        }}</b-form-invalid-feedback
                                                    >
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
                                            <div
                                                v-once
                                                class="typo__p"
                                                v-if="SubmitProcessing"
                                            >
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
import VueUploadMultipleImage from "vue-upload-multiple-image";
import VueTagsInput from "@johmun/vue-tags-input";
import NProgress from "nprogress";

// import DatePicker from 'vue-persian-datetime-picker';
// import jMoment from "moment-jalaali";

export default {
  metaInfo: {
    title: "Edit Product"
  },
  data() {
    return {
      tag: "",
      len: 8,
      images: [],
      change: false,
      isLoading: true,
      SubmitProcessing: false,
      data: new FormData(),
      categories: [],
      Subcategories: [],
      variantName: "",
      units: [],
      units_sub: [],
      brands: [],
      roles: {},
      variants: [],
      variantTags: [],
      currentIndexCost: 0,
      currentIndexPrice: 0,
      currencies:[],
    //   useHejriExpiryDate: true,
      editProduct: {},
      is_date_changed: false,
      // hejri_expiry_date: '',
      // miladi_expiry_date: '',
      currency_id:"",
      price_currency_id:"",
      is_expiryDate_set:false,
      is_manufactureDate_set:false,
      is_batch_no_set: false,

    //   currentLocale: "fa",

      product: {
        TaxNet: "",
        Type_barcode: "",
        productExpiry: "",
        brand_id: "",
        category_id: "",
        code: "",
        generic_name: "",
        cost: "",
        currency: "",
        expiry_date: "",
        manufacture_date: "",
        expiry_date_type: "",
        batch_no:"",
        id: "",
        image: "",
        is_expire_date: false,
        is_manufacture_date: false,
        is_unique_product_identifier_set: false,
        is_variant: false,
        is_batch_no_set: false,

        type_product:"",

        name: "",
        not_selling: false,
        note: "",
        price: "",
        stock_alert: "",
        expire_alert: "",
        location: "",
        tax_method: "1",
        unit_id: "",
        unit_purchase_id: "",
        unit_sale_id: "",

        // expiry_date_type: 'fa',
      },
      code_exist: ""
    };
  },

  components: {
    VueUploadMultipleImage,
    VueTagsInput,
    // DatePicker
  },

  methods: {

    addVariants() {
            this.variants.push({
           
                code: 0,
                text: this.variantName,
                price: 0,
                cost: 0,
                price_currency_id: this.price_currency_id,
                currency_id: this.currency_id,
                currentIndexCost: this.currentIndexCost,
                currentIndexPrice: this.currentIndexPrice,
            });
            this.variantName = "";
            console.log(this.variants);
        },
        deleteVariants(index) {
            this.variants.splice(index, 1);
        },
        
    swapCurrency() {
            this.currentIndexCost =
                (this.currentIndexCost + 1) % this.currencies.length;
                (this.currentIndexCost + 1) % this.currencies.length;
            this.currency_id =
                this.currencies[this.currentIndexCost].id;
                this.currencies[this.currentIndexCost].id;
                console.log(this.currency_id);
        },
    swapCurrency1() {
            this.currentIndexPrice =
            this.currentIndexPrice =
                (this.currentIndexPrice + 1) % this.currencies.length;
                (this.currentIndexPrice + 1) % this.currencies.length;
            this.price_currency_id =
                this.currencies[this.currentIndexPrice].id;
                this.currencies[this.currentIndexPrice].id;

                console.log(this.price_currency_id);
        },
        swapCurrencyCostVariant(i) {
            this.variantTags[i].currentIndexCost =
                (this.variants[i].currentIndexCost + 1) %
                this.currencies.length;

            this.variants[i].currency_id =
                this.currencies[this.variants[i].currentIndexCost].id;
        },
        swapCurrencyPriceVariant(i) {
            this.variants[i].currentIndexPrice =
                (this.variants[i].currentIndexPrice + 1) %
                this.currencies.length;

            this.variants[i].price_currency_id =
                this.currencies[this.variants[i].currentIndexPrice].id;
        },
       
    Submit_Product() {


      this.$refs.Edit_Product.validate().then(success => {
        if (!success) {
            
          this.makeToast(
            "danger",
            this.$t("Please_fill_the_form_correctly"),
            this.$t("Failed")
          );
        } else {
          this.Update_Product();
        }
      });
    },

    //------ Validation state fields
    getValidationState({ dirty, validated, valid = null }) {
      return dirty || validated ? valid : null;
    },

    //------ Toast
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },

    //------Show Notification If Variant is Duplicate
    showNotifDuplicate() {
      this.makeToast(
        "warning",
        this.$t("VariantDuplicate"),
        this.$t("Warning")
      );
    },



    //------ event upload Image Success
    uploadImageSuccess(formData, index, fileList, imageArray) {
      this.images = fileList;
    },

    //------ event before Remove image
    beforeRemove(index, done, fileList) {
      var remove = confirm("remove image");
      if (remove == true) {
        this.images.splice(index, 1);
        done();
      } else {
      }
    },

    //---------------------------------------Get Product Elements ------------------------------\\
    GetElements() {
      let id = this.$route.params.id;
      axios
        .get(`products/${id}/edit`)
        .then(response => {


          console.log(response.data , 'checking')
          this.product = response.data.product;
          this.currencies = response.data.currencies;
          this.currentIndexCost = response.data.currentIndexCost;
          this.currentIndexPrice = response.data.currentIndexPrice;
          this.variants = response.data.product.ProductVariant;
          this.images = response.data.product.images;
          this.categories = response.data.categories;
          this.brands = response.data.brands;
          this.units = response.data.units;
          this.units_sub = response.data.units_sub;
          this.Subcategories = response.data.Subcategories;
          this.currency_id = response.data.currency_id;
          this.price_currency_id = response.data.price_currency_id;
          this.isLoading = false;

          this.is_expiryDate_set = parseInt(response.data.is_expiryDate_set);
          this.is_manufactureDate_set = parseInt(response.data.is_manufactureDate_set);
          this.is_batch_no_set = parseInt(response.data.is_batch_no_set);
          this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
          

        })
        .catch(response => {
          setTimeout(() => {
            this.isLoading = false;
          }, 500);
        });
      // console.log(this.product);
    },

    //---------------------- Get Sub Units with Unit id ------------------------------\\
    Get_Units_SubBase(value) {
      axios
        .get("get_sub_units_by_base?id=" + value)
        .then(({ data }) => (this.units_sub = data));
    },

    //---------------------- Event Select Unit Product ------------------------------\\
    Selected_Unit(value) {
      this.units_sub = [];
      this.product.unit_sale_id = ""; s
      this.product.unit_purchase_id = "";
      this.Get_Units_SubBase(value);
    },
    Submit_Brand() {
            this.$refs.Create_brand.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Brand();
                }
            });
        },
        reset_Form() {
            this.brand = {
                id: "",
                name: "",
                description: "",
                image: "",
            };
            this.category = {
                id: "",
                name: "",
                code: "",
            };
        },
        Create_Brand() {
            var self = this;
            self.SubmitProcessing = true;
            self.data.append("name", self.brand.name);
            self.data.append("description", self.brand.description);
            self.data.append("image", self.brand.image);
            axios
                .post("brands", self.data)
                .then((response) => {
                    self.SubmitProcessing = false;

                    this.brands.push(response.data.data);

                    let lastBrands = this.brands[this.brands.length - 1];
                    this.product.brand_id = lastBrands["id"];

                    Fire.$emit("Event_Brand");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleBrand"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    self.SubmitProcessing = false;
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        New_Brand() {
            this.reset_Form();
            this.$bvModal.show("New_brand");
        },


    New_category() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_Category");
        },
        Submit_Category() {
            this.$refs.Create_Category.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Category();
                }
            });
        },
        Create_Category() {
            this.SubmitProcessing = true;
            axios
                .post("categories", {
                    name: this.category.name,
                })
                .then((response) => {
                    this.SubmitProcessing = false;

                    this.categories.push(response.data.data);

                    let lastCategory =
                        this.categories[this.categories.length - 1];
                    this.product.category_id = lastCategory["id"];

                    Fire.$emit("Event_Category");
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleCat"),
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
        
        
    //------------------------------ Update Product ------------------------------\\
    Update_Product() {
        // Start the progress bar
        NProgress.start();
        NProgress.set(0.1);

        var self = this;
        self.SubmitProcessing = true;

        // Check for variants and reset if necessary
        if (self.product.is_variant && self.variants.length <= 0) {
            self.product.is_variant = false;
        }

        // Initialize FormData
        const formData = new FormData();

        // Append product object
        Object.entries(self.product).forEach(([key, value]) => {
            formData.append(key, value);
        });



        // Append images array
        if (self.images.length > 0) {
            self.images.forEach((image, index) => {
                Object.entries(image).forEach(([key, value]) => {
                    formData.append(`images[${index}][${key}]`, value);
                });
            });
        }

        // Append additional fields
        formData.append("_method", "put");
        formData.append("currency_id", this.currency_id);
        formData.append("price_currency_id", this.price_currency_id);
        formData.append("variants", JSON.stringify(this.variants));


    // Send data using Axios

        axios
        .post(`products/${this.product.id}`, formData)
        .then((response) => {
            // Complete the progress bar
            NProgress.done();

            // Stop processing and redirect
            self.SubmitProcessing = true;
            this.$router.push({ name: "index_products" });

            // Show success toast notification
            this.makeToast(
                "success",
                this.$t("Successfully_Updated"),
                this.$t("Success")
            );
        })
        .catch((error) => {
            // Complete the progress bar
            NProgress.done();

            // Check for validation errors
            if (error.response && error.response.data.errors) {
                const errors = error.response.data.errors;

                // Handle specific error cases
                if (errors.code && errors.code.length > 0) {
                    self.code_exist = errors.code[0];
                }
            }

            // Show error toast notification
            this.makeToast(
                "danger",
                this.$t(error.errors.name[0] ?? "InvalidData"),
                this.$t("Failed")
            );

            // Stop processing
            self.SubmitProcessing = false;
        });
    }

  }, //end Methods
  
  //-----------------------------Created function-------------------

  created: function () {

    this.GetElements();
    // console.log(this.product.expiry_date_type, 'fa');
    Fire.$on("Event_Category", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_Category");
            }, 500);
        });

        Fire.$on("Event_Brand", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_brand");
            }, 500);
        });



    this.images = [];
  },
};
</script>
