<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Archivo ZIP del comprobante.
 */
final class CpeDocumentArchivo implements ModelInterface
{
    private ?string $nomArchivo = null;
    private ?string $arcGreZip = null;
    private ?string $hashZip = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->nomArchivo = Values::string($data, 'nomArchivo');
        $model->arcGreZip = Values::string($data, 'arcGreZip');
        $model->hashZip = Values::string($data, 'hashZip');

        return $model;
    }

    /**
     * Nombre del archivo ZIP, por ejemplo 20000000001-09-T001-1.zip.
     */
    public function getNomArchivo(): ?string
    {
        return $this->nomArchivo;
    }

    public function setNomArchivo(string $nomArchivo): static
    {
        $this->nomArchivo = $nomArchivo;

        return $this;
    }

    /**
     * Contenido del archivo ZIP en base64.
     */
    public function getArcGreZip(): ?string
    {
        return $this->arcGreZip;
    }

    public function setArcGreZip(string $arcGreZip): static
    {
        $this->arcGreZip = $arcGreZip;

        return $this;
    }

    /**
     * Hash SHA-256 del archivo ZIP.
     */
    public function getHashZip(): ?string
    {
        return $this->hashZip;
    }

    public function setHashZip(string $hashZip): static
    {
        $this->hashZip = $hashZip;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'nomArchivo' => $this->nomArchivo,
            'arcGreZip' => $this->arcGreZip,
            'hashZip' => $this->hashZip,
        ]);
    }
}
