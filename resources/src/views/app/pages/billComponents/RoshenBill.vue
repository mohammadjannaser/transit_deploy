<template>
     <b-modal 
     hide-footer 
     class="bill-modal"
      scrollable 
      id="Show_invoice"
        :title="$t('Invoice_POS')"
        >
          <div id="invoice-POS" class="main-container">
            <main class="bill">
              <img :src="'/images/roshen-icons/after.svg'" class="after-image" alt="">
              <section class="logo-section">
                <div class="text">
                  <img :src="'/images/roshen-icons/facebook.png'" class="facebook-logo" alt="facebook-logo">
                  <img :src="'/images/roshen-icons/instegram.png'" class="instegram-logo" alt="instegram-logo">
                  <p class="title">ROSHEN Afghanistan</p>
                </div>
                <div class="main-logo-box">
                  <img :src="'/images/roshen-icons/roshen-logo-since.png'" class="main-logo" alt="roshan-logo">
                </div>
                <div class="website-link-box">
                  <img :src="'/images/roshen-icons/website.png'" class="website-logo" alt="website-logo">
                  <p class="title">WWW.ROSHEN.COM</p>
                </div>
              </section>
              <section class="bill-details-section">
                <p class="persion-text">نماینده گی انحصاری محصولات روشین درافغانستان</p>
                <div class="desc">
                  <div>
                    <span>اسم مشتري:</span>
                    <span>{{ invoice_pos.sale.client_name }}</span>
                  </div>
                  <div>
                    <span>شماره تماس:</span>
                    <span>{{ invoice_pos.sale.client_phone }}</span>
                  </div>
                  <div>
                    <span>نمبربل</span>
                    <span> {{ invoice_pos.sale.Ref }}</span>
                  </div>
                </div>
                <div class="desc">
                  <div>
                    <span>ادرس مشتری:</span>
                    <span>{{ invoice_pos.sale.client_address }}</span>
                  </div>
                  <div>
                    <span>کد مشتری</span>
                    <span> : {{ invoice_pos.sale.client_code }} </span>
                  </div>
                  <div>
                    <span>جلد</span>
                  </div>
                  <div class="date">
                  <p>{{ hijri_date  }}</p>  
                   
                  <p>{{ invoice_pos.sale.date }}</p>   
                  </div>
                </div>
              </section>
              <section class="table-section">
                <img :src="'/images/roshen-icons/back-logo-removebg-preview.png '" class="background-logo" alt="">
                <table class="bill-table">
                  <tr>
                    <th class="number-col">شماره</th>
                    <th class="details-col">تفصلات</th>
                    <th class="code-col">کود</th>
                    <th class="amount-col">تعداد</th>
                    <th class="price-col">قیمت
                    
                    </th>
                    <th class="total-col">مجموعه</th>
                  </tr>
                  <tr v-for="(detail_invoice, index) in invoice_pos.details" :key="index">
                    <td style="text-align: center;">{{ index + 1 }}</td>
                    <td style="text-align: right;"> {{ detail_invoice.name }}
                      <br v-show="detail_invoice.is_imei && detail_invoice.imei_number !== null">
                      <span v-show="detail_invoice.is_imei && detail_invoice.imei_number !== null">{{ $t('IMEI_SN') }} :
                        {{ detail_invoice.imei_number }}</span>
                    </td>
                    <!-- {{ detail_invoice.unit_sale }} -->
                    <td>{{ detail_invoice.code }}</td>
                    <td style="text-align: right;">{{ detail_invoice.quantity }} </td>
                    <td style="text-align: right;">{{ formatNumber(detail_invoice.total / detail_invoice.quantity, 2) }}

                    <td style="text-align: right;">{{ detail_invoice.total }}</td>
                    </td>
                  </tr>


                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>پیش پرداخت</td>
                    <td>{{ formatNumber(invoice_pos.sale.paid_amount, 2) }}</td>
                  </tr>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>باقی مانده</td>
                    <td>{{ parseFloat(invoice_pos.sale.GrandTotal - invoice_pos.sale.paid_amount).toFixed(2) }}</td>
                  </tr>

                </table>
                <section class="bill-footer">
                  <div class="footer-des">
                    <img :src="'/images/roshen-icons/whatsapp-code.png'" class="whatsapp-code" alt="">
                    <div class="details">
                      <p class="addres">ادرس: سرای نواب منزل اول کابل,افغانستان</p>
                      <div class="call-number">
                        <span>+93(0)202108736</span>
                        <span>- +93(0)748794309</span>
                        <span>:شماره تماس</span>
                      </div>
                      <div class="call-number">
                        <img :src="'/images/roshen-icons/whatsapp.png'" class="whatsapp" alt="">
                        <span>+93(0)730518002 -</span>
                        <span>:شماره واتساپ</span>
                      </div>
                    </div>
                    <div class="note-details">
                      <p class="note-text">نوت: جنس فروخته شده واپس گرفته نمیشود</p>
                      <p class="note-text">بل هذا بدون مهروامضاء مدار اعتبار نیست.</p>

                    </div>
                   
                  </div>

                </section>
              </section>
            </main>

          </div>
        </b-modal>
</template>
<script>
  export default {
    name: "RoshenBill",
    props: {
      invoice_pos: Object,
      hijri_date: String,
    
    },
    methods: {
      printPos() {
        this.$emit("print-pos");
      },
      formatNumber(number, dec) {
            if (number === null) {
                return "";
            }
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
    },
  };
  </script>