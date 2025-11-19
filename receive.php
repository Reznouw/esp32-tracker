<?php
// Permitir CORS (necesario para map.html)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Leer JSON bruto del POST
$raw = file_get_contents("php://input");

if (!$raw) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"msg"=>"no data"]);
  exit;
}

$data = json_decode($raw, true);

if (!$data || !isset($data["lat"]) || !isset($data["lon"])) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"msg"=>"invalid json"]);
  exit;
}

// Formar entrada
$entry = [
  "id" => $data["id"] ?? "device",
  "lat" => floatval($data["lat"]),
  "lon" => floatval($data["lon"]),
  "ts" => intval($data["ts"] ?? time())
];

// Paths ABSOLUTOS para Render
$latestPath    = __DIR__ . "/../public/latest.json";
$locationsPath = __DIR__ . "/../public/locations.json";

// Guardar last fix
file_put_contents($latestPath, json_encode($entry));

// Guardar historial
$list = [];
if (file_exists($locationsPath)) {
    $txt = file_get_contents($locationsPath);
    $list = json_decode($txt, true);
    if (!is_array($list)) $list = [];
}

array_unshift($list, $entry);
$list = array_slice($list, 0, 500);

file_put_contents($locationsPath, json_encode($list));

// Responder OK
echo json_encode(["ok"=>true, "saved"=>$entry]);
