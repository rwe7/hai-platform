<?php

namespace humhub\modules\prototype\repositories;

use humhub\modules\prototype\domain\EventDetails;

interface EventRepositoryInterface
{
    public function findDetailsById(string $id): ?EventDetails;

    public function findDefaultDetails(): ?EventDetails;
}
