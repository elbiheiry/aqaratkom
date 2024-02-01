<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Auth\Entities\User;

class MarketersExport implements FromCollection, WithHeadings, WithMapping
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
        return User::role('marketer')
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
                'marketerProfile' => fn ($query) => $query->select(['user_id', 'whatsapp_number', 'advertisement_number']),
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
            $mortgage?->marketerProfile?->whatsapp_number,
            $mortgage?->marketerProfile?->advertisement_number,
            $mortgage->nationality_id,
        ];
    }
}