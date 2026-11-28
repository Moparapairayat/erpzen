<?php

namespace ErpZen\ProductService\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use ErpZen\ProductService\Models\ProductServiceCategory;

class UpdateProductServiceCategory
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public ProductServiceCategory $itemCategory
    ) {}
}
