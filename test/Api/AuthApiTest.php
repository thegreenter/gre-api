<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Test\Api;

use Greenter\Sunat\GRE\Api\AuthApi;
use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Model\ApiToken;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;

class AuthApiTest extends ApiTestCase
{
    public function testGetTokenSendsFormRequest(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['access_token' => 'tok', 'token_type' => 'JWT', 'expires_in' => 3600]),
        ]);
        $api = new AuthApi($client);

        $token = $api->getToken('password', 'https://api-cpe.sunat.gob.pe', 'my-client', 'my-secret', '20000000001MODDATOS', 'moddatos');

        $this->assertInstanceOf(ApiToken::class, $token);
        $this->assertSame('tok', $token->getAccessToken());
        $this->assertSame(3600, $token->getExpiresIn());

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            'https://api-seguridad.sunat.gob.pe/v1/clientessol/my-client/oauth2/token/',
            (string) $request->getUri()
        );
        $this->assertSame('application/x-www-form-urlencoded', $request->getHeaderLine('Content-Type'));
        $this->assertFalse($request->hasHeader('Authorization'));

        parse_str((string) $request->getBody(), $form);
        $this->assertSame([
            'grant_type' => 'password',
            'scope' => 'https://api-cpe.sunat.gob.pe',
            'client_id' => 'my-client',
            'client_secret' => 'my-secret',
            'username' => '20000000001MODDATOS',
            'password' => 'moddatos',
        ], $form);
    }

    public function testGetTokenRequiresParameters(): void
    {
        $api = new AuthApi($this->createClient([]));

        $this->expectException(\InvalidArgumentException::class);
        $api->getToken('password', 'scope', 'client', 'secret', 'user', '');
    }

    public function testGetTokenThrowsApiExceptionOnHttpError(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(400, ['error' => 'invalid_client']),
        ]);
        $api = new AuthApi($client);

        try {
            $api->getToken('password', 'scope', 'client', 'secret', 'user', 'pass');
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->getCode());
            $this->assertStringContainsString('invalid_client', (string) $e->getResponseBody());
            $this->assertNull($e->getResponseObject());
            $this->assertSame(['application/json'], $e->getResponseHeaders()['Content-Type'] ?? null);
            $this->assertInstanceOf(\GuzzleHttp\Exception\ClientException::class, $e->getPrevious());
        }
    }

    public function testGetTokenAsyncWrapsConnectionErrors(): void
    {
        $client = $this->createClient([
            new ConnectException('Connection refused', new Request('POST', 'https://api-seguridad.sunat.gob.pe')),
        ]);
        $api = new AuthApi($client);

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Connection refused');
        $api->getTokenAsync('password', 'scope', 'client', 'secret', 'user', 'pass')->wait();
    }
}
