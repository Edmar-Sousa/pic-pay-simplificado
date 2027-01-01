<?php declare(strict_types=1);


namespace Api\Application\Entities;



class Token 
{


    /**
     * @param int $iat
     * @param int $nbf
     * @param int $exp
     * @param object{
     *    id: string,
     *    name: string,
     *    type: string,
     * } $user
     */
    public function __construct(
        public int $iat,
        public int $nbf,
        public int $exp,

        public object $user,
    ) 
    {
        $this->iat = $iat;
        $this->nbf = $nbf;
        $this->exp = $exp;

        $this->user = $user;
    }

}
