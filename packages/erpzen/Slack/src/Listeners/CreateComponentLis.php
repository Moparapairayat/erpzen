<?php

namespace ErpZen\Slack\Listeners;

use ErpZen\CMMS\Events\CreateComponent;
use ErpZen\Slack\Services\SendMsg;

class CreateComponentLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateComponent $event)
    {
        $request = $event->request;
        $component = $request->name;

        if (company_setting('Slack New Component') == 'on') {
            $uArr = [
                'component_name' => $component,
            ];

            SendMsg::SendMsgs($uArr, 'New Component');
        }
    }
}
