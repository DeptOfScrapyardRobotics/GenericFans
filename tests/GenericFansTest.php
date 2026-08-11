<?php

use DeptOfScrapyardRobotics\Actuators\GenericFans\Enums\GenericFansCatalogIc;
use DeptOfScrapyardRobotics\Actuators\GenericFans\GenericControllableFan;
use DeptOfScrapyardRobotics\Actuators\GenericFans\GenericDigitalFan;
use DeptOfScrapyardRobotics\Actuators\GenericFans\GenericFanCarrierTransport;
use DeptOfScrapyardRobotics\Actuators\GenericFans\GenericTachometer;
use DeptOfScrapyardRobotics\Actuators\GenericFans\GenericTachometerCarrierTransport;
use GeneralPurposeIO\Contracts\Circuits\Attributes\IntegratedCircuit;
use GeneralPurposeIO\Contracts\Digital\SignalEdge;
use GeneralPurposeIO\Contracts\PWM\PWMPolarity;
use GeneralPurposeIO\Digital\DigitalEdgeEvent;
use GeneralPurposeIO\Digital\DigitalInputPin;
use GeneralPurposeIO\Digital\DigitalOutputPin;
use GeneralPurposeIO\Digital\Drivers\DigitalIODriver;
use GeneralPurposeIO\PWM\Drivers\PWMDriver;
use GeneralPurposeIO\PWM\PWMChannel;

require_once dirname(__DIR__, 3).'/vendor/autoload.php';
spl_autoload_register(function (string $class): void {
    $prefix = 'DeptOfScrapyardRobotics\\Actuators\\GenericFans\\';
    if (str_starts_with($class, $prefix)) {
        require_once dirname(__DIR__).'/src/'.str_replace('\\', '/', substr($class, strlen($prefix))).'.php';
    }
});

final class FakeFanDigitalDriver extends DigitalIODriver
{
    public array $states = [];

    public array $events = [];

    public function read($pin): bool
    {
        return $this->states[$pin] ?? false;
    }

    public function write($pin, bool $state): bool
    {
        return $this->states[$pin] = $state;
    }

    public function listen(int $timeout, bool $rising_events, bool $falling_events, $pin): ?DigitalEdgeEvent
    {
        return array_shift($this->events);
    }

    public function close(): void {}
}

final class FakeFanPWMDriver extends PWMDriver
{
    public int $period = 20_000_000;

    public int $duty = 0;

    public bool $enabled = false;

    public function close(int $channel): void {}

    public function setDutyCycle(int $channel, int $value): int
    {
        return $this->duty = $value;
    }

    public function getDutyCycle(int $channel): int
    {
        return $this->duty;
    }

    public function setPeriod(int $channel, int $value): int
    {
        return $this->period = $value;
    }

    public function getPeriod(int $channel): int
    {
        return $this->period;
    }

    public function setEnable(int $channel, bool $value): bool
    {
        return $this->enabled = $value;
    }

    public function getEnable(int $channel): bool
    {
        return $this->enabled;
    }

    public function setPolarity(int $channel, PWMPolarity $value): PWMPolarity
    {
        return $value;
    }

    public function getPolarity(int $channel): PWMPolarity
    {
        return PWMPolarity::NORMAL;
    }
}

it('drives digital fan polarity', function () {
    $driver = new FakeFanDigitalDriver;
    $fan = GenericDigitalFan::fromDigitalOutput(new DigitalOutputPin(7, $driver), active_high: false);
    $fan->on();
    expect($driver->states[7])->toBeFalse();
    $fan->off();
    expect($driver->states[7])->toBeTrue()
        ->and(method_exists(GenericDigitalFan::class, 'gpio'))->toBeTrue()
        ->and(method_exists(GenericDigitalFan::class, 'digital'))->toBeTrue();
});

it('controls PWM speed frequency and resumes', function () {
    $driver = new FakeFanPWMDriver;
    $fan = GenericControllableFan::fromPWMChannel(new PWMChannel(0, $driver));
    $fan->speed(25);
    expect($driver->duty)->toBe(5_000_000)->and($driver->enabled)->toBeTrue();
    $fan->frequency(100);
    expect($driver->period)->toBe(10_000_000)->and($driver->duty)->toBe(2_500_000);
    $fan->off();
    $fan->on();
    expect($fan->speed())->toBe(25)
        ->and(method_exists(GenericControllableFan::class, 'pwm'))->toBeTrue();
});

it('samples rising tachometer pulses and validates calibration', function () {
    $driver = new FakeFanDigitalDriver;
    $driver->events = [
        new DigitalEdgeEvent(SignalEdge::RISING, hrtime(true)),
        new DigitalEdgeEvent(SignalEdge::FALLING, hrtime(true)),
        new DigitalEdgeEvent(SignalEdge::RISING, hrtime(true)),
    ];
    $tachometer = GenericTachometer::fromDigitalInput(new DigitalInputPin(8, $driver));

    expect($tachometer->rpm(sample_ms: 1, pulses_per_revolution: 2))->toBeGreaterThan(0)
        ->and(method_exists(GenericTachometer::class, 'gpio'))->toBeTrue();

    expect(fn () => $tachometer->rpm(sample_ms: 0))
        ->toThrow(\DeptOfScrapyardRobotics\Actuators\GenericFans\GenericFanException::class);
});

it('detects gpio and pwm fan carriers and rejects an empty carrier', function () {
    $digital = new FakeFanDigitalDriver;
    $pwm = new FakeFanPWMDriver;

    expect((new GenericFanCarrierTransport(digital: new DigitalOutputPin(1, $digital)))->active_transport)->toBe('gpio')
        ->and((new GenericFanCarrierTransport(pwm: new PWMChannel(0, $pwm)))->active_transport)->toBe('pwm')
        ->and((new GenericTachometerCarrierTransport(digital: new DigitalInputPin(2, $digital)))->active_transport)->toBe('gpio')
        ->and(fn () => new GenericFanCarrierTransport)
        ->toThrow(\DeptOfScrapyardRobotics\Actuators\GenericFans\GenericFanException::class);
});

it('declares IntegratedCircuit protocol attributes', function () {
    $digital = (new ReflectionClass(GenericDigitalFan::class))->getAttributes(IntegratedCircuit::class)[0]->newInstance();
    $pwm = (new ReflectionClass(GenericControllableFan::class))->getAttributes(IntegratedCircuit::class)[0]->newInstance();
    $tach = (new ReflectionClass(GenericTachometer::class))->getAttributes(IntegratedCircuit::class)[0]->newInstance();

    expect($digital->protocols)->toBe(['GPIO'])
        ->and($pwm->protocols)->toBe(['PWM'])
        ->and($tach->protocols)->toBe(['GPIO']);
});

it('declares provider discovery metadata', function () {
    $manifest = json_decode(file_get_contents(dirname(__DIR__).'/composer.json'), true, flags: JSON_THROW_ON_ERROR);
    $provider = file_get_contents(dirname(__DIR__).'/src/GenericFansServiceProvider.php');

    expect($manifest['extra']['scrapyard-io']['providers'])->toContain(
        'DeptOfScrapyardRobotics\\Actuators\\GenericFans\\GenericFansServiceProvider',
    )->and($manifest['version'])->toBe('0.7.0')
        ->and($provider)->toContain(
            'GenericFansCatalogIc::GENERIC_DIGITAL_FAN',
            'GenericFansCatalogIc::GENERIC_CONTROLLABLE_FAN',
            'GenericFansCatalogIc::GENERIC_TACHOMETER',
            'registerProfileCommand',
        )->and(GenericFansCatalogIc::slugs())->toBe([
            'generic-digital-fan',
            'generic-controllable-fan',
            'generic-tachometer',
        ]);
});
