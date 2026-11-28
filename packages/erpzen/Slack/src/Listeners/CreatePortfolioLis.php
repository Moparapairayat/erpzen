<?php

namespace ErpZen\Slack\Listeners;

use ErpZen\Portfolio\Events\CreatePortfolio;
use ErpZen\Portfolio\Models\PortfolioCategory;
use ErpZen\Slack\Services\SendMsg;

class CreatePortfolioLis
{
    public function __construct()
    {
        //
    }

    public function handle(CreatePortfolio $event)
    {
        $portfolio = $event->portfolio;
        $category =  PortfolioCategory::find($portfolio->category);

        if (company_setting('Slack New Portfolio') == 'on') {
            $uArr = [
                'prortfolio_name' => $portfolio->title,
                'portfolio_category' => $category->title,
            ];

            SendMsg::SendMsgs($uArr, 'New Portfolio');
        }
    }
}
