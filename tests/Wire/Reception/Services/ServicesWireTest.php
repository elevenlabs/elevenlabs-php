<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\Services;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class ServicesWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      [
          {
              "pricing_mode": "fixed",
              "intake_questions": [
                  {
                      "id": "test-value",
                      "label": "test-value",
                      "kind": "text",
                      "options": [
                          "test-value"
                      ],
                      "required": true,
                      "is_active": true
                  }
              ],
              "groups": [
                  {
                      "label": "test-value",
                      "rank": 0
                  }
              ],
              "ungrouped_rank": 0,
              "name": "test-value",
              "description": "test-value",
              "variants": [
                  {
                      "id": "test-value",
                      "duration_minutes": 43200,
                      "price": 0,
                      "is_active": true
                  }
              ],
              "kind": "classic",
              "buffer_minutes": 0,
              "service_location": "business",
              "add_ons": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "description": "test-value",
                      "add_duration_minutes": 0,
                      "add_price": 0
                  }
              ],
              "max_participants": 2,
              "capacity": 1,
              "is_active": true,
              "any_staff_member": true,
              "staff_ids": [
                  "test-value"
              ],
              "asset_ids": [
                  "test-value"
              ],
              "advance_booking_minutes": 0,
              "location_ids": [
                  "test-value"
              ],
              "display_on_booking_page": true,
              "travel_minutes": 0,
              "travel_before": true,
              "travel_after": true,
              "promotions": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "target": "service",
                      "variant_id": "test-value",
                      "add_on_id": "test-value",
                      "promotional_price": 0,
                      "days_of_week": [
                          0
                      ],
                      "start_date": "test-value",
                      "end_date": "test-value",
                      "is_active": true
                  }
              ],
              "id": "test-value",
              "created_at_unix": 1,
              "updated_at_unix": 1,
              "duration_minutes": 1,
              "price": 1
          }
      ]
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $kind = \ElevenLabs\Types\ReceptionServiceKind::Classic;
    $sdk->reception->services->list(
      request: new \ElevenLabs\Reception\Services\Requests\ListServicesRequest([
        'staffId' => 'staff_id',
        'assetId' => 'asset_id',
        'isActive' => true,
        'kind' => $kind->value,
        'xiWorkspaceId' => 'xi-workspace-id'
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "pricing_mode": "fixed",
          "intake_questions": [
              {
                  "id": "test-value",
                  "label": "test-value",
                  "kind": "text",
                  "options": [
                      "test-value"
                  ],
                  "required": true,
                  "is_active": true
              }
          ],
          "groups": [
              {
                  "label": "test-value",
                  "rank": 0
              }
          ],
          "ungrouped_rank": 0,
          "name": "test-value",
          "description": "test-value",
          "variants": [
              {
                  "id": "test-value",
                  "duration_minutes": 43200,
                  "price": 0,
                  "is_active": true
              }
          ],
          "kind": "classic",
          "buffer_minutes": 0,
          "service_location": "business",
          "add_ons": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "description": "test-value",
                  "add_duration_minutes": 0,
                  "add_price": 0
              }
          ],
          "max_participants": 2,
          "capacity": 1,
          "is_active": true,
          "any_staff_member": true,
          "staff_ids": [
              "test-value"
          ],
          "asset_ids": [
              "test-value"
          ],
          "advance_booking_minutes": 0,
          "location_ids": [
              "test-value"
          ],
          "display_on_booking_page": true,
          "travel_minutes": 0,
          "travel_before": true,
          "travel_after": true,
          "promotions": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "target": "service",
                  "variant_id": "test-value",
                  "add_on_id": "test-value",
                  "promotional_price": 0,
                  "days_of_week": [
                      0
                  ],
                  "start_date": "test-value",
                  "end_date": "test-value",
                  "is_active": true
              }
          ],
          "id": "test-value",
          "created_at_unix": 1,
          "updated_at_unix": 1,
          "duration_minutes": 1,
          "price": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $pricingMode = \ElevenLabs\Types\PricingMode::Fixed->value;

    $intakeQuestionKind = \ElevenLabs\Types\IntakeQuestionKind::Text->value;

    $receptionIntakeQuestion = new \ElevenLabs\Types\ReceptionIntakeQuestion([
      'id' => 'intakeq_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'label' => 'do tempor v',
      'kind' => $intakeQuestionKind,
      'options' => [],
      'required' => true,
      'isActive' => true
    ]);

    $receptionGroupMembership = new \ElevenLabs\Types\ReceptionGroupMembership([
      'label' => 'dolor offici',
      'rank' => 4
    ]);

    $receptionServiceVariant = new \ElevenLabs\Types\ReceptionServiceVariant([
      'id' => 'variant_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'durationMinutes' => 60,
      'price' => 1.7,
      'isActive' => true
    ]);

    $receptionServiceKind = \ElevenLabs\Types\ReceptionServiceKind::Classic->value;

    $serviceLocationType = \ElevenLabs\Types\ServiceLocationType::Business->value;

    $receptionAddOn = new \ElevenLabs\Types\ReceptionAddOn([
      'id' => 'addon_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'consequ',
      'description' => 'ullamco elit n',
      'addDurationMinutes' => 10,
      'addPrice' => 5
    ]);

    $promotionTarget = \ElevenLabs\Types\PromotionTarget::Service->value;

    $receptionServicePromotion = new \ElevenLabs\Types\ReceptionServicePromotion([
      'id' => 'promo_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'occaecat',
      'target' => $promotionTarget,
      'variantId' => 'variant_id',
      'addOnId' => 'add_on_id',
      'promotionalPrice' => 35,
      'daysOfWeek' => [],
      'startDate' => '2026-12-01',
      'endDate' => '2026-12-31',
      'isActive' => true
    ]);

    $request = new \ElevenLabs\Reception\Services\Requests\ReceptionCreateServiceRequest([
      'xiWorkspaceId' => 'xi-workspace-id',
      'pricingMode' => $pricingMode,
      'intakeQuestions' => [],
      'groups' => [],
      'ungroupedRank' => 0,
      'name' => 'incididunt',
      'description' => 'magna c',
      'variants' => [$receptionServiceVariant],
      'kind' => $receptionServiceKind,
      'bufferMinutes' => 15,
      'serviceLocation' => $serviceLocationType,
      'addOns' => [],
      'maxParticipants' => 58,
      'capacity' => 0,
      'isActive' => true,
      'anyStaffMember' => true,
      'staffIds' => [],
      'assetIds' => [],
      'advanceBookingMinutes' => 10080,
      'locationIds' => [],
      'displayOnBookingPage' => true,
      'travelMinutes' => 15,
      'travelBefore' => true,
      'travelAfter' => true,
      'promotions' => []
    ]);
    $sdk->reception->services->create(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "pricing_mode": "fixed",
          "intake_questions": [
              {
                  "id": "test-value",
                  "label": "test-value",
                  "kind": "text",
                  "options": [
                      "test-value"
                  ],
                  "required": true,
                  "is_active": true
              }
          ],
          "groups": [
              {
                  "label": "test-value",
                  "rank": 0
              }
          ],
          "ungrouped_rank": 0,
          "name": "test-value",
          "description": "test-value",
          "variants": [
              {
                  "id": "test-value",
                  "duration_minutes": 43200,
                  "price": 0,
                  "is_active": true
              }
          ],
          "kind": "classic",
          "buffer_minutes": 0,
          "service_location": "business",
          "add_ons": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "description": "test-value",
                  "add_duration_minutes": 0,
                  "add_price": 0
              }
          ],
          "max_participants": 2,
          "capacity": 1,
          "is_active": true,
          "any_staff_member": true,
          "staff_ids": [
              "test-value"
          ],
          "asset_ids": [
              "test-value"
          ],
          "advance_booking_minutes": 0,
          "location_ids": [
              "test-value"
          ],
          "display_on_booking_page": true,
          "travel_minutes": 0,
          "travel_before": true,
          "travel_after": true,
          "promotions": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "target": "service",
                  "variant_id": "test-value",
                  "add_on_id": "test-value",
                  "promotional_price": 0,
                  "days_of_week": [
                      0
                  ],
                  "start_date": "test-value",
                  "end_date": "test-value",
                  "is_active": true
              }
          ],
          "id": "test-value",
          "created_at_unix": 1,
          "updated_at_unix": 1,
          "duration_minutes": 1,
          "price": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->services->get(
      request: new \ElevenLabs\Reception\Services\Requests\GetServicesRequest([
        'xiWorkspaceId' => 'xi-workspace-id'
      ]),
      serviceId: 'service_4801jx8k3m5n7p9q2r4s6t8v0w2y'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "service": {
              "pricing_mode": "fixed",
              "intake_questions": [
                  {
                      "id": "test-value",
                      "label": "test-value",
                      "kind": "text",
                      "options": [
                          "test-value"
                      ],
                      "required": true,
                      "is_active": true
                  }
              ],
              "groups": [
                  {
                      "label": "test-value",
                      "rank": 0
                  }
              ],
              "ungrouped_rank": 0,
              "name": "test-value",
              "description": "test-value",
              "variants": [
                  {
                      "id": "test-value",
                      "duration_minutes": 43200,
                      "price": 0,
                      "is_active": true
                  }
              ],
              "kind": "classic",
              "buffer_minutes": 0,
              "service_location": "business",
              "add_ons": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "description": "test-value",
                      "add_duration_minutes": 0,
                      "add_price": 0
                  }
              ],
              "max_participants": 2,
              "capacity": 1,
              "is_active": true,
              "any_staff_member": true,
              "staff_ids": [
                  "test-value"
              ],
              "asset_ids": [
                  "test-value"
              ],
              "advance_booking_minutes": 0,
              "location_ids": [
                  "test-value"
              ],
              "display_on_booking_page": true,
              "travel_minutes": 0,
              "travel_before": true,
              "travel_after": true,
              "promotions": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "target": "service",
                      "variant_id": "test-value",
                      "add_on_id": "test-value",
                      "promotional_price": 0,
                      "days_of_week": [
                          0
                      ],
                      "start_date": "test-value",
                      "end_date": "test-value",
                      "is_active": true
                  }
              ],
              "id": "test-value",
              "created_at_unix": 1,
              "updated_at_unix": 1,
              "duration_minutes": 1,
              "price": 1
          },
          "has_affected_events": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $pricingMode = \ElevenLabs\Types\PricingMode::Fixed->value;

    $intakeQuestionKind = \ElevenLabs\Types\IntakeQuestionKind::Text->value;

    $receptionIntakeQuestion = new \ElevenLabs\Types\ReceptionIntakeQuestion([
      'id' => 'intakeq_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'label' => 'do tempor v',
      'kind' => $intakeQuestionKind,
      'options' => [],
      'required' => true,
      'isActive' => true
    ]);

    $receptionGroupMembership = new \ElevenLabs\Types\ReceptionGroupMembership([
      'label' => 'dolor offici',
      'rank' => 4
    ]);

    $receptionServiceVariant = new \ElevenLabs\Types\ReceptionServiceVariant([
      'id' => 'variant_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'durationMinutes' => 60,
      'price' => 1.7,
      'isActive' => true
    ]);

    $receptionServiceKind = \ElevenLabs\Types\ReceptionServiceKind::Classic->value;

    $serviceLocationType = \ElevenLabs\Types\ServiceLocationType::Business->value;

    $receptionAddOn = new \ElevenLabs\Types\ReceptionAddOn([
      'id' => 'addon_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'consequ',
      'description' => 'ullamco elit n',
      'addDurationMinutes' => 10,
      'addPrice' => 5
    ]);

    $promotionTarget = \ElevenLabs\Types\PromotionTarget::Service->value;

    $receptionServicePromotion = new \ElevenLabs\Types\ReceptionServicePromotion([
      'id' => 'promo_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'occaecat',
      'target' => $promotionTarget,
      'variantId' => 'variant_id',
      'addOnId' => 'add_on_id',
      'promotionalPrice' => 35,
      'daysOfWeek' => [],
      'startDate' => '2026-12-01',
      'endDate' => '2026-12-31',
      'isActive' => true
    ]);

    $request = new \ElevenLabs\Reception\Services\Requests\ReceptionUpdateServiceRequestPatch([
      'xiWorkspaceId' => 'xi-workspace-id',
      'pricingMode' => $pricingMode,
      'intakeQuestions' => [],
      'groups' => [],
      'ungroupedRank' => 0,
      'name' => 'dolore mollit',
      'description' => 'exercitat',
      'variants' => [],
      'kind' => $receptionServiceKind,
      'bufferMinutes' => 15,
      'serviceLocation' => $serviceLocationType,
      'addOns' => [],
      'maxParticipants' => 147,
      'capacity' => 6,
      'isActive' => true,
      'anyStaffMember' => true,
      'staffIds' => [],
      'assetIds' => [],
      'advanceBookingMinutes' => 10080,
      'locationIds' => [],
      'displayOnBookingPage' => false,
      'travelMinutes' => 15,
      'travelBefore' => false,
      'travelAfter' => true,
      'promotions' => [],
      'durationMinutes' => 2911,
      'price' => 2.46
    ]);
    $sdk->reception->services->update(
      request: $request,
      serviceId: 'service_4801jx8k3m5n7p9q2r4s6t8v0w2y'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PUT', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testDeleteSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "key": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->services->delete(
      request: new \ElevenLabs\Reception\Services\Requests\DeleteServicesRequest([
        'xiWorkspaceId' => 'xi-workspace-id'
      ]),
      serviceId: 'service_4801jx8k3m5n7p9q2r4s6t8v0w2y'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testConfirmUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "service": {
              "pricing_mode": "fixed",
              "intake_questions": [
                  {
                      "id": "test-value",
                      "label": "test-value",
                      "kind": "text",
                      "options": [
                          "test-value"
                      ],
                      "required": true,
                      "is_active": true
                  }
              ],
              "groups": [
                  {
                      "label": "test-value",
                      "rank": 0
                  }
              ],
              "ungrouped_rank": 0,
              "name": "test-value",
              "description": "test-value",
              "variants": [
                  {
                      "id": "test-value",
                      "duration_minutes": 43200,
                      "price": 0,
                      "is_active": true
                  }
              ],
              "kind": "classic",
              "buffer_minutes": 0,
              "service_location": "business",
              "add_ons": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "description": "test-value",
                      "add_duration_minutes": 0,
                      "add_price": 0
                  }
              ],
              "max_participants": 2,
              "capacity": 1,
              "is_active": true,
              "any_staff_member": true,
              "staff_ids": [
                  "test-value"
              ],
              "asset_ids": [
                  "test-value"
              ],
              "advance_booking_minutes": 0,
              "location_ids": [
                  "test-value"
              ],
              "display_on_booking_page": true,
              "travel_minutes": 0,
              "travel_before": true,
              "travel_after": true,
              "promotions": [
                  {
                      "id": "test-value",
                      "name": "test-value",
                      "target": "service",
                      "variant_id": "test-value",
                      "add_on_id": "test-value",
                      "promotional_price": 0,
                      "days_of_week": [
                          0
                      ],
                      "start_date": "test-value",
                      "end_date": "test-value",
                      "is_active": true
                  }
              ],
              "id": "test-value",
              "created_at_unix": 1,
              "updated_at_unix": 1,
              "duration_minutes": 1,
              "price": 1
          },
          "has_affected_events": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $pricingMode = \ElevenLabs\Types\PricingMode::Fixed->value;

    $intakeQuestionKind = \ElevenLabs\Types\IntakeQuestionKind::Text->value;

    $receptionIntakeQuestion = new \ElevenLabs\Types\ReceptionIntakeQuestion([
      'id' => 'intakeq_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'label' => 'do tempor v',
      'kind' => $intakeQuestionKind,
      'options' => [],
      'required' => true,
      'isActive' => true
    ]);

    $receptionGroupMembership = new \ElevenLabs\Types\ReceptionGroupMembership([
      'label' => 'dolor offici',
      'rank' => 4
    ]);

    $receptionServiceVariant = new \ElevenLabs\Types\ReceptionServiceVariant([
      'id' => 'variant_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'durationMinutes' => 60,
      'price' => 1.7,
      'isActive' => true
    ]);

    $receptionServiceKind = \ElevenLabs\Types\ReceptionServiceKind::Classic->value;

    $serviceLocationType = \ElevenLabs\Types\ServiceLocationType::Business->value;

    $receptionAddOn = new \ElevenLabs\Types\ReceptionAddOn([
      'id' => 'addon_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'consequ',
      'description' => 'ullamco elit n',
      'addDurationMinutes' => 10,
      'addPrice' => 5
    ]);

    $promotionTarget = \ElevenLabs\Types\PromotionTarget::Service->value;

    $receptionServicePromotion = new \ElevenLabs\Types\ReceptionServicePromotion([
      'id' => 'promo_4801jx8k3m5n7p9q2r4s6t8v0w2y',
      'name' => 'occaecat',
      'target' => $promotionTarget,
      'variantId' => 'variant_id',
      'addOnId' => 'add_on_id',
      'promotionalPrice' => 35,
      'daysOfWeek' => [],
      'startDate' => '2026-12-01',
      'endDate' => '2026-12-31',
      'isActive' => true
    ]);

    $request = new \ElevenLabs\Reception\Services\Requests\ReceptionConfirmServiceUpdateRequest([
      'reprice' => true,
      'xiWorkspaceId' => 'xi-workspace-id',
      'pricingMode' => $pricingMode,
      'intakeQuestions' => [],
      'groups' => [],
      'ungroupedRank' => 7,
      'name' => 'culpa',
      'description' => 'ut aliquip ali',
      'variants' => [],
      'kind' => $receptionServiceKind,
      'bufferMinutes' => 15,
      'serviceLocation' => $serviceLocationType,
      'addOns' => [],
      'maxParticipants' => 131,
      'capacity' => 1,
      'isActive' => true,
      'anyStaffMember' => false,
      'staffIds' => [],
      'assetIds' => [],
      'advanceBookingMinutes' => 10080,
      'locationIds' => [],
      'displayOnBookingPage' => false,
      'travelMinutes' => 15,
      'travelBefore' => true,
      'travelAfter' => true,
      'promotions' => [],
      'durationMinutes' => 14395,
      'price' => 9.61
    ]);
    $sdk->reception->services->confirmUpdate(
      request: $request,
      serviceId: 'service_4801jx8k3m5n7p9q2r4s6t8v0w2y'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/services/[^/]+/confirm-update$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  /**
   * @return ClientInterface&object{requests: list<RequestInterface>}
   */
  private function transport(int $status, string $body): ClientInterface
  {
    return new class ($status, $body) implements ClientInterface {
      /** @var list<RequestInterface> */
      public array $requests = [];

      public function __construct(private int $status, private string $body)
      {
      }

      public function sendRequest(RequestInterface $request): ResponseInterface
      {
        $this->requests[] = $request;

        return new \GuzzleHttp\Psr7\Response(
          $this->status,
          ['Content-Type' => 'application/json'],
          $this->body
        );
      }
    };
  }
}
