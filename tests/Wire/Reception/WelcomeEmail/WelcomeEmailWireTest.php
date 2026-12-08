<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\WelcomeEmail;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class WelcomeEmailWireTest extends TestCase
{
  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "copy": {
              "details_table": [
                  {
                      "label": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ],
                      "value": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ]
                  }
              ],
              "subject": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "heading": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "greeting": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "intro": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "body": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "cta_label": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "closing": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ]
          },
          "is_default": true,
          "language": "en",
          "allowed_placeholders": [
              "test-value"
          ],
          "preview": {
              "brand_values": {
                  "key": "test-value"
              },
              "from_line": "test-value",
              "product_name": "test-value",
              "logo_url": "test-value",
              "brand_color": "test-value",
              "button_text_color": "test-value"
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $language = \ElevenLabs\Reception\WelcomeEmail\Types\GetWelcomeEmailRequestLanguage::En;
    $sdk->reception->welcomeEmail->get(
      request: new \ElevenLabs\Reception\WelcomeEmail\Requests\GetWelcomeEmailRequest([
        'language' => $language->value
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/welcome-email$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "copy": {
              "details_table": [
                  {
                      "label": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ],
                      "value": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ]
                  }
              ],
              "subject": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "heading": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "greeting": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "intro": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "body": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "cta_label": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "closing": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ]
          },
          "is_default": true,
          "language": "en",
          "allowed_placeholders": [
              "test-value"
          ],
          "preview": {
              "brand_values": {
                  "key": "test-value"
              },
              "from_line": "test-value",
              "product_name": "test-value",
              "logo_url": "test-value",
              "brand_color": "test-value",
              "button_text_color": "test-value"
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $language = \ElevenLabs\Reception\WelcomeEmail\Types\UpdateWelcomeEmailRequestLanguage::En;
    $textBlockType = \ElevenLabs\Types\TextBlockType::Text->value;

    $textBlock = new \ElevenLabs\Types\TextBlock([
      'type' => $textBlockType,
      'value' => 'value'
    ]);
    $bookingDetailRowLabelItem = \ElevenLabs\Types\BookingDetailRowLabelItem::text($textBlock);

    $bookingDetailRowValueItem = \ElevenLabs\Types\BookingDetailRowValueItem::text($textBlock);

    $bookingDetailRow = new \ElevenLabs\Types\BookingDetailRow([
      'label' => [],
      'value' => []
    ]);

    $resellerWelcomeCopyRequestSubjectItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestSubjectItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestHeadingItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestHeadingItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestGreetingItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestGreetingItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestIntroItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestIntroItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestBodyItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestBodyItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestCtaLabelItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestCtaLabelItem::text(
      $textBlock
    );

    $resellerWelcomeCopyRequestClosingItem = \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestClosingItem::text(
      $textBlock
    );

    $request = new \ElevenLabs\Reception\WelcomeEmail\Requests\ResellerWelcomeCopyRequest([
      'language' => $language->value,
      'detailsTable' => [],
      'subject' => [],
      'heading' => [],
      'greeting' => [],
      'intro' => [],
      'body' => [],
      'ctaLabel' => [],
      'closing' => []
    ]);
    $sdk->reception->welcomeEmail->update(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PUT', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/welcome-email$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testResetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "copy": {
              "details_table": [
                  {
                      "label": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ],
                      "value": [
                          {
                              "type": "text",
                              "value": "test-value"
                          }
                      ]
                  }
              ],
              "subject": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "heading": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "greeting": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "intro": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "body": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "cta_label": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ],
              "closing": [
                  {
                      "type": "text",
                      "value": "test-value"
                  }
              ]
          },
          "is_default": true,
          "language": "en",
          "allowed_placeholders": [
              "test-value"
          ],
          "preview": {
              "brand_values": {
                  "key": "test-value"
              },
              "from_line": "test-value",
              "product_name": "test-value",
              "logo_url": "test-value",
              "brand_color": "test-value",
              "button_text_color": "test-value"
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $language = \ElevenLabs\Reception\WelcomeEmail\Types\ResetWelcomeEmailRequestLanguage::En;
    $sdk->reception->welcomeEmail->reset(
      request: new \ElevenLabs\Reception\WelcomeEmail\Requests\ResetWelcomeEmailRequest([
        'language' => $language->value
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/welcome-email/reset$#',
      rawurldecode($sent->getUri()->getPath())
    );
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
