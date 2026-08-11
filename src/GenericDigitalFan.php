<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use GeneralPurposeIO\Contracts\Circuits\Attributes\IntegratedCircuit;
use GeneralPurposeIO\Digital\DigitalIO;
use GeneralPurposeIO\Digital\DigitalOutputPin;

#[IntegratedCircuit('GPIO')]
class GenericDigitalFan extends GenericFan
{
    protected int $speed_percent = 0;

    public function __construct(
        protected GenericFanCarrierTransport $transport,
        protected bool $active_high = true,
    ) {
        if ($this->transport->active_transport !== 'gpio') {
            throw GenericFanException::transportMissingProtocol();
        }
    }

    public static function fromDigitalOutput(DigitalOutputPin $output, bool $active_high = true): static
    {
        return new static(new GenericFanCarrierTransport(digital: $output), $active_high);
    }

    public static function gpio(
        string|int $device,
        int $pin,
        ?string $adapter = null,
        bool $active_high = true,
    ): static {
        $output = DigitalIO::adapter($adapter)->device($device)->bus()->output($pin);

        return static::fromDigitalOutput($output, $active_high);
    }

    /**
     * @deprecated Use gpio() — kept as a thin alias for existing call sites.
     */
    public static function digital(
        string|int $device,
        int $pin,
        ?string $adapter = null,
        bool $active_high = true,
    ): static {
        return static::gpio($device, $pin, $adapter, $active_high);
    }

    public function on(): void
    {
        $this->active_high ? $this->transport->high() : $this->transport->low();
        $this->speed_percent = 100;
    }

    public function off(): void
    {
        $this->active_high ? $this->transport->low() : $this->transport->high();
        $this->speed_percent = 0;
    }

    public function speed(?int $percent = null): int
    {
        if (is_null($percent)) {
            return $this->speed_percent;
        }
        if ($percent < 0 || $percent > 100) {
            throw GenericFanException::invalidSpeed($percent);
        }
        $percent === 0 ? $this->off() : $this->on();

        return $this->speed_percent;
    }

    public function frequency(?int $hz = null): int
    {
        if (! is_null($hz)) {
            throw GenericFanException::digitalFrequencyUnsupported();
        }

        return 0;
    }

    public function output(): DigitalOutputPin
    {
        return $this->transport->output();
    }

    public function close(): void
    {
        $this->off();
        $this->transport->close();
    }
}
