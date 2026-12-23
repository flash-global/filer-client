<?php

use Fei\Service\Filer\Client\Builder\OperatorBuilder;

/**
 * Concrete stand-in for the abstract OperatorBuilder: PHPUnit 12 no longer doubles abstract classes.
 */
class ConcreteOperatorBuilder extends OperatorBuilder
{
    /**
     * {@inheritdoc}
     */
    public function build($value, $operator = null)
    {
    }
}
