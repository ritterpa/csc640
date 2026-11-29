<?php

namespace Tests\Unit\Http;

use App\Exceptions\ApiException;
use App\Http\Middleware\RequireScope;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * RequireScope gives the 403 in Stage 1's order of checks (token 401, then
 * scope 403). Scopes are space-separated words, as in Stage 1's token
 * claims, so "readonly" must not count as "read".
 */
class RequireScopeTest extends TestCase
{
    public function test_a_granted_scope_passes_the_request_on(): void
    {
        $response = $this->handle('read write', 'write');

        $this->assertSame('passed', $response->getContent());
    }

    public function test_extra_spaces_between_scopes_are_ignored(): void
    {
        $this->assertSame('passed', $this->handle('  read    write ', 'write')->getContent());
    }

    public function test_a_missing_scope_is_a_403(): void
    {
        $e = $this->scopeError('read', 'write');

        $this->assertSame(403, $e->status);
        $this->assertSame('FORBIDDEN', $e->errorCode);
        $this->assertSame("This endpoint requires the 'write' scope.", $e->getMessage());
    }

    public function test_a_scope_must_match_a_whole_word(): void
    {
        $this->assertSame(403, $this->scopeError('readonly', 'read')->status);
    }

    public function test_no_user_is_a_403(): void
    {
        $this->assertSame(403, $this->scopeError(null, 'read')->status);
    }

    private function handle(?string $granted, string $required): Response
    {
        $request = Request::create('/api/v1/runs', 'POST');
        $request->setUserResolver(fn () => $granted === null ? null : new GenericUser(['id' => 'u', 'scope' => $granted]));

        return (new RequireScope())->handle($request, fn () => new Response('passed'), $required);
    }

    private function scopeError(?string $granted, string $required): ApiException
    {
        try {
            $this->handle($granted, $required);
        } catch (ApiException $e) {
            return $e;
        }
        $this->fail('Expected an ApiException.');
    }
}
