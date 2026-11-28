<?php

namespace ErpZen\Goal\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Goal\Models\GoalTracking;

class DestroyGoalTracking
{
    use Dispatchable;

    public function __construct(
        public GoalTracking $tracking
    ) {}
}
