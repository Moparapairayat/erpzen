<?php

namespace ErpZen\Recruitment\Events;

use ErpZen\Recruitment\Models\OnboardingChecklist;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class CreateOnboardingChecklist
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public OnboardingChecklist $onboardingchecklist
    ) {}
}