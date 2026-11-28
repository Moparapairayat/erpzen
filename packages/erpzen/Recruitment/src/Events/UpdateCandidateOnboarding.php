<?php

namespace ErpZen\Recruitment\Events;

use ErpZen\Recruitment\Models\CandidateOnboarding;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class UpdateCandidateOnboarding
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public CandidateOnboarding $candidateOnboarding
    ) {}
}