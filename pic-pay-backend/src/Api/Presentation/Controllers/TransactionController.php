<?php declare(strict_types=1);


namespace Api\Presentation\Controllers;

use Api\Application\Contracts\UseCases\PaginationTransactionsUseCaseContracts;
use Api\Presentation\Validators\TransferValidator;
use Api\Application\Entities\Transfer;
use Api\Application\Entities\User;
use Api\Application\Contracts\UseCases\TransferUseCaseInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class TransactionController extends Controller
{


    public function __construct(
        private TransferUseCaseInterface $transferUseCase,
        private PaginationTransactionsUseCaseContracts $paginationTransactionUsePage,
    )
    {
        $this->transferUseCase = $transferUseCase;
        $this->paginationTransactionUsePage = $paginationTransactionUsePage;
    }


    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     */
    public function index(Request $request, Response $response): Response
    {
        /**
         * @var object{
         *  key_type: string,
         *  document: string,
         *  balance: int,
         * }
         */
        $body = json_decode($request->getBody()->getContents());

        $validation = new TransferValidator($body);
        $validation->validate();


        /**
         * @var User
         */
        $user = $request->getAttribute('authUser');

        $transaction = $this->transferUseCase->transfer(
            $user, 
            new Transfer(
                document: $validation->document, 
                balance: $validation->balance,
                keyType: $validation->keyType,
            )
        );
    
        return $this->json($response, $transaction, 200);
    }


    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     */
    public function list(Request $request, Response $response): Response
    {
        $query = $request->getQueryParams();

        $page = $query['page'] ?? 1;
        $perPage = $query['per_page'] ?? 10;

        $pagination = $this->paginationTransactionUsePage->getPaginationTransactions(
            $page, 
            $perPage
        );

        return $this->json($response, $pagination);
    }
}
