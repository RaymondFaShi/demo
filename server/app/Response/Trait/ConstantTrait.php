<?php
declare( strict_types = 1 );
namespace App\Response\Trait;

trait ConstantTrait {

    public function getCode(): string {
        return $this->name;
    }

    public function getMessage(): string {
        return $this->value;
    }
}