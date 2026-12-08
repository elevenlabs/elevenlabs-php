<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Agents\OutboundCampaigns\Leads;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class LeadsWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "leads": [
              {
                  "lead_id": "test-value",
                  "recipient_id": "test-value",
                  "phone_number": "test-value",
                  "phone_numbers": [
                      "test-value"
                  ],
                  "phone_numbers_index": 1,
                  "timezone_override": "test-value",
                  "user_id": "test-value",
                  "attempt_count": 1,
                  "failure_count": 1,
                  "callback_count": 1,
                  "redirect_count": 1,
                  "do_not_call": true,
                  "terminal_disposition": "campaign_ended",
                  "created_at_unix": 1,
                  "updated_at_unix": 1,
                  "dynamic_variables": {
                      "key": "test-value"
                  },
                  "overrides": {
                      "language": "test-value",
                      "first_message": "test-value",
                      "prompt": "test-value",
                      "voice_id": "test-value"
                  },
                  "delivery": {
                      "status": "pending",
                      "stage": "queued",
                      "sent_at_unix": 1,
                      "delivered_at_unix": 1,
                      "read_at_unix": 1,
                      "replied_at_unix": 1,
                      "failed_at_unix": 1,
                      "error_message": "test-value"
                  }
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $status = \ElevenLabs\Agents\OutboundCampaigns\Leads\Types\ListLeadsRequestStatus::InProgress;
    $sdk->agents->outboundCampaigns->leads->list(
      request: new \ElevenLabs\Agents\OutboundCampaigns\Leads\Requests\ListLeadsRequest([
        'pageSize' => 100,
        'search' => 'search',
        'status' => $status->value,
        'disposition' => [],
        'cursor' => 'cursor'
      ]),
      campaignId: 'campaign_id'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/outbound-campaigns/campaigns/[^/]+/leads$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "campaign": {
              "campaign_id": "test-value",
              "call_name": "test-value",
              "agent_id": "test-value",
              "channel_config": {
                  "channel": "phone",
                  "agent_phone_number_id": "test-value",
                  "mode_config": {
                      "ringing_timeout_secs": 1,
                      "twilio_call_recording_enabled": true,
                      "twilio_machine_detection": {
                          "mode": "enable",
                          "actions": [
                              {
                                  "action": "hang_up",
                                  "answered_by": [
                                      "human"
                                  ]
                              }
                          ]
                      },
                      "mode": "voice"
                  }
              },
              "status": "draft",
              "policy": {
                  "timezone": "test-value",
                  "retry": {
                      "retry_delay_seconds": 1,
                      "max_short_retries": 0,
                      "max_total_calls": 1,
                      "max_callbacks": 0,
                      "max_redirects": 0,
                      "interval_placement": "start",
                      "rotate_step_seconds": 1,
                      "max_consecutive_failures_per_number": 1
                  },
                  "calling_periods": [
                      {
                          "weekdays": [
                              1
                          ],
                          "intervals": [
                              {
                                  "start": "test-value",
                                  "end": "test-value"
                              }
                          ]
                      }
                  ],
                  "date_overrides": [
                      {
                          "start_date": "test-value",
                          "end_date": "test-value",
                          "intervals": [
                              {
                                  "start": "test-value",
                                  "end": "test-value"
                              }
                          ],
                          "name": "test-value"
                      }
                  ],
                  "data_collection": {
                      "callback_time": "test-value",
                      "redirect_phone_number": "test-value",
                      "stop": "test-value",
                      "mappings": {
                          "key": "test-value"
                      }
                  },
                  "followup_context": {
                      "call_type": true,
                      "previous_conversation_id": true,
                      "previous_summary": true,
                      "previous_transcript": true
                  }
              },
              "variant": "simple",
              "source": "ui",
              "created_at_unix": 1,
              "scheduled_time_unix": 1,
              "updated_at_unix": 1,
              "branch_id": "test-value",
              "environment": "test-value",
              "target_concurrency_limit": 1,
              "channel": "phone",
              "mode": "voice",
              "counts": {
                  "leads": 1,
                  "terminal_leads": 1,
                  "open_attention": 1,
                  "delivery": {
                      "sent": 1,
                      "delivered": 1,
                      "read": 1,
                      "replied": 1,
                      "failed": 1
                  }
              },
              "agent_name": "test-value"
          },
          "added": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $asrConversationalConfigOverride = new \ElevenLabs\Types\AsrConversationalConfigOverride([
      'keywords' => []
    ]);

    $softTimeoutConfigOverride = new \ElevenLabs\Types\SoftTimeoutConfigOverride([
      'message' => 'message',
      'additionalSoftTimeoutMessages' => []
    ]);

    $turnConfigOverride = new \ElevenLabs\Types\TurnConfigOverride([
      'softTimeoutConfig' => $softTimeoutConfigOverride,
      'noisyEnvironmentMessage' => 'noisy_environment_message'
    ]);

    $ttsConversationalModel = \ElevenLabs\Types\TtsConversationalModel::ElevenTurboV2->value;

    $ttsModelFamily = \ElevenLabs\Types\TtsModelFamily::Turbo->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $supportedVoice = new \ElevenLabs\Types\SupportedVoice([
      'label' => 'label',
      'voiceId' => 'voice_id',
      'description' => 'description',
      'language' => 'language',
      'modelFamily' => $ttsModelFamily,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.96,
      'speed' => 1.01,
      'similarityBoost' => 0.66,
      'cloneStrength' => 0.51
    ]);

    $pydanticPronunciationDictionaryVersionLocator = new \ElevenLabs\Types\PydanticPronunciationDictionaryVersionLocator(
      [
        'pronunciationDictionaryId' => 'pronunciation_dictionary_id',
        'versionId' => 'version_id'
      ]
    );

    $ttsConversationalConfigOverride = new \ElevenLabs\Types\TtsConversationalConfigOverride([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'voice_id',
      'supportedVoices' => [],
      'stability' => 5.19,
      'speed' => 6.34,
      'similarityBoost' => 0.19,
      'cloneStrength' => 6.62,
      'pronunciationDictionaryLocators' => []
    ]);

    $conversationConfigOverride = new \ElevenLabs\Types\ConversationConfigOverride([
      'textOnly' => false,
      'maxDurationSeconds' => 1
    ]);

    $llm = \ElevenLabs\Types\Llm::Gpt4OMini->value;

    $llmReasoningEffort = \ElevenLabs\Types\LlmReasoningEffort::None->value;

    $knowledgeBaseDocumentType = \ElevenLabs\Types\KnowledgeBaseDocumentType::File->value;

    $documentUsageModeEnum = \ElevenLabs\Types\DocumentUsageModeEnum::Prompt->value;

    $knowledgeBaseLocator = new \ElevenLabs\Types\KnowledgeBaseLocator([
      'type' => $knowledgeBaseDocumentType,
      'name' => 'name',
      'id' => 'id',
      'usageMode' => $documentUsageModeEnum
    ]);

    $promptAgentApiModelOverrideInput = new \ElevenLabs\Types\PromptAgentApiModelOverrideInput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'toolIds' => [],
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => [],
      'knowledgeBase' => []
    ]);

    $agentConfigOverrideInput = new \ElevenLabs\Types\AgentConfigOverrideInput([
      'firstMessage' => 'first_message',
      'language' => 'language',
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'prompt' => $promptAgentApiModelOverrideInput
    ]);

    $conversationConfigClientOverrideInput = new \ElevenLabs\Types\ConversationConfigClientOverrideInput(
      [
        'asr' => $asrConversationalConfigOverride,
        'turn' => $turnConfigOverride,
        'tts' => $ttsConversationalConfigOverride,
        'conversation' => $conversationConfigOverride,
        'agent' => $agentConfigOverrideInput
      ]
    );

    $conversationInitiationSource = \ElevenLabs\Types\ConversationInitiationSource::Unknown->value;

    $conversationInitiationSourceInfo = new \ElevenLabs\Types\ConversationInitiationSourceInfo([
      'source' => $conversationInitiationSource,
      'version' => 'version'
    ]);

    $conversationInitiationClientDataRequestInput = new \ElevenLabs\Types\ConversationInitiationClientDataRequestInput(
      [
        'conversationConfigOverride' => $conversationConfigClientOverrideInput,
        'customLlmExtraBody' => [],
        'userId' => 'user_id',
        'sourceInfo' => $conversationInitiationSourceInfo,
        'branchId' => 'branch_id',
        'environment' => 'environment',
        'startingWorkflowNodeId' => 'starting_workflow_node_id',
        'procedureIds' => [],
        'startProcedureIds' => [],
        'dynamicVariables' => []
      ]
    );

    $submitCampaignRecipient = new \ElevenLabs\Types\SubmitCampaignRecipient([
      'phoneNumber' => 'phone_number',
      'phoneNumbers' => [],
      'whatsappUserId' => 'whatsapp_user_id',
      'id' => 'id',
      'timezoneOverride' => 'timezone_override',
      'conversationInitiationClientData' => $conversationInitiationClientDataRequestInput
    ]);

    $request = new \ElevenLabs\Agents\OutboundCampaigns\Leads\Requests\AddLeadsRequest([
      'recipients' => [$submitCampaignRecipient]
    ]);
    $sdk->agents->outboundCampaigns->leads->create(request: $request, campaignId: 'campaign_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/outbound-campaigns/campaigns/[^/]+/leads$#',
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
          "lead_id": "test-value",
          "recipient_id": "test-value",
          "phone_number": "test-value",
          "phone_numbers": [
              "test-value"
          ],
          "phone_numbers_index": 1,
          "timezone_override": "test-value",
          "user_id": "test-value",
          "attempt_count": 1,
          "failure_count": 1,
          "callback_count": 1,
          "redirect_count": 1,
          "do_not_call": true,
          "terminal_disposition": "campaign_ended",
          "created_at_unix": 1,
          "updated_at_unix": 1,
          "dynamic_variables": {
              "key": "test-value"
          },
          "overrides": {
              "language": "test-value",
              "first_message": "test-value",
              "prompt": "test-value",
              "voice_id": "test-value"
          },
          "delivery": {
              "status": "pending",
              "stage": "queued",
              "sent_at_unix": 1,
              "delivered_at_unix": 1,
              "read_at_unix": 1,
              "replied_at_unix": 1,
              "failed_at_unix": 1,
              "error_message": "test-value"
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->outboundCampaigns->leads->get(campaignId: 'campaign_id', leadId: 'lead_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/outbound-campaigns/campaigns/[^/]+/leads/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testDeleteSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "campaign_id": "test-value",
          "lead_id": "test-value",
          "has_calls_in_flight": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->outboundCampaigns->leads->delete(campaignId: 'campaign_id', leadId: 'lead_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/outbound-campaigns/campaigns/[^/]+/leads/[^/]+$#',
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
