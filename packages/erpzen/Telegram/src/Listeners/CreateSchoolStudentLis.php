<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\School\Events\CreateStudent;
use ErpZen\Telegram\Services\SendMsg;

class CreateSchoolStudentLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateStudent $event)
    {
        $student = $event->student;
        $class   = $student->class;
        if (company_setting('Telegram New Students')  == 'on') {

            if(!empty($student) && !empty($class))
            {
                $uArr = [
                    'student_name' => $student->user->name,
                    'class_name'   => $class->name
                ];
                SendMsg::SendMsgs($uArr , 'New Students');
            }
        }
    }
}
