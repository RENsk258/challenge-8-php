<?php
$statement = $pdo->prepare("SELECT * FROM senjata WHERE id = :id");
$statement->execute(["id" => $id]);
$senjata = $statement->fetch();

if ($buku === false) {
    echo "Senjata tidak ditemukan.";
}