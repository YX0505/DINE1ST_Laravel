<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Reservation;
use App\Models\Customer;
use App\Models\Restaurant;
use Carbon\Carbon;

class ReservationController extends Controller{
    public function saveReservation(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'restaurantID' => 'required|integer',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'numPax' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $customer = Customer::find($validated['customerID']);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $restaurant = Restaurant::find($validated['restaurantID']);
        if (!$restaurant) {
            return response()->json(['error' => 'Restaurant not found'], 404);
        }

        $validated['special_requests'] = $request->has('special_requests') && trim($request->special_requests) === ''
            ? null
            : $request->input('special_requests');

        if (!$restaurant->opening_hour_start || !$restaurant->opening_hour_end) {
            return response()->json(['error' => 'Restaurant opening hours are not set'], 400);
        }

        $reservationDay = Carbon::parse($validated['date'])->format('l');
            if (strtolower($reservationDay) === strtolower($restaurant->offday)) {
                return response()->json([
                    'error' => 'Reservations cannot be made on the restaurant off day.',
                    'offday' => $restaurant->offday,
                ], 400);
            }

        $reservationTime = Carbon::parse($validated['time']);
        $openingStart = Carbon::parse($restaurant->opening_hour_start);
        $openingEnd = Carbon::parse($restaurant->opening_hour_end);

        if ($reservationTime < $openingStart || $reservationTime > $openingEnd) {
            return response()->json([
                'error' => 'Reservation time must be within restaurant opening hours.',
                'opening_start' => $openingStart->format('H:i'),
                'opening_end' => $openingEnd->format('H:i')
            ], 400);
        }

        $reservationDateTime = Carbon::parse($validated['date'] . ' ' . $validated['time']);

        $currentTime = Carbon::now();
    
        if ($reservationDateTime->isBefore($currentTime->addHour())) {
            return response()->json([
                'error' => 'Reservation time must be at least 1 hour from now or not in the past.',
            ], 400);
        }

        $reservation = Reservation::create([
            'customerID' => $validated['customerID'],
            'restaurantID' => $validated['restaurantID'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'numPax' => $validated['numPax'],
            'special_requests' => $validated['special_requests'],
            'status' => 'Pending',
        ]);

        return response()->json(['success' => true, 'reservation' => $reservation], 201);
    }

    public function getReservations($customerID){
        $reservations= Reservation::where('customerID', $customerID)->get();
        return response()->json(['reservations' => $reservations], 200);
    }

    public function deleteReservation($reservationID){
        $reservation = Reservation::find($reservationID);

        if (!$reservation) {
            return response()->json(['error' => 'Reservation not found'], 404);
        }

        $reservationDateTime = Carbon::parse($reservation->date . ' ' . $reservation->time);
        $currentDateTime = Carbon::now();
    
        if ($reservationDateTime < $currentDateTime) {
            return response()->json([
                'error' => 'Cannot delete reservations that are in the past.'
            ], 405);
        }
    
        if ($currentDateTime->diffInHours($reservationDateTime, false) < 12) {
            return response()->json([
                'error' => 'Cannot delete reservation within 12 hours of the scheduled time.'
            ], 400);
        }

        $reservation->delete();

        return response()->json(['success' => true, 'message' => 'Reservation deleted successfully'], 200);
    }

}
