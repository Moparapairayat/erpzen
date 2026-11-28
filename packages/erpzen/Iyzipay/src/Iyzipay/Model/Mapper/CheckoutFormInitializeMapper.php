<?php

namespace ErpZen\Iyzipay\Iyzipay\Model\Mapper;

use ErpZen\Iyzipay\Iyzipay\Model\CheckoutFormInitialize;

class CheckoutFormInitializeMapper extends CheckoutFormInitializeResourceMapper
{
    public static function create($rawResult = null)
    {
        return new CheckoutFormInitializeMapper($rawResult);
    }

    public function mapCheckoutFormInitializeFrom(CheckoutFormInitialize $initialize, $jsonObject)
    {
        parent::mapCheckoutFormInitializeResourceFrom($initialize, $jsonObject);
        return $initialize;
    }

    public function mapCheckoutFormInitialize(CheckoutFormInitialize $initialize)
    {
        return $this->mapCheckoutFormInitializeFrom($initialize, $this->jsonObject);
    }
}
