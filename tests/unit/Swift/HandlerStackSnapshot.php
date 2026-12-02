<?php

use GuzzleHttp\HandlerStack;

/**
 * Comparable description of a Guzzle handler stack.
 *
 * Guzzle 8 removed HandlerStack::__toString(), which the policy tests used to
 * prove a caller's stack was left untouched. The private $handler and $stack
 * properties exist in both Guzzle 7 and 8, so one reflection-based snapshot
 * serves both. Object ids identify each middleware, so replacing one with an
 * equivalent closure still changes the snapshot.
 */
final class Swift_HandlerStackSnapshot
{
    public static function of(HandlerStack $stack): string
    {
        $reflection = new ReflectionClass(HandlerStack::class);
        $handler    = $reflection->getProperty('handler')->getValue($stack);
        $entries    = $reflection->getProperty('stack')->getValue($stack);

        $lines = ['handler#'.(\is_object($handler) ? \spl_object_id($handler) : \gettype($handler))];
        foreach ($entries as [$middleware, $name]) {
            $lines[] = $name.'#'.(\is_object($middleware) ? \spl_object_id($middleware) : \gettype($middleware));
        }

        return \implode("\n", $lines);
    }
}
