<?php

namespace ErpZen\FormBuilder\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\FormBuilder\Models\Form;
use ErpZen\FormBuilder\Models\FormResponse;

class ViewForm
{
    use Dispatchable;

    public function __construct(
        public Form $form,
        public FormResponse $response
    ) {}
}