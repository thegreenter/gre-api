<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Modelo de la API de SUNAT que se puede crear desde y convertir a JSON.
 */
interface ModelInterface extends \JsonSerializable
{
    /**
     * Crea el modelo desde un JSON decodificado como array asociativo.
     *
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): static;

    /**
     * Devuelve los valores definidos, con los nombres de campo de la API.
     *
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array;
}
