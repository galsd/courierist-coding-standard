<?php

declare(strict_types=1);

try {
    $foo = 123;
} catch (Throwable $throwable) {
    $foo = 321;
}

var_export($foo);
