<?php

namespace ErpZen\Performance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Performance\Models\PerformanceIndicatorCategory;

class DestroyPerformanceIndicatorCategory
{
    use Dispatchable;

    public function __construct(
        public PerformanceIndicatorCategory $category
    ) {}
}