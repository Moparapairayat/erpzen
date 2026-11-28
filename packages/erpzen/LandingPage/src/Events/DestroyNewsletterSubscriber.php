<?php

namespace ErpZen\LandingPage\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\LandingPage\Models\NewsletterSubscriber;

class DestroyNewsletterSubscriber
{
    use Dispatchable;

    public function __construct(
        public NewsletterSubscriber $subscriber,
    ) {}
}