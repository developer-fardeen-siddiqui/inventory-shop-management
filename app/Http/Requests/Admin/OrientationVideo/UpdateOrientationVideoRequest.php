<?php

namespace App\Http\Requests\Admin\OrientationVideo;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrientationVideoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(!auth()->user()->can('orientation-video-edit'), 403);

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|regex:/^[A-Za-z ]+$/|max:50',
            'upload_video' => 'required|mimes:mp4,avi,mov,wmv,mkv|max:2048|nullable', // allows only video formats and limits size to 2MB (2048 KB)
            'status' => 'in:0,1'
        ];
    }
}
