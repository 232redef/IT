<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .x{
            display: flex;
            
            width: 900px;
            height: 35px;
            border: 1px solid black;            
            align-items: center;
        }
        .x2{
            margin: 10px;
            width: 200px; 
            
            box-sizing: border-box; 
            border: 1px solid black;            

        }
    </style>
</head>
<body>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "demoEKZ";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    // Получаем список пользователей
    $users = [];
    $res = $conn->query("SELECT ID, Login, admin, blocked FROM Users");
    if($res) {
        while($row = $res->fetch_assoc()) {
            $users[] = $row;
        }
    }

    $message = '';

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = $_POST['action'];

        if($action == 'save') {
            $id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
            $login = $conn->real_escape_string(trim($_POST['login']));
            $pass = trim($_POST['password']);
            $admin = ($_POST['admin'] == '1') ? 1 : 0;
            $blocked = ($_POST['blocked'] == '1') ? 1 : 0;

            // Проверка уникальности логина (если новая запись или меняется логин)
            $queryCheck = "SELECT ID FROM Users WHERE Login='$login'";
            if($id > 0) {
                $queryCheck .= " AND ID <> $id";
            }
            $checkRes = $conn->query($queryCheck);
            if($checkRes->num_rows > 0) {
                $message = "Пользователь с таким логином уже существует!";
            } else {
                if($id > 0){
                    // Обновляем пользователя
                    $passSql = $pass ? ", Password='" . $conn->real_escape_string($pass) . "'" : "";
                    $sql = "UPDATE Users SET Login='$login', admin=$admin, blocked=$blocked $passSql WHERE ID=$id";
                    if($conn->query($sql)) {
                        $message = "Пользователь обновлен.";
                    } else $message = "Ошибка обновления: " . $conn->error;
                } else {
                    // Добавляем нового пользователя
                    $sql = "INSERT INTO Users (Login, Password, admin, failed_attempts, blocked) VALUES ('$login', '" . $conn->real_escape_string($pass) . "', $admin, 0, $blocked)";
                    if($conn->query($sql)) {
                        $message = "Пользователь добавлен.";
                    } else $message = "Ошибка добавления: " . $conn->error;
                }
            }
        } elseif($action == 'edit') {
            // Заполняем форму для редактирования
            $id = intval($_POST['user_id']);
            $res = $conn->query("SELECT * FROM Users WHERE ID=$id");
            if($res && $res->num_rows == 1){
                $user = $res->fetch_assoc();
            }
        }
    }

    // Если редактируем, то подставим данные в форму
    if(isset($user)) {
        echo '<script>
            window.onload = function() {
                let form = document.getElementById("adminForm");
                form.user_id.value = ' . $user['ID'] . ';
                form.login.value = "' . htmlspecialchars($user['Login']) . '";
                form.password.value = "' . htmlspecialchars($user['Password']) . '";
                form.admin.value = ' . $user['admin'] . ';
                form.blocked.value = ' . $user['blocked'] . ';
            }
        </script>';
    }
    ?>
    
    <h2>Админ панель</h2>

    <form method="POST" id="adminForm">
        <h3>Добавить или изменить пользователя</h3>
        <input type="hidden" name="user_id" value="">
        <label>Логин: <input type="text" name="login" required></label><br><br>
        <label>Пароль: <input type="text" name="password" required></label><br><br>
        <label>Администратор: 
            <select name="admin">
                <option value="0">Нет</option>
                <option value="1">Да</option>
            </select>
        </label><br><br>
        <label>Снять блокировку: 
            <select name="blocked">
                <option value="0">Нет</option>
                <option value="1">Блокировать</option>
            </select>
        </label><br><br>
        <button type="submit" name="action" value="save">Сохранить</button>
    </form>

    <h3>Список пользователей</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th><th>Логин</th><th>Администратор</th><th>Блокирован</th><th>Действия</th>
        </tr>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user['ID'] ?></td>
            <td><?= htmlspecialchars($user['Login']) ?></td>
            <td><?= $user['admin'] ? 'Да' : 'Нет' ?></td>
            <td><?= $user['blocked'] ? 'Да' : 'Нет' ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                    <button type="submit" name="action" value="edit">Редактировать</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if(isset($message)) echo "<p>$message</p>"; ?>
</body>
</html>