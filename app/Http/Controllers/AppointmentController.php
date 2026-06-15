<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    /**
     * Özet Paneli (Dashboard)
     */
    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();
        
        $myAppointments = Appointment::where('psychologist_id', $user->id)
                            ->with('client')
                            ->orderBy('appointment_date', 'asc')
                            ->get();

        $clientApps = Appointment::where('client_id', $user->id)
                        ->with('psychologist')
                        ->orderBy('appointment_date', 'desc')
                        ->get();

        $psychologists = User::where('role', 'psychologist')->get();

        return view('dashboard', compact('myAppointments', 'clientApps', 'psychologists'));
    }

    /**
     * Randevu Talepleri Sayfası
     */
    public function index(): View
    {
        $appointments = Appointment::where('psychologist_id', Auth::id())
                        ->where('status', 'pending')
                        ->with('client')
                        ->orderBy('appointment_date', 'asc')
                        ->get();

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Danışanlarım Sayfası
     */
    public function clients(): View
    {
        $clients = Appointment::where('psychologist_id', Auth::id())
                    ->where('status', 'approved')
                    ->with('client')
                    ->get()
                    ->pluck('client')
                    ->unique('id')
                    ->filter();

        return view('clients.index', compact('clients'));
    }

    /**
     * Yeni Randevu Alma Sayfası
     */
    public function create(): View
    {
        $psychologists = User::where('role', 'psychologist')->get();
        return view('appointments.create', compact('psychologists'));
    }

    /**
     * Randevu Kaydetme (Form gönderimi)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'psychologist_id'       => 'required|exists:users,id',
            'appointment_date_only' => 'required|date|after_or_equal:today',
            'appointment_time_only' => 'required',
            'message'               => 'nullable|string|max:500', 
        ]);

        $fullDateTime = $request->input('appointment_date_only') . ' ' . $request->input('appointment_time_only');

        Appointment::create([
            'client_id'        => Auth::id(),
            'psychologist_id'  => $request->psychologist_id,
            'appointment_date' => $fullDateTime,
            'message'          => $request->input('message'),
            'status'           => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Randevu talebiniz başarıyla iletildi.');
    }

    /**
     * Randevu Durumu Güncelleme (Onay/Ret)
     */
    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);

        if ((int)Auth::id() !== (int)$appointment->psychologist_id) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $appointment->update([
            'status' => $request->status
        ]);

        $statusText = $request->status == 'approved' ? 'onaylandı' : 'reddedildi';
        return back()->with('success', "Randevu başarıyla {$statusText}.");
    }

    /**
     * Randevu İptali
     */
    public function cancel(Request $request, $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);

        if ((int)Auth::id() !== (int)$appointment->client_id) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        if (strtotime((string)$appointment->appointment_date) < time()) {
            return back()->with('error', 'Geçmiş randevular iptal edilemez.');
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Randevunuz başarıyla iptal edildi.');
    }

    /**
     * Danışanın kendi randevu geçmişi
     */
    public function myHistory(): View
    {
        $appointments = Appointment::where('client_id', Auth::id())
                        ->with('psychologist')
                        ->orderBy('appointment_date', 'desc')
                        ->get();

        return view('appointments.history', compact('appointments'));
    }

    /**
     * Danışan geçmişi
     */
    public function clientHistory($id): View
    {
        $client = User::findOrFail($id);
        
        // Sadece bu uzman ve bu danışan arasındaki randevular
        $appointments = Appointment::where('psychologist_id', Auth::id())
                        ->where('client_id', $id)
                        ->orderBy('appointment_date', 'desc')
                        ->get();

        return view('clients.history', compact('client', 'appointments'));
    }

    /**
     * Seans notlarını günceller/kaydeder
     */
    public function saveNotes(Request $request, $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);

        // Güvenlik kontrolü: Sadece bu randevunun uzmanı not yazabilir
        if ((int)Auth::id() !== (int)$appointment->psychologist_id) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $appointment->update([
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Gözlem notu başarıyla kaydedildi.');
    }

public function editBio(): \Illuminate\View\View
    {
        return view('profile.bio');
    }

    public function updateBio(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'specialty' => 'nullable|string|max:255',
            'bio'       => 'nullable|string|max:2000',
        ]);

        /** @var \App\Models\User $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $user->update([
            'specialty' => $request->specialty,
            'bio'       => $request->bio,
        ]);

        return back()->with('success', 'Uzmanlık profiliniz başarıyla güncellendi.');
    }


    }
