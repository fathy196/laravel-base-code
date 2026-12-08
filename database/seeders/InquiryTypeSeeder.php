<?php

namespace Database\Seeders;

use App\Models\InquiryType;
use App\Models\Language;
use Illuminate\Database\Seeder;

class InquiryTypeSeeder extends Seeder
{
    public function run(): void
    {
        $en = Language::where('code', 'en')->first() ?? Language::create(['code' => 'en', 'name' => 'English']);
        $ar = Language::where('code', 'ar')->first() ?? Language::create(['code' => 'ar', 'name' => 'العربية']);

        $items = [
            [
                'key' => 'general_inquiry',
                'sort_order' => 1,
                'en' => 'General Inquiry',
                'ar' => 'استفسار عام',
            ],
            [
                'key' => 'technical_support',
                'sort_order' => 2,
                'en' => 'Technical Support',
                'ar' => 'الدعم الفني',
            ],
            [
                'key' => 'complaint',
                'sort_order' => 3,
                'en' => 'Complaint',
                'ar' => 'شكوى',
            ],
            [
                'key' => 'payment_invoice',
                'sort_order' => 4,
                'en' => 'Payment or Invoice',
                'ar' => 'دفعة أو فاتورة',
            ],
            [
                'key' => 'account_data',
                'sort_order' => 5,
                'en' => 'Account & Data',
                'ar' => 'الحساب والبيانات',
            ],
        ];

        foreach ($items as $item) {
            $type = InquiryType::firstOrCreate(
                ['key' => $item['key']],
                ['is_active' => true, 'sort_order' => $item['sort_order']]
            );

            $type->translations()->updateOrCreate(
                ['language_id' => $en->id],
                ['name' => $item['en']]
            );

            $type->translations()->updateOrCreate(
                ['language_id' => $ar->id],
                ['name' => $item['ar']]
            );
        }
    }
}
