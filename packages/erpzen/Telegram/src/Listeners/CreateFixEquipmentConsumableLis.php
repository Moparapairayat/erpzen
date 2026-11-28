<?php

namespace ErpZen\Telegram\Listeners;

use ErpZen\FixEquipment\Events\CreateFixEquipmentConsumable;
use ErpZen\FixEquipment\Models\FixEquipmentAsset;
use ErpZen\Telegram\Services\SendMsg;

class CreateFixEquipmentConsumableLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateFixEquipmentConsumable $event)
    {
        $consumables = $event->fixEquipmentConsumable;
        $asset = FixEquipmentAsset::find($consumables->asset_id);

        if (company_setting('Telegram New Consumables')  == 'on') {

            $uArr = [
                'name'   => $consumables->title,
                'assets' => $asset->asset_name
            ];
            SendMsg::SendMsgs($uArr , 'New Consumables');

        }
    }
}
