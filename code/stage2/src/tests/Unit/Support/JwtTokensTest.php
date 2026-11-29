<?php

namespace Tests\Unit\Support;

use App\Support\JwtTokens;
use Carbon\CarbonImmutable;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * JwtTokens must accept exactly the tokens Stage 1's src/Jwt.php accepts:
 * HS256 with sub, scope, iat and exp. The acceptance tests check a few bad
 * tokens over HTTP (E01-TI and others); these check each rule on its own.
 */
class JwtTokensTest extends TestCase
{
    private const SECRET = 'unit-test-secret-that-is-long-enough-for-hs256';

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_an_issued_token_is_accepted_with_its_user_and_scope(): void
    {
        $tokens = new JwtTokens(self::SECRET, 3600);

        $user = $tokens->userFromRequest($this->requestWith($tokens->issue('reader', 'read')));

        $this->assertNotNull($user);
        $this->assertSame('reader', $user->getAuthIdentifier());
        $this->assertSame('read', $user->scope);
    }

    public function test_a_token_lives_for_the_configured_ttl(): void
    {
        $tokens = new JwtTokens(self::SECRET, 900);

        $claims = JWT::decode($tokens->issue('writer', 'read write'), new Key(self::SECRET, 'HS256'));

        $this->assertSame(900, $claims->exp - $claims->iat);
        $this->assertSame(900, $tokens->ttl());
    }

    public function test_an_expired_token_is_rejected(): void
    {
        $tokens = new JwtTokens(self::SECRET, 3600);
        CarbonImmutable::setTestNow(CarbonImmutable::now()->subHours(2));
        $token = $tokens->issue('reader', 'read');
        CarbonImmutable::setTestNow();

        $this->assertNull($tokens->userFromRequest($this->requestWith($token)));
    }

    public function test_a_token_signed_with_another_secret_is_rejected(): void
    {
        $other = new JwtTokens('a-different-secret-that-is-also-long-enough', 3600);

        $this->assertNull((new JwtTokens(self::SECRET, 3600))->userFromRequest($this->requestWith($other->issue('reader', 'read'))));
    }

    public function test_an_unsigned_alg_none_token_is_rejected(): void
    {
        $b64 = fn (string $json) => rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $token = $b64('{"alg":"none","typ":"JWT"}') . '.'
            . $b64(json_encode(['sub' => 'reader', 'scope' => 'read write', 'iat' => time(), 'exp' => time() + 60])) . '.';

        $this->assertNull((new JwtTokens(self::SECRET, 3600))->userFromRequest($this->requestWith($token)));
    }

    public function test_a_token_missing_a_required_claim_is_rejected(): void
    {
        $tokens = new JwtTokens(self::SECRET, 3600);
        $noScope = JWT::encode(['sub' => 'reader', 'iat' => time(), 'exp' => time() + 60], self::SECRET, 'HS256');
        $noExp = JWT::encode(['sub' => 'reader', 'scope' => 'read', 'iat' => time()], self::SECRET, 'HS256');

        $this->assertNull($tokens->userFromRequest($this->requestWith($noScope)));
        $this->assertNull($tokens->userFromRequest($this->requestWith($noExp)));
    }

    public function test_a_request_without_a_bearer_token_has_no_user(): void
    {
        $tokens = new JwtTokens(self::SECRET, 3600);

        $this->assertNull($tokens->userFromRequest(Request::create('/api/v1/scripts')));
        $this->assertNull($tokens->userFromRequest($this->requestWith('')));
        $this->assertNull($tokens->userFromRequest($this->requestWith('not.a.jwt')));
    }

    public function test_a_missing_secret_is_a_server_error_not_a_rejected_token(): void
    {
        $tokens = new JwtTokens('', 3600);

        try {
            $tokens->issue('reader', 'read');
            $this->fail('issue() should need a secret.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('JWT_SECRET', $e->getMessage());
        }

        // Checking a token without a secret must also fail loudly (a 500), not return a 401.
        $this->expectException(RuntimeException::class);
        $tokens->userFromRequest($this->requestWith('any.token.value'));
    }

    private function requestWith(string $token): Request
    {
        return Request::create('/api/v1/scripts', 'GET', server: ['HTTP_AUTHORIZATION' => 'Bearer ' . $token]);
    }
}
