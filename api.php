<?php 
header('Content-Type: application/json'); 

if (isset($_GET['endpoint'])) { 
    $endpoint = $_GET['endpoint']; 
    
    if ($endpoint === 'time') { 
        echo json_encode([ 
            "status" => "success", 
            "time" => date('Y-m-d H:i:s') 
        ]); 
    } elseif ($endpoint === 'hello') { 
        $name = isset($_GET['name']) ? $_GET['name'] : "Guest"; 
        echo json_encode([ 
            "status" => "success", 
            "message" => "Hello, $name!"
        ]); 
    } else { 
        echo json_encode([ 
            "status" => "error", 
            "message" => "Invalid endpoint" 
        ]); 
    } 
} else { 
    echo json_encode([ 
        "status" => "error", 
        "message" => "Parameter endpoint diperlukan" 
    ]); 
}
?>