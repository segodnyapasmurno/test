<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Экзамен</title>
</head>
<body>
    <form action="login.php" method="post">
        Логин:<input name="login" type="text" required>
        Пароль:<input name="password" type="password" required>
        <label for="role">Роль:</label>
        <select id="role" name="role" required >
            <option value="">Выберите роль</option>
            <option value="user">Пользователь</option>
            <option value="admin">Админ</option> 
        </select>
        <button type="submit">войти</button>
    </form>
</body>
</html>