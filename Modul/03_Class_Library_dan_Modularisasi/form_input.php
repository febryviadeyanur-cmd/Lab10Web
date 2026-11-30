<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("simpan.php", "Simpan Data");
$form->addField("nama", "Nama");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Class Library</title></head>
<body>
<h2>Demo Class Library: Form</h2>
<?php $form->displayForm(); ?>
</body>
</html>
