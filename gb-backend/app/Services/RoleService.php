<?php

namespace App\Services;

interface RoleService extends ModelService {
    // FETCH PERMISSIONS
    public function permissions(): array;
}