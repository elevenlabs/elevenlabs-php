<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class PromptAgentApiModelWorkflowOverrideOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "prompt": "test-value",
        "llm": "gpt-4o-mini",
        "reasoning_effort": "none",
        "service_tier": "standard",
        "thinking_budget": 1,
        "enable_reasoning_summary": true,
        "temperature": 1,
        "max_tokens": 1,
        "tool_ids": [
            "test-value"
        ],
        "tool_ids_strict": true,
        "built_in_tools": {
            "transfer_to_agent": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "update_state": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "end_call": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "language_detection": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "transfer_to_number": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "skip_turn": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "play_keypad_touch_tone": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            },
            "voicemail_detection": {
                "type": "system",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 1,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "params": {
                    "system_tool_type": "end_call"
                }
            }
        },
        "enable_parallel_tool_calls": true,
        "mcp_server_ids": [
            "test-value"
        ],
        "native_mcp_server_ids": [
            "test-value"
        ],
        "knowledge_base": [
            {
                "type": "file",
                "name": "test-value",
                "id": "test-value",
                "usage_mode": "prompt"
            }
        ],
        "custom_llm": {
            "url": "test-value",
            "model_id": "test-value",
            "api_key": {
                "secret_id": "test-value"
            },
            "auth_connection": {
                "auth_connection_id": "test-value"
            },
            "mtls_auth_connection": {
                "auth_connection_id": "test-value"
            },
            "request_headers": {
                "key": "test-value"
            },
            "api_version": "test-value",
            "api_type": "chat_completions"
        },
        "ignore_default_personality": true,
        "rag": {
            "enabled": true,
            "embedding_model": "e5_mistral_7b_instruct",
            "max_vector_distance": 1,
            "max_documents_length": 1,
            "max_retrieved_rag_chunks_count": 1,
            "num_candidates": 1,
            "query_rewrite_prompt_override": "test-value",
            "knowledge_base_tool_info": {
                "enabled_strategies": [
                    "cat"
                ]
            },
            "include_source_urls": true
        },
        "timezone": "test-value",
        "backup_llm_config": {
            "preference": "default"
        },
        "cascade_timeout_seconds": 1,
        "tools": [
            {
                "type": "webhook",
                "name": "test-value",
                "description": "test-value",
                "response_timeout_secs": 5,
                "disable_interruptions": true,
                "interruption_mode": "allow",
                "force_pre_tool_speech": true,
                "pre_tool_speech": "auto",
                "tool_call_sound": "typing",
                "tool_call_sound_behavior": "auto",
                "tool_error_handling_mode": "auto",
                "execution_mode": "immediate",
                "api_schema": {
                    "url": "test-value",
                    "method": "GET",
                    "content_type": "application/json",
                    "auth_resolved_params": [
                        "test-value"
                    ]
                },
                "follow_redirects": true,
                "follow_redirects_allowed_domains": [
                    "test-value"
                ]
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\PromptAgentApiModelWorkflowOverrideOutput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
