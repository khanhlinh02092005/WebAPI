<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        $sql = "SELECT dh.*, nv.hovaten  

                FROM donhang dh 

                LEFT JOIN nhanvien nv ON dh.manv = nv.manv"; 

        $res = $conn->query($sql); 

        $rows = []; 

        while ($r = $res->fetch_assoc()) $rows[] = $r; 

        echo json_encode($rows); 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $ngaytao = $conn->real_escape_string($data['ngaytao']); 

        $giamgia = floatval($data['giamgia']); 

        $manv = intval($data['manv']); 

        $sql = "INSERT INTO donhang (ngaytao, giamgia, manv) 

                VALUES ('$ngaytao',$giamgia,$manv)"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Thêm đơn hàng thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

} 

$conn->close(); 

?> 

 