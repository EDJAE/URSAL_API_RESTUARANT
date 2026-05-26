<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "MenuItem.php";

$db   = (new Database())->getConnection();
$item = new MenuItem($db);
$item->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$item->id) { http_response_code(400); echo json_encode(["status"=>"error","message"=>"Missing ID."]); exit(); }

if ($item->readOne()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","data"=>[
        "id"=>$item->id,"name"=>$item->name,"price"=>$item->price,
        "category"=>$item->category,"description"=>$item->description,
        "status"=>$item->status,"image_url"=>$item->image_url,"created_at"=>$item->created_at
    ]]);
} else {
    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Item not found."]);
}
?>
