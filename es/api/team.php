<?php
/**
 * Team Service.
 *
 * @author Zoey76
 */

/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/

require_once('model/members.php');

header('Content-Type:application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');
header('Access-Control-Allow-Methods: GET');

handleRequest();

function handleRequest() {
    if (isset($_GET['type']) && $_GET['type'] != "") {
        response($_GET['type']);
    } else {
        response('team');
    }
}

function response(string $type) {
    $membersDAO = new Members();
    $members = $membersDAO->getMembers($type);
    if ($members == null) {
        $response['members'] = [];
        $response['response_code'] = 404;
        $response['response_desc'] = 'Not Found';
    } else {
        $response['members'] = $members;
        $response['response_code'] = 200;
        $response['response_desc'] = 'OK';
    }
    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}