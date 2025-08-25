<?php
session_start();
if (!isset($_SESSION['email'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorised']);
    exit();
}

$host = 'localhost';
$db = 'users_db'; //
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Connexion failed']);
    exit();
}

$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM meals ORDER BY id DESC");
    $meals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($meals as $meal) {
        echo "<tr>
            <td>{$meal['id']}</td>
            <td>{$meal['name']}</td>
            <td>{$meal['description']}</td>
            <td>{$meal['price']} €</td>
            <td><img src='uploads/{$meal['image']}' width='100'></td>
            <td>
                <button class='btn btn-primary btn-sm editBtn' data-id='{$meal['id']}'>Modify</button>
                <button class='btn btn-danger btn-sm deleteBtn' data-id='{$meal['id']}'>Delete</button>
            </td>
        </tr>";
    }
    exit;
}

if ($action === 'add') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    if ($_FILES['image']['error'] == 0) {
        $imageName = uniqid() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur d\'upload d\'image']);
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO meals (name, description, price, image) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$name, $desc, $price, $imageName]);

    echo json_encode(['status' => $success ? 'success' : 'error']);
    exit();
}

if ($action === 'fetch') {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM meals WHERE id = ?");
    $stmt->execute([$id]);
    $meal = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($meal) {
        echo json_encode(['status' => 'success', 'meal' => $meal]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Repas introuvable']);
    }
    exit();
}

if ($action === 'edit') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

   
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = uniqid() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName);

        $stmt = $pdo->prepare("UPDATE meals SET name=?, description=?, price=?, image=? WHERE id=?");
        $success = $stmt->execute([$name, $desc, $price, $imageName, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE meals SET name=?, description=?, price=? WHERE id=?");
        $success = $stmt->execute([$name, $desc, $price, $id]);
    }

    echo json_encode(['status' => $success ? 'success' : 'error']);
    exit();
}

if ($action === 'delete') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM meals WHERE id=?");
    $success = $stmt->execute([$id]);

    echo json_encode(['status' => $success ? 'success' : 'error']);
    exit();
}
