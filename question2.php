<?php
include "db.php";

// Fetch LGAs
$sql = "SELECT lga_id, lga_name FROM lga";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Question 2</title>
</head>
<body>

<h2>Question 2: LGA Total Votes</h2>

<form method="GET">
    <label>Select LGA:</label>

    <select name="lga_id" required>
        <option value="">-- Select LGA --</option>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <option value="<?php echo $row['lga_id']; ?>">
                <?php echo $row['lga_name']; ?>
            </option>
        <?php } ?>

    </select>

    <button type="submit">View Results</button>
</form>

<?php
if (isset($_GET['lga_id'])) {

    $lga_id = $_GET['lga_id'];

    $sql2 = "
        SELECT 
            party_abbreviation,
            SUM(party_score) AS total_votes
        FROM announced_pu_results
        WHERE polling_unit_uniqueid IN (
            SELECT uniqueid 
            FROM polling_unit 
            WHERE lga_id = '$lga_id'
        )
        GROUP BY party_abbreviation
    ";

    $result2 = mysqli_query($conn, $sql2);

    echo "<h3>Total Votes by Party</h3>";

    if (mysqli_num_rows($result2) > 0) {

        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Party</th><th>Total Votes</th></tr>";

        while ($row = mysqli_fetch_assoc($result2)) {
            echo "<tr>";
            echo "<td>" . $row['party_abbreviation'] . "</td>";
            echo "<td>" . $row['total_votes'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "No results found.";
    }
}
?>

</body>
</html>