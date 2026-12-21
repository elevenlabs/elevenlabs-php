<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Agents\Branches;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class BranchesWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "meta": {
              "total": 1,
              "page": 1,
              "page_size": 1
          },
          "results": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "agent_id": "test-value",
                  "description": "test-value",
                  "created_at": 1,
                  "last_committed_at": 1,
                  "is_archived": true,
                  "protection_status": "writer_perms_required",
                  "auto_rebase": true,
                  "sync_status": {
                      "branch_id": "test-value"
                  },
                  "access_info": {
                      "is_creator": true,
                      "creator_name": "test-value",
                      "creator_email": "test-value",
                      "role": "admin",
                      "anonymous_access_level_override": "admin",
                      "access_source": "creator"
                  },
                  "current_live_percentage": 1,
                  "parent_branch_id": "test-value",
                  "base_branch_id": "test-value",
                  "draft_exists": true,
                  "draft_created_at": 1,
                  "draft_is_behind_tip": true,
                  "calls_7d": 1,
                  "commits_ahead": 1,
                  "commits_behind": 1,
                  "merged_into_branch_id": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->branches->list(
      request: new \ElevenLabs\Agents\Branches\Requests\ListBranchesRequest([
        'includeArchived' => false,
        'limit' => 100,
        'page' => 1,
        'includeCommitStatus' => false
      ]),
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "created_branch_id": "test-value",
          "created_version_id": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $workflowUnconditionalModelInputType =
      \ElevenLabs\Types\WorkflowUnconditionalModelInputType::Unconditional->value;

    $workflowUnconditionalModelInput = new \ElevenLabs\Types\WorkflowUnconditionalModelInput([
      'label' => 'label',
      'type' => $workflowUnconditionalModelInputType
    ]);
    $workflowEdgeModelInputForwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputForwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $workflowEdgeModelInputBackwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputBackwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $positionInput = new \ElevenLabs\Types\PositionInput([
      'x' => 6.91,
      'y' => 3.66
    ]);

    $workflowEdgeModelInput = new \ElevenLabs\Types\WorkflowEdgeModelInput([
      'source' => 'source',
      'target' => 'target',
      'forwardCondition' => $workflowEdgeModelInputForwardCondition,
      'backwardCondition' => $workflowEdgeModelInputBackwardCondition,
      'reroutes' => []
    ]);

    $workflowStartNodeModelInputType =
      \ElevenLabs\Types\WorkflowStartNodeModelInputType::Start->value;

    $workflowStartNodeModelInput = new \ElevenLabs\Types\WorkflowStartNodeModelInput([
      'type' => $workflowStartNodeModelInputType,
      'label' => 'label',
      'position' => $positionInput,
      'edgeOrder' => []
    ]);
    $agentWorkflowRequestModelNodesValue = \ElevenLabs\Types\AgentWorkflowRequestModelNodesValue::start(
      $workflowStartNodeModelInput
    );

    $agentWorkflowRequestModel = new \ElevenLabs\Types\AgentWorkflowRequestModel([
      'edges' => [],
      'nodes' => [],
      'preventSubagentLoops' => true
    ]);

    $request = new \ElevenLabs\Agents\Branches\Requests\BodyCreateANewBranchV1ConvaiAgentsAgentIdBranchesPost(
      [
        'parentVersionId' => 'parent_version_id',
        'name' => 'name',
        'description' => 'description',
        'conversationConfig' => [],
        'platformSettings' => [],
        'workflow' => $agentWorkflowRequestModel,
        'includeDraft' => true
      ]
    );
    $sdk->agents->branches->create(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches$#',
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
          "id": "test-value",
          "name": "test-value",
          "agent_id": "test-value",
          "description": "test-value",
          "created_at": 1,
          "last_committed_at": 1,
          "is_archived": true,
          "protection_status": "writer_perms_required",
          "auto_rebase": true,
          "sync_status": {
              "branch_id": "test-value",
              "last_attempt": {
                  "outcome": "succeeded",
                  "attempted_at": 1
              }
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "current_live_percentage": 1,
          "parent_branch": {
              "id": "test-value",
              "name": "test-value"
          },
          "most_recent_versions": [
              {
                  "id": "test-value",
                  "agent_id": "test-value",
                  "branch_id": "test-value",
                  "version_description": "test-value",
                  "seq_no_in_branch": 1,
                  "time_committed_secs": 1,
                  "parents": {
                      "in_branch_parent_id": "test-value",
                      "out_of_branch_parent_id": "test-value",
                      "merged_into_branch_id": "test-value",
                      "merged_from_branch_id": "test-value",
                      "merged_from_version_id": "test-value",
                      "rebased_from_version_id": "test-value"
                  },
                  "access_info": {
                      "is_creator": true,
                      "creator_name": "test-value",
                      "creator_email": "test-value",
                      "role": "admin",
                      "anonymous_access_level_override": "admin",
                      "access_source": "creator"
                  },
                  "merged_authors": [
                      {
                          "is_creator": true,
                          "creator_name": "test-value",
                          "creator_email": "test-value",
                          "role": "admin",
                          "anonymous_access_level_override": "admin",
                          "access_source": "creator"
                      }
                  ]
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->branches->get(
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      branchId: 'agtbranch_0901k4aafjxxfxt93gd841r7tv5t'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "name": "test-value",
          "agent_id": "test-value",
          "description": "test-value",
          "created_at": 1,
          "last_committed_at": 1,
          "is_archived": true,
          "protection_status": "writer_perms_required",
          "auto_rebase": true,
          "sync_status": {
              "branch_id": "test-value",
              "last_attempt": {
                  "outcome": "succeeded",
                  "attempted_at": 1
              }
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "current_live_percentage": 1,
          "parent_branch": {
              "id": "test-value",
              "name": "test-value"
          },
          "most_recent_versions": [
              {
                  "id": "test-value",
                  "agent_id": "test-value",
                  "branch_id": "test-value",
                  "version_description": "test-value",
                  "seq_no_in_branch": 1,
                  "time_committed_secs": 1,
                  "parents": {
                      "in_branch_parent_id": "test-value",
                      "out_of_branch_parent_id": "test-value",
                      "merged_into_branch_id": "test-value",
                      "merged_from_branch_id": "test-value",
                      "merged_from_version_id": "test-value",
                      "rebased_from_version_id": "test-value"
                  },
                  "access_info": {
                      "is_creator": true,
                      "creator_name": "test-value",
                      "creator_email": "test-value",
                      "role": "admin",
                      "anonymous_access_level_override": "admin",
                      "access_source": "creator"
                  },
                  "merged_authors": [
                      {
                          "is_creator": true,
                          "creator_name": "test-value",
                          "creator_email": "test-value",
                          "role": "admin",
                          "anonymous_access_level_override": "admin",
                          "access_source": "creator"
                      }
                  ]
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $branchProtectionStatus = \ElevenLabs\Types\BranchProtectionStatus::WriterPermsRequired->value;

    $request = new \ElevenLabs\Agents\Branches\Requests\BodyUpdateAgentBranchV1ConvaiAgentsAgentIdBranchesBranchIdPatch(
      [
        'name' => 'name',
        'description' => 'description',
        'isArchived' => true,
        'protectionStatus' => $branchProtectionStatus,
        'autoRebase' => true,
        'syncBranchId' => 'sync_branch_id'
      ]
    );
    $sdk->agents->branches->update(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      branchId: 'agtbranch_0901k4aafjxxfxt93gd841r7tv5t'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PATCH', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testPreviewMergeSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value",
          "name": "test-value",
          "conversation_config": {
              "asr": {
                  "quality": "high",
                  "provider": "elevenlabs",
                  "user_input_audio_format": "pcm_8000",
                  "keywords": [
                      "test-value"
                  ]
              },
              "turn": {
                  "turn_timeout": 1,
                  "initial_wait_time": 1,
                  "silence_end_call_timeout": 1,
                  "turn_eagerness": "patient",
                  "spelling_patience": "auto",
                  "speculative_turn": true,
                  "retranscribe_on_turn_timeout": true,
                  "turn_model": "turn_v2",
                  "interruption_ignore_terms": [
                      "test-value"
                  ],
                  "interruption_ignore_term_languages": [
                      "test-value"
                  ],
                  "merge_with_default_ignore_terms": true,
                  "transcribe_on_disabled_interruptions": true,
                  "noisy_environment_detection": true,
                  "noisy_environment_message": "test-value"
              },
              "tts": {
                  "model_id": "eleven_turbo_v2",
                  "voice_id": "test-value",
                  "expressive_mode": true,
                  "agent_output_audio_format": "pcm_8000",
                  "optimize_streaming_latency": 0,
                  "stability": 0,
                  "speed": 0.7,
                  "similarity_boost": 0,
                  "clone_strength": 0,
                  "gain_db": -12,
                  "text_normalisation_type": "system_prompt",
                  "enable_phoneme_tags": true
              },
              "conversation": {
                  "text_only": true,
                  "max_duration_seconds": 1,
                  "max_duration_warning_seconds": 1,
                  "client_events": [
                      "conversation_initiation_metadata"
                  ],
                  "monitoring_enabled": true,
                  "monitoring_events": [
                      "conversation_initiation_metadata"
                  ],
                  "source_attribution": true
              },
              "language_presets": {
                  "key": {
                      "overrides": {
                          "asr": {
                              "keywords": [
                                  "test-value"
                              ]
                          }
                      }
                  }
              },
              "agent": {
                  "first_message": "test-value",
                  "language": "test-value",
                  "hinglish_mode": true,
                  "dynamic_variables": "test-value",
                  "disable_first_message_interruptions": true,
                  "max_conversation_duration_message": "test-value"
              }
          },
          "metadata": {
              "created_at_unix_secs": 1,
              "updated_at_unix_secs": 1
          },
          "platform_settings": {
              "evaluation": {
                  "criteria": [
                      {
                          "id": "test-value",
                          "name": "test-value",
                          "type": "prompt",
                          "conversation_goal_prompt": "test-value",
                          "use_knowledge_base": true,
                          "scope": "conversation",
                          "llm": "gpt-4o-mini",
                          "scoring_mode": "binary",
                          "max_score": 1,
                          "score_instructions": "test-value"
                      }
                  ]
              },
              "widget": {
                  "variant": "tiny",
                  "placement": "top-left",
                  "expandable": "never",
                  "feedback_mode": "none",
                  "bg_color": "test-value",
                  "text_color": "test-value",
                  "btn_color": "test-value",
                  "btn_text_color": "test-value",
                  "border_color": "test-value",
                  "focus_color": "test-value",
                  "border_radius": 1,
                  "btn_radius": 1,
                  "action_text": "test-value",
                  "start_call_text": "test-value",
                  "end_call_text": "test-value",
                  "expand_text": "test-value",
                  "listening_text": "test-value",
                  "speaking_text": "test-value",
                  "shareable_page_text": "test-value",
                  "shareable_page_show_terms": true,
                  "terms_text": "test-value",
                  "terms_html": "test-value",
                  "terms_key": "test-value",
                  "show_avatar_when_collapsed": true,
                  "disable_banner": true,
                  "override_link": "test-value",
                  "markdown_link_include_www": true,
                  "markdown_link_allow_http": true,
                  "mic_muting_enabled": true,
                  "transcript_enabled": true,
                  "text_input_enabled": true,
                  "conversation_mode_toggle_enabled": true,
                  "default_expanded": true,
                  "always_expanded": true,
                  "dismissible": true,
                  "start_collapsed": "never",
                  "show_agent_status": true,
                  "show_conversation_id": true,
                  "strip_audio_tags": true,
                  "syntax_highlight_theme": "light",
                  "show_resize_button": true,
                  "end_confirmation_enabled": true,
                  "mobile_fullscreen": true,
                  "transcript_speech_sync_enabled": true,
                  "layout": "default",
                  "language_selector": true,
                  "supports_text_only": true,
                  "custom_avatar_path": "test-value"
              },
              "data_collection": {
                  "key": {
                      "type": "boolean",
                      "description": "test-value",
                      "enum": [
                          "test-value"
                      ],
                      "is_system_provided": true,
                      "dynamic_variable": "test-value",
                      "allowed_values_dynamic_variable": "test-value",
                      "is_omitted": true,
                      "name": "test-value",
                      "llm": "gpt-4o-mini"
                  }
              },
              "data_collection_scopes": {
                  "key": "conversation"
              },
              "analysis_items": {
                  "evaluation_criteria": [
                      {
                          "source": "user",
                          "analysis_item_id": "test-value",
                          "version_id": "test-value",
                          "additional_version_ids": [
                              "test-value"
                          ],
                          "scope": "conversation",
                          "weight": 1
                      }
                  ]
              },
              "overrides": {
                  "custom_llm_extra_body": true,
                  "enable_conversation_initiation_client_data_from_webhook": true,
                  "enable_starting_workflow_node_id_from_client": true,
                  "enable_procedure_ids_from_client": true
              },
              "workspace_overrides": {
                  "conversation_initiation_client_data_webhook": {
                      "url": "test-value",
                      "request_headers": {
                          "key": "test-value"
                      }
                  }
              },
              "testing": {
                  "attached_tests": [
                      {
                          "test_id": "test-value",
                          "workflow_node_id": "test-value"
                      }
                  ]
              },
              "archived": true,
              "guardrails": {
                  "version": "1"
              },
              "summary_language": "test-value",
              "auto_translate_transcript_to_app_language": true,
              "auth": {
                  "enable_auth": true,
                  "require_origin_header": true,
                  "shareable_token": "test-value"
              },
              "call_limits": {
                  "agent_concurrency_limit": 1,
                  "daily_limit": 1,
                  "bursting_enabled": true
              },
              "queueing_config": {
                  "enabled": true,
                  "wait_timeout_seconds": 1800
              },
              "privacy": {
                  "record_voice": true,
                  "retention_days": 1,
                  "delete_transcript_and_pii": true,
                  "delete_audio": true,
                  "apply_to_existing_conversations": true,
                  "zero_retention_mode": true
              },
              "trust_context": "unknown",
              "analysis_llm": "gpt-4o-mini",
              "alerting": {
                  "auto_resolve_after_inactive_minutes": 1,
                  "environments": [
                      "test-value"
                  ]
              },
              "safety": {
                  "is_blocked_ivc": true,
                  "is_blocked_non_ivc": true,
                  "ignore_safety_evaluation": true
              }
          },
          "phone_numbers": [
              {
                  "phone_number": "test-value",
                  "label": "test-value",
                  "supports_inbound": true,
                  "supports_outbound": true,
                  "phone_number_id": "test-value",
                  "provider": "twilio"
              }
          ],
          "whatsapp_accounts": [
              {
                  "business_account_id": "test-value",
                  "phone_number_id": "test-value",
                  "business_account_name": "test-value",
                  "phone_number_name": "test-value",
                  "phone_number": "test-value",
                  "account_type": "cloud_api",
                  "assigned_agent_id": "test-value",
                  "enable_messaging": true,
                  "enable_audio_message_response": true,
                  "enable_typing_indicator": true,
                  "assigned_agent_name": "test-value",
                  "is_token_expired": true
              }
          ],
          "workflow": {
              "edges": {
                  "key": {
                      "source": "test-value",
                      "target": "test-value",
                      "forward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "backward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "reroutes": [
                          {
                              "x": 1,
                              "y": 1
                          }
                      ]
                  }
              },
              "nodes": {
                  "key": {
                      "type": "start",
                      "label": "test-value",
                      "position": {
                          "x": 1,
                          "y": 1
                      },
                      "edge_order": [
                          "test-value"
                      ]
                  }
              },
              "prevent_subagent_loops": true
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "tags": [
              "test-value"
          ],
          "version_id": "test-value",
          "branch_id": "test-value",
          "main_branch_id": "test-value",
          "procedures": {
              "key": {
                  "procedure_id": "test-value",
                  "version_id": "test-value",
                  "name": "test-value",
                  "type": "free_form",
                  "trigger": "test-value",
                  "referenced_tool_ids": [
                      "test-value"
                  ],
                  "referenced_kb_ids": [
                      "test-value"
                  ],
                  "referenced_procedure_ids": [
                      "test-value"
                  ],
                  "referenced_dynamic_variables": [
                      "test-value"
                  ],
                  "written_dynamic_variables": [
                      "test-value"
                  ],
                  "folder_parent_id": "test-value",
                  "visibility": {
                      "expression": {
                          "type": "string_literal",
                          "value": "test-value"
                      }
                  }
              }
          },
          "default_hold_audio_url": "test-value",
          "overridden_fields": [
              "test-value"
          ],
          "conflicts": [
              {
                  "path": "test-value",
                  "section": "conversation_config",
                  "base_value": "test-value",
                  "source_value": "test-value",
                  "target_value": "test-value",
                  "id": "test-value",
                  "accepts_custom_value": true
              }
          ],
          "source_identical_to_target": true,
          "source_tip_version_id": "test-value",
          "target_tip_version_id": "test-value",
          "merge_error": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->branches->previewMerge(
      request: new \ElevenLabs\Agents\Branches\Requests\PreviewMergeBranchesRequest([
        'targetBranchId' => 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj',
        'force' => false,
        'includeProcedureGeneratedWorkflowElements' => true
      ]),
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      sourceBranchId: 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+/merge-preview$#',
      rawurldecode($sent->getUri()->getPath())
    );
    parse_str($sent->getUri()->getQuery(), $query);
    $this->assertArrayHasKey('target_branch_id', $query);
  }

  public function testMergeSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      "test-value"
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $conflictResolutionChoice = \ElevenLabs\Types\ConflictResolutionChoice::Source->value;

    $conflictResolution = new \ElevenLabs\Types\ConflictResolution([
      'conflictId' => 'conversation_config:agent.first_message',
      'choice' => $conflictResolutionChoice,
      'customValue' => 'custom_value'
    ]);

    $request = new \ElevenLabs\Agents\Branches\Requests\BodyMergeABranchIntoATargetBranchV1ConvaiAgentsAgentIdBranchesSourceBranchIdMergePost(
      [
        'targetBranchId' => 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj',
        'archiveSourceBranch' => true,
        'force' => true,
        'conflictResolutions' => [],
        'sourceTipId' => 'source_tip_id',
        'targetTipId' => 'target_tip_id'
      ]
    );
    $sdk->agents->branches->merge(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      sourceBranchId: 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+/merge$#',
      rawurldecode($sent->getUri()->getPath())
    );
    parse_str($sent->getUri()->getQuery(), $query);
    $this->assertArrayHasKey('target_branch_id', $query);
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testPreviewRebaseSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value",
          "name": "test-value",
          "conversation_config": {
              "asr": {
                  "quality": "high",
                  "provider": "elevenlabs",
                  "user_input_audio_format": "pcm_8000",
                  "keywords": [
                      "test-value"
                  ]
              },
              "turn": {
                  "turn_timeout": 1,
                  "initial_wait_time": 1,
                  "silence_end_call_timeout": 1,
                  "turn_eagerness": "patient",
                  "spelling_patience": "auto",
                  "speculative_turn": true,
                  "retranscribe_on_turn_timeout": true,
                  "turn_model": "turn_v2",
                  "interruption_ignore_terms": [
                      "test-value"
                  ],
                  "interruption_ignore_term_languages": [
                      "test-value"
                  ],
                  "merge_with_default_ignore_terms": true,
                  "transcribe_on_disabled_interruptions": true,
                  "noisy_environment_detection": true,
                  "noisy_environment_message": "test-value"
              },
              "tts": {
                  "model_id": "eleven_turbo_v2",
                  "voice_id": "test-value",
                  "expressive_mode": true,
                  "agent_output_audio_format": "pcm_8000",
                  "optimize_streaming_latency": 0,
                  "stability": 0,
                  "speed": 0.7,
                  "similarity_boost": 0,
                  "clone_strength": 0,
                  "gain_db": -12,
                  "text_normalisation_type": "system_prompt",
                  "enable_phoneme_tags": true
              },
              "conversation": {
                  "text_only": true,
                  "max_duration_seconds": 1,
                  "max_duration_warning_seconds": 1,
                  "client_events": [
                      "conversation_initiation_metadata"
                  ],
                  "monitoring_enabled": true,
                  "monitoring_events": [
                      "conversation_initiation_metadata"
                  ],
                  "source_attribution": true
              },
              "language_presets": {
                  "key": {
                      "overrides": {
                          "asr": {
                              "keywords": [
                                  "test-value"
                              ]
                          }
                      }
                  }
              },
              "agent": {
                  "first_message": "test-value",
                  "language": "test-value",
                  "hinglish_mode": true,
                  "dynamic_variables": "test-value",
                  "disable_first_message_interruptions": true,
                  "max_conversation_duration_message": "test-value"
              }
          },
          "metadata": {
              "created_at_unix_secs": 1,
              "updated_at_unix_secs": 1
          },
          "platform_settings": {
              "evaluation": {
                  "criteria": [
                      {
                          "id": "test-value",
                          "name": "test-value",
                          "type": "prompt",
                          "conversation_goal_prompt": "test-value",
                          "use_knowledge_base": true,
                          "scope": "conversation",
                          "llm": "gpt-4o-mini",
                          "scoring_mode": "binary",
                          "max_score": 1,
                          "score_instructions": "test-value"
                      }
                  ]
              },
              "widget": {
                  "variant": "tiny",
                  "placement": "top-left",
                  "expandable": "never",
                  "feedback_mode": "none",
                  "bg_color": "test-value",
                  "text_color": "test-value",
                  "btn_color": "test-value",
                  "btn_text_color": "test-value",
                  "border_color": "test-value",
                  "focus_color": "test-value",
                  "border_radius": 1,
                  "btn_radius": 1,
                  "action_text": "test-value",
                  "start_call_text": "test-value",
                  "end_call_text": "test-value",
                  "expand_text": "test-value",
                  "listening_text": "test-value",
                  "speaking_text": "test-value",
                  "shareable_page_text": "test-value",
                  "shareable_page_show_terms": true,
                  "terms_text": "test-value",
                  "terms_html": "test-value",
                  "terms_key": "test-value",
                  "show_avatar_when_collapsed": true,
                  "disable_banner": true,
                  "override_link": "test-value",
                  "markdown_link_include_www": true,
                  "markdown_link_allow_http": true,
                  "mic_muting_enabled": true,
                  "transcript_enabled": true,
                  "text_input_enabled": true,
                  "conversation_mode_toggle_enabled": true,
                  "default_expanded": true,
                  "always_expanded": true,
                  "dismissible": true,
                  "start_collapsed": "never",
                  "show_agent_status": true,
                  "show_conversation_id": true,
                  "strip_audio_tags": true,
                  "syntax_highlight_theme": "light",
                  "show_resize_button": true,
                  "end_confirmation_enabled": true,
                  "mobile_fullscreen": true,
                  "transcript_speech_sync_enabled": true,
                  "layout": "default",
                  "language_selector": true,
                  "supports_text_only": true,
                  "custom_avatar_path": "test-value"
              },
              "data_collection": {
                  "key": {
                      "type": "boolean",
                      "description": "test-value",
                      "enum": [
                          "test-value"
                      ],
                      "is_system_provided": true,
                      "dynamic_variable": "test-value",
                      "allowed_values_dynamic_variable": "test-value",
                      "is_omitted": true,
                      "name": "test-value",
                      "llm": "gpt-4o-mini"
                  }
              },
              "data_collection_scopes": {
                  "key": "conversation"
              },
              "analysis_items": {
                  "evaluation_criteria": [
                      {
                          "source": "user",
                          "analysis_item_id": "test-value",
                          "version_id": "test-value",
                          "additional_version_ids": [
                              "test-value"
                          ],
                          "scope": "conversation",
                          "weight": 1
                      }
                  ]
              },
              "overrides": {
                  "custom_llm_extra_body": true,
                  "enable_conversation_initiation_client_data_from_webhook": true,
                  "enable_starting_workflow_node_id_from_client": true,
                  "enable_procedure_ids_from_client": true
              },
              "workspace_overrides": {
                  "conversation_initiation_client_data_webhook": {
                      "url": "test-value",
                      "request_headers": {
                          "key": "test-value"
                      }
                  }
              },
              "testing": {
                  "attached_tests": [
                      {
                          "test_id": "test-value",
                          "workflow_node_id": "test-value"
                      }
                  ]
              },
              "archived": true,
              "guardrails": {
                  "version": "1"
              },
              "summary_language": "test-value",
              "auto_translate_transcript_to_app_language": true,
              "auth": {
                  "enable_auth": true,
                  "require_origin_header": true,
                  "shareable_token": "test-value"
              },
              "call_limits": {
                  "agent_concurrency_limit": 1,
                  "daily_limit": 1,
                  "bursting_enabled": true
              },
              "queueing_config": {
                  "enabled": true,
                  "wait_timeout_seconds": 1800
              },
              "privacy": {
                  "record_voice": true,
                  "retention_days": 1,
                  "delete_transcript_and_pii": true,
                  "delete_audio": true,
                  "apply_to_existing_conversations": true,
                  "zero_retention_mode": true
              },
              "trust_context": "unknown",
              "analysis_llm": "gpt-4o-mini",
              "alerting": {
                  "auto_resolve_after_inactive_minutes": 1,
                  "environments": [
                      "test-value"
                  ]
              },
              "safety": {
                  "is_blocked_ivc": true,
                  "is_blocked_non_ivc": true,
                  "ignore_safety_evaluation": true
              }
          },
          "phone_numbers": [
              {
                  "phone_number": "test-value",
                  "label": "test-value",
                  "supports_inbound": true,
                  "supports_outbound": true,
                  "phone_number_id": "test-value",
                  "provider": "twilio"
              }
          ],
          "whatsapp_accounts": [
              {
                  "business_account_id": "test-value",
                  "phone_number_id": "test-value",
                  "business_account_name": "test-value",
                  "phone_number_name": "test-value",
                  "phone_number": "test-value",
                  "account_type": "cloud_api",
                  "assigned_agent_id": "test-value",
                  "enable_messaging": true,
                  "enable_audio_message_response": true,
                  "enable_typing_indicator": true,
                  "assigned_agent_name": "test-value",
                  "is_token_expired": true
              }
          ],
          "workflow": {
              "edges": {
                  "key": {
                      "source": "test-value",
                      "target": "test-value",
                      "forward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "backward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "reroutes": [
                          {
                              "x": 1,
                              "y": 1
                          }
                      ]
                  }
              },
              "nodes": {
                  "key": {
                      "type": "start",
                      "label": "test-value",
                      "position": {
                          "x": 1,
                          "y": 1
                      },
                      "edge_order": [
                          "test-value"
                      ]
                  }
              },
              "prevent_subagent_loops": true
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "tags": [
              "test-value"
          ],
          "version_id": "test-value",
          "branch_id": "test-value",
          "main_branch_id": "test-value",
          "procedures": {
              "key": {
                  "procedure_id": "test-value",
                  "version_id": "test-value",
                  "name": "test-value",
                  "type": "free_form",
                  "trigger": "test-value",
                  "referenced_tool_ids": [
                      "test-value"
                  ],
                  "referenced_kb_ids": [
                      "test-value"
                  ],
                  "referenced_procedure_ids": [
                      "test-value"
                  ],
                  "referenced_dynamic_variables": [
                      "test-value"
                  ],
                  "written_dynamic_variables": [
                      "test-value"
                  ],
                  "folder_parent_id": "test-value",
                  "visibility": {
                      "expression": {
                          "type": "string_literal",
                          "value": "test-value"
                      }
                  }
              }
          },
          "default_hold_audio_url": "test-value",
          "overridden_fields": [
              "test-value"
          ],
          "conflicts": [
              {
                  "path": "test-value",
                  "section": "conversation_config",
                  "base_value": "test-value",
                  "source_value": "test-value",
                  "target_value": "test-value",
                  "id": "test-value",
                  "accepts_custom_value": true
              }
          ],
          "source_identical_to_target": true,
          "source_tip_version_id": "test-value",
          "target_tip_version_id": "test-value",
          "merge_error": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->branches->previewRebase(
      request: new \ElevenLabs\Agents\Branches\Requests\PreviewRebaseBranchesRequest([
        'sourceBranchId' => 'source_branch_id',
        'includeProcedureGeneratedWorkflowElements' => true
      ]),
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      branchId: 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+/rebase-preview$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testRebaseSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      "test-value"
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $conflictResolutionChoice = \ElevenLabs\Types\ConflictResolutionChoice::Source->value;

    $conflictResolution = new \ElevenLabs\Types\ConflictResolution([
      'conflictId' => 'conversation_config:agent.first_message',
      'choice' => $conflictResolutionChoice,
      'customValue' => 'custom_value'
    ]);

    $request = new \ElevenLabs\Agents\Branches\Requests\BodyRebaseABranchOntoMainV1ConvaiAgentsAgentIdBranchesBranchIdRebasePost(
      [
        'sourceBranchId' => 'source_branch_id',
        'conflictResolutions' => [],
        'branchTipId' => 'branch_tip_id',
        'sourceTipId' => 'source_tip_id'
      ]
    );
    $sdk->agents->branches->rebase(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      branchId: 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+/rebase$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRevertSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      "test-value"
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Agents\Branches\Requests\BodyRevertABranchToAVersionV1ConvaiAgentsAgentIdBranchesBranchIdRevertPost(
      [
        'versionId' => 'agtvrsn_0901k4aafjxxfxt93gd841r7tv5t',
        'expectedTipVersionId' => 'agtvrsn_0901k4aafjxxfxt93gd841r7tv5t'
      ]
    );
    $sdk->agents->branches->revert(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz',
      branchId: 'agtbrch_8901k4t9z5defmb8vh3e9361y7nj'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/branches/[^/]+/revert$#',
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
