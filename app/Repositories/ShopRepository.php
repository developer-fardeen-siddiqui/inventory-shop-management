<?php

namespace App\Repositories;

use App\Interfaces\ShopRepositoryInterface;
use App\Models\Shop;

class ShopRepository extends BaseRepository implements ShopRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(Shop $shop)
    {
        parent::__construct($shop);
    }

    /**
     * Extract shop attributes from the incoming request.
     *
     * @param mixed $request
     * @return array
     */
    public function getDataFromRequest($request)
    {
        return $request->only([
            'owner_id',
            'shop_name',
            'shop_code',
            'business_type',
            'gst_number',
            'pan_number',
            'phone',
            'alternate_phone',
            'email',
            'address',
            'country_id',
            'state_id',
            'city_id',
            'postal_code',
            'logo',
            'currency',
            'timezone',
            'financial_year_start',
            'financial_year_end',
            'status',
            'created_by',
            'updated_by',
        ]);
    }
}
