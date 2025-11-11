<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        $sql = "SELECT c.*, s.tensp, dh.ngaytao 

                FROM chitietdh c 

                LEFT JOIN sanpham s ON c.masp = s.masp 

                LEFT JOIN donhang dh ON c.sodh = dh.sodh"; 

        $res = $conn->query($sql); 

        $rows = []; 

        while ($r = $res->fetch_assoc()) $rows[] = $r; 

        echo json_encode($rows); 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $sodh = intval($data['sodh']); 

        $masp = intval($data['masp']); 

        $sl = intval($data['sl']); 

        $gia = floatval($data['gia']); 

        $sql = "INSERT INTO chitietdh (sodh, masp, sl, gia) 

                VALUES ($sodh,$masp,$sl,$gia)"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Thêm chi tiết đơn hàng thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

} 

$conn->close(); 

?> 

 
