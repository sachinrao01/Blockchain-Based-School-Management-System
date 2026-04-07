<?php
class Blockchain {
    private $chain = [];

    public function __construct() {
        $file = __DIR__ . '/blockchain_log.json';
        if (file_exists($file)) {
            $this->chain = json_decode(file_get_contents($file), true);
            if (!is_array($this->chain)) $this->chain = [];
        } else {
            $this->chain = [];
        }
    }

    public function new_transaction($type, $user, $action) {
        $entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => $type,
            'user' => $user,
            'action' => $action
        ];
        $this->chain[] = $entry;
        return $entry;
    }

    public function new_block($nonce = 0) {
        $file = __DIR__ . '/blockchain_log.json';
        file_put_contents($file, json_encode($this->chain, JSON_PRETTY_PRINT));
        return ['saved' => true, 'count' => count($this->chain), 'nonce' => $nonce];
    }

    public function get_chain() {
        return $this->chain;
    }
}
?>