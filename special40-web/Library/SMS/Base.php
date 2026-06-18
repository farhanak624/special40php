<?php

namespace Library\SMS;

abstract class Base
{
    public function send($mobile, $message): bool
    {
        return true;
    }
}