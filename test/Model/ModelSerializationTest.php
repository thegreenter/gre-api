<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Test\Model;

use Greenter\Sunat\GRE\Model\ApiToken;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeDocumentArchivo;
use Greenter\Sunat\GRE\Model\CpeError;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;
use Greenter\Sunat\GRE\Model\CpeResponse;
use Greenter\Sunat\GRE\Model\StatusResponse;
use PHPUnit\Framework\TestCase;

class ModelSerializationTest extends TestCase
{
    public function testSerializeCpeDocument(): void
    {
        $doc = (new CpeDocument())
            ->setArchivo((new CpeDocumentArchivo())
                ->setNomArchivo('20000000001-09-T001-1.zip')
                ->setArcGreZip('UEsDBA==')
                ->setHashZip('abc123'));

        $this->assertSame(
            '{"archivo":{"nomArchivo":"20000000001-09-T001-1.zip","arcGreZip":"UEsDBA==","hashZip":"abc123"}}',
            json_encode($doc)
        );
    }

    public function testSerializeOmitsUnsetFields(): void
    {
        $archivo = (new CpeDocumentArchivo())->setNomArchivo('file.zip');

        $this->assertSame(['nomArchivo' => 'file.zip'], $archivo->jsonSerialize());
    }

    public function testCpeDocumentRoundTrip(): void
    {
        $data = ['archivo' => ['nomArchivo' => 'file.zip', 'arcGreZip' => 'UEsDBA==', 'hashZip' => 'abc']];

        $this->assertSame($data, json_decode((string) json_encode(CpeDocument::fromArray($data)), true));
    }

    public function testApiTokenFromArray(): void
    {
        $token = ApiToken::fromArray(['access_token' => 'tok', 'token_type' => 'JWT', 'expires_in' => '3600']);

        $this->assertSame('tok', $token->getAccessToken());
        $this->assertSame('JWT', $token->getTokenType());
        $this->assertSame(3600, $token->getExpiresIn());
    }

    public function testCpeResponseFromArray(): void
    {
        $response = CpeResponse::fromArray(['numTicket' => 'abc-123', 'fecRecepcion' => '2026-01-15T10:20:30.123-05:00']);

        $this->assertSame('abc-123', $response->getNumTicket());
        $this->assertNotNull($response->getFecRecepcion());
        $this->assertSame('2026-01-15T10:20:30-05:00', $response->getFecRecepcion()->format(\DATE_ATOM));
    }

    public function testInvalidDateIsIgnored(): void
    {
        $this->assertNull(CpeResponse::fromArray(['fecRecepcion' => 'not a date'])->getFecRecepcion());
    }

    public function testStatusResponseFromArray(): void
    {
        $status = StatusResponse::fromArray([
            'codRespuesta' => 99,
            'error' => ['numError' => '2223', 'desError' => 'El documento ya fue informado'],
            'arcCdr' => 'UEsDBA==',
            'indCdrGenerado' => '1',
        ]);

        $this->assertSame(StatusResponse::COD_ERROR, $status->getCodRespuesta());
        $this->assertNotNull($status->getError());
        $this->assertSame('2223', $status->getError()->getNumError());
        $this->assertSame('El documento ya fue informado', $status->getError()->getDesError());
        $this->assertSame('UEsDBA==', $status->getArcCdr());
        $this->assertSame('1', $status->getIndCdrGenerado());
    }

    public function testStatusResponseWithoutError(): void
    {
        $status = StatusResponse::fromArray(['codRespuesta' => '0']);

        $this->assertSame(StatusResponse::COD_OK, $status->getCodRespuesta());
        $this->assertNull($status->getError());
        $this->assertNull($status->getArcCdr());
    }

    public function testCpeErrorValidationFromArray(): void
    {
        $error = CpeErrorValidation::fromArray([
            'cod' => '422',
            'msg' => 'Unprocessable Entity',
            'errors' => [['cod' => '1001', 'msg' => 'Archivo invalido'], 'ignored'],
        ]);

        $this->assertSame('Unprocessable Entity', $error->getMsg());
        $this->assertNotNull($error->getErrors());
        $this->assertCount(1, $error->getErrors());
        $this->assertInstanceOf(CpeError::class, $error->getErrors()[0]);
        $this->assertSame('Archivo invalido', $error->getErrors()[0]->getMsg());
    }
}
