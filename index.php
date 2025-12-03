<?php
require_once "actions.php";
$users = selectTable("alunos");
foreach($users as $user){
    echo $user['nome'] . "br";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>email</th>
            <th>senha</th>
            <th>cargo</th>
        </tr>
         <?php foreach($table_users as $user): ?>
            <tr>
                <td>
                    <? echo $user ['id']?>
                </td>
                <td>
                    <? echo $user ['nome']?>
                </td>
                 <td>
                    <? echo $user ['email']?>
                </td>
                 <td>
                    <? echo $user ['senha']?>
                </td>
                <td>
                    <? echo $user ['cargo']?>
                </td>

            </tr>
            <?php endforeach; ?>

    </table>
</body>
</html>