<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class MergePreviewResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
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
    JSON;

    $instance = \ElevenLabs\Types\MergePreviewResponseModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
