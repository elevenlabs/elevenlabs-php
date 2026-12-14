<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AgentConfigTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "first_message": "test-value",
        "language": "test-value",
        "hinglish_mode": true,
        "dynamic_variables": "test-value",
        "disable_first_message_interruptions": true,
        "max_conversation_duration_message": "test-value",
        "text_behavior_overrides": {
            "key": {
                "verbosity": "auto",
                "output_format": "mp3_22050_32",
                "interaction_budget": "realtime"
            }
        },
        "subagent_config": {
            "agents": [
                {
                    "timeout_secs": 10,
                    "agent_id": "test-value",
                    "branch_id": "test-value",
                    "description": "test-value"
                }
            ],
            "self_subagent": {
                "timeout_secs": 10,
                "description": "test-value"
            },
            "pre_tool_speech": "force"
        },
        "prompt": {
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
                    "name": "test-value",
                    "description": "test-value",
                    "response_timeout_secs": 1,
                    "disable_interruptions": true,
                    "force_pre_tool_speech": true,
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
                    "id": "test-value"
                }
            ],
            "custom_llm": {
                "url": "test-value",
                "model_id": "test-value",
                "api_version": "test-value"
            },
            "ignore_default_personality": true,
            "rag": {
                "enabled": true,
                "max_vector_distance": 1,
                "max_documents_length": 1,
                "max_retrieved_rag_chunks_count": 20,
                "num_candidates": 10000,
                "query_rewrite_prompt_override": "test-value",
                "include_source_urls": true
            },
            "timezone": "test-value",
            "backup_llm_config": {
                "preference": "default"
            },
            "cascade_timeout_seconds": 2,
            "tools": [
                {
                    "name": "test-value",
                    "description": "test-value",
                    "response_timeout_secs": 5,
                    "disable_interruptions": true,
                    "force_pre_tool_speech": true,
                    "api_schema": {
                        "url": "test-value",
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
    }
    JSON;

    $instance = \ElevenLabs\Types\AgentConfig::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
