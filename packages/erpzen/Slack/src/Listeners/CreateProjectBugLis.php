<?php

namespace ErpZen\Slack\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use ErpZen\Slack\Services\SendMsg;
use ErpZen\Taskly\Events\CreateProjectBug;
use ErpZen\Taskly\Models\Project;

class CreateProjectBugLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateProjectBug $event)
    {
        $bug = $event->bug;
        $project = Project::where('id', $bug->project_id)->first();

        if (company_setting('Slack New Bug') == 'on') {
            $uArr = [
                'bug_name' => $bug->title,
                'project_name' => $project->name,
            ];

            SendMsg::SendMsgs($uArr, 'New Bug');
        }
    }
}
