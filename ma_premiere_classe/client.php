<?php
    class Client {
        private $nomComplet;

        public function __construct(string $nomComplet)
        {
            $this->nomComplet = $nomComplet;
        }

        public function nomComplet(): string
        {
            return $this->nomComplet;
        }
    }
?>