<?php
class MenuItem {
    private $conn;
    private $table = "menu_items";

    public $id;
    public $name;
    public $price;
    public $category;
    public $description;
    public $status;
    public $image_url;
    public $created_at;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1");
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name        = $row["name"];
            $this->price       = $row["price"];
            $this->category    = $row["category"];
            $this->description = $row["description"];
            $this->status      = $row["status"];
            $this->image_url   = $row["image_url"];
            $this->created_at  = $row["created_at"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (name, price, category, description, status, image_url)
                  VALUES (:name, :price, :category, :description, :status, :image_url)";
        $stmt = $this->conn->prepare($query);

        $this->name        = htmlspecialchars(strip_tags($this->name));
        $this->price       = htmlspecialchars(strip_tags($this->price));
        $this->category    = htmlspecialchars(strip_tags($this->category));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->status      = htmlspecialchars(strip_tags($this->status));
        $this->image_url   = htmlspecialchars(strip_tags($this->image_url));

        $stmt->bindParam(":name",        $this->name);
        $stmt->bindParam(":price",       $this->price);
        $stmt->bindParam(":category",    $this->category);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":status",      $this->status);
        $stmt->bindParam(":image_url",   $this->image_url);

        if ($stmt->execute()) { $this->id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET name=:name, price=:price, category=:category,
                      description=:description, status=:status, image_url=:image_url
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->name        = htmlspecialchars(strip_tags($this->name));
        $this->price       = htmlspecialchars(strip_tags($this->price));
        $this->category    = htmlspecialchars(strip_tags($this->category));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->status      = htmlspecialchars(strip_tags($this->status));
        $this->image_url   = htmlspecialchars(strip_tags($this->image_url));
        $this->id          = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name",        $this->name);
        $stmt->bindParam(":price",       $this->price);
        $stmt->bindParam(":category",    $this->category);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":status",      $this->status);
        $stmt->bindParam(":image_url",   $this->image_url);
        $stmt->bindParam(":id",          $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
