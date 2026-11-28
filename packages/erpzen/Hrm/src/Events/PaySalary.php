<?php

namespace ErpZen\Hrm\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\Hrm\Models\PayrollEntry;

class PaySalary
{
    use Dispatchable, SerializesModels;

    public function __construct( public Request $request,
        public PayrollEntry $payrollEntry)
    {
        //
    }
}