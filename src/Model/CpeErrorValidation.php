<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Error de validación devuelto por la API (HTTP 422).
 */
final class CpeErrorValidation implements ModelInterface
{
    private ?string $cod = null;
    private ?string $msg = null;

    /**
     * @var CpeError[]|null
     */
    private ?array $errors = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->cod = Values::string($data, 'cod');
        $model->msg = Values::string($data, 'msg');

        $errors = Values::array($data, 'errors');
        if ($errors !== null) {
            $model->errors = [];
            foreach ($errors as $error) {
                if (is_array($error)) {
                    $model->errors[] = CpeError::fromArray($error);
                }
            }
        }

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

    /**
     * @return CpeError[]|null
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * @param CpeError[] $errors
     */
    public function setErrors(array $errors): static
    {
        $this->errors = array_values($errors);

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'cod' => $this->cod,
            'msg' => $this->msg,
            'errors' => $this->errors,
        ]);
    }
}
