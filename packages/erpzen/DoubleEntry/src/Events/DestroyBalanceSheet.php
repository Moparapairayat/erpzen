<?php

namespace ErpZen\DoubleEntry\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\DoubleEntry\Models\BalanceSheet;

class DestroyBalanceSheet
{
    use Dispatchable;

    public function __construct(
        public BalanceSheet $balanceSheet
    ) {}
}
