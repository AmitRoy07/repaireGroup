<?php

namespace App\Support;

use App\Models;

class AdminPermissions
{
    public const MODULES = [
        'bookings' => [Models\Booking::class, 'Bookings'],
        'enquiries' => [Models\Enquiry::class, 'Enquiries'],
        'customers' => [Models\Customer::class, 'Customers'],
        'appliances' => [Models\Appliance::class, 'Appliances'],
        'technicians' => [Models\Technician::class, 'Technicians'],
        'categories' => [Models\Category::class, 'Categories'],
        'services' => [Models\Service::class, 'Services'],
        'amc_plans' => [Models\AmcPlan::class, 'AMC plans'],
        'service_areas' => [Models\ServiceArea::class, 'Service areas'],
        'reviews' => [Models\Testimonial::class, 'Customer reviews'],
        'trust_points' => [Models\TrustPoint::class, 'Why Choose Us'],
        'site_pages' => [Models\SitePage::class, 'Site pages and SEO'],
        'settings' => [Models\Setting::class, 'Business settings'],
        'redirects' => [Models\RedirectRule::class, 'URL redirects'],
    ];

    public static function moduleFor(string $model): ?string
    {
        foreach (self::MODULES as $key => [$class]) {
            if ($class === $model) {
                return $key;
            }
        }

        return null;
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::MODULES as $key => [, $label]) {
            $options[$key.'_view'] = $label.' — view';
            $options[$key.'_manage'] = $label.' — manage';
        }

        return $options;
    }

    public static function sanitize(mixed $permissions): array
    {
        return is_array($permissions)
            ? array_values(array_intersect(array_keys(self::options()), $permissions))
            : [];
    }
}
