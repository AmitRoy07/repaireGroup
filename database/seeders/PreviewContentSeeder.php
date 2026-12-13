<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class PreviewContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing', 'demo']) || Faq::whereNull('category_id')->exists()) {
            return;
        }
        foreach (['Where is service available?' => 'We cover Kolkata and surrounding areas. Provide your PIN code so the team can check your location.', 'What does “from” mean?' => 'It shows the starting price. The final amount depends on the repair and any parts needed. Prices in this preview are examples.', 'Do I need to pay online?' => 'No. The form only requests a visit. It does not collect payment details.', 'Is my appointment confirmed immediately?' => 'No. The date and time are preferences. This local preview saves test requests only and does not arrange real visits.'] as $question => $answer) {
            Faq::create(compact('question', 'answer') + ['active' => true]);
        }
    }
}
