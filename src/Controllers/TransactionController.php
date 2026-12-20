<?php declare(strict_types=1);


namespace Api\Controllers;

use Api\DTOs\TransferDTO;
use Api\Entities\Transfer;
use Api\Entities\User;
use Api\Interfaces\UseCases\TransferUseCaseInterface;
use Api\UseCases\AuthenticatedUserUseCase;
use Api\UseCases\TransferUseCase;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class TransactionController extends Controller
{

    private TransferUseCaseInterface $transferUseCase;


    public function __construct()
    {
        $this->transferUseCase = new TransferUseCase();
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


        /**
         * @var User
         */
        $user = $request->getAttribute('authUser');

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
