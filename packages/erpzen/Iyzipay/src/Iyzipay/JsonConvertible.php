<?php

namespace ErpZen\Iyzipay\Iyzipay;

interface JsonConvertible
{
    public function getJsonObject();

    public function toJsonString();
}
