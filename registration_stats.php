<?php
include 'db.php';

$data=$conn->query("
SELECT DATE(created_at) d, COUNT(*) c
FROM members
GROUP BY d
ORDER BY d
");

$labels=[];
$values=[];

while($row=$data->fetch_assoc()){
$labels[]=$row['d'];
$values[]=$row['c'];
}

echo json_encode([
"labels"=>$labels,
"values"=>$values
]);