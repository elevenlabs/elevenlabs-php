<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Tags\Requests;

use PHPUnit\Framework\TestCase;

class CreateTicketTagRequestTest extends TestCase
{
    public function testFullyPopulatedRoundTrip(): void
    {
        $json = <<<'JSON'
{
    "name": "test-value"
}
JSON;

        $instance = \ElevenLabs\CustomerSupport\Tags\Requests\CreateTicketTagRequest::fromArray(json_decode($json, true));

        $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
    }
}
