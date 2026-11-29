<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Error del proceso de un envío (codRespuesta 99).
 */
final class StatusResponseError implements ModelInterface
{
    private ?string $numError = null;
    private ?string $desError = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->numError = Values::string($data, 'numError');
        $model->desError = Values::string($data, 'desError');

        return $model;
    }

    public function getNumError(): ?string
    {
        return $this->numError;
    }

    public function setNumError(string $numError): static
    {
        $this->numError = $numError;

        return $this;
    }

    public function getDesError(): ?string
    {
        return $this->desError;
    }

    public function setDesError(string $desError): static
    {
        $this->desError = $desError;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'numError' => $this->numError,
            'desError' => $this->desError,
        ]);
    }
}
