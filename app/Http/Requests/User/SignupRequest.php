<?php

namespace App\Http\Requests\User;

use App\Models\BasicSettings\Basic;
use App\Rules\NoControlCharsRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignupRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
    $recaptchaStatus = Basic::query()->pluck('google_recaptcha_status')->first();

    return [
      'profile_mode' => 'required|in:job_seeker,gig_freelancer,both,employer',
      'first_name' => 'required|max:255',
      'last_name' => 'required|max:255',
      'username' => 'required_unless:profile_mode,employer|nullable|unique:users|max:255',
      'email_address' => ['required', 'email:rfc', 'unique:users', 'max:255', new NoControlCharsRule()],
      'phone_number' => 'required|max:255',
      'password' => ['required', 'confirmed', Password::defaults()],
      'password_confirmation' => 'required',
      'representative_position' => 'required_if:profile_mode,employer|nullable|max:255',
      'company_name' => 'required_if:profile_mode,employer|nullable|max:255',
      'industry' => 'required_if:profile_mode,employer|nullable|max:255',
      'employee_count' => 'required_if:profile_mode,employer|nullable|max:255',
      'employer_type' => 'required_if:profile_mode,employer|nullable|max:255',
      'website' => 'nullable|max:255',
      'hear_about' => 'nullable|max:255',
      'contact_person' => 'required_if:profile_mode,employer|nullable|max:255',
      'notification_email' => ['required_if:profile_mode,employer', 'nullable', 'email', 'max:255', new NoControlCharsRule()],
      'country_code' => 'nullable|max:255',
      'company_phone' => 'required_if:profile_mode,employer|nullable|max:255',
      'country' => 'required_if:profile_mode,employer|nullable|max:255',
      'address' => 'required_if:profile_mode,employer|nullable',
      'terms_accepted' => 'exclude_unless:profile_mode,employer|required|accepted',
      'privacy_accepted' => 'exclude_unless:profile_mode,employer|required|accepted',
      'g-recaptcha-response' => ($recaptchaStatus == 1) ? 'required|captcha' : ''
    ];
  }

  /**
   * Get the validation messages that apply to the request.
   *
   * @return array
   */
  public function messages()
  {
    $recaptchaStatus = Basic::query()->pluck('google_recaptcha_status')->first();

    return [
      'password_confirmation.required' => 'The confirm password field is required.',
      'g-recaptcha-response.required' => ($recaptchaStatus == 1) ? 'Please verify that you are not a robot.' : '',
      'g-recaptcha-response.captcha' => ($recaptchaStatus == 1) ? 'Captcha error! try again later or contact site admin.' : ''
    ];
  }
}
