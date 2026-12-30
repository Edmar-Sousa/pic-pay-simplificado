<?php declare(strict_types=1);


namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\Authentication;
use Api\Application\Entities\User;


interface TokenUseCaseContract
{

    /**
     * @param User $user
     * @param int $now
     * @return string
     */
    public function generateAccessToken(User $user, int $now): string;


    /**
     * @param User $user
     * @param int $now
     * 
     * @return string
     */
    public function generateRefreshToken(User $user, int $now): string;


    /**
     * @param string $userId
     * @return Authentication
     */
    public function refreshAccessToken(string $userId): Authentication;
}
