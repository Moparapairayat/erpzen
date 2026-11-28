<?php

namespace ErpZen\Performance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Performance\Models\PerformanceEmployeeGoal;

class DestroyEmployeeGoal
{
    use Dispatchable;

    public function __construct(
        public PerformanceEmployeeGoal $goal
    ) {}
}