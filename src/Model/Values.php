<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Lectura de valores tipados desde un JSON decodificado.
 *
 * @internal
 */
final class Values
{
    /**
     * @param array<mixed> $data
     */
    public static function string(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * @param array<mixed> $data
     */
    public static function int(array $data, string $key): ?int
    {
        $value = $data[$key] ?? null;

        return is_numeric($value) ? (int) $value : null;
    }

    /**
     * @param array<mixed> $data
     */
    public static function date(array $data, string $key): ?\DateTimeImmutable
    {
        $value = self::string($data, $key);
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return new \DateTimeImmutable($value);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @param array<mixed> $data
     *
     * @return array<mixed>|null
     */
    public static function array(array $data, string $key): ?array
    {
        $value = $data[$key] ?? null;

        return is_array($value) ? $value : null;
    }

    /**
     * Quita los valores nulos para no enviarlos a la API.
     *
     * @param array<string, mixed> $values
     *
     * @return array<string, mixed>
     */
    public static function withoutNulls(array $values): array
    {
        return array_filter($values, static fn ($value) => $value !== null);
    }
}
