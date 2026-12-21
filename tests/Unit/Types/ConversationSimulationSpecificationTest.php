<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ConversationSimulationSpecificationTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "simulated_user_config": {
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
                "enable_parallel_tool_calls": true,
                "mcp_server_ids": [
                    "test-value"
                ],
                "native_mcp_server_ids": [
                    "test-value"
                ],
                "ignore_default_personality": true,
                "timezone": "test-value",
                "cascade_timeout_seconds": 2
            }
        },
        "tool_mock_config": {
            "key": {
                "default_return_value": "test-value",
                "default_is_error": true
            }
        },
        "partial_conversation_history": [
            {
                "role": "user",
                "agent_metadata": {
                    "agent_id": "test-value",
                    "branch_id": "test-value",
                    "workflow_node_id": "test-value",
                    "version_id": "test-value"
                },
                "message": "test-value",
                "multivoice_message": {
                    "parts": [
                        {
                            "text": "test-value",
                            "voice_label": "test-value",
                            "time_in_call_secs": 1
                        }
                    ]
                },
                "tool_calls": [
                    {
                        "type": "system",
                        "request_id": "test-value",
                        "tool_name": "test-value",
                        "tool_id": "test-value",
                        "params_as_json": "test-value",
                        "tool_has_been_called": true
                    }
                ],
                "tool_results": [
                    {
                        "request_id": "test-value",
                        "tool_name": "test-value",
                        "tool_id": "test-value",
                        "result_value": "test-value",
                        "is_error": true,
                        "is_blocked": true,
                        "tool_has_been_called": true,
                        "tool_latency_secs": 1,
                        "error_type": "test-value",
                        "raw_error_message": "test-value",
                        "type": "client"
                    }
                ],
                "feedback": {
                    "score": "like",
                    "time_in_call_secs": 1
                },
                "llm_override": "test-value",
                "producing_llm": "test-value",
                "time_in_call_secs": 1,
                "conversation_turn_metrics": {
                    "convai_asr_provider": "test-value",
                    "convai_tts_model": "test-value",
                    "convai_tts_cascade": "test-value",
                    "voice_id": "test-value",
                    "language": "test-value"
                },
                "rag_retrieval_info": {
                    "chunks": [
                        {
                            "document_id": "test-value",
                            "chunk_id": "test-value",
                            "vector_distance": 1
                        }
                    ],
                    "embedding_model": "e5_mistral_7b_instruct",
                    "retrieval_query": "test-value",
                    "rag_latency_secs": 1,
                    "used_chunk_ids": [
                        "test-value"
                    ]
                },
                "llm_usage": {
                    "model_usage": {
                        "key": {
                            "input": {
                                "tokens": 1,
                                "price": 1
                            }
                        }
                    }
                },
                "interrupted": true,
                "ignored_as_backchannel": true,
                "platform_event": "user_turn_timeout",
                "original_message": "test-value",
                "reasoning": [
                    {
                        "summary": "test-value",
                        "provider_redact": true
                    }
                ],
                "source_medium": "audio",
                "source_event_id": 1,
                "used_static_kb_document_ids": [
                    "test-value"
                ],
                "user_identifier": "test-value",
                "id": "test-value",
                "created_at_unix_ms": 1,
                "triggered_guardrails": [
                    {
                        "guardrail_type": "custom",
                        "guardrail_name": "test-value",
                        "execution_mode": "streaming"
                    }
                ]
            }
        ],
        "dynamic_variables": {
            "key": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ConversationSimulationSpecification::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
