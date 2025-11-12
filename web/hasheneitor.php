<form action="<?=$_SERVER['PHP_SELF']?>" method="post">
    <input type="text" placeholder="clave" name="clave">
    <input type="submit" value="hashear">
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $clave = $_POST['clave'];
    $salt = '$2a$07$'.substr(md5(uniqid()), 0, 22);
    $clavehash = crypt($clave, $salt);

    echo "<h3>".$clavehash."</h3>";
}

