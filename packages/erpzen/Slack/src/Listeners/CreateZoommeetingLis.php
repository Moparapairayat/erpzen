<?php

namespace ErpZen\Slack\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use ErpZen\Slack\Services\SendMsg;
use ErpZen\ZoomMeeting\Events\CreateZoomMeeting;

class CreateZoommeetingLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateZoomMeeting $event)
    {
        $meeting = $event->meeting;
        $name = $meeting->title;
        $date = $meeting->start_time; 

        if (company_setting('Slack New Zoom Meeting') == 'on') {
            $uArr = [
                'meeting_name' => $name,
                'user_name' => $name,
                'date' => $date
            ];

            SendMsg::SendMsgs($uArr, 'New Zoom Meeting');
        }
    }
}