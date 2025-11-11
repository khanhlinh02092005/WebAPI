<?php 

include "config.php"; 

$method = $_SERVER['REQUEST_METHOD']; 

 

switch ($method) { 

    case 'GET': 

        $res = $conn->query("SELECT * FROM donvitinh"); 

        $rows = []; 

        while ($r = $res->fetch_assoc()) $rows[] = $r; 

        echo json_encode($rows); 

        break; 

 

    case 'POST': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $tendvt = $conn->real_escape_string($data['tendvt']); 

        echo $conn->query("INSERT INTO donvitinh (tendvt) VALUES ('$tendvt')") 

            ? json_encode(["message" => "Thêm đơn vị tính thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

 

    case 'PUT': 

        $data = json_decode(file_get_contents("php://input"), true); 

        $madv = intval($data['madv']); 

        $tendvt = $conn->real_escape_string($data['tendvt']); 

        echo $conn->query("UPDATE donvitinh SET tendvt='$tendvt' WHERE madv=$madv") 

            ? json_encode(["message" => "Cập nhật đơn vị tính thành công!"]) 

            : json_encode(["error" => $conn->error]); 

        break; 

 

    case 'DELETE': 

        if (isset($_GET['madv'])) { 

            $madv = intval($_GET['madv']); 

            echo $conn->query("DELETE FROM donvitinh WHERE madv=$madv") 

                ? json_encode(["message" => "Xóa đơn vị tính thành công!"]) 

                : json_encode(["error" => $conn->error]); 

        } 

        break; 

} 

$conn->close(); 

?> 