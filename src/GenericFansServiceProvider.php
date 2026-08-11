<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use DeptOfScrapyardRobotics\Actuators\GenericFans\Console\GenericFansMakeProfileCommand;
use DeptOfScrapyardRobotics\Actuators\GenericFans\Enums\GenericFansCatalogIc;
use DeptOfScrapyardRobotics\Actuators\GenericFans\Enums\GenericFansConsoleCommand;
use Fabricate\NutsAndBolts\ServiceProvider;
use GeneralPurposeIO\Core\MagicAliases\Circuit;

class GenericFansServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container->singleton(GenericFansMakeProfileCommand::class);
        $this->commands([
            GenericFansMakeProfileCommand::class,
        ]);
    }

    public function boot(): void
    {
        Circuit::addCircuit(GenericFansCatalogIc::GENERIC_DIGITAL_FAN->value, GenericDigitalFan::class);
        Circuit::addCircuit(GenericFansCatalogIc::GENERIC_CONTROLLABLE_FAN->value, GenericControllableFan::class);
        Circuit::addCircuit(GenericFansCatalogIc::GENERIC_TACHOMETER->value, GenericTachometer::class);

        $maker = GenericFansConsoleCommand::MAKE_PROFILE->value;
        foreach (GenericFansCatalogIc::cases() as $ic) {
            Circuit::registerProfileCommand($ic->value, $maker);
        }
    }
}
