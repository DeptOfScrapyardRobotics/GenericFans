<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans;

use Waveforms\Contracts\Actuation\Interfaces\Fan;

abstract class GenericFan implements Fan
{
    abstract public function on(): void;

    abstract public function off(): void;

    abstract public function speed(?int $percent = null): int;

    abstract public function frequency(?int $hz = null): int;
}
