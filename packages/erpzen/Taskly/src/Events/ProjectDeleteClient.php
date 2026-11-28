<?php

namespace ErpZen\Taskly\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\Taskly\Models\Project;

class ProjectDeleteClient
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public Project $project
    ) {}
}
