<?php
/**
 * Download Service.
 *
 * @author Zoey76
 */

header('Content-Type:application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');
header('Access-Control-Allow-Methods: GET');

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        handleRequest();
        break;
    case 'OPTIONS':
        http_response_code(200);
        break;
    default:
        http_response_code(405);
        echo json_encode(array('message' => 'Method Not Allowed'));
}

function handleRequest() {
    $type = $_GET['type'] ?? null;
    if (!$type) {
        response(null, [], 400, 'Bad Request');
        return;
    }

    $versions = getVersions($type);
    if (!$versions) {
        response(null, [], 404, 'Not Found');
        return;
    }

    $version = $_GET['version'] ?? null;
    if ($version) {
        $latest_version = $versions[0]->link ?? "#";

        header("Location: $latest_version");
        exit;
    } else {
        response($type, $versions, 200, 'OK');
    }
}

function response(string $type, array $versions, int $response_code, string $response_desc) {
    $response['type'] = $type;
    $response['versions'] = $versions;
    $response['response_code'] = $response_code;
    $response['response_desc'] = $response_desc;
    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

function getVersions(string $type): array {
    $versions = [];
    if (!isset($type)) {
        return $versions;
    }

    $dir = "/home/users/l2jserver/www/l2jserver.com/files/binary/$type";
    foreach (scandir($dir) as $f) {
        if ($f !== '.' and $f !== '..') {
            $versions[] = (object)[
                'version' => getVersion($f),
                'link' => "https://l2jserver.com/files/binary/$type/$f",
                'date' => date(DateTime::ATOM, filemtime("$dir/$f"))
            ];
        }
    }
    return $versions;
}

function getVersion($name) {
    $matches = [];
    preg_match('/.*-(\d.*)\.zip/', $name, $matches);
    return $matches[1];
}
