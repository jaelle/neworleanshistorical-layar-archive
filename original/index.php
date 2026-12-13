<?php
$_SET['layarName'] = "neworleanshistorical01";

//Get KML data from NewOrleansHistorical
//http://neworleanshistorical.org/geolocation/map.kml

$XML = simplexml_load_file('map.xml');
$KML = $XML->Document;

$placemarks = array();
$pois = array();
$hotspots = array();
$i = 0;

//parse KML data for placemarks
//convert KML Placemark data into POI data
// - Anchor
// - Action and link
foreach($KML->Placemark as $placemark)
{
	$placemarks[$i] = $placemark;
		
	$coordinates = explode(",",$placemark->Point->coordinates);
	
	$anchor = array();
	$anchor['geolocation']['lon'] = $coordinates[0];
	$anchor['geolocation']['lat'] = $coordinates[1];	
	
	$text = array();
	$text['title'] = "{$placemarks[$i]->name}";
	
	
	$namewithlink = $placemarks[$i]->namewithlink;
	$linkxml = simplexml_load_string($namewithlink,'SimpleXMLElement');
	
	$link = $linkxml->attributes()->href;
	
	$object = array();
	$object['contentType'] = "image/vnd.layar.generic";
		
	//use placemark image
	$description = $placemarks[$i]->description;
	$description = str_replace("&lt;","<",$description);
	$description = str_replace("&gt;",">",$description);
	$description = str_replace("<br />","",$description);
	
	$descriptionxml = simplexml_load_string($description,'SimpleXMLElement');
	$imageURL = $descriptionxml->img->attributes()->src;
	$alt = $descriptionxml->img->attributes()->alt;
	
	$snippet = $placemarks[$i]->Snippet;
	$address = $placemarks[$i]->address;
	
	if (strlen($alt) > 140) {
		$alt = substr($alt,0,140);
	}
	
	if (strlen($snippet) > 140) {
		$snippet = substr($snippet,0,140);
	}
	
	if ($alt != "") {
		$text['description'] = "{$alt}";
	}
	else if ($snippet != "") {
		$text['description'] = "{$snippet}";
	}
	else if ($address != "") {
		$text['description'] = "{$address}";
	}
	else {
		$text['description'] = "No description found.";
	}
	
	$text['footnote'] = "Source: neworleanshistorical.org";
	
	
	if (isset($_REQUEST['placemark']) && $_REQUEST['placemark'] == $i) {
		
		$actions = array();
		$actions[0]['label'] = "Read more";
		$actions[0]['uri'] = "http://neworleanshistorical.org" . $link;
		$actions[0]['contentType'] = "text/html";
		$actions[0]['activityType'] = 20;
		
		$object['url'] = "{$imageURL}";
		
		
		$showBiwOnClick = true;
		$showSmallBiw = true;
		$inFocus = true;
	} 
	else {
	
		$actions[0]['label'] = "Load image";
		$actions[0]['uri'] = "layar://" . $_SET['layarName'] . "/?placemark=$i";
		$actions[0]['contentType'] = "application/vnd.layar.internal";
		$actions[0]['method'] = "GET";
		$actions[0]['activityType'] = 23;
		$actions[1]['label'] = "Read more";
		$actions[1]['uri'] = "http://neworleanshistorical.org" . $link;
		$actions[1]['contentType'] = "text/html";
		$actions[1]['activityType'] = 20;
		
		//use default image
		$object['url'] = "http://jlcreations.com/layar/neworleanshistorical/images/ciw-inner.png";
		$object['reducedURL'] = "http://jlcreations.com/layar/neworleanshistorical/images/ciw-outer.png";
		
		$showBiwOnClick = false;
		$showSmallBiw = false;
		$inFocus = false;
	}
	
	$object['size'] = 10;
	
	$transform['rotate']['axis']['z'] = 1;
	$transform['rotate']['angle'] = -50;
	$transform['translate']['z'] = -5;
	$transform['scale'] = 1;
	
	$pois[$i] = array();
	$pois[$i]['id'] = $i;
	$pois[$i]['anchor'] = $anchor;
	$pois[$i]['text'] = $text;
	$pois[$i]['imageURL'] = "{$imageURL}";
	$pois[$i]['actions'] = $actions;
	$pois[$i]['object'] = $object;
	$pois[$i]['transform'] = $transform;
	$pois[$i]['showBiwOnClick'] = $showBiwOnClick;
	$pois[$i]['showSmallBiw'] = $showSmallBiw;
	$pois[$i]['inFocus'] = $inFocus;
	
	
	$hotspots[$i] = $pois[$i];
	
	$i++;
}
//Construct JSON response

$response = array();
$response['layer'] = $_SET['layarName'];
$response['errorCode'] = 0;
$response['errorString'] = "ok";
$response['hotspots'] = $hotspots;

//output JSON

$jsonresponse = json_encode($response);

header( "Content-type: application/json; charset=utf-8" );

echo $jsonresponse;



?>
