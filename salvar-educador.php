<?php 
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $nome = $_POST["nome"];
            $criancas_responsavel = $_POST["criancas_responsavel"];
            $turma = $_POST["turma"];

            $sql = "INSERT INTO educadores (nome, criancas_responsavel, turma) VALUES ('{$nome}', '{$criancas_responsavel}', '{$turma}')";

            if ($conn->query($sql) === TRUE) {
                echo "Novo usuário cadastrado com sucesso!";
            } else {
                echo "Erro: " . $sql . "<br>" . $conn->error;
            }
            break;
            case 'editar':
                $id = $_POST["id"];
                $nome = $_POST["nome"];
                $criancas_responsavel = $_POST["criancas_responsavel"];
                $turma = $_POST["turma"];
        
                $sql = "UPDATE educadores SET nome = ?, criancas_responsavel = ?, turma = ?, WHERE id = ?";
                $stmt = $conn->prepare($sql);
        
                if ($stmt === false) {
                    die("Erro na preparação da declaração: " . $conn->error);
                }
        
                $stmt->bind_param("ssssi", $nome, $criancas_responsavel, $turma, $id);
        
                if ($stmt->execute()) {
                    echo "Registro atualizado com sucesso.";
                } else {
                    echo "Erro ao atualizar o registro: " . $stmt->error;
                }
        
                $stmt->close();
                break;
            case 'excluir':
                   
                $sql = "DELETE FROM educadores WHERE id=".$_REQUEST["id"];

                $res = $conn->query($sql);

                if($res==true){
                    print "<script>alert('Excluido com sucesso');</script>";
                    print "<script>location.href='?page=listar-educador';</script>";
                }else{
                    print "<script>alert('Não foi possivel excluir');</script>";    
                    print "<script>location.href='?page=listar-educador';</script>";
                }

                break;    
        default:
            echo "Ação não reconhecida.";
            break;
    
    }