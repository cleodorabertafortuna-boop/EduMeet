<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeminarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'speaker' => ['required', 'string', 'max:150'],
            'seminar_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:200'],
            'quota' => ['required', 'integer', 'min:1', 'max:100000'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:seminar_date'],
            'status' => ['required', 'in:draft,open,closed,finished'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori', 'title' => 'judul', 'description' => 'deskripsi',
            'speaker' => 'pembicara', 'seminar_date' => 'tanggal seminar', 'start_time' => 'jam mulai',
            'end_time' => 'jam selesai', 'location' => 'lokasi', 'quota' => 'kuota',
            'registration_deadline' => 'batas pendaftaran', 'poster' => 'poster',
        ];
    }
}
