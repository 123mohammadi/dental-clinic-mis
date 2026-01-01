<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public function __construct()
    {
        // Allow all authenticated users to access settings, but restrict certain actions to admins
    }

    public function index()
    {
        $clinicName = Setting::get('clinic_name', 'محمدالله محمدی د غاښونو کلینک');
        $clinicLogo = Setting::get('clinic_logo', '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1');

        // Check if logo file exists based on path type
        $logoWarning = null;
        if (str_starts_with($clinicLogo, '/build/assets/logos/')) {
            // Uploaded logo in public build assets logos
            $relativePath = str_replace('/build/assets/logos/', 'build/assets/logos/', $clinicLogo);
            $fullPath = public_path($relativePath);
            if (!file_exists($fullPath)) {
                $logoWarning = 'لوګو فایل نه موندل شو. لطفاً یو نوی لوګو اپلوډ کړئ.';
                $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
            }
        } elseif (str_starts_with($clinicLogo, '/build/assets/')) {
            // Default or build assets logo
            $relativePath = str_replace('/build/assets/', 'build/assets/', $clinicLogo);
            $fullPath = public_path($relativePath);
            if (!file_exists($fullPath)) {
                $logoWarning = 'لوګو فایل نه موندل شو. لطفاً یو نوی لوګو اپلوډ کړئ.';
                $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
            }
        } else {
            // Invalid path, use default
            $logoWarning = 'لوګو فایل نه موندل شو. لطفاً یو نوی لوګو اپلوډ کړئ.';
            $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
        }

        $theme = Setting::get('theme', 'light');

        // Clinic Information
        $clinicPhone = Setting::get('clinic_phone', '');
        $clinicEmail = Setting::get('clinic_email', '');
        $clinicAddress = Setting::get('clinic_address', '');
        $clinicWebsite = Setting::get('clinic_website', '');

        // Working Hours
        $workingHours = Setting::get('working_hours', [
            'monday' => ['open' => '09:00', 'close' => '17:00', 'closed' => false],
            'tuesday' => ['open' => '09:00', 'close' => '17:00', 'closed' => false],
            'wednesday' => ['open' => '09:00', 'close' => '17:00', 'closed' => false],
            'thursday' => ['open' => '09:00', 'close' => '17:00', 'closed' => false],
            'friday' => ['open' => '09:00', 'close' => '17:00', 'closed' => false],
            'saturday' => ['open' => '09:00', 'close' => '13:00', 'closed' => false],
            'sunday' => ['open' => '00:00', 'close' => '00:00', 'closed' => true],
        ]);

        // Appointment Settings
        $defaultAppointmentDuration = Setting::get('default_appointment_duration', 30);
        $appointmentBufferTime = Setting::get('appointment_buffer_time', 15);
        $maxAdvanceBookingDays = Setting::get('max_advance_booking_days', 90);

        // Emergency Contact
        $emergencyPhone = Setting::get('emergency_phone', '');
        $emergencyContact = Setting::get('emergency_contact', '');

        // System Settings
        $currency = Setting::get('currency', 'AFN');
        $timezone = Setting::get('timezone', 'Asia/Kabul');
        $language = Setting::get('language', 'ps');

        // Billing Settings
        $taxRate = Setting::get('tax_rate', 0);
        $defaultPaymentTerms = Setting::get('default_payment_terms', 30);
        $invoicePrefix = Setting::get('invoice_prefix', 'INV');
        $defaultPaymentMethod = Setting::get('default_payment_method', 'cash');

        // Inventory Settings
        $lowStockThreshold = Setting::get('low_stock_threshold', 10);
        $expirationAlertDays = Setting::get('expiration_alert_days', 30);
        $autoReorderEnabled = Setting::get('auto_reorder_enabled', false);

        // Notification Settings
        $appointmentReminderHours = Setting::get('appointment_reminder_hours', 24);
        $paymentReminderDays = Setting::get('payment_reminder_days', 7);
        $emailNotificationsEnabled = Setting::get('email_notifications_enabled', true);
        $smsNotificationsEnabled = Setting::get('sms_notifications_enabled', false);
        $whatsappNotificationsEnabled = Setting::get('whatsapp_notifications_enabled', false);

        // Patient Settings
        $patientIdPrefix = Setting::get('patient_id_prefix', 'PAT');
        $requireConsent = Setting::get('require_consent', true);
        $defaultPatientStatus = Setting::get('default_patient_status', 'active');

        // Treatment Settings
        $defaultFollowUpDays = Setting::get('default_follow_up_days', 30);
        $treatmentCompletionReminder = Setting::get('treatment_completion_reminder', 7);
        $defaultTreatmentDuration = Setting::get('default_treatment_duration', 60);

        // Security Settings
        $passwordMinLength = Setting::get('password_min_length', 8);
        $sessionTimeout = Setting::get('session_timeout', 60);
        $twoFactorEnabled = Setting::get('two_factor_enabled', false);

        // Integration Settings
        $whatsappApiKey = Setting::get('whatsapp_api_key', '');
        $emailServiceProvider = Setting::get('email_service_provider', 'smtp');

        // Report Settings
        $defaultReportPeriod = Setting::get('default_report_period', 'monthly');
        $autoBackupEnabled = Setting::get('auto_backup_enabled', true);
        $backupFrequency = Setting::get('backup_frequency', 'daily');

        // Doctor Salary Settings
        $defaultDoctorBaseSalary = Setting::get('default_doctor_base_salary', 50000);
        $salaryCalculationPeriod = Setting::get('salary_calculation_period', 'monthly');
        $treatmentCommissionRate = Setting::get('treatment_commission_rate', 30);
        $productSalesCommission = Setting::get('product_sales_commission', 10);
        $referralCommission = Setting::get('referral_commission', 5);
        $overtimeRate = Setting::get('overtime_rate', 50);
        $leaveDeductionRate = Setting::get('leave_deduction_rate', 100);
        $bonusEligibilityThreshold = Setting::get('bonus_eligibility_threshold', 100000);
        $salaryPaymentDay = Setting::get('salary_payment_day', 30);
        $autoSalaryCalculation = Setting::get('auto_salary_calculation', true);

        // User Accounts & Permissions Settings
        $defaultUserRole = Setting::get('default_user_role', 'staff');
        $requireStrongPasswords = Setting::get('require_strong_passwords', true);
        $accountLockoutThreshold = Setting::get('account_lockout_threshold', 5);
        $accountLockoutDuration = Setting::get('account_lockout_duration', 30);
        $sessionTimeoutMinutes = Setting::get('session_timeout_minutes', 60);
        $passwordExpiryDays = Setting::get('password_expiry_days', 90);
        $twoFactorRequired = Setting::get('two_factor_required', false);

        // Receipt Format Settings
        $receiptLogoEnabled = Setting::get('receipt_logo_enabled', true);
        $receiptHeaderText = Setting::get('receipt_header_text', 'د غاښونو کلینیک رسید');
        $receiptFooterText = Setting::get('receipt_footer_text', 'مننه چې زموږ کلینیک ته راغلئ');
        $receiptShowTaxDetails = Setting::get('receipt_show_tax_details', true);
        $receiptShowDiscounts = Setting::get('receipt_show_discounts', true);
        $receiptPaperSize = Setting::get('receipt_paper_size', 'a4');
        $receiptFontSize = Setting::get('receipt_font_size', 'medium');

        // Discount Policy Settings
        $discountEnabled = Setting::get('discount_enabled', true);
        $maxDiscountPercentage = Setting::get('max_discount_percentage', 50);
        $discountRequiresApproval = Setting::get('discount_requires_approval', true);
        $loyaltyDiscountEnabled = Setting::get('loyalty_discount_enabled', true);
        $seasonalDiscountEnabled = Setting::get('seasonal_discount_enabled', false);
        $bulkDiscountEnabled = Setting::get('bulk_discount_enabled', false);
        $referralDiscountEnabled = Setting::get('referral_discount_enabled', true);

        // Leave Policy Settings
        $annualLeaveDays = Setting::get('annual_leave_days', 30);
        $sickLeaveDays = Setting::get('sick_leave_days', 12);
        $maternityLeaveDays = Setting::get('maternity_leave_days', 90);
        $emergencyLeaveDays = Setting::get('emergency_leave_days', 5);
        $leaveCarryForwardLimit = Setting::get('leave_carry_forward_limit', 10);
        $leaveNoticePeriod = Setting::get('leave_notice_period', 7);
        $leaveRequiresApproval = Setting::get('leave_requires_approval', true);

        return view('settings.index', compact(
            'clinicName', 'clinicLogo', 'logoWarning', 'theme',
            'clinicPhone', 'clinicEmail', 'clinicAddress', 'clinicWebsite',
            'workingHours', 'defaultAppointmentDuration', 'appointmentBufferTime', 'maxAdvanceBookingDays',
            'emergencyPhone', 'emergencyContact',
            'currency', 'timezone', 'language',
            'taxRate', 'defaultPaymentTerms', 'invoicePrefix', 'defaultPaymentMethod',
            'lowStockThreshold', 'expirationAlertDays', 'autoReorderEnabled',
            'appointmentReminderHours', 'paymentReminderDays', 'emailNotificationsEnabled', 'smsNotificationsEnabled', 'whatsappNotificationsEnabled',
            'patientIdPrefix', 'requireConsent', 'defaultPatientStatus',
            'defaultFollowUpDays', 'treatmentCompletionReminder', 'defaultTreatmentDuration',
            'passwordMinLength', 'sessionTimeout', 'twoFactorEnabled',
            'whatsappApiKey', 'emailServiceProvider',
            'defaultReportPeriod', 'autoBackupEnabled', 'backupFrequency',
            'defaultDoctorBaseSalary', 'salaryCalculationPeriod', 'treatmentCommissionRate', 'productSalesCommission', 'referralCommission',
            'overtimeRate', 'leaveDeductionRate', 'bonusEligibilityThreshold', 'salaryPaymentDay', 'autoSalaryCalculation',
            'annualLeaveDays', 'sickLeaveDays', 'maternityLeaveDays', 'emergencyLeaveDays', 'leaveCarryForwardLimit', 'leaveNoticePeriod', 'leaveRequiresApproval',
            'defaultUserRole', 'requireStrongPasswords', 'accountLockoutThreshold', 'accountLockoutDuration', 'sessionTimeoutMinutes', 'passwordExpiryDays', 'twoFactorRequired',
            'receiptLogoEnabled', 'receiptHeaderText', 'receiptFooterText', 'receiptShowTaxDetails', 'receiptShowDiscounts', 'receiptPaperSize', 'receiptFontSize',
            'discountEnabled', 'maxDiscountPercentage', 'discountRequiresApproval', 'loyaltyDiscountEnabled', 'seasonalDiscountEnabled', 'bulkDiscountEnabled', 'referralDiscountEnabled'
        ));
    }

    public function update(Request $request)
    {
        $rules = [
            'theme' => 'required|in:light,dark,color',
            'clinic_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        // Admin-only settings
        if (Auth::check() && Auth::user()->role === 'admin') {
            $rules = array_merge($rules, [
                'clinic_name' => 'required|string|max:255',
                'clinic_phone' => 'nullable|string|max:20',
                'clinic_email' => 'nullable|email|max:255',
                'clinic_address' => 'nullable|string|max:500',
                'clinic_website' => 'nullable|url|max:255',
                'working_hours' => 'nullable|array',
                'default_appointment_duration' => 'nullable|integer|min:15|max:480',
                'appointment_buffer_time' => 'nullable|integer|min:0|max:120',
                'max_advance_booking_days' => 'nullable|integer|min:1|max:365',
                'emergency_phone' => 'nullable|string|max:20',
                'emergency_contact' => 'nullable|string|max:255',
                'currency' => 'nullable|string|max:3',
                'timezone' => 'nullable|string|max:50',
                'language' => 'nullable|string|max:5',
                // Billing settings
                'tax_rate' => 'nullable|numeric|min:0|max:100',
                'default_payment_terms' => 'nullable|integer|min:0|max:365',
                'invoice_prefix' => 'nullable|string|max:10',
                'default_payment_method' => 'nullable|string|in:cash,card,bank_transfer,insurance',
                // Inventory settings
                'low_stock_threshold' => 'nullable|integer|min:0',
                'expiration_alert_days' => 'nullable|integer|min:0',
                'auto_reorder_enabled' => 'nullable|boolean',
                // Notification settings
                'appointment_reminder_hours' => 'nullable|integer|min:1|max:168',
                'payment_reminder_days' => 'nullable|integer|min:1|max:90',
                'email_notifications_enabled' => 'nullable|boolean',
                'sms_notifications_enabled' => 'nullable|boolean',
                'whatsapp_notifications_enabled' => 'nullable|boolean',
                // Patient settings
                'patient_id_prefix' => 'nullable|string|max:10',
                'require_consent' => 'nullable|boolean',
                'default_patient_status' => 'nullable|string|in:active,inactive',
                // Treatment settings
                'default_follow_up_days' => 'nullable|integer|min:1|max:365',
                'treatment_completion_reminder' => 'nullable|integer|min:1|max:90',
                'default_treatment_duration' => 'nullable|integer|min:15|max:480',
                // Security settings
                'password_min_length' => 'nullable|integer|min:6|max:32',
                'session_timeout' => 'nullable|integer|min:15|max:480',
                'two_factor_enabled' => 'nullable|boolean',
                // Integration settings
                'whatsapp_api_key' => 'nullable|string|max:255',
                'email_service_provider' => 'nullable|string|in:smtp,mailgun,sendgrid',
                // Report settings
                'default_report_period' => 'nullable|string|in:daily,weekly,monthly,quarterly,yearly',
                'auto_backup_enabled' => 'nullable|boolean',
                'backup_frequency' => 'nullable|string|in:daily,weekly,monthly',
                // Doctor salary settings
                'default_doctor_base_salary' => 'nullable|numeric|min:0',
                'salary_calculation_period' => 'nullable|string|in:monthly,weekly,daily',
                'treatment_commission_rate' => 'nullable|numeric|min:0|max:100',
                'product_sales_commission' => 'nullable|numeric|min:0|max:100',
                'referral_commission' => 'nullable|numeric|min:0|max:100',
                'overtime_rate' => 'nullable|numeric|min:0',
                'leave_deduction_rate' => 'nullable|numeric|min:0',
                'bonus_eligibility_threshold' => 'nullable|numeric|min:0',
                'salary_payment_day' => 'nullable|integer|min:1|max:31',
                'auto_salary_calculation' => 'nullable|boolean',
                // Leave policy settings
                'annual_leave_days' => 'nullable|integer|min:0|max:365',
                'sick_leave_days' => 'nullable|integer|min:0|max:365',
                'maternity_leave_days' => 'nullable|integer|min:0|max:365',
                'emergency_leave_days' => 'nullable|integer|min:0|max:30',
                'leave_carry_forward_limit' => 'nullable|integer|min:0|max:30',
                'leave_notice_period' => 'nullable|integer|min:0|max:30',
                'leave_requires_approval' => 'nullable|boolean',
                // User accounts & permissions settings
                'default_user_role' => 'nullable|string|in:admin,doctor,receptionist,staff',
                'require_strong_passwords' => 'nullable|boolean',
                'account_lockout_threshold' => 'nullable|integer|min:1|max:10',
                'account_lockout_duration' => 'nullable|integer|min:5|max:1440',
                'session_timeout_minutes' => 'nullable|integer|min:15|max:480',
                'password_expiry_days' => 'nullable|integer|min:30|max:365',
                'two_factor_required' => 'nullable|boolean',
                // Receipt format settings
                'receipt_logo_enabled' => 'nullable|boolean',
                'receipt_header_text' => 'nullable|string|max:255',
                'receipt_footer_text' => 'nullable|string|max:255',
                'receipt_show_tax_details' => 'nullable|boolean',
                'receipt_show_discounts' => 'nullable|boolean',
                'receipt_paper_size' => 'nullable|string|in:a4,a5,letter',
                'receipt_font_size' => 'nullable|string|in:small,medium,large',
                // Discount policy settings
                'discount_enabled' => 'nullable|boolean',
                'max_discount_percentage' => 'nullable|numeric|min:0|max:100',
                'discount_requires_approval' => 'nullable|boolean',
                'loyalty_discount_enabled' => 'nullable|boolean',
                'seasonal_discount_enabled' => 'nullable|boolean',
                'bulk_discount_enabled' => 'nullable|boolean',
                'referral_discount_enabled' => 'nullable|boolean',
            ]);
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Update theme (available to all users)
        Setting::set('theme', $request->theme);

        // Update admin settings
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Basic clinic info
            Setting::set('clinic_name', $request->clinic_name);
            Setting::set('clinic_phone', $request->clinic_phone);
            Setting::set('clinic_email', $request->clinic_email);
            Setting::set('clinic_address', $request->clinic_address);
            Setting::set('clinic_website', $request->clinic_website);

            // Working hours
            if ($request->has('working_hours')) {
                Setting::set('working_hours', $request->working_hours, 'json');
            }

            // Appointment settings
            Setting::set('default_appointment_duration', $request->default_appointment_duration);
            Setting::set('appointment_buffer_time', $request->appointment_buffer_time);
            Setting::set('max_advance_booking_days', $request->max_advance_booking_days);

            // Emergency contact
            Setting::set('emergency_phone', $request->emergency_phone);
            Setting::set('emergency_contact', $request->emergency_contact);

            // System settings
            Setting::set('currency', $request->currency);
            Setting::set('timezone', $request->timezone);
            Setting::set('language', $request->language);

            // Billing settings
            Setting::set('tax_rate', $request->tax_rate);
            Setting::set('default_payment_terms', $request->default_payment_terms);
            Setting::set('invoice_prefix', $request->invoice_prefix);
            Setting::set('default_payment_method', $request->default_payment_method);

            // Inventory settings
            Setting::set('low_stock_threshold', $request->low_stock_threshold);
            Setting::set('expiration_alert_days', $request->expiration_alert_days);
            Setting::set('auto_reorder_enabled', $request->auto_reorder_enabled);

            // Notification settings
            Setting::set('appointment_reminder_hours', $request->appointment_reminder_hours);
            Setting::set('payment_reminder_days', $request->payment_reminder_days);
            Setting::set('email_notifications_enabled', $request->email_notifications_enabled);
            Setting::set('sms_notifications_enabled', $request->sms_notifications_enabled);
            Setting::set('whatsapp_notifications_enabled', $request->whatsapp_notifications_enabled);

            // Patient settings
            Setting::set('patient_id_prefix', $request->patient_id_prefix);
            Setting::set('require_consent', $request->require_consent);
            Setting::set('default_patient_status', $request->default_patient_status);

            // Treatment settings
            Setting::set('default_follow_up_days', $request->default_follow_up_days);
            Setting::set('treatment_completion_reminder', $request->treatment_completion_reminder);
            Setting::set('default_treatment_duration', $request->default_treatment_duration);

            // Security settings
            Setting::set('password_min_length', $request->password_min_length);
            Setting::set('session_timeout', $request->session_timeout);
            Setting::set('two_factor_enabled', $request->two_factor_enabled);

            // Integration settings
            Setting::set('whatsapp_api_key', $request->whatsapp_api_key);
            Setting::set('email_service_provider', $request->email_service_provider);

            // Report settings
            Setting::set('default_report_period', $request->default_report_period);
            Setting::set('auto_backup_enabled', $request->auto_backup_enabled);
            Setting::set('backup_frequency', $request->backup_frequency);

            // Doctor salary settings
            Setting::set('default_doctor_base_salary', $request->default_doctor_base_salary);
            Setting::set('salary_calculation_period', $request->salary_calculation_period);
            Setting::set('treatment_commission_rate', $request->treatment_commission_rate);
            Setting::set('product_sales_commission', $request->product_sales_commission);
            Setting::set('referral_commission', $request->referral_commission);
            Setting::set('overtime_rate', $request->overtime_rate);
            Setting::set('leave_deduction_rate', $request->leave_deduction_rate);
            Setting::set('bonus_eligibility_threshold', $request->bonus_eligibility_threshold);
            Setting::set('salary_payment_day', $request->salary_payment_day);
            Setting::set('auto_salary_calculation', $request->auto_salary_calculation);

            // Leave policy settings
            Setting::set('annual_leave_days', $request->annual_leave_days);
            Setting::set('sick_leave_days', $request->sick_leave_days);
            Setting::set('maternity_leave_days', $request->maternity_leave_days);
            Setting::set('emergency_leave_days', $request->emergency_leave_days);
            Setting::set('leave_carry_forward_limit', $request->leave_carry_forward_limit);
            Setting::set('leave_notice_period', $request->leave_notice_period);
            Setting::set('leave_requires_approval', $request->leave_requires_approval);

            // User accounts & permissions settings
            Setting::set('default_user_role', $request->default_user_role);
            Setting::set('require_strong_passwords', $request->require_strong_passwords);
            Setting::set('account_lockout_threshold', $request->account_lockout_threshold);
            Setting::set('account_lockout_duration', $request->account_lockout_duration);
            Setting::set('session_timeout_minutes', $request->session_timeout_minutes);
            Setting::set('password_expiry_days', $request->password_expiry_days);
            Setting::set('two_factor_required', $request->two_factor_required);

            // Receipt format settings
            Setting::set('receipt_logo_enabled', $request->receipt_logo_enabled);
            Setting::set('receipt_header_text', $request->receipt_header_text);
            Setting::set('receipt_footer_text', $request->receipt_footer_text);
            Setting::set('receipt_show_tax_details', $request->receipt_show_tax_details);
            Setting::set('receipt_show_discounts', $request->receipt_show_discounts);
            Setting::set('receipt_paper_size', $request->receipt_paper_size);
            Setting::set('receipt_font_size', $request->receipt_font_size);

            // Discount policy settings
            Setting::set('discount_enabled', $request->discount_enabled);
            Setting::set('max_discount_percentage', $request->max_discount_percentage);
            Setting::set('discount_requires_approval', $request->discount_requires_approval);
            Setting::set('loyalty_discount_enabled', $request->loyalty_discount_enabled);
            Setting::set('seasonal_discount_enabled', $request->seasonal_discount_enabled);
            Setting::set('bulk_discount_enabled', $request->bulk_discount_enabled);
            Setting::set('referral_discount_enabled', $request->referral_discount_enabled);

            // Handle logo upload
            if ($request->hasFile('clinic_logo')) {
                if (!$request->file('clinic_logo')->isValid()) {
                    return back()->withErrors(['clinic_logo' => 'د لوګو فایل ناسم دی. لطفاً یو معتبر فایل انتخاب کړئ.']);
                }

                try {
                    // Delete old logo if exists
                    $oldLogo = Setting::get('clinic_logo');
                    if ($oldLogo) {
                        if (str_starts_with($oldLogo, '/storage/')) {
                            $storagePath = str_replace('/storage/', '', $oldLogo);
                            if (Storage::disk('public')->exists($storagePath)) {
                                Storage::disk('public')->delete($storagePath);
                            }
                        } elseif (str_starts_with($oldLogo, '/build/assets/')) {
                            $publicPath = public_path(str_replace('/build/assets/', 'build/assets/', $oldLogo));
                            if (file_exists($publicPath)) {
                                unlink($publicPath);
                            }
                        }
                    }

                    // Store new logo in public/build/assets/logos/
                    $directory = public_path('build/assets/logos');
                    if (!file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $originalName = $request->file('clinic_logo')->getClientOriginalName();
                    $sanitizedName = preg_replace('/[^A-Za-z0-9\-_.]/', '', $originalName);
                    $filename = time() . '_' . $sanitizedName;
                    $request->file('clinic_logo')->move($directory, $filename);
                    $fullPath = $directory . '/' . $filename;
                    if (file_exists($fullPath)) {
                        Setting::set('clinic_logo', '/build/assets/logos/' . $filename);
                    } else {
                        return back()->withErrors(['clinic_logo' => 'لوګو اپلوډ نه شو. لطفاً بیا هڅه وکړئ.']);
                    }
                } catch (\Exception $e) {
                    return back()->withErrors(['clinic_logo' => 'لوګو اپلوډ کې ستونزه رامنځته شوه: ' . $e->getMessage()]);
                }
            }
        }

        return back()->with('success', 'تنظیمات په بریالیتوب سره تازه شول');
    }
}