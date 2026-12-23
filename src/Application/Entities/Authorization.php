<?php declare(strict_types=1);


namespace Api\Application\Entities;


final class Authorization
{

    /**
     * @param string $status
     * @param object{
     *  authorization: bool
     * } $data
     */
    public function __construct(
        public string $status,
        public object $data,
    )
    {
        $this->status = $status;
        $this->data = $data;
    }
    
}
