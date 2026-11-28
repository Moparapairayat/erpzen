<?php

namespace ErpZen\SupportTicket\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use ErpZen\SupportTicket\Models\SupportTicketCustomPage;

class CreateCustomPage
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Request $request,
        public SupportTicketCustomPage $customPage
    ) {}
}