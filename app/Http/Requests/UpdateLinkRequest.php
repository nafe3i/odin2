<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->link);
    }

    public function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'url' => 'required|url|unique:links,url,' . $this->link->id . ',id,user_id,' . auth()->id(),
            'categorie_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'url.required' => 'L\'URL est obligatoire.',
            'url.url' => 'L\'URL doit être valide.',
            'url.unique' => 'Cet URL existe déjà dans vos liens.',
            'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'tags.*.exists' => 'Un des tags sélectionnés n\'existe pas.'
        ];
    }
}
