<?php

namespace ErpZen\Lead\Models;

use App\Models\User as BaseUser;

class User extends BaseUser
{
    public function deals()
    {
        return $this->belongsToMany('ErpZen\Lead\Models\Deal', 'user_deals', 'user_id', 'deal_id');
    }

    public function leads()
    {
        return $this->belongsToMany('ErpZen\Lead\Models\Lead', 'user_leads', 'user_id', 'lead_id');
    }

    public function clientDeals()
    {
        return $this->belongsToMany('ErpZen\Lead\Models\Deal', 'client_deals', 'client_id', 'deal_id');
    }
}