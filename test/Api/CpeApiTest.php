<?php

namespace Greenter\Sunat\GRE\Test\Api;

use Greenter\Sunat\GRE\Api\CpeApi;
use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeDocumentArchivo;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;
use Greenter\Sunat\GRE\Model\CpeError;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;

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

    public function testEnviarCpe()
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

    public function testEnviarCpeUsesCpeHostByDefault()
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['numTicket' => 'ticket-1']),
        ]);
        $api = new CpeApi($client);

        $api->enviarCpe('20000000001-09-T001-1', $this->createDocument());

        $this->assertSame('api-cpe.sunat.gob.pe', $this->lastRequest()->getUri()->getHost());
    }

    public function testEnviarCpeDeserializesValidationErrors()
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
            $this->assertSame('Archivo invalido', $error->getErrors()[0]->getMsg());
        }
    }

    public function testConsultarEnvio()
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

    public function testConsultarEnvioDeserializesServerErrors()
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

    public function testConsultarEnvioAsync()
    {
        $client = $this->createClient([
            $this->jsonResponse(200, ['codRespuesta' => '98']),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $result = $api->consultarEnvioAsync('ticket-1')->wait();

        $this->assertSame('98', $result->getCodRespuesta());
    }

    public function testConsultarEnvioAsyncWrapsConnectionErrors()
    {
        $client = $this->createClient([
            new ConnectException('Connection refused', new Request('GET', 'https://api-cpe.sunat.gob.pe')),
        ]);
        $api = new CpeApi($client, $this->createConfig());

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Connection refused');
        $api->consultarEnvioAsync('ticket-1')->wait();
    }
}
