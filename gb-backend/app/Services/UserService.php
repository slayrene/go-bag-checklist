<?php

namespace App\Services;

interface UserService extends ModelService {
    public function gobags($id);
    public function getCount(): int;
}
