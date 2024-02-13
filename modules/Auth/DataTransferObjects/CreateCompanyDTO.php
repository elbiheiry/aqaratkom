<?php

namespace Modules\Auth\DataTransferObjects;

use App\DataTransferObjects\QrcodeDto;
use Illuminate\Http\UploadedFile;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\UpgradeToCompanyRequest;
use Illuminate\Support\Str;

class CreateCompanyDTO
{
    public function __construct(
        public User $user,
        public string $name,
        public string $whatsapp,
        public float $lat,
        public float $lng,
        public string $description,
        public string $advertisementNumber,
        public UploadedFile $logo,
    ) {
    }
    public static function fromRequest(UpgradeToCompanyRequest $request, User $user)
    {
        return new self(
            user: $user,
            name: $request->name,
            whatsapp: $request->whatsapp,
            lat: $request->lat,
            lng: $request->lng,
            description: $request->description,
            advertisementNumber: $request->advertisement_number,
            logo: $request->file('logo'),
        );
    }
    public function toArray(): array
    {
        $uuid = Str::uuid();
        return [
            'name' => $this->name,
            'whatsapp_number' => $this->whatsapp,
            'lat' => $this->lat,
            'long' => $this->lng,
            'description' => $this->description,
            'commercial_register_number' => $this->advertisementNumber,
            'logo' => $this->logo,
            'qr_code' => \create_qr_code(new QrcodeDto(
                route('front.companies.show', ['company' => $uuid]),
                'companies'
            )),
            'logo' => $this->logo->store('', ['disk' => 'companies']),
            'uuid' => $uuid,
        ];
    }
}