<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Deal;
use ErpZen\Lead\Models\DealFile;
use Illuminate\Foundation\Events\Dispatchable;

class DestroyDealFile
{
    use Dispatchable;

    public function __construct(
        public Deal $deal,
    ) {}
}