<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "MenuItem.php";

$db   = (new Database())->getConnection();
$item = new MenuItem($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)||empty($data->name)||empty($data->price)||empty($data->category)||empty($data->description)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"All fields required."]);
    exit();
}

$item->id          = $data->id;
$item->name        = $data->name;
$item->price       = $data->price;
$item->category    = $data->category;
$item->description = $data->description;
$item->status      = $data->status;
$item->image_url   = isset($data->image_url) ? $data->image_url : "";

if ($item->update()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Menu item updated.","data"=>["id"=>$item->id,"name"=>$item->name,"price"=>$item->price]]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to update item."]);
}
?>
