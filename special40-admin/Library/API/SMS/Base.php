<?php

namespace Library\API\SMS;

abstract class Base
{
    public function send($mobile, $message): bool
    {
        return true;
    }
}