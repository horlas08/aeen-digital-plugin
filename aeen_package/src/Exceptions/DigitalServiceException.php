<?php

namespace AeenDigital\DigitalServices\Exceptions;

use Exception;

class DigitalServiceException extends Exception
{
    protected array $providerResponse = [];
    protected string $providerCode = '';

    /**
     * Create a new DigitalServiceException with provider-specific context.
     */
    public static function providerError(string $message, string $code = '', array $response = []): self
    {
        $exception = new self($message);
        $exception->providerCode = $code;
        $exception->providerResponse = $response;

        return $exception;
    }

    public function getProviderCode(): string
    {
        return $this->providerCode;
    }

    public function getProviderResponse(): array
    {
        return $this->providerResponse;
    }
}
