<?php

namespace ErpZen\Slack\Listeners;

use ErpZen\School\Events\CreateSubject;
use ErpZen\School\Models\SchoolClass;
use ErpZen\Slack\Services\SendMsg;

class CreateSubjectLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateSubject $event)
    {
        $subject = $event->subject;
        
        if (company_setting('Slack New Subject') == 'on') {
            $uArr = [
                'subject_name' => $subject->name,
            ];

            SendMsg::SendMsgs($uArr, 'New Subject');
        }
    }
}