<?php

namespace ErpZen\Performance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Performance\Models\PerformanceIndicator;

class DestroyPerformanceIndicator
{
    use Dispatchable;

    public function __construct(
        public PerformanceIndicator $indicator
    ) {}
}