<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Model;

/**
 * Respuesta del envío de un comprobante.
 */
final class CpeResponse implements ModelInterface
{
    private ?string $numTicket = null;
    private ?\DateTimeImmutable $fecRecepcion = null;

    public static function fromArray(array $data): static
    {
        $model = new static();
        $model->numTicket = Values::string($data, 'numTicket');
        $model->fecRecepcion = Values::date($data, 'fecRecepcion');

        return $model;
    }

    /**
     * Número de ticket (UUID) para consultar el envío.
     */
    public function getNumTicket(): ?string
    {
        return $this->numTicket;
    }

    public function setNumTicket(string $numTicket): static
    {
        $this->numTicket = $numTicket;

        return $this;
    }

    public function getFecRecepcion(): ?\DateTimeImmutable
    {
        return $this->fecRecepcion;
    }

    public function setFecRecepcion(\DateTimeInterface $fecRecepcion): static
    {
        $this->fecRecepcion = \DateTimeImmutable::createFromInterface($fecRecepcion);

        return $this;
    }

    public function jsonSerialize(): array
    {
        return Values::withoutNulls([
            'numTicket' => $this->numTicket,
            'fecRecepcion' => $this->fecRecepcion?->format(\DateTimeInterface::ATOM),
        ]);
    }
}
