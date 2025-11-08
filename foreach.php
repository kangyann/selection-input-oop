<!-- Create Selection Input -->
<select name="combobox_foreach">
    <?php
    // definition data day as array
    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    // show option with default value
    echo "<option value=''>--Pilihan--</option>";
    // looping data day
    foreach ($hari as $value) {
        // show option by one value of $hari;
        echo "<option value='$value'>$value</option>";
    }
    ?>
</select>