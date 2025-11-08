<!-- Create Selection Input -->
<select name="combobox_while">
    <?php
    // definition variabel $hari as array day
    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    // default value for option.
    echo "<option value=''>--Pilihan--</option>";
    // create variabel index for increment.
    // that used for key of array
    $index = 0;
    while ($index < count($hari)) {
        // implementation to option selection.
        $day = $hari[$index];
        echo "<option value='$index'>$day</option>";
        $index++;
    }
    ?>
</select>