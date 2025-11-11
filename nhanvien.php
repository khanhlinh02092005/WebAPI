<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        $res = $conn->query("SELECT * FROM nhanvien"); 

        $rows = []; 

        while ($r = $res->fetch_assoc()) $rows[] = $r; 

        echo json_encode($rows); 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $hovaten = $conn->real_escape_string($data['hovaten']); 

        $gt = $conn->real_escape_string($data['gt']); 

        $namsinh = intval($data['namsinh']); 

        $ngayVL = $conn->real_escape_string($data['ngayVL']); 

        $sql = "INSERT INTO nhanvien (hovaten, gt, namsinh, ngayVL) 

                VALUES ('$hovaten','$gt',$namsinh,'$ngayVL')"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Thêm nhân viên thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

} 

$conn->close(); 

?> 

 