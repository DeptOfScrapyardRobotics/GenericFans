<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use GeneralPurposeIO\Contracts\Circuits\Attributes\IntegratedCircuit;
use GeneralPurposeIO\Contracts\Circuits\IntegratedCircuit as CircuitContract;
use GeneralPurposeIO\Contracts\Digital\LineBias;
use GeneralPurposeIO\Contracts\Digital\SignalEdge;
use GeneralPurposeIO\Digital\DigitalIO;
use GeneralPurposeIO\Digital\DigitalInputPin;

#[IntegratedCircuit('GPIO')]
class GenericTachometer implements CircuitContract
{
    public function __construct(protected GenericTachometerCarrierTransport $transport) {}

    public static function fromDigitalInput(DigitalInputPin $input): static
    {
        return new static(new GenericTachometerCarrierTransport(digital: $input));
    }

    public static function gpio(
        string|int $device,
        int $pin,
        ?string $adapter = null,
        LineBias $bias = LineBias::PULL_UP,
        int $timeout_ms = 5,
    ): static {
        $input = DigitalIO::adapter($adapter)
            ->device($device)
            ->bus()
            ->input($pin, rising_events: true, line_bias: $bias, timeout_ms: $timeout_ms);

        return static::fromDigitalInput($input);
    }

    public function rpm(int $sample_ms = 500, int $pulses_per_revolution = 2): float
    {
        if ($sample_ms <= 0) {
            throw GenericFanException::invalidSampleWindow($sample_ms);
        }
        if ($pulses_per_revolution <= 0) {
            throw GenericFanException::invalidPulsesPerRevolution($pulses_per_revolution);
        }

        $deadline = hrtime(true) + ($sample_ms * 1_000_000);
        $pulses = 0;
        while (hrtime(true) < $deadline) {
            $event = $this->transport->listen(rising_events: true, timeout_ms: min(5, $sample_ms));
            if (! is_null($event) && $event->edge === SignalEdge::RISING) {
                $pulses++;
            }
        }

        return ($pulses / $pulses_per_revolution) * (60_000.0 / $sample_ms);
    }

    public function input(): DigitalInputPin
    {
        return $this->transport->input();
    }

    public function close(): void
    {
        $this->transport->close();
    }
}
