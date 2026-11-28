<?php

namespace ErpZen\Account\Listeners;

use ErpZen\Account\Models\BankAccount;
use ErpZen\Hrm\Events\PaySalary;
use ErpZen\Account\Services\JournalService;
use ErpZen\Account\Services\BankTransactionsService;
use ErpZen\Account\Models\ChartOfAccount;

class PaySalaryListener
{
    protected $journalService;
    protected $bankTransactionsService;

    public function __construct(JournalService $journalService, BankTransactionsService $bankTransactionsService)
    {
        $this->journalService = $journalService;
        $this->bankTransactionsService = $bankTransactionsService;
    }

    public function handle(PaySalary $event)
    {
        if (Module_is_active('Account'))
        {
            $this->journalService->createPayrollJournal($event->payrollEntry);
            $this->bankTransactionsService->createPayrollPayment($event->payrollEntry);
        }
    }
}

