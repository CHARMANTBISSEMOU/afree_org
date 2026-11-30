<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ChangerRoleUtilisateurRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['role_id' => ['required', 'uuid']]; }
    public function messages(): array { return ['role_id.required' => 'Sélectionne un rôle.', 'role_id.uuid' => 'Le rôle sélectionné est invalide.']; }
}
