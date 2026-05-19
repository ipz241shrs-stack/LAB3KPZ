<?php

abstract class LightNode {
    abstract public function renderInner(): string;
    abstract public function renderOuter(): string;
}