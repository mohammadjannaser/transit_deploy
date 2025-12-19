<template>
    <b-modal
        hide-footer
        size="lg"
        id="money_transfer_modal"
        :title="editmode ? $t('Edit') : $t('Add')">

        <validation-observer ref="New_MoneyTransfer">

        <b-form @submit.prevent="Submit_MoneyTransfer">
            <b-row>
                <!-- date  -->
                <b-col md="12">
                    <validation-provider
                        name="date"
                        :rules="{ required: true }"
                        v-slot="validationContext"
                    >
                        <b-form-group :label="$t('date') + ' ' + '*'">
                            <b-form-input v-if="dateFormate===CONSTANTS.GREGORIAN"
                                :state="getValidationState(validationContext)"
                                aria-describedby="date-feedback"
                                type="date"
                                v-model="date"
                            ></b-form-input>
                                <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker
                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="date"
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
                <b-col md="6">
                    <validation-provider
                        name="MoneyAccount"
                        :rules="{ required: true }"
                        v-slot="validationContext"
                    >
                        <b-form-group
                            :label="$t('FromMoneyAccount') + ' ' + '*'"
                        >
                            <!-- :reduce="label => label.value" -->
                            <v-select
                                :placeholder="$t('Choose_MoneyAccount')"
                                v-model="fromAccount.id"
                                :disabled="editmode ? true : false"
                                :options="
                                    moneyAccounts.map((account) => ({
                                        label: account.name,
                                        value: account.id,
                                        currency: account.currency, // Include currency property
                                        rate: account.rate, // Include currency property
                                    }))
                                "
                                :reduce="(account) => account.value"
                                :state="
                                    getValidationState(
                                        validationContext
                                    )
                                "
                                aria-describedby="currency-feedback"
                                @input="handleChangefromAccount"
                            ></v-select>

                            <!-- @input="handleChangeCurrency" -->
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
                    <validation-provider
                        name="MoneyAccount"
                        :rules="{ required: true }"
                        v-slot="validationContext"
                    >
                        <b-form-group
                            :label="$t('ToMoneyAccount') + ' ' + '*'"
                        >
                            <v-select
                                :placeholder="$t('Choose_MoneyAccount')"
                                v-model="accountTwo.id"
                                :disabled="editmode ? true : false"
                                :options="
                                    moneyAccounts
                                        .filter((account) => account.id !== fromAccount.id)
                                        .map((account) => ({
                                            label: account.name,
                                            value: account.id,
                                            rate: account.rate,
                                            currency: account.currency,
                                        }))
                                "
                                :reduce="(account) => account.value"
                                :state="getValidationState(validationContext)"
                                aria-describedby="currency-feedback"
                                @input="handleChangeAccountTwo"
                            ></v-select>

                            <!-- @input="handleChangeCurrency" -->
                            <b-form-invalid-feedback id="currency-feedback">
                                {{validationContext.errors[0]}}
                            </b-form-invalid-feedback>

                        </b-form-group>
                    </validation-provider>
                </b-col>
             
                <!-- account -->
                <b-col md="6">
                    <!-- <b-col md="6"> -->
                    <validation-provider
                        name="Amount"
                        :rules="{ required: true }"
                        v-slot="validationContext"
                    >
                        <b-form-group :label="$t('Amount') + ' ' + '*'">
                            <b-input-group
                                :append="fromAccount.currency === '' ? 'USD' : fromAccount.currency"
                            >
                                <b-form-input
                                    :placeholder="$t('Enter_Amount')"
                                    :state="getValidationState(validationContext)"
                                    aria-describedby="amount-feedback"
                                    label="Amount"
                                    v-model="fromAccount.amount"
                                    @input="
                                        transferAmount(
                                            fromAccount.amount,
                                            fromAccount.rate,
                                            accountTwo.rate
                                        )
                                    "
                                ></b-form-input>
                            </b-input-group>
                            <b-form-invalid-feedback id="Rate-feedback">
                                {{validationContext.errors[0]}}
                            </b-form-invalid-feedback>
                        </b-form-group>
                    </validation-provider>
                </b-col>

                <b-col md="6">
                    <!-- <b-col md="6"> -->
                    <validation-provider
                        name="Amount"
                        :rules="{ required: true }"
                        v-slot="validationContext"
                    >
                        <!-- currencies[account.currency ?? 0].code -->
                        <b-form-group :label="$t('Amount') + ' ' + '*'">
                            <b-input-group
                                :append="
                                    accountTwo.currency === ''
                                        ? 'USD'
                                        : accountTwo.currency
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
                                    v-model="accountTwo.amount"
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
                <!-- Note -->
                <b-col lg="12" md="12" sm="12">
                    <b-form-group
                        :label="$t('Please_provide_any_details')"
                    >
                        <b-form-textarea
                            id="textarea"
                            v-model="notes"
                            rows="3"
                            max-rows="6"
                        ></b-form-textarea>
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

        </validation-observer>
    </b-modal>
</template>

<script>

import { localeConfigs,styles } from "../../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {

    data(){
        return {
            localeConfigs:localeConfigs,
            styles:styles,
        };
    },
    computed : {
      
        ...mapGetters(["dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },
}

</script>