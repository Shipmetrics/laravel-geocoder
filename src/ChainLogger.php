<?php namespace Geocoder\Laravel;

use Psr\Log\AbstractLogger;
use Psr\Log\LoggerInterface;

/**
 * Logger for the chain provider. The chain reports a failed provider with the
 * searched address or coordinates and the exception, whose message quotes the
 * request URL. Only the provider name and the exception class are passed on.
 */
class ChainLogger extends AbstractLogger
{
    private $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    // $message stays untyped to be compatible with psr/log 1, 2 and 3.
    public function log($level, $message, array $context = []) : void
    {
        $this->logger->log($level, "Geocoding provider failed.", [
            "providerName" => $context["providerName"] ?? null,
            "exception" => isset($context["exception"]) ? get_class($context["exception"]) : null,
        ]);
    }
}
