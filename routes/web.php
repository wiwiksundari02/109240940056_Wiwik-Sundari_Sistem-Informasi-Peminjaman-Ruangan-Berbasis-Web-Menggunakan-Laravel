<?php

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

$rooms = [
    'Ruang Meeting Utama',
    'Ruang Rapat Direksi',
    'Ruang Diskusi A',
    'Ruang Diskusi B',
    'Ruang Seminar / Auditorium',
    'Ruang Training / Pelatihan',
    'Ruang Presentasi',
    'Ruang Interview',
    'Ruang Media / Podcast',
    'Ruang Kerja Bersama (Co-Working)',
];

$serviceTiers = [
    'Reguler' => [
        'label' => 'Reguler',
        'fee' => 150000,
        'description' => 'Akses ruangan standar sesuai jadwal.',
    ],
    'VVIP' => [
        'label' => 'VVIP',
        'fee' => 250000,
        'description' => 'Layanan prioritas, setup ruangan khusus, dan pendampingan penuh.',
    ],
];

$paymentMethods = [
    'Cash' => [
        'label' => 'Cash / Tunai',
        'description' => 'Pembayaran langsung tunai ke petugas atau kasir.',
    ],
    'QRIS' => [
        'label' => 'QRIS',
        'description' => 'Pembayaran scan QRIS melalui mobile banking atau e-wallet.',
    ],
    'Transfer' => [
        'label' => 'Transfer Bank',
        'description' => 'Pembayaran melalui transfer rekening bank.',
    ],
];

$extras = [
    'Air Mineral Botol' => [
        'price' => 10000,
        'per_participant' => false,
    ],
    'Kopi & Teh Panas' => [
        'price' => 15000,
        'per_participant' => false,
    ],
    'Snack Box' => [
        'price' => 25000,
        'per_participant' => true,
    ],
    'Makan Siang / Nasi Kotak' => [
        'price' => 35000,
        'per_participant' => true,
    ],
    'Makan Prasmanan' => [
        'price' => 50000,
        'per_participant' => true,
    ],
    'Proyektor & Layar' => [
        'price' => 50000,
        'per_participant' => false,
    ],
    'Sound System / Mic' => [
        'price' => 75000,
        'per_participant' => false,
    ],
];

$defaultStaffAccounts = [
    [
        'name' => 'Wiwik Sundari',
        'email' => 'wiwik@contoh.com',
        'password' => 'password123',
    ],
    [
        'name' => 'Admin Ruangan',
        'email' => 'admin@example.com',
        'password' => 'password123',
    ],
    [
        'name' => 'Petugas Ruangan',
        'email' => 'petugas@example.com',
        'password' => 'password123',
    ],
];

$requireAccess = function (Request $request, bool $allowGuest = true) {
    $isGuest = $allowGuest && (bool) $request->session()->get('guest_mode', false);

    if (! Auth::check() && ! $isGuest) {
        $request->session()->put('url.intended', $request->fullUrl());

        return redirect('/login')->withErrors([
            'email' => 'Silakan login terlebih dahulu atau pilih Lanjut sebagai Tamu.',
        ]);
    }

    return null;
};

$isStaff = function () use ($defaultStaffAccounts): bool {
    $user = Auth::user();
    if (! $user) {
        return false;
    }

    $staffEmails = array_map(
        fn ($acc) => strtolower((string) $acc['email']),
        $defaultStaffAccounts
    );

    return in_array(strtolower((string) $user->email), $staffEmails, true)
        || in_array(strtolower((string) ($user->role ?? '')), ['admin', 'petugas'], true);
};

$ownsBooking = function (Request $request, Booking $booking, ?User $user): bool {
    if ($user) {
        $registeredForUserId = $booking->registered_for_user_id ?? null;
        if ($registeredForUserId !== null && (int) $registeredForUserId === (int) $user->id) {
            return true;
        }

        $userId = $booking->user_id ?? null;
        if ($userId !== null && (int) $userId === (int) $user->id) {
            return true;
        }

        return false;
    }

    $guestIds = $request->session()->get('guest_booking_ids', []);

    return in_array((int) $booking->id, array_map('intval', $guestIds), true);
};

Route::get('/', function () {
    return view('welcome');
});

Route::match(['get', 'post'], '/guest', function (Request $request) {
    $request->session()->put('guest_mode', true);
    $request->session()->regenerate();

    return redirect('/menu-ruangan')->with('success', 'Anda masuk sebagai Tamu.');
});

Route::get('/menu-ruangan', function (Request $request) use ($requireAccess, $rooms, $serviceTiers, $paymentMethods) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    return view('menu-ruangan', [
        'rooms' => $rooms,
        'serviceTiers' => $serviceTiers,
        'paymentMethods' => $paymentMethods,
        'isGuestMode' => ! Auth::check() && (bool) $request->session()->get('guest_mode', false),
    ]);
});

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'min:6', 'confirmed'],
    ], [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah terdaftar.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $user = User::create([
        'name' => trim($validated['name']),
        'email' => strtolower(trim($validated['email'])),
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);
    $request->session()->forget(['guest_mode', 'guest_booking_ids']);
    $request->session()->regenerate();

    return redirect('/menu-ruangan');
});

Route::get('/bookings/create', function (Request $request) use ($requireAccess, $isStaff, $rooms, $serviceTiers, $extras, $paymentMethods) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    $selectedRoom = (string) $request->query('room', '');
    $canRegisterForOthers = Auth::check() && $isStaff();
    $registeredUsers = $canRegisterForOthers
        ? User::orderBy('name')->get(['id', 'name', 'email'])
        : collect();

    return view('bookings.create', [
        'rooms' => $rooms,
        'selectedRoom' => in_array($selectedRoom, $rooms, true) ? $selectedRoom : '',
        'serviceTiers' => $serviceTiers,
        'extras' => $extras,
        'paymentMethods' => $paymentMethods,
        'canRegisterForOthers' => $canRegisterForOthers,
        'registeredUsers' => $registeredUsers,
    ]);
});

Route::post('/bookings', function (Request $request) use ($requireAccess, $isStaff, $rooms, $serviceTiers, $extras, $paymentMethods) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    $allowedTiers = array_keys($serviceTiers);
    $allowedPaymentMethods = array_keys($paymentMethods);
    $allowedExtras = array_keys($extras);
    $currentUser = Auth::user();
    $canRegisterForOthers = $currentUser && $isStaff();

    $rawStartTime = trim((string) $request->input('start_time', ''));
    if (preg_match('/^(\d{1,2}:\d{2})(?::\d{2})?$/', $rawStartTime, $matches)) {
        $parts = explode(':', $matches[1]);
        $request->merge([
            'start_time' => str_pad($parts[0], 2, '0', STR_PAD_LEFT) . ':' . $parts[1],
        ]);
    }

    if (is_array($request->input('guest_list'))) {
        $request->merge([
            'guest_list' => implode("\n", array_map(fn ($v) => trim((string) $v), $request->input('guest_list'))),
        ]);
    }

    $validated = $request->validate([
        'room' => ['required', 'string', Rule::in($rooms)],
        'date' => ['required', 'date'],
        'start_time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
        'participants' => ['required', 'integer', 'min:1'],
        'purpose' => ['required', 'string', 'max:255'],
        'guest_list' => ['nullable', 'string', 'max:2000'],
        'service_tier' => ['required', Rule::in($allowedTiers)],
        'payment_method' => ['nullable', Rule::in($allowedPaymentMethods)],
        'extras' => ['nullable', 'array'],
        'extras.*' => ['string', Rule::in($allowedExtras)],
        'visitor_name' => ['nullable', 'string', 'max:255'],
        'target_user_id' => ['nullable', 'integer', 'exists:users,id'],
    ], [
        'room.required' => 'Ruangan wajib dipilih.',
        'room.in' => 'Ruangan yang dipilih tidak valid.',
        'date.required' => 'Tanggal peminjaman wajib diisi.',
        'start_time.required' => 'Jam masuk wajib diisi.',
        'start_time.regex' => 'Format jam masuk tidak valid.',
        'participants.required' => 'Banyak orang wajib diisi.',
        'participants.min' => 'Jumlah orang minimal 1.',
        'purpose.required' => 'Keperluan peminjaman wajib diisi.',
        'service_tier.required' => 'Kelas layanan wajib dipilih.',
        'service_tier.in' => 'Kelas layanan tidak valid.',
        'payment_method.in' => 'Metode pembayaran tidak valid.',
        'extras.*.in' => 'Item tambahan tidak valid.',
    ]);

    $selectedPaymentMethod = $validated['payment_method'] ?? 'Cash';

    $rawGuestList = (string) ($validated['guest_list'] ?? '');
    $guestNames = array_values(array_unique(array_filter(array_map(
        fn ($name) => trim((string) $name),
        preg_split('/[\r\n,]+/', $rawGuestList) ?: []
    ))));

    $participantsCount = max((int) $validated['participants'], count($guestNames));

    $selectedTierKey = $validated['service_tier'];
    $tierFee = (int) ($serviceTiers[$selectedTierKey]['fee'] ?? 0);

    $selectedExtras = [];
    $extrasTotal = 0;

    foreach (array_unique($validated['extras'] ?? []) as $extraName) {
        if (array_key_exists($extraName, $extras)) {
            $selectedExtras[] = $extraName;
            $itemPrice = (int) $extras[$extraName]['price'];
            $isPerParticipant = (bool) ($extras[$extraName]['per_participant'] ?? false);
            $extrasTotal += $isPerParticipant ? ($itemPrice * $participantsCount) : $itemPrice;
        }
    }

    $totalCost = $tierFee + $extrasTotal;

    $applicantName = $currentUser?->name ?? 'Tamu';
    $applicantUserId = $currentUser?->id;
    $registeredForUserId = null;
    $registeredByName = null;
    $registeredById = null;

    if ($canRegisterForOthers) {
        $customVisitorName = trim((string) ($validated['visitor_name'] ?? ''));
        $targetUser = ! empty($validated['target_user_id'])
            ? User::find((int) $validated['target_user_id'])
            : null;

        if ($customVisitorName !== '') {
            $applicantName = $customVisitorName;
            $registeredForUserId = $targetUser?->id;
            $registeredByName = $currentUser?->name ?? 'Admin / Petugas';
            $registeredById = $currentUser?->id;
        } elseif ($targetUser) {
            $applicantName = $targetUser->name;
            $applicantUserId = $targetUser->id;
            $registeredForUserId = $targetUser->id;
            $registeredByName = $currentUser?->name ?? 'Admin / Petugas';
            $registeredById = $currentUser?->id;
        }
    }

    $payload = [
        'room' => trim($validated['room']),
        'date' => $validated['date'],
        'start_time' => $validated['start_time'],
        'participants' => $participantsCount,
        'guest_list' => $guestNames,
        'purpose' => trim($validated['purpose']),
        'service_tier' => $selectedTierKey,
        'extras' => $selectedExtras,
        'tier_fee' => $tierFee,
        'extras_total' => $extrasTotal,
        'total_cost' => $totalCost,
        'user_id' => $applicantUserId,
        'user_name' => $applicantName,
        'status' => 'Sedang Dipakai',
        'closed_at' => null,
        'finished_at' => null,
        'closed_by' => null,
    ];

    if (Schema::hasColumn('bookings', 'payment_method')) {
        $payload['payment_method'] = $selectedPaymentMethod;
    }
    if (Schema::hasColumn('bookings', 'registered_for_user_id')) {
        $payload['registered_for_user_id'] = $registeredForUserId;
    }
    if (Schema::hasColumn('bookings', 'registered_by')) {
        $payload['registered_by'] = $registeredByName;
    }
    if (Schema::hasColumn('bookings', 'registered_by_id')) {
        $payload['registered_by_id'] = $registeredById;
    }

    $booking = Booking::create($payload);

    if (! $currentUser) {
        $guestIds = $request->session()->get('guest_booking_ids', []);
        $guestIds[] = (int) $booking->id;
        $request->session()->put('guest_booking_ids', array_values(array_unique($guestIds)));
    }

    return redirect('/bookings')->with(
        'success',
        'Pengajuan peminjaman ("' . $booking->user_name . '") berhasil disimpan ke database dan masuk ke rekap keseluruhan.'
    );
});

Route::post('/bookings/{id}/finish', function (Request $request, int $id) use ($requireAccess, $isStaff, $ownsBooking) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    $booking = Booking::find($id);
    if (! $booking) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Data peminjaman tidak ditemukan.',
        ]);
    }

    $user = Auth::user();
    $canManage = $user && $isStaff();

    if (! $canManage && ! $ownsBooking($request, $booking, $user)) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Anda tidak memiliki akses untuk menutup peminjaman ini.',
        ]);
    }

    $closingTime = now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';
    $booking->update([
        'status' => 'Selesai',
        'closed_at' => $closingTime,
        'finished_at' => $closingTime,
        'closed_by' => $user?->name ?? 'Tamu',
    ]);

    return redirect('/bookings')->with('success', 'Ruangan telah ditandai closing.');
});

Route::post('/bookings/{id}/delete', function (Request $request, int $id) use ($requireAccess, $isStaff) {
    if ($redirect = $requireAccess($request, false)) {
        return $redirect;
    }

    if (! Auth::check() || ! $isStaff()) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Hanya admin atau petugas resmi yang dapat menghapus data peminjaman.',
        ]);
    }

    $booking = Booking::find($id);
    if (! $booking) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Data peminjaman tidak ditemukan.',
        ]);
    }

    if ($booking->status !== 'Selesai') {
        return redirect('/bookings')->withErrors([
            'booking' => 'Hanya peminjaman yang sudah closing yang dapat dihapus.',
        ]);
    }

    $booking->delete();

    return redirect('/bookings')->with('success', 'Data peminjaman yang sudah closing berhasil dihapus.');
});

Route::get('/bookings/{id}/bill', function (Request $request, int $id) use ($requireAccess, $isStaff, $ownsBooking, $serviceTiers, $extras, $paymentMethods) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    $booking = Booking::find($id);
    if (! $booking) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Data peminjaman tidak ditemukan untuk dicetak bill.',
        ]);
    }

    $currentUser = Auth::user();
    $canManage = $currentUser && $isStaff();

    if (! $canManage && ! $ownsBooking($request, $booking, $currentUser)) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Anda hanya dapat melihat dan mencetak bill untuk peminjaman milik Anda sendiri.',
        ]);
    }

    $tierKey = (string) ($booking->service_tier ?: 'Reguler');
    $tierInfo = $serviceTiers[$tierKey] ?? [
        'label' => $tierKey,
        'fee' => (int) $booking->tier_fee,
    ];
    $tierFee = (int) ($booking->tier_fee ?? ($tierInfo['fee'] ?? 0));
    $participants = max(1, (int) $booking->participants);

    $extraItems = [];
    $extrasTotal = 0;

    foreach ($booking->extras ?? [] as $extraName) {
        $meta = $extras[$extraName] ?? ['price' => 0, 'per_participant' => false];
        $unitPrice = (int) ($meta['price'] ?? 0);
        $perPerson = (bool) ($meta['per_participant'] ?? false);
        $subtotal = $perPerson ? ($unitPrice * $participants) : $unitPrice;
        $extrasTotal += $subtotal;

        $extraItems[] = [
            'name' => (string) $extraName,
            'unit_price' => $unitPrice,
            'per_participant' => $perPerson,
            'participants' => $participants,
            'subtotal' => $subtotal,
        ];
    }

    $totalCost = (int) ($booking->total_cost ?? ($tierFee + $extrasTotal));
    $paymentKey = (string) (data_get($booking, 'payment_method') ?: 'Cash');
    $paymentMethodLabel = (string) ($paymentMethods[$paymentKey]['label'] ?? $paymentKey);

    return view('bookings.bill', [
        'booking' => $booking,
        'billNumber' => 'BILL-' . str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT),
        'tierLabel' => (string) ($tierInfo['label'] ?? $tierKey),
        'tierFee' => $tierFee,
        'extraItems' => $extraItems,
        'extrasTotal' => $extrasTotal,
        'totalCost' => $totalCost,
        'paymentMethodKey' => $paymentKey,
        'paymentMethodLabel' => $paymentMethodLabel,
        'paymentMethods' => $paymentMethods,
        'printedAt' => now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
    ]);
});

Route::get('/bookings/export-csv', function (Request $request) use ($requireAccess, $isStaff, $paymentMethods) {
    if ($redirect = $requireAccess($request, false)) {
        return $redirect;
    }

    if (! Auth::check() || ! $isStaff()) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Akses unduh rekap CSV khusus admin atau petugas resmi.',
        ]);
    }

    $bookings = Booking::orderByDesc('id')->get();
    $hasRegisteredBy = Schema::hasColumn('bookings', 'registered_by');
    $hasPaymentMethod = Schema::hasColumn('bookings', 'payment_method');
    $filename = 'rekap-peminjaman-' . now('Asia/Jakarta')->format('Y-m-d_H-i') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];

    $callback = function () use ($bookings, $hasRegisteredBy, $hasPaymentMethod, $paymentMethods) {
        $handle = fopen('php://output', 'w');

        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'No',
            'Ruangan',
            'Kelas Layanan',
            'Konsumsi & Tambahan',
            'Daftar Orang',
            'Metode Pembayaran',
            'Total Biaya',
            'Tanggal Kunjungan',
            'Jam Masuk (WIB)',
            'Banyak Orang',
            'Keperluan',
            'Pemohon / Pengunjung',
            'Didaftarkan Oleh Admin',
            'Status',
            'Waktu Closing',
            'Petugas Closing',
        ], ';');

        $grandTotalCost = 0;

        foreach ($bookings as $index => $item) {
            $cost = (int) $item->total_cost;
            $grandTotalCost += $cost;
            $closedAt = $item->closed_at ?? ($item->finished_at ?? '-');
            $extrasText = ! empty($item->extras) ? implode(', ', $item->extras) : '-';
            $guestListText = ! empty($item->guest_list) ? implode(', ', $item->guest_list) : '-';
            $registeredByText = $hasRegisteredBy ? (($item->registered_by ?? '') ?: 'Mandiri') : 'Mandiri';
            $paymentRaw = $hasPaymentMethod ? ((data_get($item, 'payment_method') ?? '') ?: 'Cash') : 'Cash';
            $paymentText = $paymentMethods[$paymentRaw]['label'] ?? $paymentRaw;

            fputcsv($handle, [
                $index + 1,
                $item->room,
                $item->service_tier,
                $extrasText,
                $guestListText,
                $paymentText,
                'Rp ' . number_format($cost, 0, ',', '.'),
                $item->date ? Carbon::parse($item->date, 'Asia/Jakarta')->format('d/m/Y') : '-',
                $item->start_time ? $item->start_time . ' WIB' : '-',
                $item->participants,
                $item->purpose,
                $item->user_name ?: 'Tamu',
                $registeredByText,
                $item->status,
                $closedAt ?: '-',
                $item->closed_by ?: '-',
            ], ';');
        }

        fputcsv($handle, [
            '',
            '',
            '',
            '',
            '',
            'TOTAL BIAYA',
            'Rp ' . number_format($grandTotalCost, 0, ',', '.'),
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
        ], ';');

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
});

Route::get('/bookings/rekap-30-hari/pdf', function (Request $request) use ($requireAccess, $isStaff) {
    if ($redirect = $requireAccess($request, false)) {
        return $redirect;
    }

    if (! Auth::check() || ! $isStaff()) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Akses rekap PDF 30 hari khusus admin atau petugas resmi.',
        ]);
    }

    $today = Carbon::today('Asia/Jakarta');
    $startDate = $today->copy()->subDays(30)->toDateString();
    $endDate = $today->copy()->addDays(30)->toDateString();

    $filteredBookings = Booking::whereBetween('date', [$startDate, $endDate])
        ->orderByDesc('date')
        ->orderByDesc('id')
        ->get();

    return response()->view('bookings.rekap-pdf', [
        'bookings' => $filteredBookings,
        'generatedAt' => now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
    ]);
});

Route::get('/bookings', function (Request $request) use ($requireAccess, $isStaff, $paymentMethods) {
    if ($redirect = $requireAccess($request, true)) {
        return $redirect;
    }

    $user = Auth::user();
    $canManage = $user && $isStaff();
    $hasRegisteredBy = Schema::hasColumn('bookings', 'registered_by');
    $hasRegisteredForUserId = Schema::hasColumn('bookings', 'registered_for_user_id');
    $hasGuestList = Schema::hasColumn('bookings', 'guest_list');

    $query = Booking::query()->orderByDesc('id');

    if ($request->filled('cari')) {
        $search = trim((string) $request->query('cari'));
        $query->where(function ($q) use ($search, $hasRegisteredBy, $hasGuestList) {
            $q->where('user_name', 'like', '%' . $search . '%')
                ->orWhere('room', 'like', '%' . $search . '%')
                ->orWhere('purpose', 'like', '%' . $search . '%');

            if ($hasGuestList) {
                $q->orWhere('guest_list', 'like', '%' . $search . '%');
            }
            if ($hasRegisteredBy) {
                $q->orWhere('registered_by', 'like', '%' . $search . '%');
            }
        });
    }

    if ($canManage) {
        if ($hasRegisteredBy && $request->filled('pendaftar')) {
            $query->where('registered_by', $request->query('pendaftar'));
        }
        $bookings = $query->get();
    } elseif ($user) {
        $bookings = $query->where(function ($q) use ($user, $hasRegisteredForUserId) {
            $q->where('user_id', $user->id);

            if ($hasRegisteredForUserId) {
                $q->orWhere('registered_for_user_id', $user->id);
            }
        })->get();
    } else {
        $guestBookingIds = $request->session()->get('guest_booking_ids', []);
        $bookings = ! empty($guestBookingIds)
            ? $query->whereIn('id', $guestBookingIds)->get()
            : collect();
    }

    $staffNames = ($canManage && $hasRegisteredBy)
        ? Booking::whereNotNull('registered_by')
            ->where('registered_by', '!=', '')
            ->distinct()
            ->orderBy('registered_by')
            ->pluck('registered_by')
        : collect();

    $grandTotal = $bookings->sum('total_cost');
    $roleLabel = ! $user
        ? 'Mode Tamu'
        : ($canManage ? 'Admin / Petugas Resmi' : 'Pengguna Terdaftar');

    return view('bookings.index', [
        'bookings' => $bookings,
        'canManageReports' => $canManage,
        'roleLabel' => $roleLabel,
        'currentUserName' => $user?->name ?? 'Tamu',
        'grandTotal' => $grandTotal,
        'staffNames' => $staffNames,
        'paymentMethods' => $paymentMethods,
    ]);
});

Route::get('/login', function () {
    return view('welcome');
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->forget(['guest_mode', 'guest_booking_ids']);
        $request->session()->regenerate();

        return redirect()->intended('/menu-ruangan');
    }

    return back()->withErrors([
        'email' => 'Email atau password tidak sesuai.',
    ])->onlyInput('email');
});

Route::middleware('auth')->get('/setup-demo-users', function (Request $request) use ($isStaff, $defaultStaffAccounts) {
    if (! $isStaff()) {
        return redirect('/bookings')->withErrors([
            'booking' => 'Akses pengaturan akun demo khusus admin atau petugas resmi.',
        ]);
    }

    foreach ($defaultStaffAccounts as $acc) {
        User::updateOrCreate(
            ['email' => $acc['email']],
            [
                'name' => $acc['name'],
                'password' => Hash::make($acc['password']),
            ]
        );
    }

    return redirect('/login')->with('success', 'Akun admin/petugas otomatis tersimpan dan siap digunakan (password: password123).');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->forget(['guest_mode', 'guest_booking_ids']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login')->with('success', 'Anda telah keluar. Silakan login kembali untuk melanjutkan.');
});