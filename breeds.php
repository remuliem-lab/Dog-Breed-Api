<?php
/**
 * PawPedia Dog Breed API
 * Endpoint: /api/breeds.php
 * 
 * Usage:
 *   GET /api/breeds.php           → All breeds
 *   GET /api/breeds.php?id=1      → Single breed by ID
 *   GET /api/breeds.php?search=golden → Search breeds
 *   GET /api/breeds.php?group=sporting → Filter by breed group
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

$breeds = [
    ["id"=>1,"name"=>"Golden Retriever","temperament"=>"Intelligent, Friendly, Reliable, Trustworthy, Kind","life_span"=>"10 – 12 years","origin"=>"Scotland, United Kingdom","bred_for"=>"Retrieving fowl","breed_group"=>"Sporting","weight"=>"25 – 34 kg","height"=>"55 – 61 cm","image"=>"https://images.dog.ceo/breeds/retriever-golden/n02099601_1094.jpg"],
    ["id"=>2,"name"=>"German Shepherd","temperament"=>"Obedient, Loyal, Alert, Watchful, Courageous, Confident","life_span"=>"9 – 13 years","origin"=>"Germany","bred_for"=>"Herding sheep","breed_group"=>"Herding","weight"=>"22 – 40 kg","height"=>"55 – 65 cm","image"=>"https://images.dog.ceo/breeds/germanshepherd/n02106662_10061.jpg"],
    ["id"=>3,"name"=>"Labrador Retriever","temperament"=>"Outgoing, Even Tempered, Gentle, Intelligent, Agile, Trusting","life_span"=>"10 – 12 years","origin"=>"Newfoundland, Canada","bred_for"=>"Water retrieving","breed_group"=>"Sporting","weight"=>"25 – 36 kg","height"=>"54 – 62 cm","image"=>"https://images.dog.ceo/breeds/labrador/n02099712_1138.jpg"],
    ["id"=>4,"name"=>"French Bulldog","temperament"=>"Playful, Affectionate, Sociable, Lively, Alert","life_span"=>"10 – 12 years","origin"=>"France","bred_for"=>"Companionship","breed_group"=>"Non-Sporting","weight"=>"8 – 14 kg","height"=>"27 – 33 cm","image"=>"https://images.dog.ceo/breeds/bulldog-french/n02108915_3253.jpg"],
    ["id"=>5,"name"=>"Bulldog","temperament"=>"Docile, Willful, Friendly, Gregarious, Courageous","life_span"=>"8 – 10 years","origin"=>"England, United Kingdom","bred_for"=>"Companion dog","breed_group"=>"Non-Sporting","weight"=>"18 – 23 kg","height"=>"31 – 40 cm","image"=>"https://images.dog.ceo/breeds/bulldog-english/jager-1.jpg"],
    ["id"=>6,"name"=>"Poodle","temperament"=>"Intelligent, Active, Alert, Faithful, Trainable","life_span"=>"12 – 15 years","origin"=>"France, Germany","bred_for"=>"Water retrieving","breed_group"=>"Non-Sporting","weight"=>"20 – 32 kg","height"=>"45 – 70 cm","image"=>"https://images.dog.ceo/breeds/poodle-standard/n02113799_2280.jpg"],
    ["id"=>7,"name"=>"Beagle","temperament"=>"Amiable, Determined, Excitable, Gentle, Intelligent","life_span"=>"12 – 15 years","origin"=>"Great Britain","bred_for"=>"Hunting hares","breed_group"=>"Hound","weight"=>"8 – 14 kg","height"=>"33 – 41 cm","image"=>"https://images.dog.ceo/breeds/beagle/n02088364_10108.jpg"],
    ["id"=>8,"name"=>"Rottweiler","temperament"=>"Steady, Self-assured, Fearless, Alert, Good-natured","life_span"=>"8 – 10 years","origin"=>"Rottweil, Germany","bred_for"=>"Cattle herding","breed_group"=>"Working","weight"=>"38 – 60 kg","height"=>"56 – 69 cm","image"=>"https://images.dog.ceo/breeds/rottweiler/n02106550_1424.jpg"],
    ["id"=>9,"name"=>"Siberian Husky","temperament"=>"Outgoing, Alert, Gentle, Friendly, Intelligent","life_span"=>"12 – 15 years","origin"=>"Siberia, Russia","bred_for"=>"Sled pulling","breed_group"=>"Working","weight"=>"16 – 27 kg","height"=>"51 – 60 cm","image"=>"https://images.dog.ceo/breeds/husky/n02110185_1469.jpg"],
    ["id"=>10,"name"=>"Dachshund","temperament"=>"Playful, Stubborn, Devoted, Lively, Courageous, Clever","life_span"=>"12 – 16 years","origin"=>"Germany","bred_for"=>"Badger, rabbit, and fox hunting","breed_group"=>"Hound","weight"=>"3 – 15 kg","height"=>"13 – 18 cm","image"=>"https://images.dog.ceo/breeds/dachshund/karim-manjra-unsplash.jpg"],
    ["id"=>11,"name"=>"Yorkshire Terrier","temperament"=>"Bold, Confident, Courageous, Intelligent, Independent","life_span"=>"13 – 16 years","origin"=>"Yorkshire, England","bred_for"=>"Catching rats in mills","breed_group"=>"Toy","weight"=>"2 – 3 kg","height"=>"17 – 23 cm","image"=>"https://images.dog.ceo/breeds/yorkshire-terrier/n02094433_10108.jpg"],
    ["id"=>12,"name"=>"Boxer","temperament"=>"Playful, Devoted, Friendly, Energetic, Loyal, Confident","life_span"=>"10 – 12 years","origin"=>"Munich, Germany","bred_for"=>"Guarding","breed_group"=>"Working","weight"=>"25 – 32 kg","height"=>"53 – 63 cm","image"=>"https://images.dog.ceo/breeds/boxer/n02108089_1855.jpg"],
];

$id     = isset($_GET['id'])     ? (int)$_GET['id']                  : null;
$search = isset($_GET['search']) ? strtolower(trim($_GET['search']))  : null;
$group  = isset($_GET['group'])  ? strtolower(trim($_GET['group']))   : null;

// Single breed by ID
if ($id !== null) {
    $result = null;
    foreach ($breeds as $b) {
        if ($b['id'] === $id) { $result = $b; break; }
    }
    if ($result) {
        echo json_encode(["success" => true, "data" => $result]);
    } else {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Breed not found"]);
    }
    exit;
}

// Filter
$result = $breeds;
if ($search) {
    $result = array_values(array_filter($result, fn($b) =>
        str_contains(strtolower($b['name']), $search) ||
        str_contains(strtolower($b['temperament']), $search) ||
        str_contains(strtolower($b['origin']), $search)
    ));
}
if ($group) {
    $result = array_values(array_filter($result, fn($b) =>
        strtolower($b['breed_group']) === $group
    ));
}

echo json_encode([
    "success" => true,
    "count"   => count($result),
    "data"    => array_values($result)
]);
