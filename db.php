<?php
require_once "actions.php";
$users = selectTable("alunos");
foreach($users as $user){
    echo $user['nome'] . "br";
}
?>