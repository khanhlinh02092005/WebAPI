\<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        if (isset($_GET['madm'])) { 

            $id = intval($_GET['madm']); 

            $res = $conn->query("SELECT * FROM danhmuc WHERE madm=$id"); 

            echo json_encode($res->fetch_assoc()); 

        } else { 

            $res = $conn->query("SELECT * FROM danhmuc"); 

            $rows = []; 

            while ($r = $res->fetch_assoc()) $rows[] = $r; 

            echo json_encode($rows); 

        } 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $tendm = $conn->real_escape_string($data['tendm']); 

        $sql = "INSERT INTO danhmuc (tendm) VALUES ('$tendm')"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Thêm danh mục thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

 

    case 'PUT': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $madm = intval($data['madm']); 

        $tendm = $conn->real_escape_string($data['tendm']); 

        $sql = "UPDATE danhmuc SET tendm='$tendm' WHERE madm=$madm"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Cập nhật thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

 

    case 'DELETE': 

        if (isset($_GET['madm'])) { 

            $madm = intval($_GET['madm']); 

            echo $conn->query("DELETE FROM danhmuc WHERE madm=$madm") 

                ? json_encode(["message" => "Xóa danh mục thành công!"]) 

                : json_encode(["error" => $conn->error]); 

        } 

        break; 

} 

$conn->close(); 

?> 

 