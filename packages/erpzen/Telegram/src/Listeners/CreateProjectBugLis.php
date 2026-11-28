<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\Telegram\Services\SendMsg;
use ErpZen\Taskly\Events\CreateProjectBug;
use ErpZen\Taskly\Models\Project;

class CreateProjectBugLis
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(CreateProjectBug $event)
    {

        if(company_setting('Telegram New Bug')  == 'on')
        {
            $bug = $event->bug;
            if(!empty($bug))
            {
                $project = Project::where('id',$bug->project_id)->first();
                $uArr = [
                    'bug_name' => $bug->title,
                    'project_name'=>$project->name,
                ];
                SendMsg::SendMsgs($uArr , 'New Bug');
            }
        }
    }
}
