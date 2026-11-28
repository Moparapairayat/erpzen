<?php

namespace ErpZen\Hrm\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use ErpZen\Hrm\Models\Award;

class CreateAward
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public Award $award
    ) {}
}