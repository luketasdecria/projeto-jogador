<?php

class Jogador {

    public $id;
    public $nome;
    public $idade;
    public $nacionalidade;
    public $time;
    public $posicao;

    public function __construct($nome, $idade, $nacionalidade, $time, $posicao, $id = null) {
        $this->id = $id;
        $this->nome = $nome;
        $this->idade = $idade;
        $this->nacionalidade = $nacionalidade;
        $this->time = $time;
        $this->posicao = $posicao;
    }
}