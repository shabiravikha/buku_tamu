<?php
header("Content-Type: text/plain; charset=UTF-8");
echo "Nama 80:\n" . str_repeat("A", 80);
echo "\n\nNama 81:\n" . str_repeat("A", 81);
echo "\n\nPesan 500:\n" . str_repeat("A", 500);
echo "\n\nPesan 501:\n" . str_repeat("A", 501);
echo "\n\nEmail 120:\n" . str_repeat("a", 60) . "@" . str_repeat("b", 55) . ".com";
echo "\n\nEmail 121:\n" . str_repeat("a", 60) . "@" . str_repeat("b", 56) . ".com";