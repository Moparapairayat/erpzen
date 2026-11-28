<?php

namespace ErpZen\Training\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\Training\Models\TrainingTask;

class CreateTrainingTask
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public TrainingTask $task
    ) {}
}