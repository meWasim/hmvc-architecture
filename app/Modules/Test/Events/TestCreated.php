<?php

namespace App\Modules\Test\Events;


use App\Modules\Test\Models\Test;


class TestCreated
{

public function __construct(
    public Test $model
)
{}

}

