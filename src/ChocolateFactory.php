<?php

namespace ChocolateFactory;

use InvalidArgumentException;

class ChocolateFactory
{
    public function orderSnack(string $type): Snack
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();
        
        return $snack;
    }
    
    protected function createSnack(string $type): Snack
    {
        throw new InvalidArgumentException("Method createSnack must be implemented in child class");
    }
}