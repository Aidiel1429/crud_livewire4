<?php

use Livewire\Component;

new class extends Component
{
    public $nama = "Aidi Lazuardi";

    public function index() {
        return $this->nama;
    }
};
?>

<div>
    nama saya adalah: {{ $nama }}
</div>