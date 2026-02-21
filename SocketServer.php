<?php
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

// Siguraduhing tama ang path sa vendor folder mo
require __DIR__ . '/vendor/autoload.php';

class SocialSocket implements MessageComponentInterface {
    protected $clients;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn) {
        // FIX: Intelephense 'attach' warning
        // Ito ay alternative para sa attach() na walang warning sa VS Code
        $this->clients[$conn] = true; 
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        foreach ($this->clients as $client) {
            // I-broadcast ang message sa lahat ng naka-konekta
            $client->send($msg);
        }
    }

    public function onClose(ConnectionInterface $conn) {
        // FIX: Intelephense 'detach' warning
        // Ito ay alternative para sa detach()
        unset($this->clients[$conn]);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $conn->close();
    }
}

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

// Socket running on Port 9000 base sa setup mo
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new SocialSocket()
        )
    ),
    9000
);

echo "DCSA Socket Server is now running on Port 9000...\n";
$server->run();