<?php

namespace Modules\Transaction\Contracts;

use Illuminate\Database\Eloquent\Model;

interface IPaymentHandler
{
    public function handle(Model $model);
}