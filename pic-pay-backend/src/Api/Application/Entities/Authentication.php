<?php declare(strict_types=1);


namespace Api\Application\Entities;

use JsonSerializable;


final class Authentication implements JsonSerializable
{

    public function __construct(
        public string $accessToken,
        public ?string $refreshToken = null,
    )
    {
        $this->accessToken = $accessToken;
        $this->refreshToken = $refreshToken;
    }
    


    /**
     * @return array{"access_token": string}
     */
    public function jsonSerialize(): array
    {
        return [
            'access_token' => $this->accessToken,
        ];
    }
}
