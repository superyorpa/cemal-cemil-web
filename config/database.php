<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect(
    "localhost",
    "root",
<<<<<<< HEAD
    "muhammad_arul30",
=======
    "",
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
    "db_cctl",
    3307
);

if ($conn) {
    mysqli_set_charset($conn, "utf8mb4");
}
