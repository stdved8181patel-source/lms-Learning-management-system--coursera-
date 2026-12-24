<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    /**
     * Enroll in a course — free courses enroll directly, paid courses redirect to payment page.
     */
    public function store(Request $request, Course $course)
    {
        $userId = $request->user()->id;

        // Check if already enrolled
        $exists = Enrollment::where('user_id', $userId)->where('course_id', $course->id)->exists();
        if ($exists) {
            return redirect()->route('courses.show', $course)->with('info', 'You are already enrolled.');
        }

        // FREE course → direct enrollment
        if ($course->price <= 0) {
            Enrollment::create([
                'user_id' => $userId,
                'course_id' => $course->id,
                'enrolled_at' => now(),
                'amount_paid' => 0,
                'payment_status' => 'free',
            ]);

            return redirect()->route('courses.show', $course)->with('success', 'Successfully enrolled in ' . $course->title);
        }

        // PAID course → redirect to payment page
        return redirect()->route('courses.payment', $course);
    }

    /**
     * Show the payment page for a paid course.
     */
    public function showPayment(Course $course)
    {
        $userId = auth()->id();

        // Already enrolled? redirect back
        $exists = Enrollment::where('user_id', $userId)->where('course_id', $course->id)->exists();
        if ($exists) {
            return redirect()->route('courses.show', $course)->with('info', 'You are already enrolled.');
        }

        // Free course doesn't need payment
        if ($course->price <= 0) {
            return redirect()->route('courses.enroll', $course);
        }

        $course->load(['instructor', 'category']);
        return view('courses.payment', compact('course'));
    }

    /**
     * Process the payment and enroll the student.
     */
    public function processPayment(Request $request, Course $course)
    {
        $userId = $request->user()->id;

        // Already enrolled?
        $exists = Enrollment::where('user_id', $userId)->where('course_id', $course->id)->exists();
        if ($exists) {
            return redirect()->route('courses.show', $course)->with('info', 'You are already enrolled.');
        }

        $request->validate([
            'payment_method' => 'required|in:credit_card,debit_card,upi,net_banking',
            'card_number' => 'required_if:payment_method,credit_card,debit_card|nullable|string',
            'card_expiry' => 'required_if:payment_method,credit_card,debit_card|nullable|string',
            'card_cvv' => 'required_if:payment_method,credit_card,debit_card|nullable|string',
            'upi_id' => 'required_if:payment_method,upi|nullable|string',
        ]);

        // Simulate payment processing (generate a fake transaction ID)
        $transactionId = 'TXN' . strtoupper(uniqid()) . rand(1000, 9999);

        Enrollment::create([
            'user_id' => $userId,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'amount_paid' => $course->price,
            'payment_status' => 'completed',
            'payment_method' => $request->payment_method,
            'transaction_id' => $transactionId,
        ]);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Payment successful! You are now enrolled in ' . $course->title . '. Transaction ID: ' . $transactionId);
    }
}
