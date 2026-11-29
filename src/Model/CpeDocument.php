<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Cuerpo del envío de un comprobante.
 */
final class CpeDocument implements ModelInterface
{
    private ?CpeDocumentArchivo $archivo = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $archivo = Values::array($data, 'archivo');
        $model->archivo = $archivo !== null ? CpeDocumentArchivo::fromArray($archivo) : null;

        return $model;
    }

    public function getArchivo(): ?CpeDocumentArchivo
    {
        return $this->archivo;
    }

    public function setArchivo(CpeDocumentArchivo $archivo): static
    {
        $this->archivo = $archivo;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'archivo' => $this->archivo,
        ]);
    }
}
