<?php

namespace ErpZen\SupportTicket\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use ErpZen\SupportTicket\Models\Contact;

class DestroyContact
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Contact $contact
    ) {}
}