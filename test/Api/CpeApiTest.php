<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Test\Api;

use Greenter\Sunat\GRE\Api\CpeApi;
use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeDocumentArchivo;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;
use Greenter\Sunat\GRE\Model\CpeError;
use Greenter\Sunat\GRE\Model\StatusResponse;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

class CpeApiTest extends ApiTestCase
{
    private function createConfig(): Configuration
    {
        return (new Configuration())
            ->setAccessToken('my-token')
            ->setHost('https://api-cpe.sunat.gob.pe/v1');
    }

    private function createDocument(): CpeDocument
    {
        return (new CpeDocument())
            ->setArchivo((new CpeDocumentArchivo())
                ->setNomArchivo('20000000001-09-T001-1.zip')
                ->setArcGreZip('UEsDBA==')
                ->setHashZip('abc123'));
    }

    public function testEnviarCpe(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['numTicket' => 'ticket-1', 'fecRecepcion' => '2026-01-15T10:20:30Z']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $result = $api->enviarCpe('20000000001-09-T001-1', $this->createDocument());

        $this->assertSame('ticket-1', $result->getNumTicket());

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            'https://api-cpe.sunat.gob.pe/v1/contribuyente/gem/comprobantes/20000000001-09-T001-1',
            (string) $request->getUri()
        );
        $this->assertSame('Bearer my-token', $request->getHeaderLine('Authorization'));
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertSame([
            'archivo' => [
                'nomArchivo' => '20000000001-09-T001-1.zip',
                'arcGreZip' => 'UEsDBA==',
                'hashZip' => 'abc123',
            ],
        ], json_decode((string) $request->getBody(), true));
    }

    public function testEnviarCpeUsesCpeHostByDefault(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['numTicket' => 'ticket-1']),
        ]);
        $api = new CpeApi($client);

        $api->enviarCpe('20000000001-09-T001-1', $this->createDocument());

        $this->assertSame('api-cpe.sunat.gob.pe', $this->lastRequest()->getUri()->getHost());
    }

    public function testEnviarCpeDeserializesValidationErrors(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(422, [
                'cod' => '422',
                'msg' => 'Unprocessable Entity',
                'errors' => [['cod' => '1001', 'msg' => 'Archivo invalido']],
            ]),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        try {
            $api->enviarCpe('20000000001-09-T001-1', $this->createDocument());
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame(422, $e->getCode());
            /** @var CpeErrorValidation $error */
            $error = $e->getResponseObject();
            $this->assertInstanceOf(CpeErrorValidation::class, $error);
            $this->assertSame('Unprocessable Entity', $error->getMsg());
            $errors = $error->getErrors() ?? [];
            $this->assertCount(1, $errors);
            $this->assertSame('Archivo invalido', $errors[0]->getMsg());
        }
    }

    public function testConsultarEnvio(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['codRespuesta' => '0', 'arcCdr' => 'UEsDBA==', 'indCdrGenerado' => '1']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $result = $api->consultarEnvio('ticket-1');

        $this->assertSame('0', $result->getCodRespuesta());
        $this->assertSame('UEsDBA==', $result->getArcCdr());
        $this->assertSame('1', $result->getIndCdrGenerado());

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            'https://api-cpe.sunat.gob.pe/v1/contribuyente/gem/comprobantes/envios/ticket-1',
            (string) $request->getUri()
        );
        $this->assertSame('Bearer my-token', $request->getHeaderLine('Authorization'));
    }

    public function testConsultarEnvioDeserializesServerErrors(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(500, ['cod' => '500', 'msg' => 'Error interno', 'exc' => 'NullPointer']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        try {
            $api->consultarEnvio('ticket-1');
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame(500, $e->getCode());
            $this->assertInstanceOf(CpeError::class, $e->getResponseObject());
            $this->assertSame('Error interno', $e->getResponseObject()->getMsg());
        }
    }

    public function testConsultarEnvioAsync(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['codRespuesta' => '98']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $result = $api->consultarEnvioAsync('ticket-1')->wait();

        $this->assertInstanceOf(StatusResponse::class, $result);
        $this->assertSame('98', $result->getCodRespuesta());
    }

    public function testConsultarEnvioAsyncWrapsConnectionErrors(): void
    {
        $client = $this->createClient([
            new ConnectException('Connection refused', new Request('GET', 'https://api-cpe.sunat.gob.pe')),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Connection refused');
        $api->consultarEnvioAsync('ticket-1')->wait();
    }

    public function testWrapsRequestErrorsWithoutResponse(): void
    {
        $client = $this->createClient([
            new RequestException('Unable to read the body', new Request('GET', 'https://api-cpe.sunat.gob.pe')),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        try {
            $api->consultarEnvio('ticket-1');
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertStringContainsString('Unable to read the body', $e->getMessage());
            $this->assertInstanceOf(RequestException::class, $e->getPrevious());
            $this->assertNull($e->getResponseHeaders());
            $this->assertNull($e->getResponseBody());
            $this->assertNull($e->getResponseObject());
        }
    }

    public function testConsultarEnvioAsyncWrapsRequestErrorsWithoutResponse(): void
    {
        $client = $this->createClient([
            new RequestException('Unable to read the body', new Request('GET', 'https://api-cpe.sunat.gob.pe')),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Unable to read the body');
        $api->consultarEnvioAsync('ticket-1')->wait();
    }

    public function testSendsDefaultHeaders(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['codRespuesta' => '0']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $api->consultarEnvio('ticket-1');

        $request = $this->lastRequest();
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));
        $this->assertSame('greenter/gre-api', $request->getHeaderLine('User-Agent'));
    }

    public function testInvalidJsonResponseThrowsApiException(): void
    {
        $client = $this->createClient([
            new Response(200, [], '<html>Service Unavailable</html>'),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        try {
            $api->consultarEnvio('ticket-1');
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame(200, $e->getCode());
            $this->assertStringContainsString('Invalid JSON', $e->getMessage());
            $this->assertSame('<html>Service Unavailable</html>', $e->getResponseBody());
        }
    }

    public function testConnectionErrorThrowsApiException(): void
    {
        $previous = new ConnectException('Connection refused', new Request('GET', 'https://api-cpe.sunat.gob.pe'));
        $api = new CpeApi($this->createClient([$previous]), $this->createConfig());

        try {
            $api->consultarEnvio('ticket-1');
            $this->fail('ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame($previous, $e->getPrevious());
            $this->assertNull($e->getResponseBody());
            $this->assertNull($e->getResponseHeaders());
        }
    }

    public function testEnviarCpeRequiresFilename(): void
    {
        $api = new CpeApi($this->createClient([]), $this->createConfig());

        $this->expectException(\InvalidArgumentException::class);
        $api->enviarCpe('', $this->createDocument());
    }

    public function testHostTrailingSlashIsIgnored(): void
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['codRespuesta' => '0']),
        ]);
        $api = new CpeApi($client, $this->createConfig()->setHost('https://api-cpe.sunat.gob.pe/v1/'));

        $api->consultarEnvio('ticket-1');

        $this->assertSame(
            'https://api-cpe.sunat.gob.pe/v1/contribuyente/gem/comprobantes/envios/ticket-1',
            (string) $this->lastRequest()->getUri()
        );
    }
}
