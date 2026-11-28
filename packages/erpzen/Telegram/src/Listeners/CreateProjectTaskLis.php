<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\Telegram\Services\SendMsg;
use ErpZen\Taskly\Events\CreateProjectTask;
use ErpZen\Taskly\Models\Project;

class CreateProjectTaskLis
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
    public function handle(CreateProjectTask $event)
    {
        if(company_setting('Telegram New Task')  == 'on')
        {
            $task = $event->task;
            if(!empty($task))
            {
                $project = Project::where('id',$task->project_id)->first();
                $uArr = [
                    'task_name'    => $task->title,
                    'project_name' => $project->name
                ];
                SendMsg::SendMsgs($uArr , 'New Task');
            }
        }
    }
}
