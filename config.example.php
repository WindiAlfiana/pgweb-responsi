<?php
// Sesuaikan dengan MySQL lokal. Jangan unggah kredensial asli ke GitHub.
function db(): PDO {
 return new PDO('mysql:host=127.0.0.1;port=3306;dbname=jogjarescue;charset=utf8mb4','root','', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}
