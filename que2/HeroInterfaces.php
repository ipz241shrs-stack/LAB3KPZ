<?php

interface Hero {
    public function getDescription(): string;
    public function getAttackPower(): int;
    public function getDefense(): int;
}