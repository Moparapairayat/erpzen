<?php

namespace ErpZen\FormBuilder\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\FormBuilder\Models\Form;

class DestroyForm
{
    use Dispatchable;

    public function __construct(
        public Form $form
    ) {}
}