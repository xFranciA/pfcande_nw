<?php

namespace Utilities;


abstract class Enum
{
    const NONE = null;
    private function __construct()
    {
        throw new NotSupportedException();
    }
    private function __clone()
    {
        throw new NotSupportedException();
    }
}
