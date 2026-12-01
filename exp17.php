<html>
<head>
    <title>Book Information</title>
</head>
<body>

<h2>BOOK INFORMATION</h2>

<form method="post">
    Book Number:
    <input type="number" name="book_no" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Edition:
    <input type="text" name="edition"><br><br>

    Publisher:
    <input type="text" name="publisher"><br><br>

    <input type="submit" name="submit" value="INSERT">
</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed");
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS book_details (
    book_no INT PRIMARY KEY,
    title VARCHAR(100),
    edition VARCHAR(50),
    publisher VARCHAR(100)
)");

if (isset($_POST['submit'])) {

    $no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO book_details
    VALUES ('$no', '$title', '$edition', '$publisher')";

    if (mysqli_query($conn, $sql)) {
        echo "Book inserted successfully!";
    } else {
        echo "Error inserting book!";
    }
}

$result = mysqli_query($conn, "SELECT * FROM book_details");

echo "<h2>BOOK DETAILS</h2>";

echo "<table border='1' cellpadding='8'>";
echo "<tr>
<th>Book Number</th>
<th>Title</th>
<th>Edition</th>
<th>Publisher</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['book_no']."</td>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['edition']."</td>";
    echo "<td>".$row['publisher']."</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);

?>

</body>
</html>