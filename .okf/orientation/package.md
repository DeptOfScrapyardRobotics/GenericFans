---
type: Module
title: Package (0.7)
description: dept-of-scrapyard-robotics/generic-fans Composer identity, namespace, and discovery.
resource: composer.json
tags: [orientation, package, 0.7, generic-fans]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T20:54:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: composer
    resource: composer.json
    title: Package composer.json
  - id: provider
    resource: src/GenericFansServiceProvider.php
    title: GenericFansServiceProvider
  - id: gitattributes
    resource: .gitattributes
    title: Dist export-ignore
---

# Identity

| Field | Value |
|-------|-------|
| Composer | `dept-of-scrapyard-robotics/generic-fans` **0.7.0** |
| PHP | `^8.4\|^8.5\|^8.6` |
| Namespace | `DeptOfScrapyardRobotics\Actuators\GenericFans\` → `src/` |
| Provider | `DeptOfScrapyardRobotics\Actuators\GenericFans\GenericFansServiceProvider` (package root, not `Providers/`) |
| Catalog slugs | `generic-digital-fan`, `generic-controllable-fan`, `generic-tachometer` |

# Requires

| Package | Constraint |
|---------|------------|
| `fabricate/nuts-and-bolts` | `^0.7.0` |
| `gpio/circuits` | `^0.7.0` |
| `gpio/contracts` | `^0.7.0` |
| `gpio/digital` | `^0.7.0` |
| `gpio/pwm` | `^0.7.0` |
| `waveforms/contracts` | `^0.7.0` |

# Discovery

`extra.scrapyard-io.providers` lists `GenericFansServiceProvider`. That provider registers the three catalog ICs and wires `generic-fans:make-profile` into `circuit:make-profile`.[^provider]

# Dist

`.okf/` is `export-ignore` — Composer dist tarballs omit it.[^gitattributes]

# Related

* [Circuits integration](../core/circuits.md)

[^composer]: Package composer.json
[^provider]: GenericFansServiceProvider
[^gitattributes]: Dist export-ignore
