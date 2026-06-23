<?php
include_once $_SERVER ["DOCUMENT_ROOT"] . "/funciones/funcionesDB.php";

function insertMage($connection, Mage $mage){
    $idUser = $mage->getUser();
    $name = $mage->getName();
    $hp = $mage->getHp();
    $damage = $mage->getDamage();
    $lvl = $mage->getLevel();
    $numBattle = $mage->getNumBattle();
    $dodge = $mage->getDodge();
    $health = $mage->getHealth();
    
    echo "Insertando Mago";

    $sql = "INSERT INTO mage (name, hp, damage, lvl, numBattle, dodge, health, id_user) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connection->prepare($sql);
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $connection->error);
    
    }


    $stmt->bind_param("siiiiiii" , $name, $hp, $damage, $lvl, $numBattle, $dodge, $health, $idUser );

    if (!$stmt->execute()) {
        echo "Error al insertar el Mago: " . $stmt->error . "<br>";
    } else {
        $id = $connection->insert_id;
        $mage->setId($id);
    }

    $stmt->close();
    $connection->close();
}
function insertJuggernaut($connection, Juggernaut $juggernaut){
    
    $name = $juggernaut->getName();
    $hp = $juggernaut->getHp();
    $damage = $juggernaut->getDamage();
    $lvl = $juggernaut->getLevel();
    $numBattle = $juggernaut->getNumBattle();
    $resistance = $juggernaut->getResistance();
    $idUser = $juggernaut->getUser();

    echo "Insertando Juggernaut";

    $sql = "INSERT INTO juggernaut (name, hp, damage, lvl, numBattle, resistance, id_user) VALUES(?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connection->prepare($sql);
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $connection->error);
    }


    $stmt->bind_param("siiiiii", $name, $hp, $damage, $lvl, $numBattle, $resistance, $idUser);

    if (!$stmt->execute()) {
        echo "Error al insertar el Juggernaut: " . $stmt->error . "<br>";
    } else {
        $id = $connection->insert_id;
        $juggernaut->setId($id);
    }

    $stmt->close();
    $connection->close();
}
function insertWarrior($connection, Warrior $warrior){
    $name = $warrior->getName();
    $hp = $warrior->getHp();
    $damage = $warrior->getDamage();
    $lvl = $warrior->getLevel();
    $numBattle = $warrior->getNumBattle();
    $weapon = $warrior->getWeapon();
    $idUser = $warrior->getUser();
    
    echo "Insertando guerrero";

    $sql = "INSERT INTO warrior (name, hp, damage, lvl, numBattle, weapon, id_user) VALUES(?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connection->prepare($sql);
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $connection->error);
    }

 

    $stmt->bind_param("siiiisi", $name, $hp, $damage, $lvl, $numBattle, $weapon, $idUser);

    if (!$stmt->execute()) {
        echo "Error al insertar el guerrero: " . $stmt->error . "<br>";
    } else {
        $id = $connection->insert_id;
        $warrior->setId($id);
    }

    $stmt->close();
    $connection->close();
}

function getCharacter($connection, $table){
    $sql = "SELECT * FROM $table";
    $result = $connection->query($sql);
    if ($result->num_rows > 0) {
        return $result;
        } else {
        return null;
    }
}
/////////
function deletePersonaje($connection, $id, $table) {
    $sql = "DELETE FROM $table WHERE id = ?";
    $stmt = $connection->prepare($sql);

    if ($stmt === false) {
        die("Error al preparar la consulta: " . $connection->error);
    }

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        echo "Error al eliminar el personaje: " . $stmt->error . "<br>";
    } else {
        echo "Personaje eliminado correctamente.<br>";
    }

    $stmt->close();
    $connection->close();
}



?>