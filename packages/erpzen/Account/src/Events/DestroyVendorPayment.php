<?php

namespace ErpZen\Account\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Account\Models\VendorPayment;

class DestroyVendorPayment
{
    use Dispatchable;

    public function __construct(
        public VendorPayment $vendorPayment
    ) {}
}