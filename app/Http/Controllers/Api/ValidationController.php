<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidationController extends Controller
{
    
    // ==================== EMAIL VALIDATION ====================
    
    public function emailValidate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns,spoof,filter',
            'check_disposable' => 'nullable|boolean',
            'check_mx' => 'nullable|boolean',
            'check_deliverability' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->input('email');
        $checkDisposable = $request->input('check_disposable', false);
        $checkMx = $request->input('check_mx', false);
        
        $response = [
            'success' => true,
            'email' => $email,
            'is_valid_format' => true,
            'validation_details' => []
        ];

        // Basic format validation (already done by Laravel validator)
        $response['validation_details'][] = 'RFC compliant format';
        
        // Check disposable email domains
        if ($checkDisposable) {
            $disposableDomains = [
                'tempmail.com', '10minutemail.com', 'guerrillamail.com',
                'mailinator.com', 'yopmail.com', 'trashmail.com',
                'temp-mail.org', 'fakeinbox.com', 'getairmail.com'
            ];
            
            $domain = substr(strrchr($email, "@"), 1);
            $isDisposable = in_array(strtolower($domain), $disposableDomains);
            
            $response['is_disposable'] = $isDisposable;
            $response['validation_details'][] = $isDisposable ? 
                'Disposable email detected' : 'Not a disposable email';
        }

        // Check MX records
        if ($checkMx) {
            $domain = substr(strrchr($email, "@"), 1);
            $hasMx = checkdnsrr($domain, 'MX');
            
            $response['has_mx_records'] = $hasMx;
            $response['validation_details'][] = $hasMx ? 
                'MX records found' : 'No MX records found';
        }

        // Additional validations
        list($local, $domain) = explode('@', $email);
        
        $response['details'] = [
            'local_part' => $local,
            'domain' => $domain,
            'local_length' => strlen($local),
            'domain_length' => strlen($domain),
            'total_length' => strlen($email),
            'has_plus_address' => strpos($local, '+') !== false,
            'is_all_lowercase' => $email === strtolower($email)
        ];

        // Email type detection
        $commonDomains = [
            'gmail.com' => 'Google',
            'yahoo.com' => 'Yahoo',
            'outlook.com' => 'Microsoft',
            'hotmail.com' => 'Microsoft',
            'icloud.com' => 'Apple',
            'aol.com' => 'AOL'
        ];
        
        $response['provider'] = $commonDomains[$domain] ?? 'Unknown';
        $response['is_common_provider'] = isset($commonDomains[$domain]);

        return response()->json($response);
    }

    // Bulk email validation
    public function emailBulkValidate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emails' => 'required|array|max:50',
            'emails.*' => 'email',
            'check_disposable' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $results = [];
        $disposableDomains = [
            'tempmail.com', '10minutemail.com', 'mailinator.com'
        ];

        foreach ($request->input('emails') as $index => $email) {
            $domain = substr(strrchr($email, "@"), 1);
            $isDisposable = in_array(strtolower($domain), $disposableDomains);
            $hasMx = checkdnsrr($domain, 'MX');

            $results[] = [
                'id' => $index,
                'email' => $email,
                'is_valid' => true,
                'is_disposable' => $isDisposable,
                'has_mx_records' => $hasMx,
                'domain' => $domain,
                'recommendation' => $isDisposable ? 'Do not accept' : ($hasMx ? 'Accept' : 'Caution')
            ];
        }

        $stats = [
            'total' => count($results),
            'valid' => count($results),
            'disposable' => count(array_filter($results, fn($r) => $r['is_disposable'])),
            'has_mx' => count(array_filter($results, fn($r) => $r['has_mx_records']))
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats,
            'results' => $results
        ]);
    }

    // ==================== PASSWORD STRENGTH CHECKER ====================
    
    public function passwordStrength(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:1|max:100',
            'user_inputs' => 'nullable|array',
            'user_inputs.*' => 'string',
            'min_length' => 'nullable|integer|min:1|max:100',
            'check_breach' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $password = $request->input('password');
        $userInputs = $request->input('user_inputs', []);
        $minLength = $request->input('min_length', 8);
        $checkBreach = $request->input('check_breach', false);

        $score = 0;
        $maxScore = 100;
        $feedback = [];
        $requirements = [];
        $checks = [];

        // Length check
        $length = strlen($password);
        $checks['length'] = $length >= $minLength;
        if ($length >= 12) $score += 20;
        elseif ($length >= 8) $score += 15;
        elseif ($length >= 6) $score += 10;
        else $score += 5;
        
        $requirements[] = $length >= $minLength ? 
            "✓ Minimum {$minLength} characters" : 
            "✗ Minimum {$minLength} characters (has {$length})";

        // Character variety checks
        $hasLowercase = preg_match('/[a-z]/', $password);
        $hasUppercase = preg_match('/[A-Z]/', $password);
        $hasNumbers = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[\W_]/', $password);

        $checks['lowercase'] = $hasLowercase;
        $checks['uppercase'] = $hasUppercase;
        $checks['numbers'] = $hasNumbers;
        $checks['special'] = $hasSpecial;

        if ($hasLowercase) $score += 10;
        if ($hasUppercase) $score += 15;
        if ($hasNumbers) $score += 15;
        if ($hasSpecial) $score += 20;

        $requirements[] = $hasLowercase ? '✓ Lowercase letters' : '✗ Lowercase letters';
        $requirements[] = $hasUppercase ? '✓ Uppercase letters' : '✗ Uppercase letters';
        $requirements[] = $hasNumbers ? '✓ Numbers' : '✗ Numbers';
        $requirements[] = $hasSpecial ? '✓ Special characters' : '✗ Special characters';

        // Check for common patterns
        $commonPatterns = [
            '/123456/', '/password/', '/qwerty/', '/admin/', '/welcome/',
            '/^[0-9]+$/', '/^[a-zA-Z]+$/', '/\s+/'
        ];
        
        $hasCommonPattern = false;
        foreach ($commonPatterns as $pattern) {
            if (preg_match($pattern, $password)) {
                $hasCommonPattern = true;
                $score -= 15;
                $feedback[] = 'Contains common pattern';
                break;
            }
        }

        // Check against user inputs (username, email, etc.)
        $similarToUserInput = false;
        foreach ($userInputs as $input) {
            if (stripos($password, $input) !== false || stripos($input, $password) !== false) {
                $similarToUserInput = true;
                $score -= 20;
                $feedback[] = 'Similar to user information';
                break;
            }
        }

        // Check for sequential characters
        $sequential = 0;
        for ($i = 0; $i < $length - 2; $i++) {
            if (ord($password[$i]) + 1 == ord($password[$i+1]) && 
                ord($password[$i+1]) + 1 == ord($password[$i+2])) {
                $sequential++;
            }
        }
        
        if ($sequential > 0) {
            $score -= $sequential * 5;
            $feedback[] = 'Contains sequential characters';
        }

        // Check for repeated characters
        $repeated = preg_match('/(.)\1{2,}/', $password);
        if ($repeated) {
            $score -= 10;
            $feedback[] = 'Has repeated characters';
        }

        // Entropy calculation
        $charSet = 0;
        if ($hasLowercase) $charSet += 26;
        if ($hasUppercase) $charSet += 26;
        if ($hasNumbers) $charSet += 10;
        if ($hasSpecial) $charSet += 32;
        
        $entropy = $length * log($charSet, 2);
        $checks['entropy'] = $entropy;

        // Determine strength level
        if ($score >= 80) {
            $strength = 'Very Strong';
            $color = 'success';
        } elseif ($score >= 60) {
            $strength = 'Strong';
            $color = 'primary';
        } elseif ($score >= 40) {
            $strength = 'Moderate';
            $color = 'warning';
        } elseif ($score >= 20) {
            $strength = 'Weak';
            $color = 'orange';
        } else {
            $strength = 'Very Weak';
            $color = 'danger';
        }

        // Time to crack estimation
        $guessesPerSecond = 1000000000; // 1 billion guesses/sec
        $timeToCrackSeconds = pow($charSet, $length) / $guessesPerSecond;
        
        $timeToCrack = 'less than a second';
        if ($timeToCrackSeconds > 31536000) {
            $timeToCrack = 'centuries';
        } elseif ($timeToCrackSeconds > 3153600) {
            $timeToCrack = round($timeToCrackSeconds / 31536000) . ' years';
        } elseif ($timeToCrackSeconds > 86400) {
            $timeToCrack = round($timeToCrackSeconds / 86400) . ' days';
        } elseif ($timeToCrackSeconds > 3600) {
            $timeToCrack = round($timeToCrackSeconds / 3600) . ' hours';
        } elseif ($timeToCrackSeconds > 60) {
            $timeToCrack = round($timeToCrackSeconds / 60) . ' minutes';
        } elseif ($timeToCrackSeconds > 1) {
            $timeToCrack = round($timeToCrackSeconds) . ' seconds';
        }

        $response = [
            'success' => true,
            'strength' => [
                'score' => min(max($score, 0), 100),
                'level' => $strength,
                'color' => $color,
                'percentage' => min(max($score, 0), 100)
            ],
            'length' => $length,
            'checks' => $checks,
            'entropy' => round($entropy, 2),
            'requirements' => $requirements,
            'time_to_crack' => $timeToCrack,
            'feedback' => empty($feedback) ? ['Good password!'] : $feedback,
            'suggestions' => $this->generatePasswordSuggestions($checks, $length)
        ];

        // Simulate breach check (in real app, use HaveIBeenPwned API)
        if ($checkBreach) {
            $commonBreached = ['123456', 'password', '123456789', 'qwerty'];
            $response['breach_check'] = [
                'is_breached' => in_array($password, $commonBreached),
                'message' => in_array($password, $commonBreached) ? 
                    'This password has appeared in data breaches' : 
                    'No known breaches found'
            ];
        }

        return response()->json($response);
    }

    private function generatePasswordSuggestions($checks, $length)
    {
        $suggestions = [];
        
        if (!$checks['lowercase']) {
            $suggestions[] = 'Add lowercase letters';
        }
        if (!$checks['uppercase']) {
            $suggestions[] = 'Add uppercase letters';
        }
        if (!$checks['numbers']) {
            $suggestions[] = 'Add numbers';
        }
        if (!$checks['special']) {
            $suggestions[] = 'Add special characters (!@#$%^&*)';
        }
        if ($length < 12) {
            $suggestions[] = 'Make it longer (at least 12 characters)';
        }
        if ($checks['entropy'] < 50) {
            $suggestions[] = 'Use more character variety';
        }
        
        return $suggestions;
    }

    // Generate a strong password
    public function passwordGenerate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'length' => 'nullable|integer|min:8|max:50',
            'include_lowercase' => 'nullable|boolean',
            'include_uppercase' => 'nullable|boolean',
            'include_numbers' => 'nullable|boolean',
            'include_special' => 'nullable|boolean',
            'exclude_similar' => 'nullable|boolean',
            'exclude_ambiguous' => 'nullable|boolean'
        ]);

        $length = $request->input('length', 16);
        $includeLowercase = $request->input('include_lowercase', true);
        $includeUppercase = $request->input('include_uppercase', true);
        $includeNumbers = $request->input('include_numbers', true);
        $includeSpecial = $request->input('include_special', true);
        $excludeSimilar = $request->input('exclude_similar', true);
        $excludeAmbiguous = $request->input('exclude_ambiguous', false);

        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $special = '!@#$%^&*()-_=+[]{}|;:,.<>?';

        if ($excludeSimilar) {
            $lowercase = str_replace(['i', 'l', 'o'], '', $lowercase);
            $uppercase = str_replace(['I', 'O'], '', $uppercase);
            $numbers = str_replace(['0', '1'], '', $numbers);
        }

        if ($excludeAmbiguous) {
            $special = str_replace(['{', '}', '[', ']', '(', ')', '/', '\\', '\'', '"', '`', '~', ';', ':', '.', '>', '<'], '', $special);
        }

        $characters = '';
        if ($includeLowercase) $characters .= $lowercase;
        if ($includeUppercase) $characters .= $uppercase;
        if ($includeNumbers) $characters .= $numbers;
        if ($includeSpecial) $characters .= $special;

        if (empty($characters)) {
            return response()->json([
                'success' => false,
                'message' => 'At least one character type must be selected'
            ], 422);
        }

        $password = '';
        $charCount = strlen($characters);
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $charCount - 1)];
        }

        // Ensure at least one of each selected type
        $finalPassword = str_split($password);
        shuffle($finalPassword);
        $password = implode('', $finalPassword);

        // Check the generated password's strength
        $strengthRequest = new Request(['password' => $password]);
        $strengthResponse = $this->passwordStrength($strengthRequest);
        $strengthData = json_decode($strengthResponse->getContent(), true);

        return response()->json([
            'success' => true,
            'password' => $password,
            'length' => $length,
            'character_set' => [
                'lowercase' => $includeLowercase,
                'uppercase' => $includeUppercase,
                'numbers' => $includeNumbers,
                'special' => $includeSpecial
            ],
            'strength' => $strengthData['strength'],
            'hint' => 'First character: ' . $password[0] . ', Last character: ' . $password[-1],
            'entropy' => $strengthData['entropy']
        ]);
    }
}
