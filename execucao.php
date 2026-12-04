<?php

require_once "model/Jogador.php";
require_once "util/Conexao.php";
require_once "dao/JogadorDAO.php";

$dao = new JogadorDAO();

do {

    echo "\n===== CADASTRO DE JOGADORES =====\n";
    echo "1 - Cadastrar jogador\n";
    echo "2 - Listar jogadores\n";
    echo "3 - Buscar jogador por ID\n";
    echo "4 - Excluir jogador\n";
    echo "0 - Sair\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {

        case 1:

            $nome = readline("neymar jr: ");
            $idade = readline(" 34 anos: ");
            $nacionalidade = readline("brasileiro: ");
            $time = readline("santos : ");
            $posicao = readline("meia atacante: ");

            $jogador = new Jogador(
                $nome,
                $idade,
                $nacionalidade,
                $time,
                $posicao
            );

            $dao->inserir($jogador);

            echo "Jogador cadastrado com sucesso!\n";

            break;

        case 2:

            $jogadores = $dao->listar();

            foreach ($jogadores as $j) {

                echo "\nID: " . $j["id"];
                echo "\nNome: " . $j["nome"];
                echo "\nIdade: " . $j["idade"];
                echo "\nNacionalidade: " . $j["nacionalidade"];
                echo "\nTime: " . $j["time"];
                echo "\nPosição: " . $j["posicao"] . "\n";
            }

            break;

        case 3:

            $id = readline("Digite o ID: ");

            $jogador = $dao->buscarPorId($id);

            if ($jogador) {

                print_r($jogador);

            } else {

                echo "Jogador não encontrado!\n";
            }

            break;

        case 4:

            $id = readline("Digite o ID para excluir: ");

            $dao->excluir($id);

            echo "Operação de exclusão realizada!\n";

            break;

        case 0:

            echo "Programa encerrado!\n";

            break;

        default:

            echo "Opção inválida!\n";
    }

} while ($opcao != 0);

?>