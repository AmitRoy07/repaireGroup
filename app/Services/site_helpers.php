<?php

use App\Services\SiteContent;

function site_copy(string $group, string $field): string
{
    return app(SiteContent::class)->copy($group, $field);
}
