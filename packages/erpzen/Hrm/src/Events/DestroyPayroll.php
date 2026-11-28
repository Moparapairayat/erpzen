<?php

namespace ErpZen\Hrm\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use ErpZen\Hrm\Models\Payroll;

class DestroyPayroll
{
    use Dispatchable, SerializesModels;

    public function __construct(
          public Payroll $payroll
    )
    {
        //
    }
}