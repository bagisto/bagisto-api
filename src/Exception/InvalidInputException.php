<?php

namespace Webkul\BagistoApi\Exception;

use ApiPlatform\Metadata\Exception\HttpExceptionInterface;
use ApiPlatform\Metadata\Exception\ProblemExceptionInterface;
use GraphQL\Error\ClientAware;
use Symfony\Component\HttpFoundation\Response;

class InvalidInputException extends \Exception implements ClientAware, HttpExceptionInterface, ProblemExceptionInterface
{
    /**
     * The status.
     */
    private int $status = 400;

    /**
     * The headers.
     */
    private array $headers = [];

    /**
     * Create a new instance.
     */
    public function __construct(string $message = '', int $status = 400, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->status = $status;
    }

    /**
     * Whether client safe.
     */
    public function isClientSafe(): bool
    {
        return true;
    }

    /**
     * Get category.
     */
    public function getCategory(): string
    {
        return 'invalid_input';
    }

    /**
     * Get the HTTP status code.
     */
    public function getStatusCode(): int
    {
        return $this->status;
    }

    /**
     * Get the HTTP headers to send with the response.
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Get the problem type, derived from the status.
     */
    public function getType(): string
    {
        return '/errors/'.$this->status;
    }

    /**
     * Get the problem title, which is the reason phrase of the status.
     */
    public function getTitle(): ?string
    {
        return Response::$statusTexts[$this->status] ?? 'Bad Request';
    }

    /**
     * Get the problem status.
     */
    public function getStatus(): ?int
    {
        return $this->status;
    }

    /**
     * Get the problem detail, which is the exception message.
     */
    public function getDetail(): ?string
    {
        return $this->message;
    }

    /**
     * Get the problem instance, which this exception does not set.
     */
    public function getInstance(): ?string
    {
        return null;
    }
}
