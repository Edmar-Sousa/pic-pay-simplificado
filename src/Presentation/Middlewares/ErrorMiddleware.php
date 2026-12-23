<?php declare(strict_types=1);

namespace Api\Presentation\Middlewares;

use Api\Exceptions\CustomException;

use Psr\Http\Message\ResponseInterface as ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as RequestInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response;

use Exception;
use function is_string;


class ErrorMiddleware
{
    public function __invoke(RequestInterface $request, RequestHandler $handler): ResponseInterface
    {
        try 
        {
            $response = $handler->handle($request);
            return $response;
        }
        catch (Exception $err) 
        {
            $body = [
                'message' => 'Erro interno do servidor',
            ];

            print_r($err);

            $code = 500;
            $response = new Response();

            if ($err instanceof CustomException) 
            {
                $code = $err->getCode();

                $body['message'] = $err->getMessage();
                $body['errors'] = $err->getMessages();
            }

            $bodyEncoded = json_encode($body);

            if (is_string($bodyEncoded))
                $response->getBody()->write($bodyEncoded);

            $response = $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus($code);

            return $response;
        }
    }
    
}
