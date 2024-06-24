<?php 
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $nome = $_POST["nome"];
            $data_nasc = $_POST["data_nasc"];
            $responsavel = $_POST["responsavel"];

            $sql = "INSERT INTO criancas (nome, data_nasc, responsavel) VALUES ('{$nome}', '{$data_nasc}', '{$responsavel}')";

            if ($conn->query($sql) === TRUE) {
                echo "Novo usuário cadastrado com sucesso!";
            } else {
                echo "Erro: " . $sql . "<br>" . $conn->error;
            }
            break;
            case 'editar':
                $id = $_POST["id"];
                $nome = $_POST["nome"];
                $data_nasc = $_POST["data_nasc"];
                $responsavel = $_POST["responsavel"];
        
                $sql = "UPDATE criancas SET nome = ?, data_nasc = ?, responsavel = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
        
                if ($stmt === false) {
                    die("Erro na preparação da declaração: " . $conn->error);
                }
        
                $stmt->bind_param("ssssi", $nome, $data_nasc, $responsavel, $id);
        
                if ($stmt->execute()) {
                    echo "Registro atualizado com sucesso.";
                } else {
                    echo "Erro ao atualizar o registro: " . $stmt->error;
                }
        
                $stmt->close();
                break;
            case 'excluir':
                   
                $sql = "DELETE FROM criancas WHERE id=".$_REQUEST["id"];

                $res = $conn->query($sql);

                if($res==true){
                    print "<script>alert('Excluido com sucesso');</script>";
                    print "<script>location.href='?page=listar-aluno';</script>";
                }else{
                    print "<script>alert('Não foi possivel excluir');</script>";    
                    print "<script>location.href='?page=listar-aluno';</script>";
                }

                break;    
        default:
            echo "Ação não reconhecida.";
            break;
    
    }