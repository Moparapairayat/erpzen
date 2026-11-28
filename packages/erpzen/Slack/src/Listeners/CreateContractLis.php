<?php

namespace ErpZen\Slack\Listeners;

use ErpZen\Contract\Events\CreateContract;
use ErpZen\Contract\Models\Contract;
use ErpZen\Slack\Services\SendMsg;

class CreateContractLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateContract $event)
    {
        $contract = $event->contract;

        if (company_setting('Slack New Contract') == 'on') {
            $uArr = [
                'contract_number' => $contract->contract_number,
            ];

            SendMsg::SendMsgs($uArr, 'New Contract');
        }
    }
}
