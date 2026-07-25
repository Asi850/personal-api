<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

$projects = [];

$result = $conn->query("SELECT * FROM projects");

while ($row = $result->fetch_assoc()) {

//must retrieve all projects from the database

    $projects[] = [
        "id" => $row["id"],
        "title" => $row["title"],
        "problem_solved" => $row["problem_solved"],
        "tech_stack" => explode(", ", $row["tech_stack"])
    ];
}

//store personal info in an associative array
$data = [
    
    "programming_languages" => [
        "JavaScript",
        "Python",
        "PHP",
        "C++"
    ],

    "markup_languages" =>[
        "CSS3",
        "HTML5"
    ],

    "tech_stack" => [
        "React",
        "MySQL",
        "Git",
        "GitHub"
    ],

    "skills" => [
        "Frontend Development",
        "REST APIs",
        "Problem Solving"
    ],

    "hobbies" => [
    "Listening to Music",
    "Fitness",
    "Watching Movies"
],

"projects" => $projects,


"socials" => [
    "github" => "https://github.com/Asi850",
    "linkedin" => "https://linkedin.com/in/asibonge-zwane-324119380"
],

"meta" => [
    "api_version" => "1.0",
    "last_updated" => "2026-07-25"
],

"personal_info" => [
    "first_name" => "Asibonge",
    "last_name" => "Zwane",
    "title" => "BSc Information Technology Student",
    "location" => "Durban, KwaZulu-Natal, South Africa",
     "avatar_url" => "https://github.com/Asi850.png"
],

];

//server is a superglobal array...it like a mailbox, it holds only one http method letter at a time. 
// e.g. react sends POST/personal-api $SERVER["REQUEST_METHOD"]="POST"; 
// so it will be $method = $SERVER[]"REQUEST_METHOD"]; so now your $method will contain POST
$method = $_SERVER["REQUEST_METHOD"];
//returning the whole profile as a whole JSON
if ($method == "GET") {
    echo json_encode($data, JSON_PRETTY_PRINT);
}

//It recieves data and later it will save it into the database but ke for now it it simply returns a success message

elseif ($method == "POST") {

    $input = json_decode(file_get_contents("php://input"), true);

    $title = $input["title"];
    $problem_solved = $input["problem_solved"];
    $tech_stack = implode(", ", $input["tech_stack"]);

    $sql = "INSERT INTO projects (title, problem_solved, tech_stack)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $problem_solved, $tech_stack);

    if ($stmt->execute()) {

    http_response_code(201);

    echo json_encode([
        "message" => "Project added successfully."
    ], JSON_PRETTY_PRINT);

} else {

    http_response_code(500);

    echo json_encode([
        "message" => "Failed to add project."
    ], JSON_PRETTY_PRINT);

}
}

//replacing the entire resource
elseif ($method == "PUT") {

    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input["id"];
    $title = $input["title"];
    $problem_solved = $input["problem_solved"];
    $tech_stack = implode(", ", $input["tech_stack"]);

    $sql = "UPDATE projects
            SET title = ?, problem_solved = ?, tech_stack = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $title, $problem_solved, $tech_stack, $id);

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "Project updated successfully."
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "message" => "Failed to update project."
        ], JSON_PRETTY_PRINT);
    }
}

//updates the only part of the resource  
// later this will update fields in the database
elseif ($method == "PATCH") {

    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input["id"];

    $sql = "UPDATE projects SET ";

    $fields = [];
    $values = [];
    $types = "";

    if (isset($input["title"])) {
        $fields[] = "title = ?";
        $values[] = $input["title"];
        $types .= "s";
    }

    if (isset($input["problem_solved"])) {
        $fields[] = "problem_solved = ?";
        $values[] = $input["problem_solved"];
        $types .= "s";
    }

    if (isset($input["tech_stack"])) {
        $fields[] = "tech_stack = ?";
        $values[] = implode(", ", $input["tech_stack"]);
        $types .= "s";
    }

    $sql .= implode(", ", $fields);
    $sql .= " WHERE id = ?";

    $types .= "i";
    $values[] = $id;

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "Project updated successfully."
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "message" => "Failed to update project."
        ], JSON_PRETTY_PRINT);
    }
}

//removes a resource later 
// it will delete a record from a database
elseif ($method == "DELETE") {

    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input["id"];

    $sql = "DELETE FROM projects WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "Project deleted successfully."
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "message" => "Failed to delete project."
        ], JSON_PRETTY_PRINT);
    }
}
?>
$conn->close();