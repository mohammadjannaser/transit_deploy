<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="isEditMode ? $t('EditProduct') : $t('AddProduct')" :folder="$t('Products')" />
            <div class="mr-5">
                <a href="https://www.youtube.com/watch?v=Ja7uqzsQvhI" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Create_Product" v-if="!isLoading">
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
                                        <b-form-group :label=" $t('Name_product') + ' ' + '*' " >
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
                                                :dir="getTextDirection(product.name)"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="Name-feedback" >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                            <b-alert
                                                show
                                                variant="danger"
                                                class="error mt-1"
                                                v-if="name_exist != ''"
                                                >{{ name_exist }}</b-alert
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
                                            class="pr-5"
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state=" errors[0] ? false : valid  ? true  : null"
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
                                            <b-input-group-append
                                                style="
                                                    position: absolute;
                                                    right: 0;
                                                    top: 0;
                                                "
                                            >
                                                <b-button
                                                    variant="primary"
                                                    @click="New_category()"
                                                >
                                                    <span>
                                                        <i class="i-Add header-icon" ></i>
                                                    </span>
                                                </b-button>
                                            </b-input-group-append>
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
                                        class="pr-5"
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

                                        <b-input-group-append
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
                                                    <i class="i-Add header-icon"
                                                    ></i>
                                                </span>
                                            </b-button>
                                        </b-input-group-append>
                                    </b-form-group>
                                </b-col>

                                 <!-- Product Type Start here -->
                                 <b-col md="6">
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
                                                :class="{ 'is-invalid':  !!errors.length,  }"
                                                :state=" errors[0] ? false : valid ? true : null "
                                                v-model="product.type_product"
                                                class="required"
                                                required
                                                @input="handleProductTypeChange"
                                                :placeholder=" $t('Choose_Unit_Product') "
                                                :reduce=" (option) => option.value "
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
                                                    {
                                                        label: 'Combo Product',
                                                        value: 'combo',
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

                                <!-- Unit Product -->
                                <b-col md="6" v-if="product.type_product != 'service'">
                                    <validation-provider name="Unit Product" :rules="{ required: true }" >
                                        <b-form-group slot-scope="{ valid, errors }" :label=" $t('UnitProduct') + ' ' + '*' " >
                                            <v-select
                                                :class="{
                                                    'is-invalid': !!errors.length,
                                                }"
                                                :state=" errors[0] ? false : valid ? true : null "
                                                v-model="product.unit_id"
                                                class="required"
                                                required
                                                @input="baseUnitOnChange"
                                                :placeholder=" $t('Choose_Unit_Product') "
                                                :reduce="(label) => label.value"
                                                :disabled="!is_product_unit_editable"
                                                :options="
                                                    baseUnits.map((units) => ({
                                                        label: units.name,
                                                        value: units.id,
                                                    }))
                                                "
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                            </b-row>
                        </b-card>

                        <!-- Product Detail Section Start here -->
                        <b-card class="mb-2 mt-2">
                            <b-row>
                               

                                <!-- product cost new start here  -->

                                <b-col md="6"  v-if="(product.type_product == 'standard' || product.type_product == 'combo') && (this.currentUserPermissions && this.currentUserPermissions.includes('view_cost')) " >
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
                                                                        currentIndex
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

                                <b-col md="6" v-if="product.type_product != 'variant' && (this.currentUserPermissions && this.currentUserPermissions.includes('view_price'))" >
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
                                                                        currentIndex1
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
                                                            label="Price"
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

                          

                                <!-- Unit Purchase -->
                                <b-col md="6" v-if="product.type_product != 'service' && units_sub.length > 1" >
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
                                                :disabled="isEditMode"
                                                :options="
                                                    units_sub?.map(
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
                                <b-col md="6" v-if="product.type_product != 'service' && units_sub.length > 1">
                                    <validation-provider name="Unit Sale" :rules="{ required: true }" >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('UnitSale') + ' ' + '*'"
                                        >
                                            <v-select
                                                :class="{ 'is-invalid': !!errors.length, }"
                                                :state=" errors[0] ? false : valid ? true : null"
                                                v-model="product.unit_sale_id"
                                                :placeholder="$t('Choose_Unit_Sale')"
                                                :reduce="(label) => label.value"
                                                :disabled="isEditMode"
                                                :options="
                                                    saleUnit?.map(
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

                                <!-- Generic name -->
                                <b-col md="6" v-if=" is_expire_date && product.type_product == 'standard' " >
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
                                        is_expire_date &&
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

                        <!-- Product varaint section Start here. -->
                        <b-card class="mb-2 mt-2" v-if="product.type_product =='variant'">
                            <b-row>
                                <b-col md="12" class="mb-5">
                                    <div class="col-md-12 mb-3 mt-3" style="padding-left: 0px" >
                                        <div  class="d-flex"  style="padding-left: 0px" >
                                            <input
                                                placeholder="Enter the Variant"
                                                type="text"
                                                name="variant"
                                                class="form-control"
                                                v-model="variantName"
                                                style="height: 40px"
                                            />
                                            <a class="ms-2 btn btn-md btn-primary"
                                                @click="addVariants"
                                                style=" color: rgb(255, 255, 255); margin-left: 10px; " >Create</a >
                                        </div>
                                    </div>
                                </b-col>
                            </b-row>

                            <div class="table-responsive">
                                <table class="table table-hover table-sm" >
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
                                        
                                        <tr v-if="variants != null && variants.length > 0 "
                                            v-for="( item, index ) in variants" :key="index" >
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
                                                            @click="swapCurrencyCostVariant(index)"
                                                        >  {{ currencies[item.currentIndexCost].code }}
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
                                                    @click=" deleteVariants( item ) "
                                                    class="btn btn-sm btn-danger"
                                                    style=" color: rgb( 255, 255, 255 ); "
                                                >
                                                    <i
                                                    style="color: white;"
                                                        class="i-Close-Window"
                                                    ></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr v-if="variants != null && variants.length==0">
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
                        </b-card>

                        <!-- Combo Product Section Start here.. -->
                        <b-card class="mb-2 mt-2"  v-if="product.type_product =='combo'">
                            <b-row>
                                <!-- Product -->
                                <b-col md="12" class="mb-5">
                                    <h6>{{ $t("ProductName") }}</h6>

                                    <div id="autocomplete" class="autocomplete">
                                        <input :placeholder=" $t( 'Scan_Search_Product_by_Code_Name')"
                                            @input=" (e) =>  (search_input = e.target.value)"
                                            @keyup="search(search_input)"
                                            @focus="handleFocus"
                                            @blur="handleBlur"
                                            ref="product_autocomplete"
                                            class="autocomplete-input"
                                        />
                                        <ul class="autocomplete-result-list" v-show="focused" >
                                            <li v-for="product_fil in product_filter"
                                                class="autocomplete-result"
                                                @mousedown="SearchProduct(product_fil)"
                                            >
                                                {{ getResultValue(product_fil) }}
                                                
                                            </li>
                                        </ul>
                                    </div>
                                </b-col>
                            </b-row>
                               
                            <div>
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm" >
                                        <thead class="bg-gray-300">
                                            <tr>
                                                <th scope="col">{{ $t( 'ProductCode') }} </th>
                                                <th scope="col">{{ $t( 'ProductName') }}  </th>
                                                <th scope="col">{{ $t( 'Quantity') }} </th>
                                                <th scope="col">{{ $t( 'CostPercentage') }} </th>
                                                <th scope="col">{{ $t( 'PricePercentage') }} </th>
                                                <th scope="col">{{ $t( 'Action') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            
                                            <tr v-if="comboProducts != null && comboProducts.length > 0 "
                                                v-for="( item, index ) in comboProducts" :key="index" >
                                                <td> <span >{{ item.code  }}</span > </td>
                                                <td> <span >{{ item.name }}</span > </td>

                                                <td>
                                                    <div class="quantity" >
                                                        <b-input-group>
                                                            <b-input-group-prepend>
                                                                <span class="btn btn-primary btn-sm" @click="decrement(item)" >-</span>
                                                            </b-input-group-prepend>
                                                            <input
                                                                class="form-control"
                                                                @keyup=" Verified_Qty( item ) "
                                                                v-model.number="item.quantity"
                                                            />
                                                            
                                                            <b-input-group-append>
                                                                <span class="btn btn-primary btn-sm" @click="increment(item)" >+</span >
                                                            </b-input-group-append>
                                                        </b-input-group>
                                                    </div>
                                                </td>

                                                <td width="140px">
                                                    <b-input-group :prepend="'%'" >
                                                        <b-form-input
                                                            type="decimal"
                                                            placeholder="Amount"
                                                            @keyup="percentageInput()"
                                                            v-model.number="item.cost_percentage">
                                                        </b-form-input>
                                                    </b-input-group>
                                                </td>

                                                <td width="140px">
                                                    <b-input-group :prepend="'%'" >
                                                        <b-form-input
                                                            type="decimal"
                                                            placeholder="Amount"
                                                            @keyup="percentageInput()"
                                                            v-model.number="item.price_percentage">
                                                        </b-form-input>
                                                    </b-input-group>
                                                </td>
                                              
                                                <td> 
                                                    <i @click=" deleteComboProductItem( item )" class="i-Close-Window text-25 text-danger" ></i>
                                                </td>
                                            </tr>
                                            <tr v-if="comboProducts != null && comboProducts.length == 0">
                                                <td colspan="5" class="text-center" >
                                                    No data available
                                                </td>
                                            </tr>
                                            <tr v-if="comboProducts != null && comboProducts.length > 0">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>Total: % {{ this.totalCostPercentage }}</td>
                                                <td>Total: % {{ this.totalPricePercentage }}</td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </b-card>
                        <!-- Combo Product Section End Here -->


                        <b-card
                            class="mb-2 mt-2"
                            v-if="
                                is_expire_date ||
                                is_manufacture_date ||
                                is_batch_no_set ||
                                is_unique_product_identifier_set
                            "
                        >
                            <b-row>
                                <!-- Expiry Date  start here -->
                                <b-col md="12" v-if="is_expire_date">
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
                                <b-col md="12" v-if="is_manufacture_date">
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
                                                v-model="product.manufacture_date"
                                            />
                                        </b-col>
                                        <b-col> </b-col>
                                    </b-row>
                                </b-col>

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
                                                    v-model=" product.is_batch_no_set "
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
                                </b-col>

                              

                                <!-- Product_Has_is_unique_product_identifier_set -->
                                <b-col md="12 mb-2" v-if="is_unique_product_identifier_set" >
                                    <ValidationProvider rules vid="product" v-slot="x" >
                                        <div class="form-check">
                                            <label class="checkbox checkbox-outline-primary" >
                                                <input
                                                    type="checkbox"
                                                    v-model=" product.is_unique_product_identifier_set "
                                                />
                                                <h5>  {{ $t( "Product_Has_Unique_Product_Identifier" ) }} </h5>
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
                                                        v-model=" brand.description "
                                                    ></b-form-textarea>
                                                    <b-form-invalid-feedback id="Description-feedback" >
                                                        {{ validationContext.errors[0] }}
                                                    </b-form-invalid-feedback>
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
                                                    <input :state=" errors[0]
                                                                ? false
                                                                : valid
                                                                ? true
                                                                : null
                                                        "
                                                        :class="{  'is-invalid': !!errors.length, }"
                                                        @change="onFileSelected"
                                                        label="Choose Image"
                                                        type="file"
                                                    />
                                                    <b-form-invalid-feedback id="Image-feedback" >{{  errors[0] }}</b-form-invalid-feedback  >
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
    </div>
</template>

<script>

import VueUploadMultipleImage from "vue-upload-multiple-image";
import VueTagsInput from "@johmun/vue-tags-input";
import NProgress from "nprogress";
import { mapActions, mapGetters } from "vuex";

export default {
    metaInfo: {
        title() {
            return this.isEditMode ? this.$t("EditProduct") : this.$t("AddProduct");
        },
      
    },
    data() {
        return {
            isEditMode: false, // Determines if the form is in edit mode
            
            productId: null,
            product_filter: [],
            products:[],
            timer: null,
            focused: false,
            totalPricePercentage : 0,
            totalCostPercentage : 0,
            currency: "",
            tag: "",
            len: 8,
            images: [],
            imageArray: [],
            change: false,
            isLoading: true,
            SubmitProcessing: false,
            data: new FormData(),
           
            categories: [],
            variantName: "",
            units: [],
            units_sub: [],
            is_product_unit_editable: true,
            baseUnits: [],
            brands: [],
            brand: {
                id: "",
                name: "",
                description: "",
                image: "",
            },
            comboProducts : [],
            comboProduct : {
                product_id : "",
                code : "",
                name : "",
                quantity: 1,
                cost_percentage : 0,
                price_percentage : 0,

            },
            is_expire_date: false,
            is_manufacture_date: false,
            is_batch_no_set: false,
            is_unique_product_identifier_set: false,
         
            currency_id: "",
            price_currency_id: "",
            currentIndex: 0,
            currentIndex1: 0,
            currencies: [],
            saleUnit: [],

            variants: [],
            product: {
                
                name: "",
                generic_name: "",
                code: "",
                Type_barcode: "CODE128",
                cost: 0,
                price: 0,
                brand_id: null,
                category_id: "",
                TaxNet: "0",
                tax_method: "1",
                unit_id: "",
                type_product: "standard",
                unit_sale_id: "",
                unit_purchase_id: "",
                location: "",
                stock_alert: "0",
                expire_alert: "0",
                image: "",
                expiry_date: "",
                manufacture_date: "",
                batch_no: "",
                note: "",
                productExpiry: "",
                currentLocale: "fa",
                is_product_unit_selected: false,
                is_unique_product_identifier_set: false,
                // hejri_expiry_date: "",
                is_variant: false,
                // miladi_expiry_date:'',

                is_expire_date: false,
                is_manufacture_date: false,
                is_batch_no_set: false,
                
                not_selling: false,
             
            },
            code_exist: "",
            name_exist: "",
            limit: 10,

            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
        };
    },

    components: {
        VueUploadMultipleImage,
        VueTagsInput,
    },

    methods: {

    
        addVariants() {
            this.variants.push({
                id: 'id-' + Math.floor(1000 + Math.random() * 9000),
                code: Math.floor(1000 + Math.random() * 9000),
                text: this.variantName,
                price: 0,
                cost: 0,
                price_currency_id: this.price_currency_id,
                currency_id: this.currency_id,
                currentIndexCost: this.currentIndex,
                currentIndexPrice: this.currentIndex1,
            });
            this.variantName = "";
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },
        
        deleteVariants(productVariant) {
            this.variants = this.variants.filter((item) => item.code !== productVariant.code);
        },


        swapCurrency() {
            this.currentIndex = (this.currentIndex + 1) % this.currencies.length;
            this.currency_id = this.currencies[this.currentIndex].id;

        },
        swapCurrency1() {
            this.currentIndex1 = (this.currentIndex1 + 1) % this.currencies.length;
            this.price_currency_id = this.currencies[this.currentIndex1].id;
        },

        swapCurrencyCostVariant(i) {
            this.variants[i].currentIndexCost = (this.variants[i].currentIndexCost + 1) % this.currencies.length;

            this.variants[i].currency_id = this.currencies[this.variants[i].currentIndexCost].id;
        },
        swapCurrencyPriceVariant(i) {
            this.variants[i].currentIndexPrice = (this.variants[i].currentIndexPrice + 1) % this.currencies.length;

            this.variants[i].price_currency_id = this.currencies[this.variants[i].currentIndexPrice].id;
        },
       

        getResultValue(result) {
     
            return `${result.code} (${result.name})`;
        },

        percentageInput(){
            this.totalCostPercentage = this.comboProducts.reduce((total, item) => total + (item.quantity * item.cost_percentage), 0);
            this.totalPricePercentage =  this.comboProducts.reduce((total, item) => total + (item.quantity * item.price_percentage), 0);
        },

        validateCostAndPricePercentage()
        {
            return this.totalCostPercentage == 100 && this.totalPricePercentage == 100

        },

        SearchProduct(result) {
          
            // add product to the list if it's not already there
            const existingProduct = this.comboProducts.find( (item) => item.code === result.code );
            if (existingProduct) {
                this.makeToast( "warning", this.$t("ProductAlreadyAdded"), this.$t("Warning") );
                return;
            }

            this.comboProduct = {};

            this.comboProduct.product_id = result.id;
            this.comboProduct.code = result.code;
            this.comboProduct.name = result.name;
            this.comboProduct.quantity = 1;
            this.comboProduct.cost_percentage = 0;
            this.comboProduct.price_percentage = 0;

            this.comboProducts.unshift(this.comboProduct);

            // Calculate the total 
          

            this.search_input = "";
            this.$refs.product_autocomplete.value = "";
            this.product_filter = [];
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
         
            this.timer = setTimeout(() => {
                    const product_filter = this.products.filter( (product) =>
                            product.code === this.search_input || product.barcode.includes(this.search_input)
                    );

                    if (product_filter.length === 1) {
                        this.SearchProduct(product_filter[0]);
                    } else {
                        this.product_filter = this.products.filter(
                            (product) => {
                                return (
                                    product.name.toLowerCase() .includes( this.search_input.toLowerCase() ) ||
                                    product.code.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.barcode.toLowerCase().includes(this.search_input.toLowerCase())
                                );
                            }
                        );
                    }

                }, 400);
        },

       

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //------------------------------ Event Upload Image -------------------------------\\
        async onFileSelected(e) {
            const { valid } = await this.$refs.Image.validate(e);

            if (valid) {
                this.brand.image = e.target.files[0];
            } else {
                this.brand.image = "";
            }
        },

        //------ Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------Show Notification If Variant is Duplicate
        showNotifDuplicate() {
            this.makeToast(
                "warning",
                this.$t("VariantDuplicate"),
                this.$t("Warning")
            );
        },

        deleteComboProductItem(product) {
            this.comboProducts = this.comboProducts.filter((item) => item.code !== product.code);
            this.percentageInput();
        },


        //------ Event upload Image Success
        uploadImageSuccess(formData, index, fileList, imageArray) {
            this.images = fileList;
        },



            //------ event before Remove image
        beforeRemove(index, done, fileList) {
            var remove = confirm("remove image");
            if (remove == true) {
                this.images.splice(index, 1);
                done();
            }
        },


        //---------------------- Event Select Unit Product ------------------------------\\
        baseUnitOnChange(unit_id) {
            // this.is_product_unit_selected=false;
            this.units_sub = [];

            // First check this this unit has sub unit or not
            let totalSubUnit = this.units.filter((item) => item.base_unit == unit_id);
            if (totalSubUnit.length > 0) {
                // check if the unit has no child unit then the unit sale id and unit purchase id to the unit id
                this.units_sub = this.units.filter((item) => item.base_unit == unit_id || item.id == unit_id);
                this.saleUnit = this.units.filter((item) => item.base_unit == unit_id);
                
                this.product.unit_purchase_id = this.units_sub[0].id;
                this.product.unit_sale_id = this.saleUnit[0].id;
            } else {
                this.units_sub = this.saleUnit = this.units.filter((item) => item.id == unit_id);
                this.product.unit_purchase_id = unit_id;
                this.product.unit_sale_id = unit_id;
            }


        },

        // cateogyr start here
        //------------- Submit Validation Create & Edit Category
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

        New_category() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_Category");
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

        // brand start here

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

        //---------------------------------------- Create new brand-----------------\\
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

        getTextDirection(text) {
            // Check if the text contains any RTL characters
            const rtlRegex = /[\u0600-\u06FF]/; // Matches Arabic, Persian, etc.
            return rtlRegex.test(text) ? 'rtl' : 'ltr';
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty() {
           
        },

        increment(product) {
            const productToUpdate = this.comboProducts.find(item => item.code === product.code);
            if (productToUpdate) {
                productToUpdate.quantity++;
            }
            this.$forceUpdate();
            
        },
        //-----------------------------------decrement QTY ------------------------------\\

        decrement(product) {
            const productToUpdate = this.comboProducts.find(item => item.code === product.code);
            if (productToUpdate && productToUpdate.quantity > 1) {
                productToUpdate.quantity--;
            }
            this.$forceUpdate();
        },

        //------------- Submit Validation Create Product
        Submit_Product() {
    
            this.$refs.Create_Product.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } 
                
                else {

                    // do some validation for combo product
                    // 1. if product type is combo product there should be at list 2 comboProducts on the list.
                    // 2. the total cost percentage of combo products should become 100 and the total price percentage of combo products 
                    // should become 100 percentage.
                    if (this.product.type_product === 'combo') {
                        if (this.comboProducts.length < 2) {
                            this.makeToast(
                                "danger",
                                this.$t("At_least_2_combo_products_required"),
                                this.$t("Failed")
                            );
                            return;
                        }
                        this.percentageInput();
                        if (!this.validateCostAndPricePercentage()) {
                            this.makeToast(
                                "danger",
                                this.$t("Total_percentage_must_be_100"),
                                this.$t("Failed")
                            );
                            return;
                        }
                    }
                    
                    this.isEditMode ? this.Update_Product() : this.Create_Product();
                   
                }
            });
        },
        
        Create_Product() {
            // Start progress bar with initial value
            NProgress.start();
            NProgress.set(0.1);

            this.SubmitProcessing = true;
            const self = this;

            // Reset the variant if there are no variants
            if (self.product.is_variant && self.variants.length <= 0) {
                self.product.is_variant = false;
            }

            // Initialize FormData
            const formData = new FormData();

           
            // Handle null or "null" values for all product fields
            Object.entries(self.product).forEach(([key, value]) => {
                value === null || value === "null" || value === "" ? formData.append(key, "") : formData.append(key, value);
            });

            // Append images
            if (self.images.length > 0) {
                self.images.forEach((image, index) => {
                    Object.entries(image).forEach(([key, value]) => {
                        formData.append(`images[${index}][${key}]`, value);
                    });
                });
            }

            // Append additional data
            formData.append("currency_id", this.currency_id);
            formData.append("price_currency_id", this.price_currency_id);
            formData.append("variants", JSON.stringify(this.variants));            
            formData.append("comboProducts", JSON.stringify(this.comboProducts));

            // Post data using Axios
            axios.post("products", formData).then((response) => {
                    // Complete the progress bar
                    NProgress.done();

                    // Stop processing and redirect
                    self.SubmitProcessing = false;
                    this.$router.push({ name: "index_products" });

                    // Show success toast notification
                    this.makeToast( "success", this.$t("Successfully_Created"), this.$t("Success") );
                })
                .catch((error) => {

                    
                    // Complete the progress bar
                    NProgress.done();
                    
                    // Code Already Exist
                    if(error.errors && error.errors.code)
                    {
                        self.code_exist = error.errors.code[0];
                        this.makeToast("danger", this.$t(error.errors.code[0] ?? "InvalidData"), this.$t("Failed"));
                    }

                    // Name already Exist
                    if(error.errors && error.errors.name)
                    {
                        self.name_exist = error.errors.name[0];
                        this.makeToast("danger", this.$t(error.errors.name[0] ?? "InvalidData"), this.$t("Failed"));
                    }

                    // Invalid Data
                    if(!(error.errors.code || error.errors.name))
                    {
                        this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
                    }

                    
                    self.SubmitProcessing = false;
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

            // Handle null or "null" values for all product fields
            Object.entries(self.product).forEach(([key, value]) => {
                if (key !== "currency_id" && key !== "price_currency_id") {
                    // Convert boolean to string for FormData
                    value === null || value === "null" || value === "" ? formData.append(key, "") : formData.append(key, value);
                }
                
            });
            // Append product object


            // Append images array
            if (self.images != null && self.images.length > 0) {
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
            formData.append("comboProducts", JSON.stringify(this.comboProducts));

      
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

                // Code Already Exist
                if(error.errors && error.errors.code)
                {
                    self.code_exist = error.errors.code[0];
                    this.makeToast("danger", this.$t(error.errors.code[0] ?? "InvalidData"), this.$t("Failed"));
                }

                // Name already Exist
                if(error.errors && error.errors.name)
                {
                    self.name_exist = error.errors.name[0];
                    this.makeToast("danger", this.$t(error.errors.name[0] ?? "InvalidData"), this.$t("Failed"));
                }

                // Invalid Data
                if(!(error.errors.code || error.errors.name))
                {
                    this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
                }

                
                self.SubmitProcessing = false;
            });
        },

        //-------------- Product Get Elements
        GetElements() {
            axios
                .get("products/create")
                .then((response) => {
                    
                    this.products = response.data.products;
                    this.currencies = response.data.currencies;
                    this.currentIndex = response.data.currentIndex;
                    this.currentIndex1 = response.data.currentIndex;
                    this.currency = response.data.currency;
                    this.categories = response.data.categories;
                    this.brands = response.data.brands;

                   
                    this.units = response.data.units;
                    this.units_sub = response.data.units;
                     // store only based units to baseUnits
                    
                    this.baseUnits = this.units.filter((item) => item.base_unit == null);

                    this.product.unit_id = response.data.last_unit_id;
                    this.baseUnitOnChange(this.product.unit_id);

                    this.product.category_id=this.categories[0]['id'];
                    
                    this.last_unit_id = response.data.last_unit_id,
                    this.saleUnit=response.data.units;
                    this.product.code = response.data.code;
                    this.currency_id = response.data.currency_id;
                    this.price_currency_id = response.data.currency_id;
                    this.isLoading = false;
                    this.is_expire_date = parseInt( response.data.is_expiryDate_set );
                    this.is_manufacture_date = parseInt( response.data.is_manufactureDate_set );
                    this.is_batch_no_set = parseInt(  response.data.is_batch_no_set  );
                    
                    this.is_unique_product_identifier_set = parseInt(
                        response.data.is_unique_product_identifier_set
                    );

                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },


        GetEditElement() {
            let id = this.$route.params.id;
            axios.get(`products/${id}/edit`).then(response => {

            
                console.log("response", response.data);

                this.products = response.data.products;
                this.product = response.data.product;
                this.currencies = response.data.currencies;
                this.currentIndex = response.data.currentIndexCost;
                this.currentIndex1 = response.data.currentIndexPrice;
                this.variants = response.data.product.ProductVariant;
                this.images = response.data.product.images;
                this.categories = response.data.categories;
                this.brands = response.data.brands;
                this.currency_id = response.data.currency_id;
                this.price_currency_id = response.data.price_currency_id;

                // check if product.brand_id does not exist make the brand id as empty
                this.brands.find((item) => item.id == this.product.brand_id) ? this.product.brand_id = this.product.brand_id : this.product.brand_id = null;
                
                if(!this.categories.find((item) => item.id == this.product.category_id)){
                    // Assign the first category id to the product
                    this.product.category_id = this.categories[0]['id'];
                }
             
                // Asign Combo Products
              
            
                this.units = response.data.units;
                this.units_sub = response.data.units;
                this.is_product_unit_editable = response.data.is_product_unit_editable;
                    // store only based units to baseUnits
                
                this.baseUnits = this.units.filter((item) => item.base_unit == null);

                this.product.unit_id = response.data.product.unit_id;
                this.baseUnitOnChange(this.product.unit_id);
             

                this.Subcategories = response.data.Subcategories;
 

                this.is_expire_date = parseInt(response.data.is_expiryDate_set);
                this.is_manufacture_date = parseInt(response.data.is_manufactureDate_set);
                this.is_batch_no_set = parseInt(response.data.is_batch_no_set);
                this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);

                this.comboProducts = response.data.product.comboProducts.reverse();              

                this.percentageInput();

               
                this.isLoading = false;

          
                
            }) .catch(response => {
                setTimeout(() => {
                    this.isLoading = false;
                }, 500);
            });
        },

          
    }, 

    computed: {
        ...mapGetters(["currentUserPermissions"]),
    },


    //-----------------------------Created function-------------------
    

    created: function () {


        const productId = this.$route.params.id;
        if (productId) {
            // this.loadProduct(productId);

            this.isEditMode = true;
            this.GetEditElement();
        } else {
            this.isEditMode = false;
            this.GetElements();
        }
       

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
