<?php

class Conexao {

    public static function conectar() {

        $conexao = new PDO(
            "mysql:host=localhost;dbname=projeto_jogador;charset=utf8",
            "root",
            "bancodedados"
        );

        return $conexao;
    }
}