<?php

namespace Modules\Transaction\Services;

use Modules\Transaction\Entities\Transaction;

class TransactionsService
{
    public function getAll(int $userID, string $status)
    {
        if ($status == 'all')
            $status = null;
        return Transaction::query()
            ->select(['uuid', 'status', 'amount', 'service_type', 'created_at', 'paid_package_id', 'paid_package_type', 'payment_method'])
            ->with(['paidPackage'])
            ->where('user_id', $userID)
            ->statusFilter($status)
            ->latest('id')
            ->paginate(15);
    }

    public function getByID(string $uuid)
    {
        return Transaction::query()
            ->where('uuid', $uuid)
            ->with(['paidPackage:id,title'])
            ->firstOrFail();
    }
}
