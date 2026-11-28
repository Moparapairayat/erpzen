<?php

namespace ErpZen\BudgetPlanner\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\BudgetPlanner\Models\BudgetPeriod;

class CreateBudgetPeriod
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public BudgetPeriod $budgetPeriod
    ) {}
}