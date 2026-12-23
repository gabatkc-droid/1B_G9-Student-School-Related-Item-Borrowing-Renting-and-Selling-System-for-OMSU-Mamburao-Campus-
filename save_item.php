<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['item_name'];

    $description = $_POST['description'];

    $category = $_POST['category'];

    $price = $_POST['price'];

    $contact = $_POST['contact'];

    $condition = "";

    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $folder = "uploads/";

        if (!is_dir($folder)) {

            mkdir($folder, 0777, true);

        }

        $filename = uniqid() . "_" . basename($_FILES['image']['name']);

        $target = $folder . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

            $image = $target;

        }

    }

    $sql = "INSERT INTO items

    (item_name, description, category, item_condition, price, contact, image)

    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "ssssdss",

        $name,

        $description,

        $category,

        $condition,

        $price,

        $contact,

        $image

    );

    if ($stmt->execute()) {

        header("Location: browse-items.php");

        exit();

    } else {

        echo "Error: " . $stmt->error;

    }

}

?>
Compose
Write to Kristela Camae


