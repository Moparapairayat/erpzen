<?php

namespace ErpZen\Account\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Account\Models\ChartOfAccount;

class DestroyChartOfAccount
{
    use Dispatchable;

    public function __construct(
        public ChartOfAccount $chartofaccount
    ) {}
}
