<?php

declare(strict_types=1);

namespace CodingStandard\Test\Errors\SlevomatCodingStandard\Attributes\DisallowAttributesJoining;

use AllowDynamicProperties;
use Attribute;

#[Attribute, AllowDynamicProperties]
final class DisallowedAttributesJoining
{
}
