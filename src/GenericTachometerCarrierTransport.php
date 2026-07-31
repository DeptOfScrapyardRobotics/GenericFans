<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use GeneralPurposeIO\Digital\DigitalEdgeEvent;
use GeneralPurposeIO\Digital\DigitalInputPin;

class GenericTachometerCarrierTransport
{
    public readonly string $active_transport;

    /**
     * @throws GenericFanException
     */
    public function __construct(
        protected ?DigitalInputPin $digital = null,
    ) {
        $this->active_transport = $this->detectTransport();
    }

    public function listen(
        bool $rising_events = true,
        bool $falling_events = false,
        int $timeout_ms = 5,
    ): ?DigitalEdgeEvent {
        return $this->digital->listen(
            rising_events: $rising_events,
            falling_events: $falling_events,
            timeout_ms: $timeout_ms,
        );
    }

    public function input(): DigitalInputPin
    {
        return $this->digital;
    }

    public function close(): void
    {
        $this->digital->close();
    }

    /**
     * @throws GenericFanException
     */
    protected function detectTransport(): string
    {
        if (! is_null($this->digital)) {
            return 'gpio';
        }

        throw GenericFanException::transportMissingProtocol();
    }
}
