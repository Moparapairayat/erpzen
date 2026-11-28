<?php

namespace ErpZen\Slack\Listeners;

use App\Models\User;
use ErpZen\Slack\Services\SendMsg;
use ErpZen\Spreadsheet\Events\CreateSpreadsheet;

class CreateSpreadsheetLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreateSpreadsheet $event)
    {
        $spreadsheets = $event->spreadsheet;
        $user = User::find($spreadsheets->created_by);
        
        if (company_setting('Slack New Spreadsheet') == 'on') {
            $uArr = [
                'user_name' => $user->name
            ];

            SendMsg::SendMsgs($uArr, 'New Spreadsheet');
        }
    }
}