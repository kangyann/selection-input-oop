<!-- Create a Class ComboBox -->
<?php
class ComboBox
{
    // Function Create; return boolean.
    // This function will be create a Array to Selection Input
    public function Create(array $arr): bool
    {
        // validation if parameter is not array type.
        if (!is_array($arr)) {
            echo "[WARNING] - Tipe Data Harus Array.";

            // returning false
            return false;
        }
        // if data is array 
        $option = "<option value=''>--Pilihan--</option>";
        // looping and re structure data to option.
        foreach ($arr as $value) {
            $option .= "<option value='$value'>$value</option>";
        }
        echo "<select name='combobox'>$option</select>";
        // returning true
        return true;
    }
}

// definition data day as array
$hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
// get class ComboBox
$classComboBox = new ComboBox();
// create a selection input by Class ComboBox
$classComboBox->Create($hari);
