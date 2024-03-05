@foreach ($transactions as $transaction)
    <div class="Financial-transactions">
        <div class="parent d-flex">
            <div class="titleTransaction">
                <h2>{{ __('admin.payment_service_types')[$transaction->service_type->value] . ' ' . $transaction->paid_package?->title }}
                </h2>
            </div>
            <div class="type refused">
                <p>
                    تحت المعالجة
                </p>
            </div>
        </div>
        <div class="parent d-flex">
            <div class="titleTransaction">
                <h2>المبلغ الإجمالي</h2>
            </div>
            <div class="type">
                <p class="price">
                    {{ number_format($transaction->amount, 2) }} ر.س
                </p>
            </div>
        </div>
        <div class="parent d-flex">
            <div class="titleTransaction">
                <h2>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}
                </h2>
            </div>
            <div class="type">
                <a href="{{ route('front.pay-package.pay', ['package' => $transaction->paid_package_id]) }}">دفع
                    الفاتورة</a>
            </div>
        </div>
    </div>
@endforeach
