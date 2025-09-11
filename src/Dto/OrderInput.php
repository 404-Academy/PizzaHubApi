<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class OrderInput
{
    #[Assert\NotBlank]
    #[Assert\Count(min: 1)]
    #[Assert\All([
        new Assert\Type('integer'),
        new Assert\NotNull()
    ])]
    public array $pizzaIds = [];
}
