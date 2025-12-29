<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentReminder;
use App\Models\TreatmentFollowUp;
use App\Models\PatientReview;
use App\Models\HealthMessage;
use App\Models\PatientLoyalty;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use App\Models\AuditLog;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PatientEngagementController extends Controller
{
    /**
     * Dashboard overview for patient engagement
     */
    public function index()
    {
        $user = Auth::user();
        Log::info('PatientEngagement index accessed by user', [
            'user_id' => $user->id,
            'user_roles' => $user->roles->pluck('name')->toArray(),
            'user_role' => $user->role,
        ]);

        // No additional authorization needed, middleware handles roles

        if ($user->role === 'patient') {
            // For patients, show their own data
            $patient = Patient::where('email', $user->email)->first();
            if (!$patient) {
                abort(404, 'Patient record not found.');
            }

            $totalReminders = $patient->appointmentReminders()->count();
            $pendingReminders = $patient->appointmentReminders()->pending()->count();
            $sentReminders = $patient->appointmentReminders()->sent()->count();

            $totalFollowUps = $patient->treatments()->with('followUps')->get()->pluck('followUps')->flatten()->count();
            $pendingFollowUps = $patient->treatments()->with('followUps')->get()->pluck('followUps')->flatten()->where('status', 'pending')->count();
            $completedFollowUps = $patient->treatments()->with('followUps')->get()->pluck('followUps')->flatten()->where('status', 'completed')->count();

            $totalReviews = $patient->reviews()->count();
            $averageRating = $patient->reviews()->avg('rating') ?? 0;

            $totalHealthMessages = $patient->healthMessages()->count();
            $sentHealthMessages = $patient->healthMessages()->sent()->count();

            $loyalty = $patient->loyalty;
            $totalLoyaltyMembers = $loyalty ? 1 : 0;
            $activeLoyaltyMembers = $loyalty && $loyalty->isActive() ? 1 : 0;

            $missedAppointments = $patient->appointments()->where('status', 'missed')->count();
        } else {
            // For staff, show overall metrics
            $totalReminders = AppointmentReminder::count();
            $pendingReminders = AppointmentReminder::pending()->count();
            $sentReminders = AppointmentReminder::sent()->count();

            $totalFollowUps = TreatmentFollowUp::count();
            $pendingFollowUps = TreatmentFollowUp::pending()->count();
            $completedFollowUps = TreatmentFollowUp::completed()->count();

            $totalReviews = PatientReview::count();
            $averageRating = PatientReview::avg('rating') ?? 0;

            $totalHealthMessages = HealthMessage::count();
            $sentHealthMessages = HealthMessage::sent()->count();

            $totalLoyaltyMembers = PatientLoyalty::count();
            $activeLoyaltyMembers = PatientLoyalty::active()->count();

            $missedAppointments = Appointment::where('status', 'missed')->count();
        }

        return view('patient-engagement.index', compact(
            'totalReminders',
            'pendingReminders',
            'sentReminders',
            'totalFollowUps',
            'pendingFollowUps',
            'completedFollowUps',
            'totalReviews',
            'averageRating',
            'totalHealthMessages',
            'sentHealthMessages',
            'totalLoyaltyMembers',
            'activeLoyaltyMembers',
            'missedAppointments'
        ));
    }

    // Appointment Reminders Management
    public function reminders(Request $request)
    {
        Log::info('Accessing reminders method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'AppointmentReminder',
        ]);
        Gate::authorize('viewAny', AppointmentReminder::class);

        $query = AppointmentReminder::with(['appointment.patient']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('reminder_type') && $request->reminder_type) {
            $query->where('reminder_type', $request->reminder_type);
        }

        $reminders = $query->latest()->paginate(15);

        return view('patient-engagement.reminders.index', compact('reminders'));
    }

    public function createReminder()
    {
        Gate::authorize('create', AppointmentReminder::class);

        $appointments = Appointment::with(['patient', 'doctor'])
            ->where('status', 'scheduled')
            ->where('appointment_date', '>', now())
            ->orderBy('appointment_date')
            ->get();

        return view('patient-engagement.reminders.create', compact('appointments'));
    }

    public function storeReminder(Request $request)
    {
        Gate::authorize('create', AppointmentReminder::class);

        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'reminder_type' => 'required|in:email,sms,push',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $reminder = AppointmentReminder::create([
            'appointment_id' => $request->appointment_id,
            'reminder_type' => $request->reminder_type,
            'scheduled_at' => $request->scheduled_at,
            'status' => 'pending',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'AppointmentReminder',
            'model_id' => $reminder->id,
            'new_values' => $reminder->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.reminders')->with('success', 'Reminder created successfully.');
    }

    public function showReminder(AppointmentReminder $reminder)
    {
        Gate::authorize('view', $reminder);

        $reminder->load(['appointment.patient', 'appointment.doctor']);

        return view('patient-engagement.reminders.show', compact('reminder'));
    }

    public function editReminder(AppointmentReminder $reminder)
    {
        Gate::authorize('update', $reminder);

        $appointments = Appointment::with(['patient', 'doctor'])
            ->where('status', 'scheduled')
            ->where('appointment_date', '>', now())
            ->orderBy('appointment_date')
            ->get();

        return view('patient-engagement.reminders.edit', compact('reminder', 'appointments'));
    }

    public function updateReminder(Request $request, AppointmentReminder $reminder)
    {
        Gate::authorize('update', $reminder);

        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'reminder_type' => 'required|in:email,sms,push',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $oldValues = $reminder->toArray();

        $reminder->update([
            'appointment_id' => $request->appointment_id,
            'reminder_type' => $request->reminder_type,
            'scheduled_at' => $request->scheduled_at,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'AppointmentReminder',
            'model_id' => $reminder->id,
            'old_values' => $oldValues,
            'new_values' => $reminder->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.reminders')->with('success', 'Reminder updated successfully.');
    }

    public function destroyReminder(AppointmentReminder $reminder)
    {
        Gate::authorize('delete', $reminder);

        $oldValues = $reminder->toArray();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'AppointmentReminder',
            'model_id' => $reminder->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
        ]);

        $reminder->delete();

        return redirect()->route('patient-engagement.reminders')->with('success', 'Reminder deleted successfully.');
    }

    public function sendReminder(AppointmentReminder $reminder)
    {
        Gate::authorize('update', $reminder);

        if ($reminder->status !== 'pending') {
            return redirect()->back()->with('error', 'Reminder has already been sent.');
        }

        // Here you would integrate with your notification service
        // For now, we'll just mark it as sent
        $reminder->update([
            'sent_at' => now(),
            'status' => 'sent',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'sent',
            'model_type' => 'AppointmentReminder',
            'model_id' => $reminder->id,
            'old_values' => ['status' => 'pending'],
            'new_values' => ['status' => 'sent', 'sent_at' => now()],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->back()->with('success', 'Reminder sent successfully.');
    }

    // Treatment Follow-ups Management
    public function followUps(Request $request)
    {
        Log::info('Accessing followUps method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'TreatmentFollowUp',
        ]);
        Gate::authorize('viewAny', TreatmentFollowUp::class);

        $query = TreatmentFollowUp::with(['treatment.patient']);

        if ($request->has('status') && $request->status === 'completed') {
            $query->completed();
        } elseif ($request->has('status') && $request->status === 'pending') {
            $query->pending();
        }

        $followUps = $query->latest()->paginate(15);

        return view('patient-engagement.follow-ups.index', compact('followUps'));
    }

    public function createFollowUp(Request $request)
    {
        Gate::authorize('create', TreatmentFollowUp::class);

        $treatments = Treatment::with('patient', 'treatmentType')->get();

        return view('patient-engagement.follow-ups.create', compact('treatments'));
    }

    public function storeFollowUp(Request $request)
    {
        Gate::authorize('create', TreatmentFollowUp::class);

        $request->validate([
            'treatment_id' => 'required|exists:treatments,id',
            'follow_up_type' => 'required|string|max:255',
            'scheduled_at' => 'required|date|after:now',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $followUp = TreatmentFollowUp::create($request->all());

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'TreatmentFollowUp',
            'model_id' => $followUp->id,
            'new_values' => $followUp->toArray(),
            'ip_address' => $request->ip(),
        ]);

        // Send notification to relevant staff
        $staffUsers = User::role(['doctor', 'admin', 'staff'])->get();
        foreach ($staffUsers as $staff) {
            NotificationService::sendNewTreatmentFollowUp($staff, $followUp);
        }

        return redirect()->route('patient-engagement.follow-ups')->with('success', 'Follow-up created successfully.');
    }

    public function showFollowUp(TreatmentFollowUp $followUp)
    {
        Gate::authorize('view', $followUp);

        $followUp->load(['treatment.patient', 'treatment.doctor']);

        return view('patient-engagement.follow-ups.show', compact('followUp'));
    }

    public function editFollowUp(TreatmentFollowUp $followUp)
    {
        Gate::authorize('update', $followUp);

        $treatments = Treatment::with('patient', 'treatmentType')->get();

        return view('patient-engagement.follow-ups.edit', compact('followUp', 'treatments'));
    }

    public function updateFollowUp(Request $request, TreatmentFollowUp $followUp)
    {
        Gate::authorize('update', $followUp);

        $request->validate([
            'treatment_id' => 'required|exists:treatments,id',
            'follow_up_type' => 'required|string|max:255',
            'scheduled_at' => 'required|date|after:now',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $oldValues = $followUp->toArray();

        $followUp->update($request->all());

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'TreatmentFollowUp',
            'model_id' => $followUp->id,
            'old_values' => $oldValues,
            'new_values' => $followUp->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.follow-ups')->with('success', 'Follow-up updated successfully.');
    }

    public function destroyFollowUp(TreatmentFollowUp $followUp)
    {
        Gate::authorize('delete', $followUp);

        $oldValues = $followUp->toArray();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'TreatmentFollowUp',
            'model_id' => $followUp->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
        ]);

        $followUp->delete();

        return redirect()->route('patient-engagement.follow-ups')->with('success', 'Follow-up deleted successfully.');
    }

    // Patient Reviews Management
    public function reviews(Request $request)
    {
        Log::info('Accessing reviews method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'PatientReview',
        ]);
        Gate::authorize('viewAny', PatientReview::class);

        $query = PatientReview::with('patient');

        if ($request->has('rating') && $request->rating) {
            $query->where('rating', $request->rating);
        }

        if ($request->has('is_anonymous') && $request->is_anonymous) {
            $query->anonymous();
        }

        if ($request->has('language') && $request->language) {
            $query->where('language', $request->language);
        }

        $reviews = $query->latest()->paginate(15);
        $averageRating = PatientReview::avg('rating') ?? 0;

        return view('patient-engagement.reviews.index', compact('reviews', 'averageRating'));
    }

    public function createReview()
    {
        Gate::authorize('create', PatientReview::class);

        $patients = Patient::all();

        return view('patient-engagement.reviews.create', compact('patients'));
    }

    public function storeReview(Request $request)
    {
        Gate::authorize('create', PatientReview::class);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'language' => 'required|in:en,ps',
            'is_anonymous' => 'boolean',
        ]);

        $review = PatientReview::create([
            'patient_id' => $request->patient_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'language' => $request->language,
            'is_anonymous' => $request->is_anonymous ?? false,
            'reviewed_at' => now(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'PatientReview',
            'model_id' => $review->id,
            'new_values' => $review->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.reviews')->with('success', 'Review created successfully.');
    }

    public function showReview(PatientReview $review)
    {
        Gate::authorize('view', $review);

        $review->load('patient');

        return view('patient-engagement.reviews.show', compact('review'));
    }

    public function editReview(PatientReview $review)
    {
        Gate::authorize('update', $review);

        $patients = Patient::all();

        return view('patient-engagement.reviews.edit', compact('review', 'patients'));
    }

    public function updateReview(Request $request, PatientReview $review)
    {
        Gate::authorize('update', $review);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'language' => 'required|in:en,ps',
            'is_anonymous' => 'boolean',
        ]);

        $oldValues = $review->toArray();

        $review->update([
            'patient_id' => $request->patient_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'language' => $request->language,
            'is_anonymous' => $request->is_anonymous ?? false,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'PatientReview',
            'model_id' => $review->id,
            'old_values' => $oldValues,
            'new_values' => $review->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.reviews')->with('success', 'Review updated successfully.');
    }

    public function destroyReview(PatientReview $review)
    {
        Gate::authorize('delete', $review);

        $oldValues = $review->toArray();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'PatientReview',
            'model_id' => $review->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
        ]);

        $review->delete();

        return redirect()->route('patient-engagement.reviews')->with('success', 'Review deleted successfully.');
    }

    public function respondToReview(Request $request, PatientReview $review)
    {
        Gate::authorize('update', $review);

        $request->validate([
            'response' => 'required|string|max:1000',
        ]);

        // Assuming PatientReview has a response field, if not, you might need to add it
        $review->update(['response' => $request->response]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'responded',
            'model_type' => 'PatientReview',
            'model_id' => $review->id,
            'old_values' => ['response' => $review->getOriginal('response')],
            'new_values' => ['response' => $request->response],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Response to review submitted successfully.');
    }

    // Health Messages Management
    public function healthMessages(Request $request)
    {
        Log::info('Accessing healthMessages method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'HealthMessage',
        ]);
        Gate::authorize('viewAny', HealthMessage::class);

        $query = HealthMessage::with('patient');

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('message_type') && $request->message_type) {
            $query->byType($request->message_type);
        }

        $messages = $query->latest()->paginate(15);

        return view('patient-engagement.health-messages.index', compact('messages'));
    }

    public function createHealthMessage(Request $request)
    {
        Gate::authorize('create', HealthMessage::class);

        $patients = Patient::all();

        return view('patient-engagement.health-messages.create', compact('patients'));
    }

    public function storeHealthMessage(Request $request)
    {
        Gate::authorize('create', HealthMessage::class);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'subject' => 'required|string|max:255',
            'message_type' => 'required|string|max:255',
            'message_content' => 'required|string',
            'status' => 'required|in:draft,scheduled,sent',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $status = $request->status;
        $sentAt = null;

        if ($status === 'sent') {
            $sentAt = now();
        } elseif ($status === 'scheduled' && $request->scheduled_at) {
            $sentAt = $request->scheduled_at;
        } elseif ($status === 'draft') {
            $status = 'pending'; // Map draft to pending
        }

        $message = HealthMessage::create([
            'patient_id' => $request->patient_id,
            'subject' => $request->subject,
            'message_type' => $request->message_type,
            'message' => $request->message_content,
            'status' => $status,
            'sent_at' => $sentAt,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'HealthMessage',
            'model_id' => $message->id,
            'new_values' => $message->toArray(),
            'ip_address' => $request->ip(),
        ]);

        // Send notification
        $patient = $message->patient;
        if ($patient->email) {
            // Send email notification
            NotificationService::sendHealthMessage($patient, $message);
        }

        return redirect()->route('patient-engagement.health-messages')->with('success', 'Health message created successfully.');
    }

    public function showHealthMessage(HealthMessage $message)
    {
        Gate::authorize('view', $message);

        $message->load('patient');

        return view('patient-engagement.health-messages.show', compact('message'));
    }

    public function editHealthMessage(HealthMessage $message)
    {
        Gate::authorize('update', $message);

        $patients = Patient::all();

        return view('patient-engagement.health-messages.edit', compact('message', 'patients'));
    }

    public function updateHealthMessage(Request $request, HealthMessage $message)
    {
        Gate::authorize('update', $message);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'subject' => 'required|string|max:255',
            'message_type' => 'required|string|max:255',
            'message_content' => 'required|string',
            'status' => 'required|in:draft,scheduled,sent',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $status = $request->status;
        $sentAt = $message->sent_at; // Keep existing if not changing

        if ($status === 'sent') {
            $sentAt = now();
        } elseif ($status === 'scheduled' && $request->scheduled_at) {
            $sentAt = $request->scheduled_at;
        } elseif ($status === 'draft') {
            $status = 'pending'; // Map draft to pending
        }

        $oldValues = $message->toArray();

        $message->update([
            'patient_id' => $request->patient_id,
            'subject' => $request->subject,
            'message_type' => $request->message_type,
            'message' => $request->message_content,
            'status' => $status,
            'sent_at' => $sentAt,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'HealthMessage',
            'model_id' => $message->id,
            'old_values' => $oldValues,
            'new_values' => $message->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.health-messages')->with('success', 'Health message updated successfully.');
    }

    public function destroyHealthMessage(HealthMessage $message)
    {
        Gate::authorize('delete', $message);

        $oldValues = $message->toArray();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'HealthMessage',
            'model_id' => $message->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
        ]);

        $message->delete();

        return redirect()->route('patient-engagement.health-messages')->with('success', 'Health message deleted successfully.');
    }

    // Loyalty Program Management
    public function loyaltyDashboard(Request $request)
    {
        Log::info('Accessing loyaltyDashboard method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'PatientLoyalty',
        ]);
        Gate::authorize('viewAny', PatientLoyalty::class);

        $query = PatientLoyalty::with('patient');

        if ($request->has('level') && $request->level) {
            $query->byLevel($request->level);
        }

        if ($request->has('status') && $request->status === 'active') {
            $query->active();
        } elseif ($request->has('status') && $request->status === 'expired') {
            $query->expired();
        }

        $loyaltyMembers = $query->latest()->paginate(15);

        $totalPoints = PatientLoyalty::sum('points');
        $averagePoints = PatientLoyalty::avg('points') ?? 0;

        return view('patient-engagement.loyalty.index', compact('loyaltyMembers', 'totalPoints', 'averagePoints'));
    }

    public function updateLoyaltyTier(Request $request, PatientLoyalty $loyalty)
    {
        Gate::authorize('update', $loyalty);

        $request->validate([
            'points' => 'nullable|integer|min:0',
            'level' => 'nullable|string|in:Bronze,Silver,Gold,Platinum',
        ]);

        $oldValues = $loyalty->toArray();

        if ($request->has('points')) {
            $loyalty->points = $request->points;
            $loyalty->updateLevel();
        }

        if ($request->has('level')) {
            $loyalty->level = $request->level;
            $loyalty->save();
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'PatientLoyalty',
            'model_id' => $loyalty->id,
            'old_values' => $oldValues,
            'new_values' => $loyalty->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Loyalty tier updated successfully.');
    }

    public function createLoyalty()
    {
        Gate::authorize('create', PatientLoyalty::class);

        $patients = Patient::all();

        return view('patient-engagement.loyalty.create', compact('patients'));
    }

    public function storeLoyalty(Request $request)
    {
        Gate::authorize('create', PatientLoyalty::class);

        $request->validate([
            'patient_id' => 'required|exists:patients,id|unique:patient_loyalties,patient_id',
            'points' => 'nullable|integer|min:0',
            'expiry_date' => 'nullable|date|after:today',
        ]);

        $loyalty = PatientLoyalty::enrollPatient($request->patient_id, $request->points ?? 0);

        if ($request->expiry_date) {
            $loyalty->update(['expiry_date' => $request->expiry_date]);
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'PatientLoyalty',
            'model_id' => $loyalty->id,
            'new_values' => $loyalty->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.loyalty-dashboard')->with('success', 'Patient enrolled in loyalty program successfully.');
    }

    public function showLoyalty(PatientLoyalty $loyalty)
    {
        Gate::authorize('view', $loyalty);

        $loyalty->load(['patient']);

        return view('patient-engagement.loyalty.show', compact('loyalty'));
    }

    public function editLoyalty(PatientLoyalty $loyalty)
    {
        Gate::authorize('update', $loyalty);

        return view('patient-engagement.loyalty.edit', compact('loyalty'));
    }

    public function updateLoyalty(Request $request, PatientLoyalty $loyalty)
    {
        Gate::authorize('update', $loyalty);

        $request->validate([
            'points' => 'required|integer|min:0',
            'level' => 'required|string|in:Bronze,Silver,Gold,Platinum',
            'expiry_date' => 'nullable|date',
        ]);

        $oldValues = $loyalty->toArray();

        $loyalty->update($request->only(['points', 'level', 'expiry_date']));

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'PatientLoyalty',
            'model_id' => $loyalty->id,
            'old_values' => $oldValues,
            'new_values' => $loyalty->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patient-engagement.loyalty-dashboard')->with('success', 'Loyalty member updated successfully.');
    }

    public function destroyLoyalty(PatientLoyalty $loyalty)
    {
        Gate::authorize('delete', $loyalty);

        $oldValues = $loyalty->toArray();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'PatientLoyalty',
            'model_id' => $loyalty->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
        ]);

        $loyalty->delete();

        return redirect()->route('patient-engagement.loyalty-dashboard')->with('success', 'Loyalty member removed successfully.');
    }

    // Missed Appointments Management
    public function missedAppointments(Request $request)
    {
        Log::info('Accessing missedAppointments method', [
            'user_id' => Auth::id(),
            'user_roles' => Auth::user()->roles->pluck('name')->toArray(),
            'ability' => 'viewAny',
            'model' => 'Appointment',
        ]);
        Gate::authorize('viewAny', Appointment::class);

        $query = Appointment::with(['patient', 'doctor'])
            ->where('status', 'missed');

        if ($request->has('doctor_id') && $request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $missedAppointments = $query->latest()->paginate(15);

        return view('patient-engagement.missed-appointments.index', compact('missedAppointments'));
    }

    public function rescheduleAppointment(Request $request)
    {
        $appointment = Appointment::findOrFail($request->appointment_id);

        Gate::authorize('update', $appointment);

        if ($appointment->status !== 'missed') {
            return redirect()->back()->with('error', 'Only missed appointments can be rescheduled.');
        }

        $request->validate([
            'appointment_date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'notes' => 'nullable|string',
        ]);

        $oldValues = $appointment->toArray();

        $appointment->update([
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'notes' => $request->notes,
            'status' => 'scheduled',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'rescheduled',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'old_values' => $oldValues,
            'new_values' => $appointment->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Appointment rescheduled successfully.');
    }
}