<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use Fabricate\NutsAndBolts\MagicAliases\Circuit;
use Fabricate\NutsAndBolts\ServiceProvider;

class GenericFansServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Circuit::addCircuit('generic-digital-fan', GenericDigitalFan::class);
        Circuit::addCircuit('generic-controllable-fan', GenericControllableFan::class);
        Circuit::addCircuit('generic-tachometer', GenericTachometer::class);
    }
}
