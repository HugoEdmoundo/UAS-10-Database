<?php
include 'config.php';

if (isset($_GET['sql_query'])) {
    $sql = $_GET['sql_query'];
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    } else {
        if (stripos(trim($sql), 'SELECT') === 0) {
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            $fields = mysqli_fetch_fields($result);
            echo "<tr>";
            foreach ($fields as $field) {
                echo "<th>{$field->name}</th>";
            }
            echo "</tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                foreach ($row as $val) {
                    echo "<td>" . htmlspecialchars($val) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:green;'>Query berhasil dijalankan.</p>";
            echo "<p>Affected rows: " . mysqli_affected_rows($conn) . "</p>";
        }
    }
}
?>

<form method="GET">
    <h3>SQL Console</h3>
    <textarea name="sql_query" rows="4" cols="80" placeholder="Masukkan query SQL..."><?php 
        echo isset($_GET['sql_query']) ? htmlspecialchars($_GET['sql_query']) : 'SELECT * FROM buku'; 
    ?></textarea>
    <br><br>
    <button type="submit">Jalankan Query</button>
</form>