<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use Fabricate\Contracts\Actuation\ActuatorException;

class GenericFanException extends ActuatorException
{
    public static function invalidSpeed(int $value): static
    {
        return new static("Fan speed must be 0-100, got [{$value}].");
    }

    public static function invalidFrequency(int $value): static
    {
        return new static("Fan frequency must be positive, got [{$value}].");
    }

    public static function invalidPeriod(int $value): static
    {
        return new static("PWM period must be positive, got [{$value}].");
    }

    public static function invalidSampleWindow(int $value): static
    {
        return new static("Tachometer sample window must be positive, got [{$value}].");
    }

    public static function invalidPulsesPerRevolution(int $value): static
    {
        return new static("Pulses per revolution must be positive, got [{$value}].");
    }

    public static function digitalFrequencyUnsupported(): static
    {
        return new static('Carrier frequency is unavailable for a binary digital fan.');
    }

    public static function transportMissingProtocol(): static
    {
        return new static('Generic fans require a GPIO or PWM capable connection.');
    }
}
