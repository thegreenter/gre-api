<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeResponse;
use Greenter\Sunat\GRE\Model\StatusResponse;

interface CpeApiInterface
{
    /**
     * Permite realizar el envio del comprobante.
     *
     * @param string $filename Nombre del archivo sin extensión: {RUC}-{tipo}-{serie}-{numero}
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function enviarCpe(string $filename, CpeDocument $cpeDocument): CpeResponse;

    /**
     * Permite realizar la consulta del envío realizado.
     *
     * @param string $ticket Número de ticket (UUID) generado por el envío
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function consultarEnvio(string $ticket): StatusResponse;
}
