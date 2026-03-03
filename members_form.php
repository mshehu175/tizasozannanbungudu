<?php
include 'db.php';

// Fetch LGAs
$lgas = $pdo->query("SELECT id, name FROM lgas")->fetchAll();
?>

<form action="register.php" method="post" enctype="multipart/form-data">
    <label>Passport:</label>
    <input type="file" name="passport" required><br>

    <label>Full Name:</label>
    <input type="text" name="fullName" required><br>

    <label>Phone:</label>
    <input type="text" name="phone" required><br>

    <label>Voter Card:</label>
    <input type="text" name="voter"><br>

    <label>Gender:</label>
    <select name="gender">
        <option>Male</option>
        <option>Female</option>
    </select><br>

    <label>Age:</label>
    <input type="number" name="age"><br>

    <label>Occupation:</label>
    <select name="occupation">
        <option>Farmer</option>
        <option>Trader</option>
        <option>Civil Servant</option>
        <option>Student</option>
        <option>Artisan</option>
        <option>Business Person</option>
        <option>Teacher</option>
        <option>Health Worker</option>
        <option>Security Personnel</option>
        <option>Politician</option>
        <option>Other</option>
    </select><br>

    <label>LGA:</label>
    <select name="lga" id="lga" required>
        <option value="">Select LGA</option>
        <?php foreach($lgas as $lga): ?>
            <option value="<?= $lga['id'] ?>"><?= $lga['name'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Ward:</label>
    <select name="ward" id="ward" required></select><br>

    <label>Polling Unit:</label>
    <select name="polling_unit" id="polling_unit" required></select><br>

    <button type="submit">Register</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Load wards when LGA changes
$('#lga').change(function() {
    const lga_id = $(this).val();
    $.getJSON('get_wards.php', { lga_id }, function(data){
        $('#ward').html('<option value="">Select Ward</option>');
        data.forEach(w => $('#ward').append(`<option value="${w.id}">${w.name}</option>`));
        $('#polling_unit').html('<option value="">Select Polling Unit</option>');
    });
});

// Load polling units when ward changes
$('#ward').change(function() {
    const ward_id = $(this).val();
    $.getJSON('get_pus.php', { ward_id }, function(data){
        $('#polling_unit').html('<option value="">Select Polling Unit</option>');
        data.forEach(p => $('#polling_unit').append(`<option value="${p.id}">${p.name}</option>`));
    });
});
</script>