<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "MenuItem.php";

$db   = (new Database())->getConnection();
$item = new MenuItem($db);
$stmt = $item->readAll();
$num  = $stmt->rowCount();

$arr = [];
if ($num > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"          => $row["id"],
            "name"        => $row["name"],
            "price"       => $row["price"],
            "category"    => $row["category"],
            "description" => $row["description"],
            "status"      => $row["status"],
            "image_url"   => $row["image_url"],
            "created_at"  => $row["created_at"]
        ];
    }
}
http_response_code(200);
echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
?>
