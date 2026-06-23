<?php

function existeMail($connection,$email):bool{

    $sql = "SELECT email FROM usuario WHERE email = ?";
    $p = $connection->prepare($sql);
    $p->bind_param("s", $email);
    $p->execute();
    $result = $p->get_result(); 
    return $result->num_rows > 0;

}

function existeNombre($connection, $nickname):bool{

    $sql = "SELECT nickname FROM usuario WHERE nickname = ?";
    $p = $connection->prepare($sql);
    $p->bind_param("s", $nickname);
    $p->execute();
    $result = $p->get_result(); 
    return $result->num_rows > 0;

}

function insertarUsuario($connection, User $usuario) {
    $sql = "INSERT INTO `usuario` (nickname, email, pass) VALUES (?, ?, ?)";
    $stmt = $connection->prepare($sql); 
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $connection->error);
    }

    $nickname = $usuario->getNickname();
    $email = $usuario->getEmail();
    $pass = $usuario->getPassword();
    

    $stmt->bind_param("sss", $nickname, $email, $pass);

    if (!$stmt->execute()) {
        echo "Error al insertar el usuario: " . $stmt->error . "<br>";
    } else {
        echo "Usuario insertado correctamente.<br>";
        $id = $connection->insert_id;
        $usuario->setId($id);
    }

    $stmt->close();
    $connection->close();
}

function verificarPassEmail($connection, $email, $pass){
    $sql = "SELECT pass FROM usuario WHERE email = ?";
    $p = $connection->prepare($sql);
    $p->bind_param("s", $email);
    $p->execute();
    $result = $p->get_result();
    if ($result->num_rows > 0) {
        $passBD = $result->fetch_assoc();
        return password_verify($pass, $passBD["pass"]);
    } else {
        return false; 
    }
}
    function verificarPassName($connection, $nickname, $pass){
        $sql = "SELECT pass FROM usuario WHERE nickname = ?";
        $p = $connection->prepare($sql);
        $p->bind_param("s", $nickname);
        $p->execute();
        $result = $p->get_result();
        if ($result->num_rows > 0) { 
            $passBD = $result->fetch_assoc();
            return password_verify($pass, $passBD["pass"]);
        } else {
            return false; 
        }
    }
       
    function selectId($connection, $nickname):int{
        $sql = "SELECT id FROM usuario WHERE nickname = ?";
        $p = $connection->prepare($sql);
        $p->bind_param("s", $nickname);
        $p->execute();
        $result = $p->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id']; 
        } 
        return 0;
    }
?>