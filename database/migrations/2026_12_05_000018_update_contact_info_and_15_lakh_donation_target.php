<?php

use App\Models\EventSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update support email, phone number, and Science Lab fundraising target
     * to ₹15,00,000 (15 Lakhs) in existing environments.
     */
    public function up(): void
    {
        if (! Schema::hasTable('event_settings')) {
            return;
        }

        EventSetting::set('support_email', 'Joygivers2022@gmail.com', 'Support contact for ticket enquiries');
        EventSetting::set('support_phone', '+91 98951 26810', 'Support phone line');
        EventSetting::set('donation_target_paise', '150000000', 'Fundraising target in paise (₹15,00,000 / 15 Lakh)');
    }

    public function down(): void
    {
        if (! Schema::hasTable('event_settings')) {
            return;
        }

        EventSetting::set('support_email', 'events@joygivers.org', 'Support contact for ticket enquiries');
        EventSetting::set('support_phone', '+91 7736606506', 'Support phone line');
        EventSetting::set('donation_target_paise', '100000000', 'Fundraising target in paise (₹10,00,000 / 10 Lakh)');
    }
};
