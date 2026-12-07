<?php

namespace App;

enum PartnershipType: string
{
    case BuyerDistributor = 'buyer_distributor';
    case SupplierVendor = 'supplier_vendor';
    case Investment = 'investment';
    case Technology = 'technology';
    case Other = 'other';

    public function label(string $locale = 'id'): string
    {
        return match ($this) {
            self::BuyerDistributor => $locale === 'en' ? 'Buyer / distributor' : 'Buyer / distributor',
            self::SupplierVendor => $locale === 'en' ? 'Supplier / vendor' : 'Supplier / vendor',
            self::Investment => $locale === 'en' ? 'Investment' : 'Investasi',
            self::Technology => $locale === 'en' ? 'Technology' : 'Teknologi',
            self::Other => $locale === 'en' ? 'Other' : 'Lainnya',
        };
    }
}
