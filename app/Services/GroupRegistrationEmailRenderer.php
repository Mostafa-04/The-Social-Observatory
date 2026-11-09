<?php

namespace App\Services;

use App\Models\GroupRegistration;

class GroupRegistrationEmailRenderer
{
    public function render(
        string $message,
        GroupRegistration $registration
    ): string {

        $group = config(
            'group_transfers.' . $registration->original_group_type
        );

        if (!$group) {
            throw new \RuntimeException(
                "Aucune correspondance trouvée pour cette inscription."
            );
        }

        $variables = [
            '{{recipient_name}}' => e($registration->full_name),
            '{{recipient_email}}' => e($registration->email),
            '{{old_group}}' => e($group['old_group']),
            '{{new_group}}' => e($group['new_group']),
            '{{group_scope}}' => e($group['scope']),
        ];

        return str_replace(
    array_keys($variables),
    array_values($variables),
    $message
);
    }
}