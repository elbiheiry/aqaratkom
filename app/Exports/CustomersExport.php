<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\Auth\Entities\User as EntitiesUser;

class CustomersExport implements FromCollection
{
    public function __construct(
        private ?string $search = null,
        private ?bool $authorizedStatus = null
    ) {
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return EntitiesUser::role('customer')
            ->select(['id', 'name', 'email', 'phone', 'nationality_id'])
            ->when($this->search, function ($query) {
                $query->select(['id', 'name', 'phone', 'email'])
                    ->where('name', 'like', "%" . $this->search . "%")
                    ->orWhere('phone', 'like', "%" . $this->search . "%")
                    ->orWhere('email', 'like', "%" . $this->search . "%");
            })
            ->when(!is_null($this->authorizedStatus), function ($query) {
                $query->where('is_authorized', $this->authorizedStatus);
            })
            ->get();
    }
}
