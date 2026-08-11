---
okf_version: "0.2"
---

# dept-of-scrapyard-robotics/generic-fans Knowledge Bundle

Package knowledge for `dept-of-scrapyard-robotics/generic-fans` (digital/PWM fans + tachometer, v0.7.x).
Read this index first; open only the concepts needed for the task.

**Trust rule:** Prefer `status: stable`. Treat `deprecated` as historical only. New agent-written concepts stay `status: draft` until a human verifies them.
**Placement:** Package-root `.okf/` only — never under `src/`.
**Links:** Concept cross-links use paths relative to each file.
**Scope:** This package’s IC surface, Circuits catalog registration, and make-profile. Registry semantics live in `scrapyard-io/gpio-framework`. Fan contract lives in `scrapyard-io/waveforms`.
**Dist note:** `.okf/` is `export-ignore` in `.gitattributes`.

# Orientation

* [Package (0.7)](orientation/package.md) - Composer identity, namespace, provider, dependencies.

# Core

* [Circuits integration](core/circuits.md) - Catalog slugs, make-profile, Fan vs tach IC roles.

# Log

* [Directory update log](log.md)
