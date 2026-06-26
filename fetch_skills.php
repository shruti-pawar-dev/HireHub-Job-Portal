<?php
include 'connect.php';

header('Content-Type: application/json');

if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);
    $skills = [];

    $sql = "SELECT s.skill_id, s.skill_name 
            FROM skills s
            JOIN category_skills cs ON s.skill_id = cs.skill_id
            WHERE cs.category_id = ?
            ORDER BY s.skill_name";
    
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo json_encode(['error' => 'Database prepare failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }

    $stmt->close();
    $conn->close();

    echo json_encode($skills);
} else {
    echo json_encode(['error' => 'Invalid category ID provided.']);
}
?>