<?php

use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ResponseException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Builds a Guzzle failure that carries a received response, on Guzzle 7 and 8.
 *
 * Guzzle 7 takes the response in RequestException's constructor. Guzzle 8 removed
 * that argument and carries the response only on the ResponseException subclass.
 */
final class Swift_GuzzleFailureFixture
{
    public static function withResponse(string $message, RequestInterface $request, ResponseInterface $response): RequestException
    {
        if (\class_exists(ResponseException::class)) {
            return new ResponseException($message, $request, $response);
        }

        return new RequestException($message, $request, $response);
    }
}
