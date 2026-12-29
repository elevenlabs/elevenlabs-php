<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal A transport failure; its message names the kind only, never the URL. */
final class HttpFailure extends \RuntimeException
{
}
