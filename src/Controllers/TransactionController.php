<?php declare(strict_types=1);


namespace Api\Controllers;

use Api\DTOs\TransferDTO;
use Api\Entities\Transfer;
use Api\Interfaces\UseCases\AuthenticatedUserUseCaseInterface;
use Api\Interfaces\UseCases\TransferUseCaseInterface;
use Api\UseCases\AuthenticatedUserUseCase;
use Api\UseCases\TransferUseCase;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class TransactionController extends Controller
{

    private TransferUseCaseInterface $transferUseCase;
    private AuthenticatedUserUseCaseInterface $authenticatedUserUseCase;


    public function __construct()
    {
        $this->transferUseCase = new TransferUseCase();
        $this->authenticatedUserUseCase = new AuthenticatedUserUseCase();
    }


    /**
     * @param Request $request
     * @param Response $response
     */
    public function index(Request $request, Response $response)
    {
        /**
         * @var object{
         *  document: string,
         *  balance: int,
         * }
         */
        $body = json_decode($request->getBody()->getContents());

        $transferDTO = new TransferDTO($body);
        $transferDTO->validate();

        $authHeader = $request->getHeader('Authorization')[0];
        $jwtToken = explode(' ', $authHeader)[1];

        // TODO: Add user in php-di on middleware auth
        $user = $this->authenticatedUserUseCase->authenticatedUser($jwtToken);
        $this->transferUseCase->transfer(
            $user, 
            new Transfer(
                document: $transferDTO->document, 
                balance: $transferDTO->balance,
            )
        );
    
        return $response;
    }

}
