<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_cctl",
    3307
);

if ($conn) {
    mysqli_set_charset($conn, "utf8mb4");
}
