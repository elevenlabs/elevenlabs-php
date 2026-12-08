<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\Workspaces\Team;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class TeamWireTest extends TestCase
{
  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "members": [
              {
                  "user_id": "test-value",
                  "email": "test-value",
                  "first_name": "test-value",
                  "is_owner": true,
                  "is_admin": true,
                  "picture_url": "test-value",
                  "is_suspended": true
              }
          ],
          "invites": [
              {
                  "email": "test-value",
                  "seat_type": "workspace_admin",
                  "inviting_user_email": "test-value",
                  "created_at_unix": 1
              }
          ],
          "max_team_members": 1,
          "seats_used": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->workspaces->team->get(workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/team$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testInviteSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "members": [
              {
                  "user_id": "test-value",
                  "email": "test-value",
                  "first_name": "test-value",
                  "is_owner": true,
                  "is_admin": true,
                  "picture_url": "test-value",
                  "is_suspended": true
              }
          ],
          "invites": [
              {
                  "email": "test-value",
                  "seat_type": "workspace_admin",
                  "inviting_user_email": "test-value",
                  "created_at_unix": 1
              }
          ],
          "max_team_members": 1,
          "seats_used": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $createTeamInviteRequestRole =
      \ElevenLabs\Types\CreateTeamInviteRequestRole::WorkspaceAdmin->value;

    $request = new \ElevenLabs\Types\CreateTeamInviteRequest([
      'email' => 'sam@example.com',
      'role' => $createTeamInviteRequestRole
    ]);
    $sdk->reception->workspaces->team->invite(
      request: $request,
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/team/invites$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testResendInviteSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "members": [
              {
                  "user_id": "test-value",
                  "email": "test-value",
                  "first_name": "test-value",
                  "is_owner": true,
                  "is_admin": true,
                  "picture_url": "test-value",
                  "is_suspended": true
              }
          ],
          "invites": [
              {
                  "email": "test-value",
                  "seat_type": "workspace_admin",
                  "inviting_user_email": "test-value",
                  "created_at_unix": 1
              }
          ],
          "max_team_members": 1,
          "seats_used": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerResendWorkspaceInvite(
      [
        'email' => 'email'
      ]
    );
    $sdk->reception->workspaces->team->resendInvite(
      request: $request,
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/team/invites/resend$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRevokeInviteSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "members": [
              {
                  "user_id": "test-value",
                  "email": "test-value",
                  "first_name": "test-value",
                  "is_owner": true,
                  "is_admin": true,
                  "picture_url": "test-value",
                  "is_suspended": true
              }
          ],
          "invites": [
              {
                  "email": "test-value",
                  "seat_type": "workspace_admin",
                  "inviting_user_email": "test-value",
                  "created_at_unix": 1
              }
          ],
          "max_team_members": 1,
          "seats_used": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerRevokeWorkspaceInvite(
      [
        'email' => 'email'
      ]
    );
    $sdk->reception->workspaces->team->revokeInvite(
      request: $request,
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/team/invites/revoke$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRemoveMemberSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "members": [
              {
                  "user_id": "test-value",
                  "email": "test-value",
                  "first_name": "test-value",
                  "is_owner": true,
                  "is_admin": true,
                  "picture_url": "test-value",
                  "is_suspended": true
              }
          ],
          "invites": [
              {
                  "email": "test-value",
                  "seat_type": "workspace_admin",
                  "inviting_user_email": "test-value",
                  "created_at_unix": 1
              }
          ],
          "max_team_members": 1,
          "seats_used": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->workspaces->team->removeMember(
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93',
      userId: 'user_id'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/team/members/[^/]+$#',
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
