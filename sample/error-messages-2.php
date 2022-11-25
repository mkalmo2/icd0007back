<?php

header('Content-Type: application/json');

http_response_code(400);

$e1 = new ErrorMessage('error_first_name_length', [2, 20]);
$e2 = new ErrorMessage('error_first_name_length', [3, 23]);

print json_encode(["errors" => [$e1, $e2]]);

class ErrorMessage {

    public string $code;
    public array $params;

    public function __construct(string $code, array $params) {
        $this->code = $code;
        $this->params = $params;
    }
}