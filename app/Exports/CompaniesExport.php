<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Auth\Entities\User;

class CompaniesExport implements FromCollection, WithHeadings, WithMapping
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
        return User::role('company')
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
            ->with([
                'companyProfile' => fn ($query) => $query->select(['user_id', 'id', 'whatsapp_number', 'commercial_register_number']),
            ])
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            __('validation.attributes.name'),
            __('validation.attributes.phone'),
            __('validation.attributes.email'),
            __('validation.attributes.whatsapp'),
            __('validation.attributes.advertisement_number'),
            __('validation.attributes.nationality'),
        ];
    }
    /**
     * @var Invoice $invoice
     */
    public function map($mortgage): array
    {
        return [
            $mortgage->id,
            $mortgage->name,
            $mortgage->phone,
            $mortgage->email,
            $mortgage?->companyProfile?->whatsapp_number,
            $mortgage?->companyProfile?->commercial_register_number,
            $mortgage->nationality_id,
        ];
    }
}