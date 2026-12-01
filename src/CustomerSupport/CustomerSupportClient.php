<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport;

use ElevenLabs\CustomerSupport\Tags\TagsClient;
use ElevenLabs\CustomerSupport\Requesters\RequestersClient;
use ElevenLabs\CustomerSupport\SlaPolicies\SlaPoliciesClient;
use ElevenLabs\CustomerSupport\Tickets\TicketsClient;

/**
 * Groups the `customerSupport` resources.
 *
 * It owns no endpoints of its own: every operation lives on one of the clients below, so this class
 * exists only so they are reached as `$client->customerSupport->{child}`.
 */
class CustomerSupportClient
{
  public TagsClient $tags;
  public RequestersClient $requesters;
  public SlaPoliciesClient $slaPolicies;
  public TicketsClient $tickets;

  public function __construct(\ElevenLabs\Core\Client\RawClient $client, ?array $options = null)
  {
    $this->tags = new TagsClient($client, $options);
    $this->requesters = new RequestersClient($client, $options);
    $this->slaPolicies = new SlaPoliciesClient($client, $options);
    $this->tickets = new TicketsClient($client, $options);
  }
}
