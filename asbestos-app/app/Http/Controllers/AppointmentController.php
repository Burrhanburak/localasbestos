<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\LawyerAvailability;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $lawyerId = $request->get('lawyer_id');
        $date = $request->get('date');
        
        if (!$lawyerId || !$date) {
            return response()->json(['error' => 'Lawyer ID and date are required'], 400);
        }
        
        $lawyer = User::find($lawyerId);
        if (!$lawyer || !$lawyer->hasRole('lawyer')) {
            return response()->json(['error' => 'Lawyer not found'], 404);
        }
        
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = $carbonDate->dayOfWeek;
        
        // Get lawyer's availability for this day
        $availability = LawyerAvailability::where('lawyer_id', $lawyerId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();
            
        if (!$availability) {
            return response()->json(['slots' => []]);
        }
        
        // Get existing appointments for this date
        $existingAppointments = Appointment::where('lawyer_id', $lawyerId)
            ->where('appointment_date', $carbonDate->format('Y-m-d'))
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->get();
            
        // Generate available time slots
        $slots = $this->generateTimeSlots(
            $availability->start_time,
            $availability->end_time,
            $existingAppointments,
            $carbonDate
        );
        
        return response()->json(['slots' => $slots]);
    }
    
    public function bookAppointment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lawyer_id' => 'required|exists:users,id',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email',
            'client_phone' => 'nullable|string|max:20',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'duration_minutes' => 'nullable|integer|min:15|max:120',
            'notes' => 'nullable|string|max:1000',
            'lead_id' => 'nullable|exists:leads,id',
        ]);
        
        $appointmentDateTime = Carbon::createFromFormat(
            'Y-m-d H:i', 
            $validated['appointment_date'] . ' ' . $validated['appointment_time']
        );
        
        // Check if slot is still available
        $isSlotAvailable = $this->isSlotAvailable(
            $validated['lawyer_id'],
            $appointmentDateTime,
            $validated['duration_minutes'] ?? 30
        );
        
        if (!$isSlotAvailable) {
            return response()->json(['error' => 'This time slot is no longer available'], 409);
        }
        
        $appointment = Appointment::create([
            'lawyer_id' => $validated['lawyer_id'],
            'client_name' => $validated['client_name'],
            'client_email' => $validated['client_email'],
            'client_phone' => $validated['client_phone'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $appointmentDateTime,
            'duration_minutes' => $validated['duration_minutes'] ?? 30,
            'notes' => $validated['notes'] ?? null,
            'lead_id' => $validated['lead_id'] ?? null,
            'status' => 'scheduled',
        ]);
        
        return response()->json([
            'message' => 'Appointment booked successfully',
            'appointment' => $appointment->load('lawyer')
        ], 201);
    }
    
    private function generateTimeSlots($startTime, $endTime, $existingAppointments, $date): array
    {
        $slots = [];
        $slotDuration = 30; // 30 minutes
        
        $start = Carbon::createFromTimeString($startTime);
        $end = Carbon::createFromTimeString($endTime);
        
        while ($start->lt($end)) {
            $slotEnd = $start->copy()->addMinutes($slotDuration);
            
            if ($slotEnd->lte($end)) {
                $slotDateTime = $date->copy()->setTimeFromTimeString($start->format('H:i:s'));
                
                // Skip past times
                if ($slotDateTime->lt(now())) {
                    $start->addMinutes($slotDuration);
                    continue;
                }
                
                // Check if slot conflicts with existing appointments
                $hasConflict = $existingAppointments->some(function ($appointment) use ($start, $slotEnd) {
                    $appointmentStart = Carbon::parse($appointment->appointment_time);
                    $appointmentEnd = $appointmentStart->copy()->addMinutes($appointment->duration_minutes);
                    
                    return $start->lt($appointmentEnd) && $slotEnd->gt($appointmentStart);
                });
                
                if (!$hasConflict) {
                    $slots[] = [
                        'time' => $start->format('H:i'),
                        'display_time' => $start->format('g:i A'),
                        'available' => true
                    ];
                }
            }
            
            $start->addMinutes($slotDuration);
        }
        
        return $slots;
    }
    
    private function isSlotAvailable($lawyerId, $appointmentDateTime, $durationMinutes): bool
    {
        $endTime = $appointmentDateTime->copy()->addMinutes($durationMinutes);
        
        $conflictingAppointments = Appointment::where('lawyer_id', $lawyerId)
            ->where('appointment_date', $appointmentDateTime->format('Y-m-d'))
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->where(function ($query) use ($appointmentDateTime, $endTime) {
                $query->whereBetween('appointment_time', [$appointmentDateTime, $endTime])
                    ->orWhere(function ($q) use ($appointmentDateTime, $endTime) {
                        $q->where('appointment_time', '<', $appointmentDateTime)
                            ->whereRaw('DATE_ADD(appointment_time, INTERVAL duration_minutes MINUTE) > ?', 
                                [$appointmentDateTime]);
                    });
            })
            ->exists();
            
        return !$conflictingAppointments;
    }
}
