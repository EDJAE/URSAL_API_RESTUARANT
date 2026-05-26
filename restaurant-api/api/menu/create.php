<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "MenuItem.php";

$db   = (new Database())->getConnection();
$item = new MenuItem($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->name)||empty($data->price)||empty($data->category)||empty($data->description)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"Required fields: name, price, category, description, status."]);
    exit();
}

$item->name        = $data->name;
$item->price       = $data->price;
$item->category    = $data->category;
$item->description = $data->description;
$item->status      = $data->status;
$item->image_url   = isset($data->image_url) ? $data->image_url : "";

if ($item->create()) {
    http_response_code(201);
    echo json_encode(["status"=>"success","message"=>"Menu item created.","data"=>["id"=>$item->id,"name"=>$item->name,"price"=>$item->price,"category"=>$item->category,"status"=>$item->status]]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to create item."]);
}
?>
