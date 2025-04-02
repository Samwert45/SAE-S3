<?php
namespace App\SAE3\Lib;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class Websocket implements MessageComponentInterface {
    protected $clients;
    protected $rooms = [];

    public function __construct() {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);

        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $conn, $msg) {
        $data = json_decode($msg, true);
        var_dump($data);
        if (isset($data['action'])) {
            switch ($data['action']) {
                case 'join':
                    $roomId = $data['room'];
                    if (!isset($this->rooms[$roomId])) {
                        $this->rooms[$roomId] = new \SplObjectStorage();
                    }
                    $this->rooms[$roomId]->attach($conn);
                    break;
                case 'leave':
                    $roomId = $data['room'];
                    if (isset($this->rooms[$roomId])) {
                        $this->rooms[$roomId]->detach($conn);
                        if ($this->rooms[$roomId]->count() === 0) {
                            unset($this->rooms[$roomId]);
                        }
                    }
                    break;
                case 'msg':
                    $roomId = $data['room'];
                    $msg = $data['msg'];
                    $rawData = array('msg' => $msg, 'room' => $roomId);
                    $data = json_encode($rawData);
                    if (isset($this->rooms[$roomId])) {
                        echo "existe";
                        foreach($this->rooms[$roomId] as $client){
                            $client->send($data);
                            echo "ENVOYER";
                        }
                    }
                    break;
                case 'announce':
                    $msg = $data['msg'];
                    foreach($this->clients as $client){
                        $client->send($msg);
                    }
            }
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);

        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";

        $conn->close();
    }
}