<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        $sql = "SELECT s.*, dm.tendm, dvt.tendvt  

                FROM sanpham s 

                LEFT JOIN danhmuc dm ON s.madm = dm.madm 

                LEFT JOIN donvitinh dvt ON s.madv = dvt.madv"; 

        $res = $conn->query($sql); 

        $rows = []; 

        while ($r = $res->fetch_assoc()) $rows[] = $r; 

        echo json_encode($rows); 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $tensp = $conn->real_escape_string($data['tensp']); 

        $giaban = floatval($data['giaban']); 

        $giamgia = floatval($data['giamgia']); 

        $cachdung = $conn->real_escape_string($data['cachdung']); 

        $hdsd = $conn->real_escape_string($data['hdsd']); 

        $madv = intval($data['madv']); 

        $madm = intval($data['madm']); 

        $sql = "INSERT INTO sanpham (tensp, giaban, giamgia, cachdung, hdsd, madv, madm) 

                VALUES ('$tensp',$giaban,$giamgia,'$cachdung','$hdsd',$madv,$madm)"; 

        echo $conn->query($sql) 

            ? json_encode(["message" => "Thêm sản phẩm thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

} 

$conn->close(); 

?> 