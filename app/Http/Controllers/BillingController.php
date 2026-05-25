<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Payment;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Billing::with(['patient.user', 'appointment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        $billings = $query->latest()->paginate(10);
        $patients = Patient::with('user')->get();
        $statuses = ['pending', 'partial', 'paid', 'cancelled', 'refunded'];

        return view('billing.index', compact('billings', 'patients', 'statuses'));
    }

    public function show($id)
    {
        $billing = Billing::with(['patient.user', 'appointment', 'payments'])->findOrFail($id);
        return view('billing.show', compact('billing'));
    }

    public function create()
    {
        $patients = Patient::with('user')->get();
        $appointments = Appointment::with(['patient.user', 'doctor.user'])->where('status', 'completed')->get();
        return view('billing.create', compact('patients', 'appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'items' => 'required|json',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $items = json_decode($request->items, true);
        $subtotal = (float) $request->subtotal;
        $tax = (float) ($request->tax ?? 0);
        $discount = (float) ($request->discount ?? 0);
        $totalAmount = $subtotal + $tax - $discount;
        $paidAmount = (float) ($request->paid_amount ?? 0);
        $dueAmount = $totalAmount - $paidAmount;
        $status = $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'pending');

        $count = Billing::count() + 1;
        $invoiceNumber = 'INV-' . now()->year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $billing = Billing::create([
            'patient_id' => $request->patient_id,
            'appointment_id' => $request->appointment_id,
            'invoice_number' => $invoiceNumber,
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
            'status' => $status,
            'payment_method' => $request->payment_method,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        if ($paidAmount > 0) {
            Payment::create([
                'billing_id' => $billing->id,
                'patient_id' => $request->patient_id,
                'amount' => $paidAmount,
                'payment_method' => $request->payment_method ?? 'cash',
                'status' => 'completed',
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('billing.show', $billing->id)->with('success', 'Invoice created successfully.');
    }

    public function edit($id)
    {
        $billing = Billing::findOrFail($id);
        $patients = Patient::with('user')->get();
        $appointments = Appointment::with(['patient.user', 'doctor.user'])->get();
        return view('billing.edit', compact('billing', 'patients', 'appointments'));
    }

    public function update(Request $request, $id)
    {
        $billing = Billing::findOrFail($id);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'items' => 'required|json',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,partial,paid,cancelled,refunded',
            'payment_method' => 'nullable|string',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $items = json_decode($request->items, true);
        $subtotal = (float) $request->subtotal;
        $tax = (float) ($request->tax ?? 0);
        $discount = (float) ($request->discount ?? 0);
        $totalAmount = $subtotal + $tax - $discount;
        $paidAmount = (float) ($request->paid_amount ?? 0);
        $dueAmount = $totalAmount - $paidAmount;

        $billing->update([
            'patient_id' => $request->patient_id,
            'appointment_id' => $request->appointment_id,
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
            'status' => $request->status,
            'payment_method' => $request->payment_method,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('billing.show', $id)->with('success', 'Invoice updated successfully.');
    }

    public function revenueStats(Request $request)
    {
        $query = Billing::query();

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        $totalRevenue = $query->sum('paid_amount');
        $totalPending = (clone $query)->where('status', 'pending')->sum('due_amount');
        $totalBills = $query->count();
        $paidBills = (clone $query)->where('status', 'paid')->count();

        $revenueByStatus = Billing::selectRaw("status, SUM(paid_amount) as total, COUNT(*) as count")
            ->when($request->filled('date_from'), fn($q) => $q->where('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->where('created_at', '<=', $request->date_to . ' 23:59:59'))
            ->groupBy('status')->get();

        return view('admin.reports.revenue', compact('totalRevenue', 'totalPending', 'totalBills', 'paidBills', 'revenueByStatus'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'billing_id' => 'required|exists:billings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,online,insurance',
            'notes' => 'nullable|string',
        ]);

        $billing = Billing::findOrFail($request->billing_id);
        $patientId = $billing->patient_id;

        $payment = Payment::create([
            'billing_id' => $billing->id,
            'patient_id' => $patientId,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'completed',
            'notes' => $request->notes,
            'paid_at' => now(),
        ]);

        $newPaidAmount = $billing->paid_amount + $request->amount;
        $dueAmount = $billing->total_amount - $newPaidAmount;
        $status = $dueAmount <= 0 ? 'paid' : 'partial';

        $billing->update([
            'paid_amount' => $newPaidAmount,
            'due_amount' => max($dueAmount, 0),
            'status' => $status,
            'payment_method' => $request->payment_method,
        ]);

        return back()->with('success', 'Payment of $' . number_format($request->amount, 2) . ' processed successfully.');
    }

    public function payments(Request $request)
    {
        $query = Payment::with(['billing', 'patient.user']);

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('date_from')) {
            $query->where('paid_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('paid_at', '<=', $request->date_to . ' 23:59:59');
        }

        $payments = $query->latest('paid_at')->paginate(10);
        return view('billing.payments.index', compact('payments'));
    }
}
