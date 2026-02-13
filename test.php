<?php
// vulnerable_test.php (FOR SCANNER TESTING ONLY)

$conn = mysqli_connect("localhost", "root", "", "test");


// 1) SQL Injection (CRITICAL)
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = " . $id;
$result = mysqli_query($conn, $query);


// 2) XSS (HIGH)
$name = $_GET['name'];
echo "<h2>Hello " . $name . "</h2>";


// 3) Command Injection (CRITICAL)
$host = $_GET['host'];
system("ping " . $host);


// 4) Directory Traversal (HIGH)
$page = $_GET['page'];
include($page . ".php");


// 5) Arbitrary File Upload (HIGH)
if (isset($_FILES['file'])) {
    move_uploaded_file($_FILES['file']['tmp_name'], $_FILES['file']['name']);
    echo "File uploaded!";
}


// 6) Weak Password Hashing (HIGH)
$password = $_POST['password'];
$hash = md5($password);
echo "<br>MD5 Hash: " . $hash;


// 7) Insecure Deserialization (HIGH)
$data = $_POST['data'];
$obj = unserialize($data);
print_r($obj);


// Output SQL query results (not secure)
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<br>User: " . $row["username"];
    }
}
?>
