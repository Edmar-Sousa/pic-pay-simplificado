<?php declare(strict_types=1);

namespace Api\Presentation\Controllers;


use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class Controller 
{

   /**
    * @param Response $response
    * @param mixed $body
    * @param int $status
    * @param array<string, ?string> $headers
    * @return Response
    */
   final public function json(Response $response, mixed $body, int $status = 200, array $headers = []): Response
   {
        $response = $response
            ->withHeader('Content-Type', 'Application/Json')
            ->withStatus($status);

        foreach ($headers as $key => $value) 
        {
            if ($value)
                $response = $response->withHeader($key,  $value);
        }

        $bodyEncoded = json_encode($body, JSON_THROW_ON_ERROR);
        $response->getBody()->write($bodyEncoded);

        return $response;
   }

}

