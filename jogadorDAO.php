<?php

require_once ("model/Jogador.php");
require_once ("/util/Conexao.php");

class JogadorDAO {

    public function inserir($jogador) {

        $conexao = Conexao::conectar();

        $sql = "INSERT INTO jogadores
        (nome, idade, nacionalidade, time, posicao)
        VALUES (?, ?, ?, ?, ?)";

        $comando = $conexao->prepare($sql);

        $comando->execute([
            $jogador->nome,
            $jogador->idade,
            $jogador->nacionalidade,
            $jogador->time,
            $jogador->posicao
        ]);
    }

    public function listar() {

        $conexao = Conexao::conectar();

        $sql = "SELECT * FROM jogadores";

        $comando = $conexao->query($sql);

        return $comando->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {

        $conexao = Conexao::conectar();

        $sql = "SELECT * FROM jogadores WHERE id = ?";

        $comando = $conexao->prepare($sql);
        $comando->execute([$id]);

        return $comando->fetch(PDO::FETCH_ASSOC);
    }

    public function excluir($id) {

        $conexao = Conexao::conectar();

        $sql = "DELETE FROM jogadores WHERE id = ?";

        $comando = $conexao->prepare($sql);
        $comando->execute([$id]);
    }
}
