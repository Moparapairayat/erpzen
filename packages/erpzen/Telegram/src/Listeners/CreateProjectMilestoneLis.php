<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\Telegram\Services\SendMsg;
use ErpZen\Taskly\Events\CreateProjectMilestone;


class CreateProjectMilestoneLis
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
    public function handle(CreateProjectMilestone $event)
    {
        if(company_setting('Telegram New Milestone')  == 'on')
        {
                $uArr = [];
                SendMsg::SendMsgs($uArr , 'New Milestone');
        }
    }
}
