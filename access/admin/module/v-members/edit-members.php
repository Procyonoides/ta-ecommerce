<?php
    include '../../../../config/koneksi.php';

    if($_POST['rowid']) {
        $id = $_POST['rowid'];
        // mengambil data berdasarkan id
        // dan menampilkan data ke dalam form modal bootstrap
        $sql = "SELECT * FROM users WHERE id_user = '$id'";
        $result = $konek->query($sql);
        foreach ($result as $baris) {
?>
<form action="aksi_editMember.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_user" value="<?php echo $baris['id_user']; ?>">
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label>Hak Akses</label>
                    <?php
                    $table_name = "users";
                    $column_name = "privileges";

                    echo "<select class=\"edit-privilege\" name=\"$column_name\">";
                    $result = mysql_query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
                        WHERE TABLE_NAME = '$table_name' AND COLUMN_NAME = '$column_name'")
                    or die (mysql_error());

                    $row = mysql_fetch_array($result);
                    $enumList = explode(",", str_replace("'", "", substr($row['COLUMN_TYPE'], 5, (strlen($row['COLUMN_TYPE'])-6))));

                    foreach($enumList as $value)
                        echo "<option value=\"$value\">$value</option>";

                    echo "</select>";
                    ?>
                </div>
                
                <div class="text-right">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg">Update</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php } }
    $konek->close();
?>