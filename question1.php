<?php
include "db.php";

// fetch polling units
$sql = "SELECT uniqueid, polling_unit_name FROM polling_unit";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Question 1</title>
</head>
<body>

<h2>Question 1: Polling Unit Results</h2>

<form method="GET">
    <label>Select Polling Unit:</label>

    <select name="unit_id" required>
        <option value="">-- Select --</option>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <option value="<?php echo $row['uniqueid']; ?>">
                <?php echo $row['polling_unit_name']; ?>
            </option>
        <?php } ?>

    </select>

    <button type="submit">View Result</button>
</form>

<?php
if (isset($_GET['unit_id'])) {

    $unit_id = $_GET['unit_id'];

    $sql2 = "
        SELECT party_abbreviation, party_score
        FROM announced_pu_results
        WHERE polling_unit_uniqueid = '$unit_id'
    ";

    $result2 = mysqli_query($conn, $sql2);

    echo "<h3>Results</h3>";

    if (mysqli_num_rows($result2) > 0) {

        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Party</th><th>Score</th></tr>";

        while ($row = mysqli_fetch_assoc($result2)) {
            echo "<tr>";
            echo "<td>" . $row['party_abbreviation'] . "</td>";
            echo "<td>" . $row['party_score'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "No results found for this polling unit.";
    }
}
?>

</body>
</html>