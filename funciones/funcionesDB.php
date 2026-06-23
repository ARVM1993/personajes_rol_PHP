<?php

function setConnection() {
    $host = "localhost";
    $user = "root";
    $password = "Nietzsche1936";

    try {
        $connection = new mysqli($host, $user, $password);
        echo "Conexion exitosa con el servidor MySQL\n";
        return $connection;
    } catch (mysqli_sql_exception $e) {
        error_log("Error en la conexion: " . $e->getMessage());
        echo "No se pudo conectar al servidor. Por favor, intentelo de nuevo\n";
        return null;
    }
}

function createDB() {
    $connection = setConnection();
    $db = "personajes";
    $sql = "CREATE DATABASE IF NOT EXISTS $db";
    if ($connection->query($sql) === TRUE) {
        echo "La base de datos $db se creó con éxito.\n";
    } else {
        echo "Error al crear la base de datos $db: " . $connection->error . "\n";
    }

    $connection->select_db($db);
    return $connection;
}



function createTableMage($conexion){
    $tableMage = "mage";
    $sql = "CREATE TABLE IF NOT EXISTS $tableMage (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR (50), hp INT, damage INT, lvl INT, numBattle INT, dodge BOOLEAN, health INT, id_user INT,FOREIGN KEY (id_user) REFERENCES usuario(id))";
    if (mysqli_query($conexion, $sql)) {

    } else {
        echo "Error al crear la tabla $tableMage: " . mysqli_error($conexion);
    }
}
function createTableJuggernaut($conexion){
    $tableJuggernaut = "juggernaut";

    $conexion = setConnection();
    $sql = "CREATE TABLE IF NOT EXISTS $tableJuggernaut (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR (50), hp INT, damage INT, lvl INT, numBattle INT, resistance INT, id_user INT, FOREIGN KEY (id_user) REFERENCES usuario(id))";
    if (mysqli_query($conexion, $sql)) {

    } else {
        echo "Error al crear la tabla $tableJuggernaut: " . mysqli_error($conexion);
    }
}
function createTableWarrior($conexion){
    $tableWarrior = "warrior";
    $sql = "CREATE TABLE IF NOT EXISTS $tableWarrior (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR (50), hp INT, damage INT, lvl INT, numBattle INT, weapon VARCHAR(10), id_user INT, FOREIGN KEY (id_user) REFERENCES usuario(id))";
    if (mysqli_query($conexion, $sql)) {
    
    } else {
        echo "Error al crear la tabla $tableWarrior: " . mysqli_error($conexion);
    }
}


function createTableUsuario($conexion){
    $tableUsuario = "usuario";
    $sql = "CREATE TABLE IF NOT EXISTS $tableUsuario (nickname VARCHAR (50),pass VARCHAR(255), id INT PRIMARY KEY AUTO_INCREMENT, email VARCHAR (50))";
    if (mysqli_query($conexion, $sql)) {
        
    } else {
        echo "Error al crear la tabla $tableUsuario: " . mysqli_error($conexion);
    }
}