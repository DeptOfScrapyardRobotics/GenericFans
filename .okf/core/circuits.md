---
type: Module
title: Circuits integration
description: Catalog registration, generic-fans:make-profile, Fan contract, tachometer IC.
resource: src/GenericFansServiceProvider.php
tags: [circuits, catalog, profile, fan, workshop]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T20:54:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: provider
    resource: src/GenericFansServiceProvider.php
    title: GenericFansServiceProvider
  - id: catalog
    resource: src/Enums/GenericFansCatalogIc.php
    title: GenericFansCatalogIc
  - id: console-enum
    resource: src/Enums/GenericFansConsoleCommand.php
    title: GenericFansConsoleCommand
  - id: make-profile
    resource: src/Console/GenericFansMakeProfileCommand.php
    title: generic-fans:make-profile
---

# Role

This package owns generic fan / tachometer drivers and registers them with gpio-framework Circuits. Registry / fluent / profile semantics live in `scrapyard-io/gpio-framework`. The `Fan` contract lives in `scrapyard-io/waveforms`.

# Catalog

On `boot()`:[^provider]

```php
Circuit::addCircuit(GenericFansCatalogIc::GENERIC_DIGITAL_FAN->value, GenericDigitalFan::class);
Circuit::addCircuit(GenericFansCatalogIc::GENERIC_CONTROLLABLE_FAN->value, GenericControllableFan::class);
Circuit::addCircuit(GenericFansCatalogIc::GENERIC_TACHOMETER->value, GenericTachometer::class);

$maker = GenericFansConsoleCommand::MAKE_PROFILE->value; // 'generic-fans:make-profile'
foreach (GenericFansCatalogIc::cases() as $ic) {
    Circuit::registerProfileCommand($ic->value, $maker);
}
```

Slug enum cases:[^catalog][^console-enum]

| Case | Slug | Role |
|------|------|------|
| `GENERIC_DIGITAL_FAN` | `generic-digital-fan` | `Waveforms\Contracts\Actuation\Interfaces\Fan` over GPIO |
| `GENERIC_CONTROLLABLE_FAN` | `generic-controllable-fan` | `Fan` over PWM |
| `GENERIC_TACHOMETER` | `generic-tachometer` | `IntegratedCircuit` only (RPM via rising edges) |

# Profiles

```bash
workshop vendor:publish --tag=gpio-circuits-config
workshop circuit:make-profile
workshop generic-fans:make-profile
```

`generic-fans:make-profile` uses `ScaffoldsCircuitProfiles` + `CircuitAttributeInspector` — prompts from `#[IntegratedCircuit]`, writes `config/circuits.php` with `boot_now => true`.[^make-profile]

```php
use GeneralPurposeIO\Core\MagicAliases\Circuit;

/** @var \DeptOfScrapyardRobotics\Actuators\GenericFans\GenericDigitalFan $fan */
$fan = Circuit::profile('case_fan');
$fan->on();
```

# Related

* [Package (0.7)](../orientation/package.md)

[^provider]: GenericFansServiceProvider
[^catalog]: GenericFansCatalogIc
[^console-enum]: GenericFansConsoleCommand
[^make-profile]: generic-fans:make-profile
