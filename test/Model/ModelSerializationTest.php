<?php

namespace Greenter\Sunat\GRE\Test\Model;

use Greenter\Sunat\GRE\Model\ApiToken;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeDocumentArchivo;
use Greenter\Sunat\GRE\Model\CpeResponse;
use Greenter\Sunat\GRE\Model\StatusResponse;
use Greenter\Sunat\GRE\ObjectSerializer;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas offline de (de)serializacion de modelos.
 */
class ModelSerializationTest extends TestCase
{
    public function testSerializeCpeDocument()
    {
        $doc = (new CpeDocument())
            ->setArchivo((new CpeDocumentArchivo())
                ->setNomArchivo('20000000001-09-T001-1.zip')
                ->setArcGreZip('UEsDBA==')
                ->setHashZip('abc123')
            );

        $json = json_decode(json_encode(ObjectSerializer::sanitizeForSerialization($doc)), true);

        $this->assertSame([
            'archivo' => [
                'nomArchivo' => '20000000001-09-T001-1.zip',
                'arcGreZip' => 'UEsDBA==',
                'hashZip' => 'abc123',
            ],
        ], $json);
    }

    public function testDeserializeApiToken()
    {
        $data = json_decode('{"access_token":"tok","token_type":"JWT","expires_in":3600}');

        /** @var ApiToken $token */
        $token = ObjectSerializer::deserialize($data, ApiToken::class);

        $this->assertInstanceOf(ApiToken::class, $token);
        $this->assertSame('tok', $token->getAccessToken());
        $this->assertSame('JWT', $token->getTokenType());
        $this->assertSame(3600, $token->getExpiresIn());
    }

    public function testDeserializeCpeResponse()
    {
        $data = json_decode('{"numTicket":"abc-123","fecRecepcion":"2026-01-15T10:20:30Z"}');

        /** @var CpeResponse $response */
        $response = ObjectSerializer::deserialize($data, CpeResponse::class);

        $this->assertSame('abc-123', $response->getNumTicket());
        $this->assertInstanceOf(\DateTime::class, $response->getFecRecepcion());
        $this->assertSame('2026-01-15', $response->getFecRecepcion()->format('Y-m-d'));
    }

    public function testDeserializeStatusResponse()
    {
        $data = json_decode('{"codRespuesta":"0","arcCdr":"UEsDBA==","indCdrGenerado":"1"}');

        /** @var StatusResponse $status */
        $status = ObjectSerializer::deserialize($data, StatusResponse::class);

        $this->assertSame('0', $status->getCodRespuesta());
        $this->assertSame('UEsDBA==', $status->getArcCdr());
        $this->assertNull($status->getError());
    }
}
