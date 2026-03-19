<!--DELETE FROM cars WHERE id=46  -->

<?php include('../config.php'); ?>
<?php
    if (!empty($_GET['delid'])) {
        $id = $_GET['delid'];
        $paring = "DELETE FROM cars WHERE id=$id";
        
    }


?>