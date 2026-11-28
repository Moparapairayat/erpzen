<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Deal;
use ErpZen\Lead\Models\DealStage;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class DealMoved
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Deal $deal,
        public DealStage $oldStage
    ) {}
}