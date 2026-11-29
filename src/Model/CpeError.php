<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Error devuelto por la API (HTTP 500 o detalle de una validación).
 */
final class CpeError implements ModelInterface
{
    private ?string $cod = null;
    private ?string $msg = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->cod = Values::string($data, 'cod');
        $model->msg = Values::string($data, 'msg');

        return $model;
    }

    public function getCod(): ?string
    {
        return $this->cod;
    }

    public function setCod(string $cod): static
    {
        $this->cod = $cod;

        return $this;
    }

    public function getMsg(): ?string
    {
        return $this->msg;
    }

    public function setMsg(string $msg): static
    {
        $this->msg = $msg;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'cod' => $this->cod,
            'msg' => $this->msg,
        ]);
    }
}
