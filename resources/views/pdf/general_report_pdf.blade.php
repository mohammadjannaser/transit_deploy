<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 0cm 0cm;
        }

        body {
            background-size: cover;
            background-repeat: no-repeat;
            padding: 10px 25px 0px 25px;
            height: 100%;
            position: relative;
            margin: 0 auto;
            color: black;
            font-size: 14px;
            font-family: 'dejavu sans', sans-serif;
            text-align: center !important;
        }

        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        a {
            color: #0087C3;
            text-decoration: none;
        }

        #comp {
            font-size: 15px;
            color: black;
            font-weight: 600;
        }

        #logo {
            float: left;
            margin-top: 8px;
            width: 150px;
        }

        #logo img {
            height: 70px;
            width: 70px;
        }

        #company {
            text-align: right;
        }

        .name {
            font-size: 22px;
        }

        h2.name {
            font-size: 1.4em;
            font-weight: normal;
            margin: 0;
            background: darkturquoise;
        }

        #invoice {
            margin-right: 0px;
            float: right;
            text-align: center;
        }

        #invoice h1 {
            color: #0087C3;
            font-size: 16px;
            line-height: 1em;
            font-weight: normal;
            margin: 0 0 10px 0;
        }

        #signature {
            color: #777777;
            width: 100%;
            height: 30px;
            position: absolute;
            bottom: 30;
            padding: 8px 0;
            text-align: center;
        }

        footer {
            color: #777777;
            width: 100%;
            height: 30px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #AAAAAA;
            padding: 8px 0;
            text-align: center;
        }

        .clearfix {
            margin: 20px;
        }

        /* Style for the table header "Company Info" */
        .table-sm th {
            background-color: blueviolet;
            color: white;
            padding: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Adding background color to divs inside td */
        td div {
            background: #EEEEEE;
            padding: 5px;
            margin-bottom: 3px;
        }
    </style>
</head>

<body>

    <main>
        <div id="details" class="clearfix">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 30%;">
                        <div id="logo">
                            <img width="150px" src="{{ public_path('/images/' . $setting['logo']) }}">
                        </div>
                    </td>
                    <td style="width: 30%;">
                        <div><strong>General Report</strong></div><br />
                        <div>{{$from}}-to-{{$to}}</div>
                    </td>
                    <td style="width: 40%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Company Info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding:10px;">
                                            <div id="comp">{{$setting['CompanyName']}}</div>
                                            <div><strong>Phone :</strong> {{$setting['CompanyPhone']}}</div>
                                            <div><strong>Email :</strong> {{$setting['email']}}</div>
                                            <div><strong>Address :</strong> {{$setting['CompanyAdress']}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
            <table style="width: 100%; margin-top: 20px;">
                <tr>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Sales</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:50px;">
                                            <div id="comp">{{ $data['sales']['sum'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                @if(!empty($data['sumSalesInDifferentCurrencies']))
                                    <tfoot>
                                        <tr style="background-color: #CCCCCC;">
                                            <td style="padding-left:100px;">
                                                {{$data['sumSalesInDifferentCurrencies']}}
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </td>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Sales Return</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:50px;">
                                            <div id="comp">{{ $data['returns_sales']['sum'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                @if(!empty($data['sumSaleReturnsInDifferentCurrencies']))
                                    <tfoot>
                                        <tr style="background-color: #CCCCCC;">
                                            <td style="padding-left:100px;">
                                                {{$data['sumSaleReturnsInDifferentCurrencies']}}
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </td>

                </tr>
            </table>
            <table style="width: 100%; margin-top: 20px;">
                <tr>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Net Sales</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:60;">
                                            <div id="comp">{{ $data['total_revenue'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #CCCCCC;">
                                        <td style="padding-left:100px;">
                                            <small>({{$data['sales']['sum']}} Sales) -
                                                ({{$data['returns_sales']['sum']}} Sales Return){{$symbol}}</small>

                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </td>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Purchase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:50px;">
                                            <div id="comp">{{ $data['purchases']['sum'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                @if(!empty($data['sumPurchaseInDifferentCurrencies']))
                                    <tfoot>
                                        <tr style="background-color: #CCCCCC;">
                                            <td style="padding-left:100px;">
                                                {{$data['sumPurchaseInDifferentCurrencies']}}
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </td>


                </tr>
            </table>
            <table style="width: 100%; margin-top: 20px;">
                <tr>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Purchase Returns</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:50px;">
                                            <div id="comp">{{ $data['returns_purchases']['sum'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #CCCCCC;">
                                        <td style="padding-left:100px;">
                                            {{$data['sumPurchaseReturnsInDifferentCurrencies']}}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </td>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Net Purchase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:150px; height:60px;">
                                            <div id="comp">{{ $data['net_purchase'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #CCCCCC;">
                                        <td style="padding-left:100px;">
                                            <small>({{$data['purchases']['sum']}} purchases) -
                                                ({{$data['returns_purchases']['sum']}} Purchase
                                                Return){{$symbol}}</small>

                                        </td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                    </td>
                </tr>
            </table>
            
            <table style="width: 100%; margin-top: 20px;">
                <tr>
                    <td style="width: 50%;">
                        <div id="invoice">
                            <table class="table-sm" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="desc">Expenses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #EEEEEE; padding:2px;">
                                        <td style="padding-left:350px; height:60px;">
                                            <div id="comp">{{ $data['expenses']['sum'] }} {{$symbol}}</div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #CCCCCC;">
                                        <td style="padding-left:300px;">
                                            {{$data['sumExpensesInDifferentCurrencies']}}

                                        </td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                    </td>
                </tr>
            </table>

        </div>

        <div id="signature">
            @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !== null)
                <p>{{$setting['invoice_footer']}}</p>
            @endif
        </div>
    </main>
</body>

</html>