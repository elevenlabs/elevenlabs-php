<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Tags\Requests;

use PHPUnit\Framework\TestCase;

class UpdateTicketTagRequestTest extends TestCase
{
    public function testFullyPopulatedRoundTrip(): void
    {
        $json = <<<'JSON'
{
    "name": "test-value",
    "archived": true
}
JSON;

        $instance = \ElevenLabs\CustomerSupport\Tags\Requests\UpdateTicketTagRequest::fromArray(json_decode($json, true));

        $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
    }
}
