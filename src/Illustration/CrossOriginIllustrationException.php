<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Illustration;

use InvalidArgumentException;

/**
 * An illustration URL (image, dark variant or ornament) is an https URL on another origin than the current request
 * (2.2). Only its class is logged: never the URL.
 */
final class CrossOriginIllustrationException extends InvalidArgumentException
{
}
