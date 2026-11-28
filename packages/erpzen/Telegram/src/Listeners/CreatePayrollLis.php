<?php

namespace ErpZen\Telegram\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use ErpZen\Hrm\Events\CreatePayroll;
use ErpZen\Telegram\Services\SendMsg;

class CreatePayrollLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreatePayroll $event)
    {
        if(company_setting('Telegram New Monthly Payslip')  == 'on')
        {
            $payslipEmployee = $event->payroll;
            $month = date('M Y', strtotime($payslipEmployee->pay_period_start));
            $uArr = [
                'month'=>$month
            ];
            SendMsg::SendMsgs($uArr , 'New Monthly Payslip');
        }
    }
}
