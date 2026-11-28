<?php

namespace ErpZen\Telegram\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use ErpZen\InnovationCenter\Events\CreateCreativity;
use ErpZen\Telegram\Services\SendMsg;

class CreateCreativityLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateCreativity $event)
    {
        $creativity = $event->creativity;
        $challenge = $creativity->Challenge;

        if (company_setting('Telegram New Creativity')  == 'on') {

            $uArr = [
                'name' => $creativity->creativity_name,
                'challenge' => !empty($challenge) ? $challenge->challenge_name : '-',
            ];
            SendMsg::SendMsgs($uArr , 'New Creativity');
        }
    }
}
