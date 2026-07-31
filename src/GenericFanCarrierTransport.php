<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use GeneralPurposeIO\Digital\DigitalOutputPin;
use GeneralPurposeIO\PWM\PWMChannel;

class GenericFanCarrierTransport
{
    public readonly string $active_transport;

    /**
     * @throws GenericFanException
     */
    public function __construct(
        protected ?DigitalOutputPin $digital = null,
        protected ?PWMChannel $pwm = null,
    ) {
        $this->active_transport = $this->detectTransport();
    }

    public function high(): void
    {
        $this->assertDigital();
        $this->digital->high();
    }

    public function low(): void
    {
        $this->assertDigital();
        $this->digital->low();
    }

    public function output(): DigitalOutputPin
    {
        $this->assertDigital();

        return $this->digital;
    }

    public function period(?int $nanoseconds = null): int
    {
        $this->assertPwm();

        return is_null($nanoseconds)
            ? $this->pwm->getPeriod()
            : $this->pwm->setPeriod($nanoseconds);
    }

    public function dutyCycle(?int $nanoseconds = null): int
    {
        $this->assertPwm();

        return is_null($nanoseconds)
            ? $this->pwm->getDutyCycle()
            : $this->pwm->setDutyCycle($nanoseconds);
    }

    public function enable(bool $enabled = true): bool
    {
        $this->assertPwm();

        return $this->pwm->setEnable($enabled);
    }

    public function enabled(): bool
    {
        $this->assertPwm();

        return $this->pwm->getEnable();
    }

    public function channel(): PWMChannel
    {
        $this->assertPwm();

        return $this->pwm;
    }

    public function close(): void
    {
        $this->digital?->close();
        $this->pwm?->close();
    }

    /**
     * @throws GenericFanException
     */
    protected function detectTransport(): string
    {
        if ((! is_null($this->digital)) && is_null($this->pwm)) {
            return 'gpio';
        }

        if ((! is_null($this->pwm)) && is_null($this->digital)) {
            return 'pwm';
        }

        throw GenericFanException::transportMissingProtocol();
    }

    /**
     * @throws GenericFanException
     */
    protected function assertDigital(): void
    {
        if ($this->active_transport !== 'gpio') {
            throw GenericFanException::transportMissingProtocol();
        }
    }

    /**
     * @throws GenericFanException
     */
    protected function assertPwm(): void
    {
        if ($this->active_transport !== 'pwm') {
            throw GenericFanException::transportMissingProtocol();
        }
    }
}
