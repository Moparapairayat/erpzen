<?php

namespace ErpZen\SupportTicket\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use ErpZen\SupportTicket\Models\SupportTicketSetting;

class CreateCtaSection
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public SupportTicketSetting $ctaSection
    ) {}
}