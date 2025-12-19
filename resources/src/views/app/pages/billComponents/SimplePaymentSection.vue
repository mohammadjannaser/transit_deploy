<template>

    <div
        style="
            display: flex;
            flex-direction: row-reverse;
            justify-content: space-between;
        "
    >
        <table
            style="
                margin-top: 20px;
                font-size: 12px;
                border-collapse: collapse;
                width: 30%;
            "
        >
            <tr v-show="custom_bill_settings.show_net_total">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Net Total
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.currency }}
                    {{
                        parseFloat(invoice_pos.sale.GrandTotal) -
                        parseFloat(invoice_pos.sale.shipping) + 
                        parseFloat(invoice_pos.sale.discount)
                    }}
                    
                </td>
            </tr>
            <tr v-show="custom_bill_settings.show_shiping">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Shipping
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.currency }}
                    {{ invoice_pos.sale.shipping }}
                    
                </td>
            </tr>
            <tr v-show="custom_bill_settings.show_discount">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Discount
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ formatDiscount(invoice_pos.sale) }}
                </td>
            </tr>
            <tr v-show="custom_bill_settings.show_bill_total">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Grand Total
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.currency }}
                    {{ invoice_pos.sale.GrandTotal }}
                    
                </td>
            </tr>
            <tr v-show="custom_bill_settings.show_bill_paid">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Total Paid
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.payments }}
                </td>
            </tr>

            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Customer Due
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.currency }}
                    {{ parseFloat(invoice_pos.sale.current_client_due) }}
                    
                </td>
            </tr>

            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Provider Due
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.currency }}
                    {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                    
                </td>
            </tr>

            <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Customer Previous Due
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.previous_client_due }}
                </td>
            </tr>

            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Total Customer Due
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.total_client_due }}
                </td>
            </tr>

            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                <td
                    style="
                        border: 1px solid black;
                        font-weight: 700;
                        padding: 6px;
                    "
                >
                    Total Provider Due
                </td>
                <td style="border: 1px solid black; padding: 6px">
                    {{ invoice_pos.sale.total_provider_due }}
                </td>
            </tr>
        </table>

        <div style="width: 80%;">
            <p v-if="invoice_pos.sale.notes">
                Sale Note: {{ invoice_pos.sale.notes }}
            </p>
            <p v-if="custom_bill_settings.note_customer">
                Note: {{ custom_bill_settings.note_customer }}
            </p>
        </div>

        
    </div>

</template>
<script>

export default {
    name: "SimplePaymentSection",
    
    props: {
        invoice_pos: Object,
        custom_bill_settings: Object,
    },
    methods: {
        
        formatDiscount(sale)
        {
            if(sale.discount_method == 'percentage')
            {
                return sale.currency + " " + sale.discount + " (" + ((sale.discount / (sale.GrandTotal + sale.discount)) * 100) + "%)";
            }
            return sale.currency + " " + sale.discount;
        },
    },
    
};
</script>
