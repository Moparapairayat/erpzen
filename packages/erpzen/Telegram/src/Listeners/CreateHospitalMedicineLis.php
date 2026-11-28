<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\HospitalManagement\Events\CreateHospitalMedicine;
use ErpZen\Telegram\Services\SendMsg;

class CreateHospitalMedicineLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateHospitalMedicine $event)
    {
        $medicine = $event->hospitalMedicine;
        if (company_setting('Telegram New Hospital Medicine')  == 'on') {

            if(!empty($medicine))
            {
                $uArr = [
                    'name' => $medicine->name
                ];
                SendMsg::SendMsgs($uArr , 'New Hospital Medicine');
            }
        }
    }
}
