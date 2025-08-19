<?php

$pdo = new PDO('sqlite:students.db');

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['first_name']) &&
        ($_POST['last_name']) &&
        ($_POST['middle_name']) &&
        ($_POST['age'])
    ) {
        $stmt = $pdo->prepare("
            INSERT INTO students (first_name, last_name, middle_name, age, created_at)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $_POST['first_name'],
            $_POST['middle_name'],
            $_POST['last_name'],
            (int)$_POST['age'],
            time()
        ]);
        header("Location: index.php");
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['json'])) {
    
    header('Content-Type: application/json');

    $stmt = $pdo->query("SELECT * FROM students");
    $row= $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($row as $r) {
    var_dump($r);
    } 

}
exit
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    <style>
        body{
            width: 100%;
            overflow: hidden;
            align-content: center;
        }
        .formcont{
            width: 96%;
            height: auto;
            margin: 10px;
            padding:10px;
            display: inline-flex;
            flex-direction: column;
            border: 1px blue solid;
            font-family: Montserrat;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }
        form{
            width: 90%;
            height: auto;
            align-content: center;
            padding: 10px;
            margin: auto;
            overflow: hidden;
        }
        input{
            display: flex;
            flex-direction: row;
            width: 30%;
            height: auto;
            padding: 5px 0px;
            margin: 10px 450px;
            align-content: center;
        }
        .submit{
            margin: 10px;
            padding: 10px;
            width: 100px;
            height: auto;
            color: white;
            background-color: green;
            border: none;
            border-radius: 20px;
        }
        .json{
            margin: 10px;
            padding: 10px;
            border-radius: 10px;
            border: 2px gray solid;
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <div class="formcont">
        <h1>Add Student:</h1>
        <form method="post" action="index.php">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="number" name="age" placeholder="Age" required>
            <button class="submit" type="submit">Add Student</button>
        </form>
        <h3>Newly Added Students:</h3>
        <a class="json" type="button"href="index.php?json=1">All Students (JSON)</a>
    </div>
</body>
</html>
