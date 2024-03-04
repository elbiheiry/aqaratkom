<?php

namespace Modules\Transaction\Http\Controllers\Admin;

use App\Exports\TransactionsExport;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Modules\Ad\Entities\Ad;
use Modules\Transaction\Entities\Transaction;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        // dd(request()->all());
        //filter by name , phone , date , status
        $transactions = Transaction::query()
            ->search(request()->get('search'))
            ->statusFilter(request()->get('status'))
            ->dateRange(request()->get('date'))
            ->latest()
            ->paginate(15);
        return view('transaction::index', \compact('transactions'));
    }
    public function exportExcel()
    {
        return (new TransactionsExport(
            request()->get('search'),
            request()->get('status'),
            request()->get('date'),
        ))->download('transactions_' . now()->toDateString() . '.xlsx');
    }


    public function getPackageBills()
    {
        $transactions = Transaction::query()
            ->select('transactions.*')
            ->join('users', 'users.id', '=', 'transactions.user_id')
            ->search(request()->get('search'))
            ->statusFilter(request()->get('status'))
            ->dateRange(request()->get('date'))
            ->paymentMethodFilter(request()->get('payment_method'))
            ->userTypeFilter(request()->get('user_type'))
            ->where('service_type', 'subscription')
            ->latest()
            ->paginate(15);

        return view('transaction::package_bills', compact('transactions'));
    }

    public function getServiceBills()
    {
        $transactions = Transaction::query()
            ->select('transactions.*')
            ->search(request()->get('search'))
            ->join('users', 'users.id', '=', 'transactions.user_id')
            ->statusFilter(request()->get('status'))
            ->dateRange(request()->get('date'))
            ->where('service_type', '!=', 'subscription')
            ->paymentMethodFilter(request()->get('payment_method'))
            ->userTypeFilter(request()->get('user_type'))
            ->latest()
            ->paginate(15);

        return view('transaction::package_bills', compact('transactions'));
    }

    public function getVatBills()
    {
        $transactions = Transaction::query()
            ->search(request()->get('search'))
            ->statusFilter(request()->get('status'))
            ->dateRange(request()->get('date'))
            ->where('vat', '!=', 0)
            ->latest()
            ->paginate(15);

        return view('transaction::vat_bills', compact('transactions'));
    }

    public function printPackageBills(Transaction $transaction)
    {
        return view('transaction::print', compact('transaction'));
    }

    public function showPackageBills(Transaction $transaction)
    {
        return view('transaction::show', compact('transaction'));
    }

    public function editPackageBills(Transaction $transaction)
    {

        return view('transaction::package_bills_edit', compact('transaction'));
    }

    public function updatePackageBills($id, Request $request)
    {
    }
}
