<?php

header('Content-Type: application/json');

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "av1bancoanna"; 

$resposta_json = [
    'status' => 'erro',
    'mensagem' => 'Ocorreu um erro.'
];

$conexao = new mysqli($servidor, $usuario, $senha, $banco);
if ($conexao->connect_error) {
    $resposta_json['mensagem'] = 'Falha na conexão: ' . $conexao->connect_error;
    echo json_encode($resposta_json);
    die();
}

$json_recebido = file_get_contents('php://input');
$dados = json_decode($json_recebido, true);

if ($dados) {
    $id_q = $dados['id_questao'];
    $texto_q = $dados['texto_questao'];
    $texto_r = $dados['texto_resposta'];
    
    $sql = "INSERT INTO `QuestoesDiscursivas` (id_questao, texto_questao, texto_resposta) 
            VALUES ('" . $id_q . "', '" . $texto_q . "', '" . $texto_r . "')";

    if ($conexao->query($sql) === TRUE) {
        $resposta_json['status'] = 'sucesso';
        $resposta_json['mensagem'] = 'Questão cadastrada!';
    } else {
        $resposta_json['mensagem'] = 'Erro ao salvar: ' . $conexao->error;
    }

} else {
    $resposta_json['mensagem'] = 'Erro.';
}

$conexao->close();

echo json_encode($resposta_json);

?>