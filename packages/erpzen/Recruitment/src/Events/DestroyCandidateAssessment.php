<?php

namespace ErpZen\Recruitment\Events;

use ErpZen\Recruitment\Models\CandidateAssessment;
use Illuminate\Foundation\Events\Dispatchable;

class DestroyCandidateAssessment
{
    use Dispatchable;

    public function __construct(
        public CandidateAssessment $candidateAssessment
    ) {}
}