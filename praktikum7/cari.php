<?php
$statement = $pdo->prepare("SELECT * FROM senjata WHERE nama = :nama");
$statement->execute(["nama" => $_GET["nama"] ?? ""]);
$hasil = $statement->fetchAll();