<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Token de acceso de la plataforma de seguridad de SUNAT.
 */
final class ApiToken implements ModelInterface
{
    private ?string $accessToken = null;
    private ?string $tokenType = null;
    private ?int $expiresIn = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->accessToken = Values::string($data, 'access_token');
        $model->tokenType = Values::string($data, 'token_type');
        $model->expiresIn = Values::int($data, 'expires_in');

        return $model;
    }

    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    public function setAccessToken(string $accessToken): static
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    public function getTokenType(): ?string
    {
        return $this->tokenType;
    }

    public function setTokenType(string $tokenType): static
    {
        $this->tokenType = $tokenType;

        return $this;
    }

    /**
     * Vigencia del token en segundos.
     */
    public function getExpiresIn(): ?int
    {
        return $this->expiresIn;
    }

    public function setExpiresIn(int $expiresIn): static
    {
        $this->expiresIn = $expiresIn;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'access_token' => $this->accessToken,
            'token_type' => $this->tokenType,
            'expires_in' => $this->expiresIn,
        ]);
    }
}
