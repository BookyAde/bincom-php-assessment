<?php
include "db.php";

// Fetch LGAs
$lga_sql = "SELECT lga_id, lga_name FROM lga";
$lga_result = mysqli_query($conn, $lga_sql);

// Fetch Wards
$ward_sql = "SELECT ward_id, ward_name FROM ward";
$ward_result = mysqli_query($conn, $ward_sql);

// Fetch parties
$party_sql = "SELECT partyid, partyname FROM party";
$party_result = mysqli_query($conn, $party_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Question 3</title>
</head>
<body>

<h2>Question 3: Store New Polling Unit Results</h2>

<form method="POST">

    <label>Polling Unit Name:</label><br>
    <input type="text" name="pu_name" required><br><br>

    <label>LGA:</label><br>
    <select name="lga_id" required>
        <?php while($row = mysqli_fetch_assoc($lga_result)) { ?>
            <option value="<?php echo $row['lga_id']; ?>">
                <?php echo $row['lga_name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Ward:</label><br>
    <select name="ward_id" required>
        <?php while($row = mysqli_fetch_assoc($ward_result)) { ?>
            <option value="<?php echo $row['ward_id']; ?>">
                <?php echo $row['ward_name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <h3>Party Scores</h3>

    <?php while($row = mysqli_fetch_assoc($party_result)) { ?>
        <label><?php echo $row['partyname']; ?>:</label>
        <input type="number" name="party_<?php echo $row['partyname']; ?>" value="0"><br><br>
    <?php } ?>

    <button type="submit" name="submit">Submit Results</button>

</form>

<?php
if (isset($_POST['submit'])) {

    $pu_name = $_POST['pu_name'];
    $lga_id = $_POST['lga_id'];
    $ward_id = $_POST['ward_id'];

    // Insert polling unit
    $insert_pu = "
        INSERT INTO polling_unit (polling_unit_name, lga_id, ward_id)
        VALUES ('$pu_name', '$lga_id', '$ward_id')
    ";

    mysqli_query($conn, $insert_pu);

    $polling_unit_id = mysqli_insert_id($conn);

    // Insert party results
    $party_sql = "SELECT partyname FROM party";
    $party_result = mysqli_query($conn, $party_sql);

    while ($row = mysqli_fetch_assoc($party_result)) {

        $party = $row['partyname'];
        $score = $_POST['party_' . $party];

        $insert_result = "
            INSERT INTO announced_pu_results 
            (polling_unit_uniqueid, party_abbreviation, party_score)
            VALUES ('$polling_unit_id', '$party', '$score')
        ";

        mysqli_query($conn, $insert_result);
    }

    echo "<h3>Results Saved Successfully!</h3>";
}
?>

</body>
</html>