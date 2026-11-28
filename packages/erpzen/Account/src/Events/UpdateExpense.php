<?php

namespace ErpZen\Account\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\Account\Models\Expense;

class UpdateExpense
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Expense $expense
    ) {}
}
