<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function generatePDF(Request $request)
    {
        $billType = $request->input('bill_type');
        $sale_id = $request->input('sale_id');
        $invoice_pos = $request->input("invoice_pos");
        $custom_bill_settings = $request->input("custom_bill_settings");
        $barcodeFormat = $request->input("barcodeFormat");
        $miladi_date = $request->input("miladi_date");
        $hijri_date = $request->input("hijri_date");
        $unique_product_identifiers = $request->input("unique_product_identifiers");
        $label_other_label = $request->input("label_other_label");
        $totalClientDue = $request->input("totalClientDue");
        $headerImageURL = $request->input("headerImageURL");
        $currencies = $request->input("currencies");
        $footerImageURL = $request->input("footerImageURL");
        $pos_settings = $request->input("pos_settings");
        $warehouse = $request->input("warehouse");
        $saleAmountsTotal = $request->input("saleAmountsTotal");
        $ref = Sale::where('id', $sale_id)->first()->Ref;
        if ($billType == 0) {

            $html = view('pdf.InvoicePos', compact('htmlContent'))->render();
        } else {
           
           Log::info('unique_product_identifiers',[$unique_product_identifiers]);
           Log::info('sale',[$invoice_pos['sale']]);
           Log::info('user',[$invoice_pos['sale']['user']]);
            $html = view('pdf.PersianBill', [
                'invoice_pos' => $invoice_pos,
                'custom_bill_settings' => $custom_bill_settings,
                'barcodeFormat' => $barcodeFormat,
                'miladi_date' => $miladi_date,
                'hijri_date' => $hijri_date,
                'unique_product_identifiers' => $unique_product_identifiers,
                'label_other_label' => $label_other_label,
                'totalClientDue' => $totalClientDue,
                'headerImageURL' => $headerImageURL,
                'currencies' => $currencies,
                'footerImageURL' => $footerImageURL,
                'pos_settings' => $pos_settings,
                'warehouse' => $warehouse,
                'saleAmountsTotal' => $saleAmountsTotal,
            ])->render();
        }
        try {
            $mpdf = new Mpdf();
            $mpdf->WriteHTML($html);
        } catch (\Mpdf\MpdfException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        $fileName = 'invoice_' . $ref . '.pdf';
        $filePath = public_path('invoices/' . $fileName);

        if (!file_exists(public_path('invoices'))) {
            mkdir(public_path('invoices'), 0777, true);
        }

        $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

        // Store the file path in the database
        $invoice = new Invoice();
        $invoice->file_path = 'invoices/' . $fileName;
        $invoice->bill_type = $billType;
        $invoice->sale_id = $sale_id;
        $invoice->save();

        return response()->json(['message' => 'PDF generated and saved successfully']);
    }
}
