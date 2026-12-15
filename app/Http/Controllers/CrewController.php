<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CrewController extends Controller
{
    protected function getRankOrderCase()
    {
        return "CASE 
            WHEN duties_on_board ILIKE '%Master%' OR duties_on_board ILIKE '%Captain%' THEN 1
            WHEN duties_on_board ILIKE '%Chief Officer%' THEN 2
            WHEN duties_on_board ILIKE '%2nd Officer%' THEN 3
            WHEN duties_on_board ILIKE '%3rd Officer%' THEN 4
            WHEN duties_on_board ILIKE '%Chief Engineer%' THEN 5
            WHEN duties_on_board ILIKE '%1st Engineer%' THEN 6
            WHEN duties_on_board ILIKE '%2nd Engineer%' THEN 7
            WHEN duties_on_board ILIKE '%3rd Engineer%' THEN 8
            WHEN duties_on_board ILIKE '%Boatswain%' OR duties_on_board ILIKE '%Bosun%' THEN 9
            WHEN duties_on_board ILIKE '%Able Seaman%' OR duties_on_board ILIKE '%A. B.%' THEN 10
            WHEN duties_on_board ILIKE '%Kelasi%' THEN 11
            WHEN duties_on_board ILIKE '%Electrician%' THEN 13
            WHEN duties_on_board ILIKE '%Fitter%' THEN 14
            WHEN duties_on_board ILIKE '%Foreman%' THEN 15
            WHEN duties_on_board ILIKE '%Oiler%' THEN 16
            WHEN duties_on_board ILIKE '%Wiper%' THEN 17
            WHEN duties_on_board ILIKE '%Cook%' THEN 18
            WHEN duties_on_board ILIKE '%Mess Boy%' THEN 19
            WHEN duties_on_board ILIKE '%Cadet%' THEN 20
            ELSE 99 END";
    }
    
    public function crewActives(Request $request)
    {
        $status = $request->query('status', 'On Board');
        $query = DB::table('crew_members');
        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        $crewMembers = $query->orderByRaw($this->getRankOrderCase())->orderBy('id', 'asc')->get();
        $totalCrew = DB::table('crew_members')->where('status', 'On Board')->count();

        return view('pages.shipping.crew-actives', [
            'title' => 'Crew Active',
            'crewMembers' => $crewMembers,
            'totalCrew' => $totalCrew,
            'currentStatus' => $status
        ]);
    }

    public function crewHistories(Request $request)
    {
        $history = DB::table('crew_history')->orderBy('id', 'desc')->limit(100)->get();
        return view('pages.shipping.crew-histories', [
            'title' => 'Crew History',
            'history' => $history
        ]);
    }

    public function salaries(Request $request)
    {
        $selectedPeriod = $request->query('period', 'Oktober 2026');

        $crew = DB::table('crew_members')->where('status', 'On Board')->orderByRaw($this->getRankOrderCase())->get();
        $salaries = DB::table('crew_salaries')
            ->join('crew_members', 'crew_salaries.crew_id', '=', 'crew_members.id')
            ->select('crew_salaries.*', 'crew_members.name', 'crew_members.duties_on_board', 'crew_members.bank_name', 'crew_members.bank_account_no', 'crew_members.bank_account_holder', 'crew_members.status as crew_status')
            ->where('crew_salaries.period', $selectedPeriod)
            ->where('crew_members.status', 'On Board')
            ->orderByRaw($this->getRankOrderCase())
            ->get();

        $periods = DB::table('crew_salaries')->distinct()->pluck('period');
        
        $indonesianMonths = ['Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March', 'April' => 'April', 'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July', 'Agustus' => 'August', 'September' => 'September', 'Oktober' => 'October', 'November' => 'November', 'Desember' => 'December'];
        $simPeriods = ['Oktober 2026', 'November 2026', 'Desember 2026'];
        foreach ($simPeriods as $sp) {
            if (!$periods->contains($sp)) {
                $periods->push($sp);
            }
            $hasOp = DB::table('period_operational_costs')->where('period', $sp)->exists();
            
            $engPeriod = strtr($sp, $indonesianMonths);
            try {
                $days = \Carbon\Carbon::parse($engPeriod)->addMonth()->daysInMonth;
            } catch (\Exception $e) {
                $days = 30;
            }
            $calcUm = 25 * 50000 * $days;

            if (!$hasOp) {
                DB::table('period_operational_costs')->insert([
                    'period' => $sp,
                    'uang_makan' => $calcUm,
                    'um_tambahan' => 3500000,
                    'transport_belanja' => 4000000,
                    'petty_cash' => 3000000,
                    'lain_lain' => 0,
                    'notes' => '',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        $monthMap = ['Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12];
        $periods = $periods->unique()->sort(function($a, $b) use ($monthMap) {
            $partsA = explode(' ', trim($a));
            $partsB = explode(' ', trim($b));
            $monthA = $monthMap[$partsA[0] ?? ''] ?? 0;
            $monthB = $monthMap[$partsB[0] ?? ''] ?? 0;
            $yearA = intval($partsA[1] ?? 2026);
            $yearB = intval($partsB[1] ?? 2026);
            if ($yearA !== $yearB) return $yearA <=> $yearB;
            return $monthA <=> $monthB;
        })->values();

        // Ambil data operasional terstruktur per periode
        $operationalCosts = DB::table('period_operational_costs')->get();

        $allPeriodsSummary = [];
        foreach ($periods as $p) {
            $periodName = $p->value ?? $p;
            $periodData = (object)['period' => $periodName, 'salaries' => collect()];
            $salariesPeriod = DB::table('crew_salaries')
                ->where('period', $periodName)
                ->join('crew_members', 'crew_salaries.crew_id', '=', 'crew_members.id')
                ->select('crew_salaries.*', 'crew_members.name', 'crew_members.duties_on_board', 'crew_members.bank_name', 'crew_members.bank_account_no', 'crew_members.bank_account_holder', 'crew_members.status as crew_status')
                ->get();
            $periodData->salaries = $salariesPeriod;
            
            $opCost = $operationalCosts->where('period', $periodName)->first();
            $storedCrewCount = ($opCost && isset($opCost->crew_count)) ? intval($opCost->crew_count) : 0;
            $crewCount = $storedCrewCount > 0 ? $storedCrewCount : (count($salariesPeriod) ?: 25);
            $engPeriod = strtr($periodName, $indonesianMonths);
            try {
                $daysInMonth = \Carbon\Carbon::parse($engPeriod)->addMonth()->daysInMonth;
            } catch (\Exception $e) {
                $daysInMonth = 30;
            }
            $autoUangMakan = $crewCount * 50000 * $daysInMonth;

            if ($opCost) {
                $storedUm = floatval($opCost->uang_makan);
                $opCost->uang_makan = ($storedUm > 0 && $storedUm != 15000000) ? $storedUm : $autoUangMakan;
                $opCost->crew_count = $crewCount;
            } else {
                $opCost = (object)[
                    'period' => $periodName,
                    'crew_count' => $crewCount,
                    'uang_makan' => $autoUangMakan,
                    'um_tambahan' => 3500000,
                    'transport_belanja' => 4000000,
                    'petty_cash' => 3000000,
                    'lain_lain' => 0
                ];
            }
            $periodData->opCost = $opCost;
            $opTotal = floatval($opCost->uang_makan) + floatval($opCost->um_tambahan) + floatval($opCost->transport_belanja) + floatval($opCost->petty_cash) + floatval($opCost->lain_lain);
            $periodData->total_expenses = $opTotal;
            $periodData->paidCount = $salariesPeriod->where('status', 'Paid')->count();
            $periodData->unpaidCount = $salariesPeriod->where('status', 'Unpaid')->count();
            $allPeriodsSummary[] = $periodData;
        }

        $currentOpCost = $operationalCosts->where('period', $selectedPeriod)->first();
        $storedCurrentCrewCount = ($currentOpCost && isset($currentOpCost->crew_count)) ? intval($currentOpCost->crew_count) : 0;
        $currentCrewCount = $storedCurrentCrewCount > 0 ? $storedCurrentCrewCount : (count($salaries) ?: 25);
        $engSelectedPeriod = strtr($selectedPeriod, $indonesianMonths);
        try {
            $currentDays = \Carbon\Carbon::parse($engSelectedPeriod)->addMonth()->daysInMonth;
        } catch (\Exception $e) {
            $currentDays = 30;
        }
        $currentAutoUm = $currentCrewCount * 50000 * $currentDays;

        if ($currentOpCost) {
            $storedUm = floatval($currentOpCost->uang_makan);
            $currentOpCost->uang_makan = ($storedUm > 0 && $storedUm != 15000000) ? $storedUm : $currentAutoUm;
            $currentOpCost->crew_count = $currentCrewCount;
        } else {
            $currentOpCost = (object)[
                'period' => $selectedPeriod,
                'crew_count' => $currentCrewCount,
                'uang_makan' => $currentAutoUm,
                'um_tambahan' => 3500000,
                'transport_belanja' => 4000000,
                'petty_cash' => 3000000,
                'lain_lain' => 0,
                'notes' => ''
            ];
        }

        $allCrew = DB::table('crew_members')->orderByRaw($this->getRankOrderCase())->get();

        return view('pages.shipping.salaries', [
            'title' => 'Crew Salary',
            'crew' => $crew,
            'allCrew' => $allCrew,
            'salaries' => $salaries,
            'periods' => $periods,
            'selectedPeriod' => $selectedPeriod,
            'currentOpCost' => $currentOpCost,
            'allPeriodsSummary' => $allPeriodsSummary
        ]);
    }

    public function apiGetCrew(Request $request)
    {
        try {
            $status = $request->query('status', 'On Board');
            $query = DB::table('crew_members');
            if ($status !== 'ALL') {
                $query->where('status', $status);
            }
            $crew = $query->orderByRaw($this->getRankOrderCase())->orderBy('id', 'asc')->get();
            return response()->json(['success' => true, 'crew' => $crew]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiSaveCrew(Request $request)
    {
        try {
            $data = $request->all();
            $crewId = $data['id'] ?? null;
            $nowStr = Carbon::now()->format('Y-m-d H:i');

            $payload = [
                'seafarer_code' => $data['seafarer_code'] ?? '',
                'date_sign_on' => $data['date_sign_on'] ?? '',
                'vaksin' => $data['vaksin'] ?? 'No',
                'division' => $data['division'] ?? '',
                'name' => $data['name'] ?? '',
                'sex' => $data['sex'] ?? '',
                'nik_passport' => $data['nik_passport'] ?? '',
                'date_of_birth' => $data['date_of_birth'] ?? '',
                'nationality' => $data['nationality'] ?? 'Indonesia',
                'seaman_book' => $data['seaman_book'] ?? '',
                'date_expired' => $data['date_expired'] ?? '',
                'duties_on_board' => $data['duties_on_board'] ?? '',
                'pkl_no' => $data['pkl_no'] ?? '',
                'certificate' => $data['certificate'] ?? '',
                'cert_no' => $data['cert_no'] ?? '',
                'cert_date_expired' => $data['cert_date_expired'] ?? '',
                'bank_name' => $data['bank_name'] ?? '',
                'bank_branch' => $data['bank_branch'] ?? '',
                'bank_account_no' => $data['bank_account_no'] ?? '',
                'bank_account_holder' => $data['bank_account_holder'] ?? '',
                'status' => $data['status'] ?? 'On Board',
                'updated_at' => now(),
            ];

            if ($crewId) {
                $old = DB::table('crew_members')->where('id', $crewId)->first();
                $oldStatus = $old ? $old->status : 'On Board';

                DB::table('crew_members')->where('id', $crewId)->update($payload);

                if ($oldStatus !== $payload['status']) {
                    $actType = $payload['status'] === 'Signed Off' ? 'SIGN OFF' : ($payload['status'] === 'On Board' ? 'SIGN ON' : "STATUS: {$payload['status']}");
                    DB::table('crew_history')->insert([
                        'crew_id' => $crewId,
                        'seafarer_code' => $payload['seafarer_code'],
                        'name' => $payload['name'],
                        'duties_on_board' => $payload['duties_on_board'],
                        'action_type' => $actType,
                        'action_date' => $nowStr,
                        'notes' => "Status changed from {$oldStatus} to {$payload['status']}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                $payload['created_at'] = now();
                $newId = DB::table('crew_members')->insertGetId($payload);

                DB::table('crew_history')->insert([
                    'crew_id' => $newId,
                    'seafarer_code' => $payload['seafarer_code'],
                    'name' => $payload['name'],
                    'duties_on_board' => $payload['duties_on_board'],
                    'action_type' => 'SIGN ON',
                    'action_date' => $nowStr,
                    'notes' => "Joined as {$payload['duties_on_board']}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiDeleteCrew($id)
    {
        try {
            $crew = DB::table('crew_members')->where('id', $id)->first();
            if ($crew) {
                DB::table('crew_history')->insert([
                    'crew_id' => $id,
                    'seafarer_code' => $crew->seafarer_code,
                    'name' => $crew->name,
                    'duties_on_board' => $crew->duties_on_board,
                    'action_type' => 'DIHAPUS',
                    'action_date' => Carbon::now()->format('Y-m-d H:i'),
                    'notes' => 'Crew member removed from active list',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('crew_members')->where('id', $id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiGetHistory()
    {
        try {
            $history = DB::table('crew_history')->orderBy('id', 'desc')->limit(100)->get();
            return response()->json(['success' => true, 'history' => $history]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function exportPdf()
    {
        try {
            $crew = DB::table('crew_members')->where('status', 'On Board')->orderByRaw($this->getRankOrderCase())->orderBy('id', 'asc')->get();
            return view('pages.shipping.crew-pdf', [
                'crew' => $crew,
                'now' => Carbon::now()->format('d-m-Y')
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function exportSalaryPdf(Request $request)
    {
        try {
            $selectedPeriod = $request->query('period', 'Oktober 2026');
            $salaries = DB::table('crew_salaries')
                ->join('crew_members', 'crew_salaries.crew_id', '=', 'crew_members.id')
                ->select('crew_salaries.*', 'crew_members.name', 'crew_members.duties_on_board', 'crew_members.bank_name', 'crew_members.bank_account_no', 'crew_members.bank_account_holder', 'crew_members.status as crew_status')
                ->where('crew_salaries.period', $selectedPeriod)
                ->orderByRaw($this->getRankOrderCase())
                ->get();

            $opCost = DB::table('period_operational_costs')->where('period', $selectedPeriod)->first();

            return view('pages.shipping.salary-pdf', [
                'selectedPeriod' => $selectedPeriod,
                'salaries' => $salaries,
                'opCost' => $opCost,
                'now' => Carbon::now()->format('d-m-Y')
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function apiSaveSalary(Request $request)
    {
        try {
            $data = $request->all();
            $crewId = $data['crew_id'];
            $period = $data['period'] ?? 'Oktober 2026';

            // Check if already paid and locked
            $existing = DB::table('crew_salaries')->where('crew_id', $crewId)->where('period', $period)->first();
            if ($existing && $existing->status === 'Paid' && ($data['status'] ?? 'Paid') === 'Paid') {
                return response()->json(['success' => false, 'error' => 'Gaji periode ini sudah dibayar (Paid) dan dikunci. Ubah status menjadi Unpaid jika ingin mengedit.'], 403);
            }

            $basic = floatval($data['basic_salary'] ?? 0);
            $allowance = floatval($data['allowance'] ?? 0);
            $deduction = floatval($data['deduction'] ?? 0); // Kasbon / Potongan
            $workingDays = intval($data['working_days'] ?? 30);
            $workingPeriod = $data['working_period'] ?? '';
            $isFeb = (stripos($workingPeriod, '-Feb-') !== false || stripos($workingPeriod, '-feb-') !== false);

            $effectiveDays = $workingDays;
            if ($isFeb) {
                if ($workingDays == 28 || $workingDays == 29) {
                    $effectiveDays = 30;
                }
            } else {
                if ($workingDays == 30 || $workingDays == 31) {
                    $effectiveDays = 30;
                }
            }

            $subtotal = round(($basic / 30) * $effectiveDays);
            $net = $subtotal + $allowance - $deduction;
            
            $cash = floatval($data['cash_amount'] ?? round($net * 0.1, -3));
            $transfer = $net - $cash;

            DB::table('crew_salaries')->updateOrInsert(
                [
                    'crew_id' => $crewId,
                    'period' => $period
                ],
                [
                    'basic_salary' => $basic,
                    'allowance' => $allowance,
                    'deduction' => $deduction,
                    'cash_amount' => $cash,
                    'transfer_amount' => $transfer,
                    'net_salary' => $net,
                    'working_days' => $workingDays,
                    'working_period' => $data['working_period'] ?? '01-Oct-26 s/d 31-Oct-26',
                    'status' => $data['status'] ?? 'Unpaid',
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );

            // Update bank details if provided
            if (isset($data['bank_name']) || isset($data['bank_account_no']) || isset($data['bank_account_holder'])) {
                DB::table('crew_members')->where('id', $crewId)->update([
                    'bank_name' => $data['bank_name'] ?? '',
                    'bank_account_no' => $data['bank_account_no'] ?? '',
                    'bank_account_holder' => $data['bank_account_holder'] ?? '',
                    'updated_at' => now()
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiSavePeriodExpense(Request $request)
    {
        try {
            $data = $request->all();
            $id = $data['id'] ?? null;
            $period = $data['period'];
            $expenseName = $data['expense_name'];
            $amount = floatval($data['amount'] ?? 0);
            $notes = $data['notes'] ?? '';

            if ($id) {
                DB::table('period_expenses')->where('id', $id)->update([
                    'expense_name' => $expenseName,
                    'amount' => $amount,
                    'notes' => $notes,
                    'updated_at' => now()
                ]);
            } else {
                DB::table('period_expenses')->insert([
                    'period' => $period,
                    'expense_name' => $expenseName,
                    'amount' => $amount,
                    'notes' => $notes,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiDeletePeriodExpense(Request $request)
    {
        try {
            $id = $request->input('id');
            DB::table('period_expenses')->where('id', $id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiDeleteSalary(Request $request)
    {
        try {
            $id = $request->input('id');
            DB::table('crew_salaries')->where('id', $id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiSaveOperationalCosts(Request $request)
    {
        try {
            $data = $request->all();
            $period = $data['period'];
            
            DB::table('period_operational_costs')->updateOrInsert(
                ['period' => $period],
                [
                    'crew_count' => intval($data['crew_count'] ?? 25),
                    'uang_makan' => floatval($data['uang_makan'] ?? 0),
                    'um_tambahan' => floatval($data['um_tambahan'] ?? 0),
                    'transport_belanja' => floatval($data['transport_belanja'] ?? 0),
                    'petty_cash' => floatval($data['petty_cash'] ?? 0),
                    'lain_lain' => floatval($data['lain_lain'] ?? 0),
                    'notes' => $data['notes'] ?? '',
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiToggleSalaryStatus(Request $request)
    {
        try {
            $id = $request->input('id');
            $salary = DB::table('crew_salaries')->where('id', $id)->first();
            if (!$salary) {
                return response()->json(['success' => false, 'error' => 'Data tidak ditemukan'], 404);
            }
            $newStatus = ($salary->status === 'Paid') ? 'Unpaid' : 'Paid';
            DB::table('crew_salaries')->where('id', $id)->update(['status' => $newStatus, 'updated_at' => now()]);
            return response()->json(['success' => true, 'status' => $newStatus]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function apiTogglePeriodStatus(Request $request)
    {
        try {
            if (!auth()->check()) {
                return response()->json(['success' => false, 'error' => 'Sesi login telah berakhir. Silakan refresh halaman.'], 401);
            }
            $period = $request->input('period');
            $currentStatus = $request->input('currentStatus');
            $salaries = DB::table('crew_salaries')->where('period', $period)->get();
            if ($salaries->isEmpty()) {
                return response()->json(['success' => false, 'error' => 'Tidak ada data gaji pada periode ini'], 404);
            }

            if ($currentStatus === 'Paid') {
                $password = $request->input('password');
                $user = DB::table('users')->where('username', 'kukuh')->orWhere('email', 'kukuh@srikandi.nexus')->first();
                if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
                    return response()->json(['success' => false, 'error' => 'Password salah! Akses dibatalkan.'], 403);
                }
                $newStatus = 'Unpaid';
            } else {
                $newStatus = 'Paid';
            }
            
            DB::table('crew_salaries')->where('period', $period)->update(['status' => $newStatus, 'updated_at' => now()]);
            return response()->json(['success' => true, 'status' => $newStatus]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
