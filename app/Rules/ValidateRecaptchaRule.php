<?php
namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidateRecaptchaRule implements Rule 
{
    public function passes($attribute, $value): bool 
    {
        if (empty($value)) {
            return false;
        }

        try {
            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $data = [
                'secret' => config('core.secret_key_recaptcha'),
                'response' => $value,
                'remoteip' => request()->ip()
            ];
            
            $options = [
                'http' => [
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'method' => 'POST',
                    'content' => http_build_query($data),
                    'timeout' => 10
                ],
            ];
            
            $context = stream_context_create($options);
            $result = @file_get_contents($url, false, $context);
            
            if ($result === false) {
                return false;
            }
            
            $resultJson = json_decode($result);
            
            return isset($resultJson->success) && $resultJson->success === true;
            
        } catch (\Exception $e) {
            return false;
        }
    }

    public function message(): string 
    {
        return 'Vui lòng xác nhận bạn không phải robot.';
    }
}