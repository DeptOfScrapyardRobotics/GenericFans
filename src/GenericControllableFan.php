<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use GeneralPurposeIO\Contracts\Circuits\Attributes\IntegratedCircuit;
use GeneralPurposeIO\PWM\PWM;
use GeneralPurposeIO\PWM\PWMChannel;

#[IntegratedCircuit('PWM')]
class GenericControllableFan extends GenericFan
{
    protected int $speed_percent = 0;

    protected int $last_speed_percent = 100;

    public function __construct(protected GenericFanCarrierTransport $transport)
    {
        if ($this->transport->active_transport !== 'pwm') {
            throw GenericFanException::transportMissingProtocol();
        }
    }

    public static function fromPWMChannel(PWMChannel $pwm): static
    {
        return new static(new GenericFanCarrierTransport(pwm: $pwm));
    }

    public static function pwm(
        string|int $device,
        int $channel,
        ?string $adapter = null,
    ): static {
        $pwm = PWM::adapter($adapter)->device($device)->bus()->channel($channel);

        return static::fromPWMChannel($pwm);
    }

    public function on(): void
    {
        $this->speed($this->last_speed_percent > 0 ? $this->last_speed_percent : 100);
    }

    public function off(): void
    {
        if ($this->speed_percent > 0) {
            $this->last_speed_percent = $this->speed_percent;
        }
        $this->speed(0);
    }

    public function speed(?int $percent = null): int
    {
        if (is_null($percent)) {
            return $this->speed_percent;
        }
        if ($percent < 0 || $percent > 100) {
            throw GenericFanException::invalidSpeed($percent);
        }

        $period = $this->transport->period();
        if ($period <= 0) {
            throw GenericFanException::invalidPeriod($period);
        }
        $this->transport->dutyCycle((int) round($period * ($percent / 100)));
        $this->transport->enable($percent > 0);
        $this->speed_percent = $percent;
        if ($percent > 0) {
            $this->last_speed_percent = $percent;
        }

        return $percent;
    }

    public function frequency(?int $hz = null): int
    {
        if (is_null($hz)) {
            $period = $this->transport->period();
            if ($period <= 0) {
                throw GenericFanException::invalidPeriod($period);
            }

            return (int) round(1_000_000_000 / $period);
        }
        if ($hz <= 0) {
            throw GenericFanException::invalidFrequency($hz);
        }

        $period = (int) round(1_000_000_000 / $hz);
        $this->transport->enable(false);
        $this->transport->dutyCycle(0);
        $this->transport->period($period);
        if ($this->speed_percent > 0) {
            $this->transport->dutyCycle((int) round($period * ($this->speed_percent / 100)));
            $this->transport->enable(true);
        }

        return $hz;
    }

    public function channel(): PWMChannel
    {
        return $this->transport->channel();
    }

    public function close(): void
    {
        $this->off();
        $this->transport->close();
    }
}
