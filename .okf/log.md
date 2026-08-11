# Directory Update Log

## 2026-08-11

* **Fix (draft)**: Composer `require` uses leaf components (`gpio/*`, `waveforms/contracts` or `tubes/contracts`, `fabricate/nuts-and-bolts`) — no `scrapyard-io/gpio-framework` / `scrapyard-io/waveforms` / `scrapyard-io/tubes` kitchen sinks. Amended [package](orientation/package.md).

* **Creation**: Initial `.okf` for `dept-of-scrapyard-robotics/generic-fans` 0.7 — package orientation, Circuits catalog (digital fan / controllable fan / tachometer), `generic-fans:make-profile`. Rewired from Fabricate 0.6 actuation/circuits deps to `scrapyard-io/gpio-framework` + `scrapyard-io/waveforms` ^0.7.0.
