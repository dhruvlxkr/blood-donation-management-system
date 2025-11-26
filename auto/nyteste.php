<?php require_once 'parsedxf.php';

$dxfParser = new DXFParser();
$entities = $dxfParser->parse('20.07.23__MULTIPURPOSE HALL ELECTRICAL LAYOUT SPA COMMENTS.dxf');

// Extract relevant data from DXF entities
$dataToStore = extractDataFromEntities($entities);
?>