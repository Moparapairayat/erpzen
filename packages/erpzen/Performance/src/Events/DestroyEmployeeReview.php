<?php

namespace ErpZen\Performance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Performance\Models\PerformanceEmployeeReview;

class DestroyEmployeeReview
{
    use Dispatchable;

    public function __construct(
        public PerformanceEmployeeReview $review
    ) {}
}