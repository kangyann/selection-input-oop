<!-- Create Selection Input -->
<select name="combobox_for">
    <?php
    // Definition Array of Day as $hari
    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    // Create a loop for Implementation Option by Day.
    $option = "<option value=''>--Pilihan--</option>";
    for ($i = 0; $i < count($hari); $i++) {
        // $val is one Data from Array $hari.
        $val = $hari[$i];
        $option .= "<option value=$i>" . $val . "</option>";
    }
    echo $option;
    ?>
</select>