<?php declare(strict_types=1);

namespace Api\Application\Entities;

use JsonSerializable;

/**
 * @template T
 */
class Pagination implements JsonSerializable
{

    /**
     * @param int $page
     * @param int $perPage
     * @param array<T> $data
     */
    public function __construct(
        private int $page,
        private int $perPage,
        private array $data,
    )
    {
        $this->page = $page;
        $this->perPage = $perPage;
        $this->data = $data;
    }


    /**
     * @return array{
     *  per_page: int,
     *  page: int, 
     *  data: T, 
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'page' => $this->page,
            'per_page' => $this->perPage,
            'data' => $this->data,
        ];
    }

}

