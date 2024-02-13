<?php

namespace Modules\Auth\DataTransferObjects;

use App\DataTransferObjects\QrcodeDto;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\UpgradeToMarketerRequest;

class CreateMarketerDTO
{

    public function __construct(
        public User $user,
        public string $whatsapp,
        public string $advertisementNumber,
    ) {
    }
    public static function fromRequest(UpgradeToMarketerRequest $request, User $user)
    {
        return new self(
            user: $user,
            whatsapp: $request->whatsapp,
            advertisementNumber: $request->advertisement_number,
        );
    }
    public function toArray()
    {
        return [
            'qr_code' => \create_qr_code(new QrcodeDto(
                route('front.marketer.show', ['marketer' => $this->user->uuid]),
                'marketers'
            )),
            'whatsapp_number' => $this->whatsapp,
            'advertisement_number' => $this->advertisementNumber,
            'city_id' => 58,
        ];
    }
}