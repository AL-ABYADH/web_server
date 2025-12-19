<?php

namespace PHPServer;

use Exception;

class Server
{
    protected $host = null;

    protected $port = null;

    protected $socket = null;

    public function __construct($host, $port)
    {
        $this->host = $host;
        $this->port = (int) $port;

        $this->createSocket();
        $this->setSocketOptions();
        $this->bind();
    }

    protected function setSocketOptions()
    {
        if (! @socket_set_option($this->socket, SOL_SOCKET, SO_REUSEADDR, 1)) {
            throw new Exception('Unable to set SO_REUSEADDR: '.socket_strerror(socket_last_error()));
        }
    }

    protected function createSocket()
    {
        $this->socket = socket_create(AF_INET, SOCK_STREAM, 0);

    }

    protected function bind()
    {
        if (! @socket_bind($this->socket, $this->host, $this->port)) {
            throw new Exception('Could not bind: '.$this->host.':'.$this->port.' - '.socket_strerror(socket_last_error()));
        }
    }

    public function listen($callback)
    {
        if (! @is_callable($callback)) {
            throw new Exception('The given argument should be callable.');
        }

        if (! @socket_listen($this->socket)) {
            throw new Exception('Unable to listen: '.socket_strerror(socket_last_error($this->socket)));
        }

        while (1) {

            if (! $client = @socket_accept($this->socket)) {
                continue;
            }

            $request = Request::withHeaderString(socket_read($client, 1024));

            $response = $callback($request);

            if (! $response || ! $response instanceof Response) {
                $response = Response::error(404);
            }

            $response = (string) $response;

            socket_write($client, $response, strlen($response));

            socket_close($client);
        }
    }
}
