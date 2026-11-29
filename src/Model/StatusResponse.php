<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Estado del envío de un comprobante.
 */
final class StatusResponse implements ModelInterface
{
    /** Proceso correcto. */
    public const COD_OK = '0';

    /** Envío en proceso. */
    public const COD_EN_PROCESO = '98';

    /** Proceso con errores. */
    public const COD_ERROR = '99';

    private ?string $codRespuesta = null;
    private ?StatusResponseError $error = null;
    private ?string $arcCdr = null;
    private ?string $indCdrGenerado = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->codRespuesta = Values::string($data, 'codRespuesta');
        $error = Values::array($data, 'error');
        $model->error = $error !== null ? StatusResponseError::fromArray($error) : null;
        $model->arcCdr = Values::string($data, 'arcCdr');
        $model->indCdrGenerado = Values::string($data, 'indCdrGenerado');

        return $model;
    }

    /**
     * 0: proceso correcto, 98: en proceso, 99: proceso con errores.
     */
    public function getCodRespuesta(): ?string
    {
        return $this->codRespuesta;
    }

    public function setCodRespuesta(string $codRespuesta): static
    {
        $this->codRespuesta = $codRespuesta;

        return $this;
    }

    public function getError(): ?StatusResponseError
    {
        return $this->error;
    }

    public function setError(StatusResponseError $error): static
    {
        $this->error = $error;

        return $this;
    }

    /**
     * CDR en base64 (archivo ZIP).
     */
    public function getArcCdr(): ?string
    {
        return $this->arcCdr;
    }

    public function setArcCdr(string $arcCdr): static
    {
        $this->arcCdr = $arcCdr;

        return $this;
    }

    /**
     * Indicador de CDR generado: "1" si se generó el CDR.
     */
    public function getIndCdrGenerado(): ?string
    {
        return $this->indCdrGenerado;
    }

    public function setIndCdrGenerado(string $indCdrGenerado): static
    {
        $this->indCdrGenerado = $indCdrGenerado;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'codRespuesta' => $this->codRespuesta,
            'error' => $this->error,
            'arcCdr' => $this->arcCdr,
            'indCdrGenerado' => $this->indCdrGenerado,
        ]);
    }
}
