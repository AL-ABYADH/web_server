<?php

namespace PHPServer;

class Request
{
    protected $method = null;

    protected $uri = null;

    protected $parameters = [];

    protected $headers = [];

    public function __construct($method, $uri, $headers = [])
    {
        $this->headers = $headers;
        $this->method = strtoupper($method);

        @[$this->uri, $params] = explode('?', $uri);

        if ($params) {
            parse_str($params, $this->parameters);
        }
    }

    public static function withHeaderString($header)
    {
        $lines = explode("\n", $header);

        [$method, $uri] = explode(' ', array_shift($lines));

        $headers = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if (strpos($line, ': ') !== false) {
                [$key, $value] = explode(': ', $line);
                $headers[$key] = $value;
            }
        }

        return new static($method, $uri, $headers);
    }

    public function method()
    {
        return $this->method;
    }

    public function uri()
    {
        return $this->uri;
    }

    public function header($key, $default = null)
    {
        if (! isset($this->headers[$key])) {
            return $default;
        }

        return $this->headers[$key];
    }

    public function param($key, $default = null)
    {
        if (! isset($this->parameters[$key])) {
            return $default;
        }

        return $this->parameters[$key];
    }
}
