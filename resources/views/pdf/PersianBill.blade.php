
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <style>

 
    @media print {
      /* For A5 Page (148mm x 210mm) at 96 PPI */

      * {
        font-family: "XB Riyaz";
        src: url("{{ public_path('fonts/XB Riyaz.ttv') }}") format('truetype');
      }

      body {
        font-family: "XB Riyaz";
      }

      .header-image {
        max-width: 100%;
        /* Ensures the image does not overflow the container */
        max-height: 20em;
        /* Limits the image height to 20em */
        height: auto;
        /* Maintains the original aspect ratio */
        display: block;
        /* Prevents inline spacing issues with images */
        margin: 0 auto;
        /* Centers the image horizontally if needed */
      }

      .custom-header {
        text-align: center;
        /* Optional: Centers the image in the container */
      }

      .footer {
        width: 100%;
        height: 6.25em;
        /* background-color: #ebf8ff; */
        /* margin-top: 20px; */
      }

      .notice {
        width: 18.87em;
        font-size: 1.2rem;
        justify-items: center;
        width: fit-content;
      }

      .footer p,
      .footer .contact p span {
        font-size: 12px;
      }

      .footer-content {
        width: 90%;
        height: 6.25em;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 auto;
      }

      p {
        font-size: 16px;
      }
    }
  </style>

</head>

<body>
  <div id="invoice-POS" style="font-family: Calibri">
    @if ($headerImageURL)
    <template>
      <div class="custom-header">
      <img src="{{ public_path($headerImageURL) }}" class="header-image" />
      </div>
      <br />
    </template>
  @endif
    <div>
      @if (!$headerImageURL)

      <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <tr>
        <!-- Logo -->
        <td style="width: 30%; text-align: left; vertical-align: middle;">
            <img class="logo" width="140px" src="{{ public_path('/images/logos/'.$warehouse['logo']) }}" alt="" />
        </td>

        <!-- Warehouse Name & Footer -->
        <td style="width: 70%; text-align: right; vertical-align: middle;">
            <h1 style="
                font-size: 32px;
                font-weight: 800;
                line-height: 40px;
                margin: 0;
            ">
                {{ $warehouse['name'] }}
             
            </h1>
            <p style="
                font-size: 22px;
                font-weight: 800;
                line-height: 20px;
                margin: 0;
            ">
                {{ $warehouse['footer'] }}
            </p>
        </td>
    </tr>
</table>

    @endif
      <hr style="height: 2px; background: #353535; margin-top: 0px" />
      <table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th style="width: 50%; text-align: right;"></th>
            <th style="width: 50%; text-align: right;"></th>
        </tr>
    </thead>

    <tbody>
    <tr style="display: flex; justify-content: space-between;">
    <td style="text-align: start; margin-left:0;">
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: left; direction: rtl;">
                        ایجاد بیل توسط:
                        <span style="font-weight: 700; text-align: left;">
                            {{ $invoice_pos['sale']['user'] }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: left;">
                        <span style="font-size: 14px; font-weight: 700; text-align: left;">
                            {{ $warehouse['mobile'] }}
                        </span>
                        :شماره تماس
                    </td>
                </tr>
                @if (!$invoice_pos['sale']['city'])
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: left; direction: rtl;">
                        <span style="font-size: 14px; font-weight: 700; text-align: left;">
                            ادرس:
                            {{ $warehouse['city'] }}
                        </span>
                    </td>
                </tr>
                @endif
                @if ($invoice_pos['sale']['city'])
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: left; direction: rtl;">
                        <span style="font-size: 14px; font-weight: 700; text-align: left;">
                            ادرس:
                            {{ $invoice_pos['sale']['city'] }}
                        </span>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </td>
    <td style="text-align: end; margin-right: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: right;">
                        <span style="font-size: 14px; font-weight: 700;">
                            {{ $hijri_date }}
                        </span>
                        :تاریخ
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: right;">
                        <span style="font-size: 14px; font-weight: 700;">
                            {{ $miladi_date }}
                        </span>
                        :تاریخ
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: right; direction: rtl;">
                        اسم مشتری:
                        <span style="font-size: 14px; font-weight: 700;">
                            {{ $invoice_pos['sale']['client_name'] }}
                        </span>
                    </td>
                </tr>
                @if ($custom_bill_settings['show_customer_phone'])
                <tr>
                    <td style="font-size: 14px; font-weight: 400; text-align: right; direction: rtl;">
                        شماره تماس مشتری:
                        <span style="font-size: 14px; font-weight: 700;">
                            {{ $invoice_pos['sale']['client_phone'] }}
                        </span>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </td>
</tr>
    </tbody>
</table>

      <table dir="rtl" style="
                        width: 100%;
                        text-align: center;
                        border: 1px solid black;
                        border-collapse: collapse;
                        border-radius: 10px;
                        margin-bottom: 12px;
                        padding: 6px;
                    ">
        <tr style="
                            width: 100%;
                            text-align: center;
                            margin-bottom: 12px;
                            padding: 6px;
                        ">
          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            شماره
          </th>
          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            نام محصول
          </th>
          @foreach ($unique_product_identifiers as $key => $value)

            <th style="
          font-size: 12px;
          font-weight: 700;
          line-height: 15px;
          border: 1px solid black;
          border-collapse: collapse;
          border-radius: 10px;
          padding: 3px;
          ">
            {{ $value }}
            </th>
          @endforeach


      @if ($custom_bill_settings['show_generic_name'])

        <th style="
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      ">
        نام اقتصادی
        </th>
      @endif
          @if ($custom_bill_settings['show_expiry_date'])

        <th style="
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      ">
        تاریخ انقضاء
        </th>
      @endif
          @if ($custom_bill_settings['show_manufacture_date'])

        <th style="
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      ">
        تاریخ تولید
        </th>
      @endif
          @if ($custom_bill_settings['show_batch_no'])

        <th style="
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      ">
        نمبر بچ
        </th>
      @endif
          @if ($custom_bill_settings['show_brand'])

        <th style="
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      ">
        برند
        </th>
      @endif
          @if ($custom_bill_settings['show_category'])

        <th style="
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      font-size: 14px;
      font-weight: 700;
      line-height: 15px;
      ">
        کتگوری
        </th>
      @endif

          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            تعداد
          </th>
          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            واحد
          </th>
          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            قیمت
          </th>
          @if ($custom_bill_settings['show_detail_discount'])

          <th style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-size: 14px;
        font-weight: 700;
        line-height: 15px;
        ">
          تخفیف
          </th>
      @endif
          <th style="
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
                            ">
            مجموعه
          </th>
        </tr>
        @foreach ($invoice_pos['details'] as $index => $detail_invoice)

        <tr>
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $index + 1 }}
          </td>
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['name']}}
          @foreach ($detail_invoice['others'] as $item)
        <p style="margin:0 !important;padding: 2px !important;">
        <!-- {{ $item['label'] }}:{{ $item['value'] }} -->
        </p>
      @endforeach
          </td>

        @if ($unique_product_identifiers)

        @foreach ($unique_product_identifiers as $key => $value)
        <td style="
        font-size: 12px;
        font-weight: 400;
        line-height: 15px;
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 3px;
        ">
        @foreach ($detail_invoice['identifiers'] as $identifer)
          <div>
            <p>{{$identifer[$key] ?? '' }}</p>
          </div>
        @endforeach
          </td>
        @endforeach
        @endif


@if ($custom_bill_settings['show_generic_name'])

<td style="
font-size: 14px;
font-weight: 400;
line-height: 15px;
border: 1px solid black;
border-collapse: collapse;
border-radius: 10px;
padding: 5px;
">
{{ $detail_invoice['generic_name'] }}
</td>
@endif
          @if ($custom_bill_settings['show_expiry_date'])

        <td style="
      font-size: 14px;
      font-weight: 400;
      line-height: 15px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 5px;
      ">
        {{ $detail_invoice['expiry_date'] }}
        </td>
      @endif
      @if ($custom_bill_settings['show_manufacture_date'])

      <td style="
    font-size: 14px;
    font-weight: 400;
    line-height: 15px;
    border: 1px solid black;
    border-collapse: collapse;
    border-radius: 10px;
    padding: 5px;
    ">
      {{ $detail_invoice['manufacture_date'] }}
      </td>
      @endif
      @if ($custom_bill_settings['show_batch_no'])
      
      <td style="
    border: 1px solid black;
    border-collapse: collapse;
    border-radius: 10px;
    padding: 5px;
    font-family: Arial;
    font-size: 14px;
    font-weight: 400;
    line-height: 15px;
    ">
      {{ $detail_invoice['batch_no'] }}
      </td>
      @endif
      @if ($custom_bill_settings['show_brand'])
      
      <td style="
    font-size: 14px;
    font-weight: 400;
    line-height: 15px;
    border: 1px solid black;
    border-collapse: collapse;
    border-radius: 10px;
    padding: 5px;
    ">
      {{ $detail_invoice['brand_name'] }}
      </td>
      @endif
@if ($custom_bill_settings['show_category'])

<td style="
font-size: 14px;
font-weight: 400;
line-height: 15px;
border: 1px solid black;
border-collapse: collapse;
border-radius: 10px;
padding: 5px;
">
{{ $detail_invoice['category_name'] }}
</td>
@endif


          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['quantity'] }}
          </td>
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['unit_sale'] }}
          </td>
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['price'] }}
          {{ $currencies[$detail_invoice['currentIndex']]['code'] }}
          </td>
          @if ($custom_bill_settings['show_detail_discount'])
          
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['discount'] }}{{ $detail_invoice['discount_symbol'] }}
          ({{ $detail_invoice['currency'] }} {{ $detail_invoice['discount_net'] }})
          </td>
          @endif
          <td style="
        border: 1px solid black;
        border-collapse: collapse;
        border-radius: 10px;
        padding: 5px;
        font-family: Arial;
        font-size: 14px;
        font-weight: 400;
        line-height: 15px;
        ">
          {{ $detail_invoice['total'] }}
          {{ $currencies[$detail_invoice['currentIndex']]['code'] }}
          </td>

        </tr>
    @endforeach

        <tr style="border: none">
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td>
            <span style="
                                    font-size: 14px;
                                    padding: 6px;
                                    line-height: 15px;
                                ">
              مجموعه:
               {{ $invoice_pos['sale']['GrandTotal'] - $invoice_pos['sale']['shipping'] + $invoice_pos['sale']['discount'] }}
              {{ $invoice_pos['sale']['currency'] }}
            </span>
          </td>
        </tr>
      </table>
      <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <tr>
       

        <!-- Invoice Summary Table -->
        <td style="width: 50%; vertical-align: top;">
            <table style="width: auto; border-collapse: collapse;">
                @if ($custom_bill_settings['show_net_total'])
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['GrandTotal'] - $invoice_pos['sale']['shipping'] + $invoice_pos['sale']['discount'] }}
                        {{ $invoice_pos['sale']['currency'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        مجموع خالص اجناس
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_shiping'])
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['shipping'] }} {{ $invoice_pos['sale']['currency'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        کرایه راه
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_discount'])
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['calculated_discount'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        تخفیف
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_bill_total'])
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['GrandTotal'] }} {{ $invoice_pos['sale']['currency'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        جمله
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_bill_paid'])
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['payments'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        رسید
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_current_remains'] && $invoice_pos['sale']['current_client_due'] != 0)
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['current_client_due'] }} {{ $invoice_pos['sale']['currency'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        باقی فعلی
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_current_remains'] && $invoice_pos['sale']['current_provider_due'] != 0)
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['current_provider_due'] }} {{ $invoice_pos['sale']['currency'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                        طلب فعلی
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_total_remains'] && $invoice_pos['sale']['total_client_due'] != 0)
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['total_client_due'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                         مجموعه باقیات
                    </td>
                </tr>
                @endif

                @if ($custom_bill_settings['show_total_remains'] && $invoice_pos['sale']['total_provider_due'] != 0)
                <tr>
                    <td style="border: 1px solid black; text-align: center; padding: 5px;">
                        {{ $invoice_pos['sale']['total_provider_due'] }}
                    </td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right; padding: 5px;">
                         مجموعه طلبات
                    </td>
                </tr>
                @endif

            
            </table>
        </td>
         <!-- Notes Section -->
        <td style="width: 50%; vertical-align: top;">
            <table style="width: auto;">
                @if ($invoice_pos['sale']['notes'])
                <tr>
                    <td style="text-align: right; font-weight: bold;">
                        نوت فروش: {{ $invoice_pos['sale']['notes'] }}
                    </td>
                </tr>
                @endif
                @if ($custom_bill_settings['note_customer'])
                <tr>
                    <td style="text-align: right; font-weight: bold;">
                    {{ $custom_bill_settings['note_customer'] }} :نوت
                    </td>
                </tr>
                @endif
            </table>
        </td>
    </tr>
</table>

            <footer class="footer footer-container">
                
                <div class="custom-header" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                      <p style="font-family: XB Riyaz"> تهیه شده توسط سیستم حسابداری الیت بوک 0708112462</p>
                  </div>
            
            </footer>


    </div>
  </div>
</body>


</html>