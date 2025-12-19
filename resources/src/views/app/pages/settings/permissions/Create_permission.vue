<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('Create_Permission')"
                :folder="$t('Settings')"
            />

            <div class="mr-5">
                <a href="https://youtu.be/hGHbV3havzo" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <validation-observer ref="Create_Permission">
            <b-form @submit.prevent="Submit_Permission">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                            <b-row>
                                <!-- Role Name -->
                                <b-col md="4">
                                    <validation-provider
                                        name="Role name"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('RoleName') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :placeholder="
                                                    $t('Enter_Role_Name')
                                                "
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="Role-feedback"
                                                v-model="role.name"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="Role-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Role Description -->
                                <b-col md="4">
                                    <b-form-group
                                        :label="$t('RoleDescription')"
                                    >
                                        <b-form-input
                                            :placeholder="
                                                $t('Enter_Role_Description')
                                            "
                                            v-model="role.description"
                                        ></b-form-input>
                                    </b-form-group>
                                </b-col>

                                <b-col md="4">
                                    <label
                                        class="checkbox checkbox-outline-primary"
                                    >
                                        {{
                                            $t("Check_All_Permissions_at_once")
                                        }}
                                        <input
                                            type="checkbox"
                                            checked
                                            v-model="is_all_checked"
                                            value="is_all_checked"
                                            @change="is_all_checkedFunction"
                                        />
                                        <!-- <span>{{ $t("is_all_checked") }}</span> -->
                                        <span class="checkmark"></span>
                                    </label>
                                </b-col>
                            </b-row>

                            <b-row class="mt-4">
                                <!--dashboard -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-dashboard
                                                variant="transparent"
                                                >{{ $t("dashboard") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-dashboard "
                                            :visible="true"
                                            accordion="my-dashboard"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--dashboard -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="dashboard"
                                                                />
                                                                <span
                                                                    >{{
                                                                        $t(
                                                                            "dashboard"
                                                                        )
                                                                    }}
                                                                    <i
                                                                        v-b-tooltip.hover.bottom
                                                                        title="if unchecked only welcome message will be displayed in dashboard"
                                                                        class="text-info text-15 font-weight-bold i-Speach-BubbleAsking"
                                                                    ></i
                                                                ></span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--Users -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-UserManagement
                                                variant="transparent"
                                                >{{
                                                    $t("UserManagement")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-UserManagement "
                                            :visible="true"
                                            accordion="my-accordion1"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Users View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="users_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Users ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="users_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Users Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="users_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Users Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="users_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Users record view -->
                                                        <b-col md="12">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="record_view"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "ShowAll"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--  Permissions -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Permissions
                                                variant="transparent"
                                                >{{
                                                    $t("UserPermissions")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Permissions "
                                            :visible="true"
                                            accordion="my-accordion2"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Permissions View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="permissions_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Permissions ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="permissions_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Permissions Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="permissions_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Permissions Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="permissions_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--  Products -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Products
                                                variant="transparent"
                                                >{{ $t("Products") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Products"
                                            :visible="true"
                                            accordion="my-accordion3"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Products View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="products_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Products ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="products_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Products Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="products_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Products Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="products_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Products Barcode -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="barcode_view"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Barcode"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--Products Import -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="product_import"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "import_products"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Category -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="category"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Categories"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Brand  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="brand"
                                                                />
                                                                <span>{{
                                                                    $t("Brand")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Unit  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="unit"
                                                                />
                                                                <span>{{
                                                                    $t("Units")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--  Adjustment -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Adjustment
                                                variant="transparent"
                                                >{{
                                                    $t("StockAdjustement")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Adjustment"
                                            :visible="true"
                                            accordion="my-accordion4"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Adjustment View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="adjustment_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Adjustment ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="adjustment_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Adjustment Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="adjustment_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Adjustment Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="adjustment_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--  Transfer -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Transfer
                                                variant="transparent"
                                                >{{
                                                    $t("StockTransfers")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Transfer"
                                            :visible="true"
                                            accordion="my-accordion5"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Transfer View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="  permissions "
                                                                    value="transfer_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Transfer ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="permissions"
                                                                    value="transfer_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Transfer Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="transfer_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Transfer Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="transfer_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!--  Expense -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Expense
                                                variant="transparent"
                                                >{{ $t("Expenses") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Expense"
                                            :visible="true"
                                            accordion="my-accordion6"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Expense View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense category view -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_category_view"
                                                                />
                                                                <span>{{
                                                                    $t("view_category")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense category edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_category_edit"
                                                                />
                                                                <span>{{
                                                                    $t("edit_category")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense category  e-->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_category_delete"
                                                                />
                                                                <span>{{
                                                                    $t("delete_category")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Expense category create -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_category_create"
                                                                />
                                                                <span>{{
                                                                    $t("create_category")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Sales -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Sales
                                                variant="transparent"
                                                >{{ $t("Sales") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Sales"
                                            :visible="true"
                                            accordion="my-accordion7"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Sales View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sales_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Sales ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sales_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Sales Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sales_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Sales Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sales_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Sales POS -->
                                                        <b-col md="12">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Pos_view"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "pointofsales"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--shipment -->
                                                        <b-col md="12">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="shipment"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Shipments"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Purchases -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Purchases
                                                variant="transparent"
                                                >{{ $t("Purchases") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Purchases"
                                            :visible="true"
                                            accordion="my-accordion8"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Purchases View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchases_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Purchases ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchases_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Purchases Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchases_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Purchases Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchases_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Quotations -->
                                <b-col md="4">
                  <b-card no-body class="ul-card__border-radius">
                    <b-card-header header-tag="header" class="p-1" role="tab">
                      <b-button
                        class="card-title mb-0"
                        block
                        href="#"
                        v-b-toggle.panel-Quotations
                        variant="transparent"
                      >{{$t('Quotations')}}</b-button>
                    </b-card-header>
                    <b-collapse
                      id="panel-Quotations"
                      :visible="true"
                      accordion="my-accordion9"
                      role="tabpanel"
                    >
                      <b-card-body>
                        <b-card-text>
                          <b-row>
                            <b-col md="6">
                              <label class="checkbox checkbox-outline-primary">
                                <input
                                  type="checkbox"
                                  checked
                                  v-model="permissions"
                                  value="Quotations_view"
                                >
                                <span>{{$t('View')}}</span>
                                <span class="checkmark"></span>
                              </label>
                            </b-col>
                            <b-col md="6">
                              <label class="checkbox checkbox-outline-primary">
                                <input
                                  type="checkbox"
                                  checked
                                  v-model="permissions"
                                  value="Quotations_add"
                                >
                                <span>{{$t('Add')}}</span>
                                <span class="checkmark"></span>
                              </label>
                            </b-col>
                            <b-col md="6">
                              <label class="checkbox checkbox-outline-primary">
                                <input
                                  type="checkbox"
                                  checked
                                  v-model="permissions"
                                  value="Quotations_edit"
                                >
                                <span>{{$t('Edit')}}</span>
                                <span class="checkmark"></span>
                              </label>
                            </b-col>
                            <b-col md="6">
                              <label class="checkbox checkbox-outline-primary">
                                <input
                                  type="checkbox"
                                  checked
                                  v-model="permissions"
                                  value="Quotations_delete"
                                >
                                <span>{{$t('Del')}}</span>
                                <span class="checkmark"></span>
                              </label>
                            </b-col>
                          </b-row>
                        </b-card-text>
                      </b-card-body>
                    </b-collapse>
                  </b-card>
                </b-col>

                                <!-- Sale Returns -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Return-Sale
                                                variant="transparent"
                                                >{{
                                                    $t("SalesReturn")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Return-Sale"
                                            :visible="true"
                                            accordion="my-accordion10"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Return Sale View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sale_Returns_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Sale ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sale_Returns_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Sale Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sale_Returns_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Sale Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Sale_Returns_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Purchase Return -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Return-Purchase
                                                variant="transparent"
                                                >{{
                                                    $t("PurchasesReturn")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Return-Purchase"
                                            :visible="true"
                                            accordion="my-accordion11"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Return Purchase View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchase_Returns_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Purchase ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchase_Returns_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Purchase Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchase_Returns_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Return Purchase Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Purchase_Returns_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Payment Sales -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Payment-Sales
                                                variant="transparent"
                                                >{{
                                                    $t("payments_sale_purchase")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Payment-Sales"
                                            :visible="true"
                                            accordion="my-accordion12"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Payment Sales create -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="create_payment_sale"
                                                                />
                                                                <span>{{
                                                                    $t("create_payment_sale")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Payment purchase_create  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="create_payment_purchase"
                                                                />
                                                                <span>{{
                                                                    $t("create_payment_purchase")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                              

                               
                                <!-- Customers -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Customers
                                                variant="transparent"
                                                >{{
                                                    $t("Stakeholders")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Customers"
                                            :visible="true"
                                            accordion="my-accordion15"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Customers View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Customers_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Customers ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Customers_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Customers Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Customers_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Customers Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Customers_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                       <!--stakeholder profile -->
                                                       <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="customer_profile"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "StakeholderProfile"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--view statement -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="view_statement"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "view_statement"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--create statement -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="create_statement"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "create_statement"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--edit statement -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="edit_statement"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "edit_statement"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--delete statement -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="delete_statement"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "delete_statement"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--create account -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="create_account"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "create_account"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--edit account -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="edit_account"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "edit_account"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--merge account -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="merge_account"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "merge_account"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                               

                                <!-- Owner / Money Account / Loan People -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Owners
                                                variant="transparent"
                                                >{{ $t("Owner") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Owners"
                                            :visible="true"
                                            accordion="my-accordion29"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Owners View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Owners_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Owners ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Owners_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Owners Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Owners_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Owners Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Owners_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Money Account  / Transfer -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-MoneyAccount
                                                variant="transparent"
                                                >{{ $t("MoneyAccount") }} /
                                                {{
                                                    $t("MoneyTransfer")
                                                }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-MoneyAccount"
                                            :visible="true"
                                            accordion="my-accordion30"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--MoneyAccount View -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="MoneyAccount_view"
                                                                />
                                                                <span>{{
                                                                    $t("View")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--MoneyAccount ADD -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="MoneyAccount_add"
                                                                />
                                                                <span>{{
                                                                    $t("Add")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--MoneyAccount Edit -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="MoneyAccount_edit"
                                                                />
                                                                <span>{{
                                                                    $t("Edit")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--MoneyAccount Delete -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="MoneyAccount_delete"
                                                                />
                                                                <span>{{
                                                                    $t("Del")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!-- money transfer -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Money_Transfer_add"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "MoneyTransfer"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                               

                                <!-- hrm -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-hrm
                                                variant="transparent"
                                                >{{ $t("Employees") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-hrm"
                                            :visible="true"
                                            accordion="my-accordion21"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--view Employee-->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="view_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "view_employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--add Employee-->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="add_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Add_Employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--edit employee -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="edit_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "edit_employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--delete employee -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="delete_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "delete_employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!-- payslip payment -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="payslip_payment_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "payslip_payment_employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!-- generate payslip payment -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="generate_payslip_employee"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "generate_payslip_employee"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Settings -->
                                <b-col md="4">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Settings
                                                variant="transparent"
                                                >{{ $t("Settings") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Settings"
                                            :visible="true"
                                            accordion="my-accordion18"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Settings System -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="setting_system"
                                                                />
                                                                <span >{{ $t( "SystemSettings"  ) }} </span>
                                                                <span class="checkmark"></span>
                                                            </label>
                                                        </b-col>

                                                        <!--sms_settings  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="setting_invoice"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "invoice_settings"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>


                                                        <!--mail_settings  -->
                                                        <b-col md="6">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input  type="checkbox" checked  v-model="permissions" value="user_settings" />
                                                                <span>{{ $t( "user_settings" ) }}</span>
                                                                <span class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--Currency  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="currency"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Currencies"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Warehouse  -->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="warehouse"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Warehouses"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Backup-->
                                                        <b-col md="6">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="backup"
                                                                />
                                                                <span>{{
                                                                    $t("Backup")
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                <!-- Reports -->
                                <b-col md="12">
                                    <b-card
                                        no-body
                                        class="ul-card__border-radius"
                                    >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-Reports
                                                variant="transparent"
                                                >{{ $t("Reports") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-Reports"
                                            :visible="true"
                                            accordion="my-accordion17"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--Reports_payments_Sales  -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_payments_Sales"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Reports_payments_Sales"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Reports_payments_Purchases  -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_payments_Purchases"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Reports_payments_Purchases"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Reports_payments_Sale_Returns  -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_payments_Sale_Returns"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Reports_payments_Sale_Return"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Reports_payments_purchase_Return  -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_payments_purchase_Return"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Reports_payments_Purchase_Return"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!-- Sales Reports -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_sales"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "SalesReport"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Purchases Reports -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_purchase"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "PurchasesReport"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!-- Customers Reports -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_customers"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "CustomersReport"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Suppliers Reports -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_suppliers"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "SuppliersReport"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Proft and Loss -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_profit"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "ProfitandLoss"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Product Quantity Alerts -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Reports_quantity_alerts"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "ProductQuantityAlerts"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--Warehouse Stock Chart-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Warehouse_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "WarehouseStockChart"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--Top_Selling_Products-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Top_products"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Top_Selling_Products"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--Top_customers-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Top_customers"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Top_customers"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                        <!--Roznamacha-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Roznamacha"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Roznamacha"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--users_report-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="users_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Users_Report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--stock_report-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="stock_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "stock_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--product_report-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="product_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "product_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--product_sales_report-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="product_sales_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "product_sales_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!--product_purchases_report-->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="product_purchases_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Product_purchases_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- Receivable Amount -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="receivable_amount"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "RecievableAmount"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- Payable Amount -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="payable_amount"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "PayableAmount"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- Goods Expiry date -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="goods_expiry_date"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "GoodsExpiryDate"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- Imei -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Imei_Report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Identifier_Report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- Money transfer report -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="Money_transfer_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "Money_transfer_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- expense report -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="expense_report"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "expense_report"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                         <!-- expense report -->
                                                         <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="permissions"
                                                                    value="product_expense_report"
                                                                />
                                                                <span>{{ $t( "product_expense_report" ) }}</span>
                                                                <span class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- total purchase expiry date products  -->
                                                        <b-col md="4">
                                                            <label
                                                                class="checkbox checkbox-outline-primary"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="
                                                                        permissions
                                                                    "
                                                                    value="total_purchase_expiry_date_products"
                                                                />
                                                                <span>{{
                                                                    $t(
                                                                        "total_purchase_expiry_date_products"
                                                                    )
                                                                }}</span>
                                                                <span
                                                                    class="checkmark"
                                                                ></span>
                                                            </label>
                                                        </b-col>
                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>
                            
                            
                                  <!-- View Visibility -->
                                <b-col md="12">
                                    <b-card no-bod class="ul-card__border-radius" >
                                        <b-card-header
                                            header-tag="header"
                                            class="p-1"
                                            role="tab"
                                        >
                                            <b-button
                                                class="card-title mb-0"
                                                block
                                                href="#"
                                                v-b-toggle.panel-views
                                                variant="transparent"
                                                >{{ $t("View") }}</b-button
                                            >
                                        </b-card-header>
                                        <b-collapse
                                            id="panel-views"
                                            :visible="true"
                                            accordion="my-accordion19"
                                            role="tabpanel"
                                        >
                                            <b-card-body>
                                                <b-card-text>
                                                    <b-row>
                                                        <!--View Cost  -->
                                                        <b-col md="4">
                                                            <label  class="checkbox checkbox-outline-primary" >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="permissions"
                                                                    value="view_cost"
                                                                />
                                                                <span>{{ $t("view_cost" ) }}</span>
                                                                <span  class="checkmark"  ></span>
                                                            </label>
                                                        </b-col>
                                                      
                                                      

                                                        <!-- View Price  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary"  >
                                                                <input
                                                                    type="checkbox"
                                                                    checked
                                                                    v-model="  permissions  "
                                                                    value="view_price"
                                                                />
                                                                <span>{{ $t( "view_price" ) }}</span>
                                                                <span  class="checkmark"  ></span>
                                                            </label>
                                                        </b-col>

                                                          <!-- View Supplier  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input type="checkbox" checked v-model="permissions" value="view_supplier" />
                                                                <span>{{  $t( "view_supplier" )  }}</span>
                                                                <span  class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- View Invoice Profit  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input type="checkbox" checked v-model="permissions" value="view_invoice_profit" />
                                                                <span>{{  $t( "view_invoice_profit" )  }}</span>
                                                                <span  class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                           <!-- View Invoice Profit  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input type="checkbox" checked v-model="permissions" value="view_average_cost" />
                                                                <span>{{  $t( "view_average_cost" )  }}</span>
                                                                <span  class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                           <!-- View Invoice Profit  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input type="checkbox" checked v-model="permissions" value="view_dashboard_profit" />
                                                                <span>{{  $t( "view_dashboard_profit" )  }}</span>
                                                                <span  class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                        <!-- View Product Profit  -->
                                                        <b-col md="4">
                                                            <label class="checkbox checkbox-outline-primary" >
                                                                <input type="checkbox" checked v-model="permissions" value="view_product_sale_profit" />
                                                                <span>{{  $t( "view_product_sale_profit" )  }}</span>
                                                                <span  class="checkmark" ></span>
                                                            </label>
                                                        </b-col>

                                                    </b-row>
                                                </b-card-text>
                                            </b-card-body>
                                        </b-collapse>
                                    </b-card>
                                </b-col>

                                
                            </b-row>

                            <!-- End row -->

                            <b-col md="12">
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
                        </b-card>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>
    </div>
</template>

<script>
import NProgress from "nprogress";

export default {
    metaInfo: {
        title: "Create Permissions",
    },
    data() {
        return {
            SubmitProcessing: false,
            isLoading: true,
            is_all_checked: false,
            permissions: [],
            role: {
                name: "",
                description: "",
            },
        };
    },

    methods: {
        is_all_checkedFunction() {
            if (this.is_all_checked) {
                this.permissions = [
                    "users_view",
                    "users_edit",
                    "record_view",
                    "users_delete",
                    "users_add",
                    "permissions_edit",
                    "permissions_view",
                    "permissions_delete",
                    "permissions_add",
                    "products_delete",
                    "products_view",
                    "barcode_view",
                    "products_edit",
                    "products_add",
                    "expense_add",
                    "expense_delete",
                    "expense_edit",
                    "expense_view",
                    "transfer_delete",
                    "transfer_add",
                    "transfer_view",
                    "transfer_edit",
                    "adjustment_delete",
                    "adjustment_add",
                    "adjustment_edit",
                    "adjustment_view",
                    "Sales_edit",
                    "Sales_view",
                    "Sales_delete",
                    "Sales_add",
                    "Purchases_edit",
                    "Purchases_view",
                    "Purchases_delete",
                    "Purchases_add",
                    "Quotations_edit",
                    "Quotations_delete",
                    "Quotations_add",
                    "Quotations_view",
                    "payment_sales_delete",
                    "payment_sales_add",
                    "payment_sales_edit",
                    "payment_sales_view",
                    "Purchase_Returns_delete",
                    "Purchase_Returns_add",
                    "Purchase_Returns_view",
                    "Purchase_Returns_edit",
                    "Sale_Returns_delete",
                    "Sale_Returns_add",
                    "Sale_Returns_edit",
                    "Sale_Returns_view",
                    "payment_purchases_edit",
                    "payment_purchases_view",
                    "payment_purchases_delete",
                    "payment_purchases_add",
                    "payment_returns_edit",
                    "payment_returns_view",
                    "payment_returns_delete",
                    "payment_returns_add",
                    "Customers_edit",
                    "Customers_view",
                    "Customers_delete",
                    "Customers_add",
                    "unit",
                    "currency",
                    "category",
                    "backup",
                    "warehouse",
                    "brand",
                    "setting_system",
                    "setting_invoice",
                    "Warehouse_report",
                    "Reports_quantity_alerts",
                    "Reports_profit",
                    "Reports_suppliers",
                    "Reports_customers",
                    "Reports_purchase",
                    "Reports_sales",
                    "Reports_payments_purchase_Return",
                    "Reports_payments_Sale_Returns",
                    "Reports_payments_Purchases",
                    "Reports_payments_Sales",
                    "Suppliers_delete",
                    "Suppliers_add",
                    "Suppliers_edit",
                    "Suppliers_view",
                    "Pos_view",
                    "product_import",
                    "customers_import",
                    "Suppliers_import",
                    "view_employee",
                    "add_employee",
                    "edit_employee",
                    "delete_employee",
                    "company",
                    "department",
                    "designation",
                    "office_shift",
                    "attendance",
                    "leave",
                    "holiday",
                    "Top_products",
                    "Top_customers",
                    "shipment",
                    "users_report",
                    "stock_report",
                    "sms_settings",
                    "pos_settings",
                    "payment_gateway",
                    "mail_settings",
                    "dashboard",
                    "pay_due",
                    "pay_sale_return_due",
                    "pay_supplier_due",
                    "pay_purchase_return_due",
                    "product_report",
                    "product_sales_report",
                    "product_purchases_report",
                    "receivable_amount",
                    "payable_amount",
                    "goods_expiry_date",
                    "total_purchase_expiry_date_products",
                    "expense_report",
                    "Money_transfer_report",
                    "Imei_Report",
                    "MoneyAccount_view",
                    "LoanPeople_view",
                    "Owners_view",
                    "LoanPeople_add",
                    "LoanPeople_edit",
                    "LoanPeople_delete",
                    "Owners_add",
                    "Owners_edit",
                    "Owners_delete",
                    "MoneyAccount_add",
                    "MoneyAccount_delete",
                    "Money_Transfer_add",
                    "customer_payment_sent",
                    "customer_payment_received",
                    "show_customer_payment_Sent_Received",
                    "supplier_payment_sent",
                    "supplier_payment_received",
                    "show_supplier_payment_Sent_Received",
                    "payslip_payment_employee",
                    "generate_payslip_employee",
                    "view_statement",
                    "edit_statement",
                    "delete_statement",
                    "create_statement",
                    "create_account",
                    "edit_account",
                    "merge_account",
                    "customer_profile",
                    "expense_category_create",
                    "expense_category_edit",
                    "expense_category_delete",
                    "expense_category_view",
                    "product_expense_report",
                    "view_cost",
                    "view_average_cost",
                    "view_price",
                    "view_supplier",
                    "view_invoice_profit",
                    "view_dashboard_profit",
                    "view_product_sale_profit",
                    "user_settings",
                ];
            } else {
                this.permissions = [];
            }
        },

        //------------- Submit Validation Create Permissions
        Submit_Permission() {
            this.$refs.Create_Permission.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Permission();
                }
            });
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

        //------------------------ Create Permissions -------------------\\
        Create_Permission() {
            this.SubmitProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("roles", {
                    role: this.role,
                    permissions: this.permissions,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    NProgress.done();
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleRole"),
                        this.$t("Success")
                    );

                    this.$router.push({
                        name: "groupPermission",
                    });
                })
                .catch((error) => {
                    this.SubmitProcessing = false;
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },
    }, //end Methods

    created: function () {},
};
</script>
