<?php

namespace ErpZen\Contract\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use ErpZen\Contract\Models\Contract;

class UpdateContract
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public Contract $contract
    ) {}
}
