<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    // Menyimpan pemesanan tiket baru
    public function store(Request $request) {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_booked' => 'required|integer|min:1',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);
        
        $totalPrice = $schedule->price * $request->seat_booked;

        Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $request->schedule_id,
            'seat_booked' => $request->seat_booked,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        return redirect()->route('bookings.index')->with('success', 'Tiket berhasil dipesan!');
    }

        // Menampilkan daftar riwayat pemesanan
    public function index() {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('schedule.train')
            ->whereIn('status', ['pending', 'paid'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('bookings.index', compact('bookings'));
    }

    // Membatalkan pesanan
    public function cancel(Booking $booking)
    {
        \Illuminate\Support\Facades\DB::table('bookings')
            ->where('id', $booking->id)
            ->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Pesanan tiket berhasil dibatalkan.');
    }

    // Mengunduh PDF tiket
    public function downloadPdf($id)
    {
        $booking = Booking::with(['schedule.train'])->findOrFail($id);

        // Load tampilan (view) khusus untuk format PDF tiket
        $pdf = Pdf::loadView('pdf.ticket', compact('booking'));

        // Unduh file PDF dengan nama tertentu
        return $pdf->download('e-ticket-TRK-' . $booking->id . '.pdf');
    }

    // Menampilkan detail pemesanan (Kelola)
    public function show($id)
    {
        $booking = Booking::with(['schedule.train'])->findOrFail($id);
        return view('bookings.show', compact('booking'));
    }

    // --- FITUR PEMBAYARAN (E-Wallet & VA) ---

    // Menampilkan halaman pilihan pembayaran
    public function checkout($id)
    {
        $booking = Booking::with(['schedule.train'])->findOrFail($id);
        return view('bookings.checkout', compact('booking'));
    }

    // Memproses metode pembayaran yang dipilih user
    public function processPayment(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $booking = Booking::findOrFail($id);

        // Simulasi membuat nomor Virtual Account atau Kode Bayar otomatis
        $paymentCode = '';
        if (in_array($request->payment_method, ['bca_va', 'mandiri_va', 'bri_va'])) {
            $paymentCode = '8800' . rand(10000000, 99999999); // Contoh Nomor VA
        } else {
            $paymentCode = 'WALLET-' . strtoupper(uniqid()); // Contoh Transaksi E-Wallet
        }

        // Simpan metode pembayaran dan kodenya ke database
        \Illuminate\Support\Facades\DB::table('bookings')
            ->where('id', $booking->id)
            ->update([
                'payment_method' => $request->payment_method,
                'payment_code'   => $paymentCode,
                'status'         => 'pending',
            ]);

        return redirect()->route('bookings.instruction', $booking->id)
                         ->with('success', 'Silakan selesaikan pembayaran Anda.');
    }

    // Menampilkan halaman instruksi pembayaran (Nomor VA / E-Wallet)
    public function instruction($id)
    {
        $booking = Booking::with(['schedule.train'])->findOrFail($id);
        return view('bookings.instruction', compact('booking'));
    }

    // Simulasi pembayaran berhasil (Callback lokal agar status menjadi paid)
    public function simulateSuccess($id)
    {
        try {
            // Gunakan raw PDO via DB connection untuk memastikan query dieksekusi
            $affected = \Illuminate\Support\Facades\DB::table('bookings')
                ->where('id', (int) $id)
                ->update(['status' => 'paid', 'updated_at' => now()]);

            if ($affected > 0) {
                return redirect()->route('bookings.index')
                    ->with('success', '✅ Pembayaran berhasil! Status tiket telah diperbarui menjadi Lunas.');
            } else {
                return redirect()->route('bookings.index')
                    ->with('error', 'Pesanan tidak ditemukan atau sudah diperbarui.');
            }
        } catch (\Exception $e) {
            return redirect()->route('bookings.index')
                ->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}