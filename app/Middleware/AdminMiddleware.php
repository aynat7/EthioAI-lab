<?php
declare(strict_types=1);

function require_admin(array $user): void
{
    require_role(['admin'], $user);
}
