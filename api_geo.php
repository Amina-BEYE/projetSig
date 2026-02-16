<?php
error_reporting(0);
header("Access-Control-Allow-Origin: *");//this allows coors
header('Content-type: application/json');
# Connect to PostgreSQL database
 include_once('config.php');

$id=$_GET["id"];

if($id=='*')
$sql ="select region,departemen,nomcollect,st_asgeojson(st_transform(geom,4326)) as geojson from communes";

else
$sql ="select region,departemen,nomcollect,st_asgeojson(st_transform(geom,4326)) as geojson from communes where objectid=$id";

   $req = $conn->prepare($sql);
	$req->execute();
   $rs = $conn->query($sql);
  


# Build GeoJSON feature collection array
$geojson = array(
   'type'      => 'FeatureCollection',
   'features'  => array()
);

# Loop through rows to build feature arrays
while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
    $properties = $row;
    # Remove geojson and geometry fields from properties
    unset($properties['geojson']);
    unset($properties['shape']);
    $feature = array(
         'type' => 'Feature',
         'geometry' => json_decode($row['geojson'], true),
         'properties' => $properties
    );
    # Add feature arrays to feature collection array
    array_push($geojson['features'], $feature);
}


echo json_encode($geojson);
$conn = NULL;
?>
