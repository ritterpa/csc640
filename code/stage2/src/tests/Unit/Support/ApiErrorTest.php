<?php

namespace Tests\Unit\Support;

use App\Exceptions\ApiException;
use App\Support\ApiError;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

/**
 * Every error under /api must use Stage 1's envelope,
 * {"error": {"code", "message"}}, never Laravel's HTML pages or its own JSON
 * format. ApiError and ApiException produce it; response() and config()
 * need the app, so these tests boot it (no database).
 */
class ApiErrorTest extends TestCase
{
    public function test_an_authentication_failure_is_a_401_with_a_bearer_challenge(): void
    {
        $response = ApiError::fromThrowable(new AuthenticationException());

        $this->assertEnvelope($response, 401, 'UNAUTHORIZED', 'A valid bearer token is required.');
        $this->assertSame('Bearer', $response->headers->get('WWW-Authenticate'));
    }

    public function test_a_wrong_method_is_a_405_that_keeps_only_the_allow_header(): void
    {
        $response = ApiError::fromThrowable(new MethodNotAllowedHttpException(['GET', 'POST']));

        $this->assertEnvelope($response, 405, 'METHOD_NOT_ALLOWED', 'This method is not allowed on this path.');
        $this->assertSame('GET, POST', $response->headers->get('Allow'));
    }

    public function test_an_unknown_path_is_a_404(): void
    {
        $this->assertEnvelope(
            ApiError::fromThrowable(new NotFoundHttpException()),
            404, 'NOT_FOUND', 'No API endpoint matches this path.'
        );
    }

    public function test_another_http_error_keeps_its_status(): void
    {
        $this->assertEnvelope(ApiError::fromThrowable(new HttpException(429, 'Slow down.')), 429, 'HTTP_429', 'Slow down.');
        $this->assertEnvelope(ApiError::fromThrowable(new HttpException(503)), 503, 'HTTP_503', 'The request failed.');
    }

    public function test_an_unexpected_error_hides_its_message_unless_debugging(): void
    {
        config(['app.debug' => false]);
        $this->assertEnvelope(
            ApiError::fromThrowable(new RuntimeException('SQLSTATE secret detail')),
            500, 'INTERNAL_ERROR', 'An unexpected error occurred.'
        );

        config(['app.debug' => true]);
        $this->assertEnvelope(
            ApiError::fromThrowable(new RuntimeException('SQLSTATE secret detail')),
            500, 'INTERNAL_ERROR', 'SQLSTATE secret detail'
        );
    }

    public function test_messages_keep_slashes_unescaped(): void
    {
        $response = ApiError::response(400, 'BAD_REQUEST', 'Use /api/v1/runs.');

        $this->assertStringContainsString('Use /api/v1/runs.', $response->getContent());
    }

    public function test_api_exception_factories(): void
    {
        $cases = [
            [ApiException::badRequest('x'), 400, 'BAD_REQUEST'],
            [ApiException::unauthorized('x'), 401, 'UNAUTHORIZED'],
            [ApiException::forbidden('x'), 403, 'FORBIDDEN'],
            [ApiException::notFound('x'), 404, 'NOT_FOUND'],
        ];
        foreach ($cases as [$e, $status, $code]) {
            $this->assertSame($status, $e->status);
            $this->assertSame($code, $e->errorCode);
        }
        $this->assertSame(['WWW-Authenticate' => 'Bearer'], ApiException::unauthorized('x')->headers);
        $this->assertSame([], ApiException::badRequest('x')->headers);
    }

    public function test_api_exception_renders_the_envelope(): void
    {
        $response = ApiException::notFound('Run not found.')->render();

        $this->assertEnvelope($response, 404, 'NOT_FOUND', 'Run not found.');
    }

    private function assertEnvelope(JsonResponse $response, int $status, string $code, string $message): void
    {
        $this->assertSame($status, $response->getStatusCode());
        $this->assertSame(['error' => ['code' => $code, 'message' => $message]], $response->getData(true));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }
}
