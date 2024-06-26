<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>invoice</title>
    <link rel="stylesheet" type="text/css" id="applicationStylesheet" href="{{ asset('front-end/css/invoice.css') }}" />
    <script id="applicationScript" type="text/javascript" src="{{ asset('front-end/js/invoice.js') }}"></script>
    <style>
        @print {
            @page {
                size: auto;
                margin: 0;
            }

            #Artboard {
                width: 100%;
                height: 100%;
            }
        }

        @if ($transaction->status != 'approved')
            #Rectangle_1172 {
                fill: rgbrgb(244, 91, 91, 0.7) !important;
            }

            #n_ {
                color: rgb(244, 91, 91);
            }
        @endif
        #paid-via-stcpay,
        #vat,
        #invoice-number,
        #peration-number {
            text-align: right !important;
        }
    </style>
</head>

<body>
    <div id="Artboard">
        <svg class="back_5">
            <rect id="back_5" rx="15" ry="15" x="0" y="0" width="707" height="76">
            </rect>
        </svg>
        <div id="total-amount">
            <span>الإجمالي</span>
        </div>
        <div id="n_1">
            <span>{{ $transaction->amount }}</span>
        </div>
        <div id="Text">
            <span>ر.س</span>
        </div>
        <div id="Group_44855">
            <svg class="back_2">
                <rect id="back_2" rx="15" ry="15" x="0" y="0" width="711" height="129">
                </rect>
            </svg>
            <div id="status-successful-operation">
                <span>الحالة</span>
            </div>
            <svg class="Rectangle_1172">
                <rect id="Rectangle_1172" rx="15" ry="15" x="0" y="0" width="109" height="30">
                </rect>
            </svg>
            <div id="n_">
                <span>عملية {{ __('admin.payment_statuses')[$transaction->status] }}</span>
            </div>
            <div id="paid-via-stcpay">
                <span>مدفوع بواسطة</span>
            </div>
            @php
                $paymentMethod = __('admin.my_fatoorah_payment_methods')[$transaction->payment_method];
            @endphp
            <div id="stc_pay_">
                <span>{{ $paymentMethod['name'] }}</span>
            </div>
            <img id="download" src="{{ $paymentMethod['logo'] }}">

        </div>
        <div id="Group_44854">
            <svg class="back_1">
                <rect id="back_1" rx="15" ry="15" x="0" y="0" width="711" height="280">
                </rect>
            </svg>
            <div id="service-silver-package-subscri">
                <span>الخدمة</span>
            </div>
            <div id="n____">
                <span>{{ __('admin.service_types')[$transaction->service_type->value] }}
                    {{ $transaction->paidPackage?->title }}</span>
            </div>
            @php
                $date = explode(' ', $transaction->created_at);
            @endphp
            <div id="date">
                <span>التاريخ</span>
            </div>
            <div id="n_2012024">
                <span>{{ $date[0] }}</span>
            </div>
            <div id="Text_dc">
                <span>الوقت</span>
            </div>
            <div id="n_00">
                <span>{{ $date[1] }}</span>
            </div>
            {{-- <div id="Text_de">
			<span>م</span>
		</div> --}}
            <div id="invoice-number">
                <span>رقم الفاتورة</span>
            </div>
            <div id="n_52321455">
                <span>{{ $transaction->transaction_id }}</span>
            </div>
            <div id="peration-number">
                <span>رقم العملية</span>
            </div>
            <div id="n_236542555">
                <span>{{ $transaction->response_data['paymentId'] ?? '' }}</span>
            </div>
        </div>
        <svg class="back_4">
            <rect id="back_4" rx="15" ry="15" x="0" y="0" width="711" height="178">
            </rect>
        </svg>
        <div id="total-sum">
            <span>المجموع</span>
        </div>
        <div id="n_9">
            <span>{{ $transaction->subtotal_before_discount }}</span>
        </div>
        <div id="Text_dm">
            <span>ر.س</span>
        </div>
        <div id="discount">
            <span>الخصم</span>
        </div>
        <div id="n_10">
            <span>{{ $transaction->coupon_discount }}</span>
        </div>
        <div id="Text_dp">
            <span>ر.س</span>
        </div>
        <div id="vat">
            <span>ضريبة القيمة المضافة</span>
        </div>
        <div id="n_2">
            <span>{{ $transaction->vat }}</span>
        </div>
        <div id="Text_ds">
            <span>ر.س</span>
        </div>
        <div id="Group_44853">
            <svg class="back_3">
                <rect id="back_3" rx="15" ry="15" x="0" y="0" width="711" height="170">
                </rect>
            </svg>
            <div id="client-name">
                <span>اسم العميل </span>
            </div>
            <div id="n__">
                <span>{{ $transaction->customer_name }}</span>
            </div>
            <div id="mobile-number">
                <span>رقم الجوال</span>
            </div>
            <div id="n_66512345001">
                <span>{{ $transaction->customer_phone }}</span>
            </div>
            <div id="email">
                <span>البريد الإلكتروني</span>
            </div>
            <div id="a7medel3dawy01gmailcom">
                <span>{{ $transaction->user?->email }}</span>
            </div>
        </div>
        <div id="invoice-id">
            <span>فاتورة</span>
        </div>
        <div id="n_52321455_d">
            <span>#{{ $transaction->transaction_id }}</span>
        </div>
        <div id="Group_44852">
            <svg class="Rectangle_1178">
                <rect id="Rectangle_1178" rx="14" ry="14" x="0" y="0" width="725" height="161">
                </rect>
            </svg>
            <img id="Basic-Logo" src="{{ asset('logo.png') }}">

            <div id="aqaratikom-platform">
                <span>منصات عقارتكم العقارية</span>
            </div>
            <div id="commercial-record">
                <span>:سجل تجاري</span>
            </div>
            <div id="n_010790304">
                <span>1010790304</span>
            </div>
            <div id="company-email">
                <span> : البريد الإلكتروني</span>
            </div>
            <div id="infoaqaratikomcom">
                <span>info@aqaratikom.com</span>
            </div>
            <div id="company-mobile-number">
                <span> :رقم الجوال</span>
            </div>
            <div id="n_200000">
                <span>{{ $settings['contact-us']['phone']['value'] }}</span>
            </div>
            <div id="company-mobile-number">
                <span> : الرقم الضريبي</span>
            </div>
            <div id="n_200000">
                <span>{{ $settings['invoice_settings']['tax_number']['value'] }}</span>
            </div>
        </div>
    </div>
</body>
<script>
    window.print();
</script>

</html>
