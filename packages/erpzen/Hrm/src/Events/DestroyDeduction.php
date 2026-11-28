<?php

namespace ErpZen\Hrm\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use ErpZen\Hrm\Models\Deduction;

class DestroyDeduction
{
    use Dispatchable, SerializesModels;

    public function __construct(
          public Deduction $deduction
    )
    {
        //
    }
}