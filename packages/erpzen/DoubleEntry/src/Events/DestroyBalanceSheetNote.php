<?php

namespace ErpZen\DoubleEntry\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\DoubleEntry\Models\BalanceSheetNote;

class DestroyBalanceSheetNote
{
    use Dispatchable;

    public function __construct(
        public BalanceSheetNote $balanceSheetNote
    ) {}
}
