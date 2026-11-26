<?php
declare(strict_types=1);
interface IOrderState {
    public function nombre(): string;
    public function siguiente(): ?IOrderState;
}
